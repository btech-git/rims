<?php

/**
 * Mobile clock in / clock out page for employees.
 * Any logged-in user whose account is linked to an employee can use it.
 */
class AttendanceClockController extends Controller {

    public $layout = '//layouts/mobile';

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if (Yii::app()->user->isGuest) {
            Yii::app()->user->loginRequired();
        }

        $filterChain->run();
    }

    public function actionIndex() {
        $employee = $this->getCurrentEmployee();

        $this->pageTitle = 'Absensi';
        $this->render('index', array(
            'employee' => $employee,
            'status' => $employee === null ? null : AttendanceClock::getStatus($employee),
        ));
    }

    /**
     * AJAX: records a clock in or out. Responds with JSON.
     */
    public function actionSubmit() {
        if (!Yii::app()->request->isPostRequest) {
            throw new CHttpException(400, 'Invalid request.');
        }

        $employee = $this->getCurrentEmployee();
        if ($employee === null) {
            $this->renderJson(array('success' => false, 'message' => 'Akun Anda belum terhubung dengan data karyawan. Hubungi HRD.'));
        }

        $result = AttendanceClock::record($employee, (int) Yii::app()->user->id, array(
            'clock_type' => Yii::app()->request->getPost('clock_type'),
            'photo' => Yii::app()->request->getPost('photo'),
            'descriptor' => Yii::app()->request->getPost('descriptor'),
            'latitude' => Yii::app()->request->getPost('latitude'),
            'longitude' => Yii::app()->request->getPost('longitude'),
            'accuracy' => Yii::app()->request->getPost('accuracy'),
            'device_time' => Yii::app()->request->getPost('device_time'),
        ));

        $this->renderJson(array(
            'success' => $result['success'],
            'message' => $result['message'],
            'status' => AttendanceClock::getStatus($employee),
        ));
    }

    /**
     * @return Employee|null the employee linked to the logged-in user
     */
    protected function getCurrentEmployee() {
        $user = Users::model()->findByPk(Yii::app()->user->id);
        if ($user === null || empty($user->employee_id)) {
            return null;
        }
        return Employee::model()->findByPk($user->employee_id);
    }

    protected function renderJson($data) {
        header('Content-Type: application/json; charset=utf-8');
        echo CJSON::encode($data);
        Yii::app()->end();
    }
}
