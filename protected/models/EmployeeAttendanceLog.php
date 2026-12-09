<?php

/**
 * This is the model class for table "{{employee_attendance_log}}".
 * One row per clock in / clock out made from the mobile attendance page.
 *
 * @property integer $id
 * @property integer $employee_id
 * @property integer $employee_timesheet_id
 * @property integer $branch_id
 * @property string $clock_type
 * @property string $log_datetime
 * @property string $device_datetime
 * @property string $latitude
 * @property string $longitude
 * @property string $gps_accuracy
 * @property string $distance_from_branch
 * @property integer $is_inside_geofence
 * @property string $face_distance
 * @property integer $is_face_matched
 * @property string $photo_filename
 * @property integer $review_status
 * @property string $review_note
 * @property integer $user_id_reviewed
 * @property string $reviewed_datetime
 * @property string $ip_address
 * @property string $user_agent
 * @property integer $user_id
 *
 * @property Employee $employee
 * @property EmployeeTimesheet $employeeTimesheet
 * @property Branch $branch
 * @property Users $user
 * @property Users $userReviewed
 */
class EmployeeAttendanceLog extends CActiveRecord {

    const TYPE_IN = 'in';
    const TYPE_OUT = 'out';

    const REVIEW_NONE = 0;
    const REVIEW_ACCEPTED = 1;
    const REVIEW_REJECTED = 2;

    // search filters
    public $employee_name;
    public $start_date;
    public $end_date;
    public $flagged_only;

    public function tableName() {
        return '{{employee_attendance_log}}';
    }

    public function rules() {
        return array(
            array('employee_id, clock_type, log_datetime, latitude, longitude, photo_filename, user_id', 'required'),
            array('employee_id, employee_timesheet_id, branch_id, is_inside_geofence, is_face_matched, review_status, user_id_reviewed, user_id', 'numerical', 'integerOnly' => true),
            array('clock_type', 'in', 'range' => array(self::TYPE_IN, self::TYPE_OUT)),
            array('latitude', 'numerical', 'min' => -90, 'max' => 90),
            array('longitude', 'numerical', 'min' => -180, 'max' => 180),
            array('gps_accuracy, distance_from_branch, face_distance', 'numerical'),
            array('photo_filename', 'length', 'max' => 100),
            array('review_note', 'length', 'max' => 200),
            array('ip_address', 'length', 'max' => 45),
            array('user_agent', 'length', 'max' => 255),
            array('device_datetime, reviewed_datetime', 'safe'),
            array('employee_id, branch_id, clock_type, review_status, employee_name, start_date, end_date, flagged_only', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
            'employeeTimesheet' => array(self::BELONGS_TO, 'EmployeeTimesheet', 'employee_timesheet_id'),
            'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
            'user' => array(self::BELONGS_TO, 'Users', 'user_id'),
            'userReviewed' => array(self::BELONGS_TO, 'Users', 'user_id_reviewed'),
        );
    }

    public function attributeLabels() {
        return array(
            'employee_id' => 'Karyawan',
            'employee_name' => 'Karyawan',
            'branch_id' => 'Cabang',
            'clock_type' => 'Jenis',
            'log_datetime' => 'Waktu',
            'device_datetime' => 'Waktu HP',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'gps_accuracy' => 'Akurasi GPS (m)',
            'distance_from_branch' => 'Jarak dari Cabang (m)',
            'is_inside_geofence' => 'Di Area Cabang',
            'face_distance' => 'Skor Wajah',
            'is_face_matched' => 'Wajah Cocok',
            'review_status' => 'Status Review',
            'review_note' => 'Catatan Review',
            'flagged_only' => 'Hanya yang perlu dicek',
        );
    }

    /**
     * A log needs HR attention when the face did not match, there was no reference
     * photo, or the phone was outside the branch area.
     */
    public function getIsFlagged() {
        return $this->is_face_matched === null || (int) $this->is_face_matched === 0 || ($this->is_inside_geofence !== null && (int) $this->is_inside_geofence === 0);
    }

    public function getFlagReasons() {
        $reasons = array();
        if ($this->is_face_matched === null) {
            $reasons[] = 'Belum ada foto referensi';
        } elseif ((int) $this->is_face_matched === 0) {
            $reasons[] = 'Wajah tidak cocok';
        }
        if ($this->is_inside_geofence !== null && (int) $this->is_inside_geofence === 0) {
            $reasons[] = 'Di luar area cabang';
        }
        return $reasons;
    }

    public function getClockTypeLabel() {
        return $this->clock_type === self::TYPE_IN ? 'Masuk' : 'Pulang';
    }

    public function getReviewStatusLabel() {
        if ((int) $this->review_status === self::REVIEW_ACCEPTED) {
            return 'Diterima';
        } elseif ((int) $this->review_status === self::REVIEW_REJECTED) {
            return 'Ditolak';
        }
        return $this->getIsFlagged() ? 'Perlu dicek' : '-';
    }

    public function getMapUrl() {
        return 'https://www.google.com/maps?q=' . rawurlencode($this->latitude . ',' . $this->longitude);
    }

    public function search() {
        $criteria = new CDbCriteria;
        $criteria->with = array('employee', 'branch');
        $criteria->together = true;

        $criteria->compare('t.employee_id', $this->employee_id);
        $criteria->compare('t.branch_id', $this->branch_id);
        $criteria->compare('t.clock_type', $this->clock_type);
        $criteria->compare('t.review_status', $this->review_status);
        $criteria->compare('employee.name', $this->employee_name, true);

        if (!empty($this->start_date)) {
            $criteria->addCondition('t.log_datetime >= :start_date');
            $criteria->params[':start_date'] = $this->start_date . ' 00:00:00';
        }
        if (!empty($this->end_date)) {
            $criteria->addCondition('t.log_datetime <= :end_date');
            $criteria->params[':end_date'] = $this->end_date . ' 23:59:59';
        }
        if (!empty($this->flagged_only)) {
            $criteria->addCondition('t.review_status = 0 AND (t.is_face_matched IS NULL OR t.is_face_matched = 0 OR t.is_inside_geofence = 0)');
        }

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array('defaultOrder' => 't.log_datetime DESC'),
            'pagination' => array('pageSize' => 50),
        ));
    }

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }
}
