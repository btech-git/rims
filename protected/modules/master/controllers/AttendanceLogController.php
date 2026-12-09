<?php

/**
 * HR screens for the mobile attendance: clock-in/out log with photos and
 * locations, employee reference faces, and branch locations for the geofence.
 */
class AttendanceLogController extends Controller {

    public $layout = '//layouts/column1';

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        $canEdit = Yii::app()->user->checkAccess('employeeTimesheetEdit');
        $canView = $canEdit || Yii::app()->user->checkAccess('employeeTimesheetCreate') || Yii::app()->user->checkAccess('employeeTimesheetView');

        $editActions = array('review', 'faceReference', 'saveFaceReference', 'deleteFaceReference', 'branchLocation');
        if (in_array($filterChain->action->id, $editActions, true)) {
            if (!$canEdit) {
                $this->redirect(array('/site/login'));
            }
        } elseif (!$canView) {
            $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionAdmin() {
        $model = new EmployeeAttendanceLog('search');
        $model->unsetAttributes();
        $model->start_date = date('Y-m-d');
        $model->end_date = date('Y-m-d');
        if (isset($_GET['EmployeeAttendanceLog'])) {
            $model->attributes = $_GET['EmployeeAttendanceLog'];
        }

        $this->render('admin', array(
            'model' => $model,
            'dataProvider' => $model->search(),
        ));
    }

    public function actionView($id) {
        $model = $this->loadModel($id);
        $reference = EmployeeFaceReference::model()->findByAttributes(array('employee_id' => $model->employee_id));

        $this->render('view', array(
            'model' => $model,
            'reference' => $reference,
            'canEdit' => Yii::app()->user->checkAccess('employeeTimesheetEdit'),
        ));
    }

    public function actionReview($id) {
        if (!Yii::app()->request->isPostRequest) {
            throw new CHttpException(400, 'Invalid request.');
        }
        $model = $this->loadModel($id);
        $status = (int) Yii::app()->request->getPost('review_status');
        if ($status === EmployeeAttendanceLog::REVIEW_ACCEPTED || $status === EmployeeAttendanceLog::REVIEW_REJECTED) {
            $model->review_status = $status;
            $model->review_note = substr((string) Yii::app()->request->getPost('review_note'), 0, 200);
            $model->user_id_reviewed = Yii::app()->user->id;
            $model->reviewed_datetime = date('Y-m-d H:i:s');
            $model->save(false, array('review_status', 'review_note', 'user_id_reviewed', 'reviewed_datetime'));
            Yii::app()->user->setFlash('success', 'Review disimpan.');
        }
        $this->redirect(array('view', 'id' => $model->id));
    }

    /**
     * Streams a stored photo. Photos live outside the web root, so this is the only way to see them.
     * @param string $type "log" or "reference"
     */
    public function actionPhoto($id, $type = 'log') {
        if ($type === 'reference') {
            $record = EmployeeFaceReference::model()->findByPk($id);
        } else {
            $record = EmployeeAttendanceLog::model()->findByPk($id);
        }
        if ($record === null) {
            throw new CHttpException(404, 'Foto tidak ditemukan.');
        }
        $path = AttendanceClock::getPhotoPath($record->photo_filename);
        if ($path === null || !is_file($path)) {
            throw new CHttpException(404, 'Foto tidak ditemukan.');
        }

        header('Content-Type: image/jpeg');
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: private, max-age=86400');
        readfile($path);
        Yii::app()->end();
    }

    /**
     * Lists employees with their reference-photo status.
     */
    public function actionFaceReferences() {
        $employee = new Employee('search');
        $employee->unsetAttributes();
        if (isset($_GET['Employee'])) {
            $employee->attributes = $_GET['Employee'];
        }
        $dataProvider = $employee->search();
        $dataProvider->criteria->compare('t.is_deleted', 0);

        $references = array();
        foreach (EmployeeFaceReference::model()->findAll() as $reference) {
            $references[$reference->employee_id] = $reference;
        }

        $this->render('faceReferences', array(
            'employee' => $employee,
            'dataProvider' => $dataProvider,
            'references' => $references,
            'canEdit' => Yii::app()->user->checkAccess('employeeTimesheetEdit'),
        ));
    }

    /**
     * Page where HR takes or uploads the reference photo for one employee.
     */
    public function actionFaceReference($employeeId) {
        $employee = Employee::model()->findByPk($employeeId);
        if ($employee === null) {
            throw new CHttpException(404, 'Karyawan tidak ditemukan.');
        }

        $this->render('faceReference', array(
            'employee' => $employee,
            'reference' => EmployeeFaceReference::model()->findByAttributes(array('employee_id' => $employee->id)),
        ));
    }

    /**
     * AJAX: saves the reference photo and its face descriptor (computed in HR's browser).
     */
    public function actionSaveFaceReference($employeeId) {
        if (!Yii::app()->request->isPostRequest) {
            throw new CHttpException(400, 'Invalid request.');
        }
        $employee = Employee::model()->findByPk($employeeId);
        if ($employee === null) {
            $this->renderJson(array('success' => false, 'message' => 'Karyawan tidak ditemukan.'));
        }

        $photo = AttendanceClock::decodeJpegDataUrl(Yii::app()->request->getPost('photo'));
        $descriptor = AttendanceClock::parseDescriptor(Yii::app()->request->getPost('descriptor'));
        if ($photo === null) {
            $this->renderJson(array('success' => false, 'message' => 'Foto tidak valid.'));
        }
        if ($descriptor === null) {
            $this->renderJson(array('success' => false, 'message' => 'Wajah tidak terdeteksi di foto.'));
        }

        $filename = AttendanceClock::savePhoto($photo, 'reference', 'employee_' . $employee->id);
        if ($filename === null) {
            $this->renderJson(array('success' => false, 'message' => 'Foto gagal disimpan di server.'));
        }

        $reference = EmployeeFaceReference::model()->findByAttributes(array('employee_id' => $employee->id));
        $oldFilename = null;
        if ($reference === null) {
            $reference = new EmployeeFaceReference();
            $reference->employee_id = $employee->id;
        } else {
            $oldFilename = $reference->photo_filename;
        }
        $reference->photo_filename = $filename;
        $reference->descriptor = CJSON::encode($descriptor);
        $reference->user_id_created = Yii::app()->user->id;
        $reference->created_datetime = date('Y-m-d H:i:s');

        if (!$reference->save()) {
            @unlink(AttendanceClock::getPhotoPath($filename));
            $this->renderJson(array('success' => false, 'message' => 'Data gagal disimpan.'));
        }
        if ($oldFilename !== null && ($oldPath = AttendanceClock::getPhotoPath($oldFilename)) !== null) {
            @unlink($oldPath);
        }

        $this->renderJson(array('success' => true, 'message' => 'Foto referensi disimpan.'));
    }

    public function actionDeleteFaceReference($employeeId) {
        if (!Yii::app()->request->isPostRequest) {
            throw new CHttpException(400, 'Invalid request.');
        }
        $reference = EmployeeFaceReference::model()->findByAttributes(array('employee_id' => (int) $employeeId));
        if ($reference !== null) {
            $path = AttendanceClock::getPhotoPath($reference->photo_filename);
            $reference->delete();
            if ($path !== null) {
                @unlink($path);
            }
        }
        $this->redirect(array('faceReference', 'employeeId' => (int) $employeeId));
    }

    /**
     * Branch coordinates and radius used for the geofence check.
     */
    public function actionBranchLocation() {
        $errors = array();
        if (isset($_POST['Location']) && is_array($_POST['Location'])) {
            foreach ($_POST['Location'] as $branchId => $values) {
                $latitude = isset($values['latitude']) ? trim($values['latitude']) : '';
                $longitude = isset($values['longitude']) ? trim($values['longitude']) : '';
                $radius = isset($values['radius']) ? trim($values['radius']) : '';

                if ($latitude === '' && $longitude === '') {
                    $attributes = array('latitude' => null, 'longitude' => null, 'attendance_radius' => null);
                } elseif (!is_numeric($latitude) || !is_numeric($longitude) || abs($latitude) > 90 || abs($longitude) > 180 || ($radius !== '' && (!ctype_digit($radius) || (int) $radius < 10))) {
                    $errors[] = 'Cabang #' . (int) $branchId . ': koordinat atau radius tidak valid.';
                    continue;
                } else {
                    $attributes = array(
                        'latitude' => round((float) $latitude, 7),
                        'longitude' => round((float) $longitude, 7),
                        'attendance_radius' => $radius === '' ? null : (int) $radius,
                    );
                }
                Branch::model()->updateByPk((int) $branchId, $attributes);
            }
            if (empty($errors)) {
                Yii::app()->user->setFlash('success', 'Lokasi cabang disimpan.');
                $this->refresh();
            }
        }

        $this->render('branchLocation', array(
            'branches' => Branch::model()->findAll(array('condition' => 't.is_deleted = 0', 'order' => 't.name ASC')),
            'errors' => $errors,
            'defaultRadius' => AttendanceClock::DEFAULT_RADIUS_METERS,
        ));
    }

    /**
     * @return EmployeeAttendanceLog
     */
    public function loadModel($id) {
        $model = EmployeeAttendanceLog::model()->findByPk($id);
        if ($model === null) {
            throw new CHttpException(404, 'Data tidak ditemukan.');
        }
        return $model;
    }

    protected function renderJson($data) {
        header('Content-Type: application/json; charset=utf-8');
        echo CJSON::encode($data);
        Yii::app()->end();
    }
}
