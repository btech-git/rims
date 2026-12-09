<?php

/**
 * Clock in / clock out logic for the mobile attendance page.
 *
 * Every clock event is written to rims_employee_attendance_log (photo, GPS, face
 * result) and also to the daily rims_employee_timesheet row, so the existing
 * attendance reports and payroll keep working without changes.
 *
 * Kept PHP 5.6 compatible: no scalar type hints, no ?? operator.
 */
class AttendanceClock {

    /** Category id used by the existing timesheet code for a normal working day ("Hadir"). */
    const PRESENT_CATEGORY_ID = 16;

    /**
     * face-api.js euclidean distance at or below which two faces count as the same
     * person. The library's own default is 0.6; 0.5 is stricter.
     */
    const FACE_MATCH_THRESHOLD = 0.5;

    /** Max decoded photo size in bytes. */
    const MAX_PHOTO_BYTES = 2097152;

    /** A clock out closes the most recent clock in made within this many hours. */
    const MAX_SHIFT_HOURS = 20;

    /** Radius used when a branch has a location but no radius set. */
    const DEFAULT_RADIUS_METERS = 150;

    /**
     * @return string absolute directory where attendance photos are stored (not web accessible)
     */
    public static function getPhotoBasePath() {
        return Yii::getPathOfAlias('application.data.attendancePhotos');
    }

    /**
     * Resolves a stored relative filename to an absolute path, refusing anything that
     * tries to leave the photo directory.
     */
    public static function getPhotoPath($relativeFilename) {
        if (!preg_match('#^[A-Za-z0-9_/-]+\.jpg$#', $relativeFilename) || strpos($relativeFilename, '..') !== false) {
            return null;
        }
        return self::getPhotoBasePath() . '/' . $relativeFilename;
    }

    /**
     * Decodes a "data:image/jpeg;base64,..." string and checks it really is a JPEG.
     * @return string|null raw JPEG bytes
     */
    public static function decodeJpegDataUrl($dataUrl) {
        if (!is_string($dataUrl) || !preg_match('#^data:image/jpeg;base64,([A-Za-z0-9+/=]+)$#', $dataUrl, $matches)) {
            return null;
        }
        $bytes = base64_decode($matches[1], true);
        if ($bytes === false || strlen($bytes) === 0 || strlen($bytes) > self::MAX_PHOTO_BYTES) {
            return null;
        }
        $info = @getimagesizefromstring($bytes);
        if ($info === false || $info[2] !== IMAGETYPE_JPEG) {
            return null;
        }
        return $bytes;
    }

    /**
     * Writes JPEG bytes under the photo directory.
     * @return string|null the relative filename that was written
     */
    public static function savePhoto($bytes, $subDirectory, $baseName) {
        $directory = self::getPhotoBasePath() . '/' . $subDirectory;
        if (!is_dir($directory) && !@mkdir($directory, 0775, true)) {
            return null;
        }
        $relative = $subDirectory . '/' . $baseName . '_' . substr(md5(uniqid('', true)), 0, 10) . '.jpg';
        if (file_put_contents(self::getPhotoBasePath() . '/' . $relative, $bytes) === false) {
            return null;
        }
        return $relative;
    }

    /**
     * @param mixed $value JSON string or array
     * @return array|null 128 floats, or null if the value is not a valid descriptor
     */
    public static function parseDescriptor($value) {
        $descriptor = is_array($value) ? $value : json_decode($value, true);
        if (!is_array($descriptor) || count($descriptor) !== 128) {
            return null;
        }
        $result = array();
        foreach ($descriptor as $number) {
            if (!is_numeric($number)) {
                return null;
            }
            $result[] = (float) $number;
        }
        return $result;
    }

    public static function faceDistance(array $a, array $b) {
        $sum = 0.0;
        for ($i = 0; $i < 128; $i++) {
            $diff = $a[$i] - $b[$i];
            $sum += $diff * $diff;
        }
        return sqrt($sum);
    }

    /**
     * Great-circle distance in meters.
     */
    public static function distanceMeters($lat1, $lng1, $lat2, $lng2) {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) * sin($dLng / 2);
        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /**
     * The branch an employee is expected at today: today's schedule if there is one,
     * otherwise the employee's home branch.
     * @return integer|null
     */
    public static function getExpectedBranchId(Employee $employee, $date) {
        $schedule = EmployeeSchedule::model()->findByAttributes(array('employee_id' => $employee->id, 'working_date' => $date));
        if ($schedule !== null && !empty($schedule->branch_id)) {
            return (int) $schedule->branch_id;
        }
        return empty($employee->branch_id) ? null : (int) $employee->branch_id;
    }

    /**
     * @return EmployeeAttendanceLog|null the last clock in (within MAX_SHIFT_HOURS) that has no clock out yet
     */
    public static function getOpenClockIn($employeeId, $now) {
        $since = date('Y-m-d H:i:s', strtotime($now) - self::MAX_SHIFT_HOURS * 3600);
        $lastIn = self::getLastClockIn($employeeId, $since);
        if ($lastIn === null || self::getClockOutFor($lastIn) !== null) {
            return null;
        }
        return $lastIn;
    }

    private static function getLastClockIn($employeeId, $since) {
        return EmployeeAttendanceLog::model()->find(array(
            'condition' => 't.employee_id = :employee_id AND t.clock_type = :type AND t.log_datetime >= :since',
            'params' => array(':employee_id' => $employeeId, ':type' => EmployeeAttendanceLog::TYPE_IN, ':since' => $since),
            'order' => 't.log_datetime DESC',
        ));
    }

    private static function getClockOutFor(EmployeeAttendanceLog $clockIn) {
        return EmployeeAttendanceLog::model()->find(array(
            'condition' => 't.employee_timesheet_id = :timesheet_id AND t.clock_type = :type',
            'params' => array(':timesheet_id' => $clockIn->employee_timesheet_id, ':type' => EmployeeAttendanceLog::TYPE_OUT),
            'order' => 't.log_datetime DESC',
        ));
    }

    /**
     * Current state for the clock page.
     * @return array
     */
    public static function getStatus(Employee $employee) {
        $now = date('Y-m-d H:i:s');
        $since = date('Y-m-d H:i:s', strtotime($now) - self::MAX_SHIFT_HOURS * 3600);
        $lastIn = self::getLastClockIn($employee->id, $since);
        $lastOut = $lastIn === null ? null : self::getClockOutFor($lastIn);
        $isOpen = $lastIn !== null && $lastOut === null;

        $todayTimesheet = EmployeeTimesheet::model()->findByAttributes(array('employee_id' => $employee->id, 'date' => date('Y-m-d')));
        $note = '';
        if (!$isOpen && $todayTimesheet !== null) {
            $category = $todayTimesheet->employeeOnleaveCategory;
            $note = 'Absensi hari ini sudah tercatat' . ($category !== null ? ' (' . $category->name . ')' : '') . '.';
        }

        return array(
            'clockIn' => $lastIn === null ? null : $lastIn->log_datetime,
            'clockOut' => $lastOut === null ? null : $lastOut->log_datetime,
            'canClockIn' => !$isOpen && $todayTimesheet === null,
            'canClockOut' => $isOpen,
            'hasReference' => EmployeeFaceReference::model()->exists('employee_id = :id', array(':id' => $employee->id)),
            'note' => $note,
        );
    }

    /**
     * Records a clock in or clock out.
     *
     * @param Employee $employee
     * @param integer $userId
     * @param array $input clock_type, photo (JPEG data URL), descriptor (JSON), latitude, longitude, accuracy, device_time
     * @return array ('success' => bool, 'message' => string, 'log' => EmployeeAttendanceLog|null)
     */
    public static function record(Employee $employee, $userId, array $input) {
        $type = isset($input['clock_type']) ? $input['clock_type'] : '';
        if ($type !== EmployeeAttendanceLog::TYPE_IN && $type !== EmployeeAttendanceLog::TYPE_OUT) {
            return self::fail('Jenis absensi tidak dikenal.');
        }

        $latitude = isset($input['latitude']) ? $input['latitude'] : '';
        $longitude = isset($input['longitude']) ? $input['longitude'] : '';
        if (!is_numeric($latitude) || !is_numeric($longitude) || abs($latitude) > 90 || abs($longitude) > 180) {
            return self::fail('Lokasi GPS tidak terbaca. Aktifkan lokasi lalu coba lagi.');
        }
        $accuracy = (isset($input['accuracy']) && is_numeric($input['accuracy'])) ? round((float) $input['accuracy'], 2) : null;

        $photo = self::decodeJpegDataUrl(isset($input['photo']) ? $input['photo'] : null);
        if ($photo === null) {
            return self::fail('Foto tidak valid. Ambil foto lagi.');
        }

        $descriptor = self::parseDescriptor(isset($input['descriptor']) ? $input['descriptor'] : null);
        if ($descriptor === null) {
            return self::fail('Wajah tidak terdeteksi di foto. Ambil foto lagi dengan wajah terlihat jelas.');
        }

        $now = date('Y-m-d H:i:s');
        $today = date('Y-m-d');

        $deviceDatetime = null;
        if (!empty($input['device_time']) && is_numeric($input['device_time'])) {
            // milliseconds since epoch from the phone
            $deviceDatetime = date('Y-m-d H:i:s', (int) floor($input['device_time'] / 1000));
        }

        // Face match against the stored reference
        $faceDistance = null;
        $isFaceMatched = null;
        $reference = EmployeeFaceReference::model()->findByAttributes(array('employee_id' => $employee->id));
        if ($reference !== null && ($referenceDescriptor = $reference->getDescriptorArray()) !== null) {
            $faceDistance = round(self::faceDistance($descriptor, $referenceDescriptor), 4);
            $isFaceMatched = $faceDistance <= self::FACE_MATCH_THRESHOLD ? 1 : 0;
        }

        // Geofence against the expected branch
        $branchId = self::getExpectedBranchId($employee, $today);
        $distance = null;
        $isInside = null;
        if ($branchId !== null) {
            $branch = Branch::model()->findByPk($branchId);
            if ($branch !== null && $branch->latitude !== null && $branch->longitude !== null && $branch->latitude !== '' && $branch->longitude !== '') {
                $distance = round(self::distanceMeters((float) $latitude, (float) $longitude, (float) $branch->latitude, (float) $branch->longitude), 2);
                $radius = empty($branch->attendance_radius) ? self::DEFAULT_RADIUS_METERS : (int) $branch->attendance_radius;
                $isInside = $distance <= $radius ? 1 : 0;
            }
        }

        $transaction = Yii::app()->db->beginTransaction();
        try {
            // Serialize clock events per employee so a double tap cannot create two rows.
            Yii::app()->db->createCommand('SELECT id FROM ' . Employee::model()->tableName() . ' WHERE id = :id FOR UPDATE')->queryScalar(array(':id' => $employee->id));

            if ($type === EmployeeAttendanceLog::TYPE_IN) {
                if (self::getOpenClockIn($employee->id, $now) !== null) {
                    $transaction->rollback();
                    return self::fail('Anda sudah absen masuk. Silakan absen pulang dulu.');
                }
                if (EmployeeTimesheet::model()->exists('employee_id = :employee_id AND date = :date', array(':employee_id' => $employee->id, ':date' => $today))) {
                    $transaction->rollback();
                    return self::fail('Absensi hari ini sudah tercatat.');
                }

                $timesheet = new EmployeeTimesheet();
                $timesheet->employee_id = $employee->id;
                $timesheet->date = $today;
                $timesheet->clock_in = date('H:i:s', strtotime($now));
                $timesheet->clock_out = null;
                $timesheet->duration_late = self::secondsAfter($timesheet->clock_in, $employee->clock_in_time);
                $timesheet->duration_work = 0;
                $timesheet->duration_overtime = 0;
                $timesheet->employee_onleave_category_id = self::PRESENT_CATEGORY_ID;
                $timesheet->remarks = 'Absen HP';
                if (!$timesheet->save()) {
                    throw new CException('Timesheet: ' . CHtml::errorSummary($timesheet));
                }
            } else {
                $openIn = self::getOpenClockIn($employee->id, $now);
                if ($openIn === null || empty($openIn->employee_timesheet_id)) {
                    $transaction->rollback();
                    return self::fail('Belum ada absen masuk. Silakan absen masuk dulu.');
                }
                $timesheet = EmployeeTimesheet::model()->findByPk($openIn->employee_timesheet_id);
                if ($timesheet === null) {
                    throw new CException('Timesheet ' . $openIn->employee_timesheet_id . ' not found.');
                }
                $clockInTimestamp = strtotime($openIn->log_datetime);
                $timesheet->clock_out = date('H:i:s', strtotime($now));
                $timesheet->duration_work = max(0, strtotime($now) - $clockInTimestamp);
                $timesheet->duration_overtime = self::overtimeSeconds($timesheet->date, $employee->clock_out_time, $now);
                if (!$timesheet->save()) {
                    throw new CException('Timesheet: ' . CHtml::errorSummary($timesheet));
                }
            }

            $photoFilename = self::savePhoto($photo, date('Y/m', strtotime($now)), $employee->id . '_' . date('Ymd_His', strtotime($now)) . '_' . $type);
            if ($photoFilename === null) {
                throw new CException('Could not save photo.');
            }

            $log = new EmployeeAttendanceLog();
            $log->employee_id = $employee->id;
            $log->employee_timesheet_id = $timesheet->id;
            $log->branch_id = $branchId;
            $log->clock_type = $type;
            $log->log_datetime = $now;
            $log->device_datetime = $deviceDatetime;
            $log->latitude = round((float) $latitude, 7);
            $log->longitude = round((float) $longitude, 7);
            $log->gps_accuracy = $accuracy;
            $log->distance_from_branch = $distance;
            $log->is_inside_geofence = $isInside;
            $log->face_distance = $faceDistance;
            $log->is_face_matched = $isFaceMatched;
            $log->photo_filename = $photoFilename;
            $log->review_status = EmployeeAttendanceLog::REVIEW_NONE;
            $log->ip_address = substr((string) Yii::app()->request->userHostAddress, 0, 45);
            $log->user_agent = substr((string) Yii::app()->request->userAgent, 0, 255);
            $log->user_id = $userId;
            if (!$log->save()) {
                @unlink(self::getPhotoBasePath() . '/' . $photoFilename);
                throw new CException('Log: ' . CHtml::errorSummary($log));
            }

            $transaction->commit();
        } catch (Exception $e) {
            if ($transaction->active) {
                $transaction->rollback();
            }
            Yii::log('Attendance clock failed: ' . $e->getMessage(), CLogger::LEVEL_ERROR, 'attendance');
            return self::fail('Absensi gagal disimpan. Coba lagi atau hubungi HRD.');
        }

        $message = ($type === EmployeeAttendanceLog::TYPE_IN ? 'Absen masuk' : 'Absen pulang') . ' tercatat pukul ' . date('H:i', strtotime($now)) . '.';
        $warnings = $log->getFlagReasons();
        if (!empty($warnings)) {
            $message .= ' Catatan: ' . implode(', ', $warnings) . '. HRD akan memeriksa.';
        }

        return array('success' => true, 'message' => $message, 'log' => $log);
    }

    /**
     * Seconds that $time is after $reference (both H:i:s), never negative.
     */
    private static function secondsAfter($time, $reference) {
        if (empty($reference)) {
            return 0;
        }
        return max(0, strtotime($time) - strtotime($reference));
    }

    private static function overtimeSeconds($date, $scheduledOut, $now) {
        if (empty($scheduledOut)) {
            return 0;
        }
        return max(0, strtotime($now) - strtotime($date . ' ' . $scheduledOut));
    }

    private static function fail($message) {
        return array('success' => false, 'message' => $message, 'log' => null);
    }
}
