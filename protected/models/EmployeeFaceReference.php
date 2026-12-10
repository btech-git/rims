<?php

/**
 * This is the model class for table "{{employee_face_reference}}".
 *
 * @property integer $id
 * @property integer $employee_id
 * @property string $photo_filename
 * @property string $descriptor JSON array of 128 floats from face-api.js
 * @property integer $user_id_created
 * @property string $created_datetime
 *
 * @property Employee $employee
 */
class EmployeeFaceReference extends CActiveRecord {

    public function tableName() {
        return '{{employee_face_reference}}';
    }

    public function rules() {
        return array(
            array('employee_id, photo_filename, descriptor, created_datetime', 'required'),
            array('employee_id, user_id_created', 'numerical', 'integerOnly' => true),
            array('photo_filename', 'length', 'max' => 100),
        );
    }

    public function relations() {
        return array(
            'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'employee_id' => 'Karyawan',
            'photo_filename' => 'Foto Referensi',
            'created_datetime' => 'Tanggal',
        );
    }

    /**
     * @return array|null the descriptor as an array of floats
     */
    public function getDescriptorArray() {
        return AttendanceClock::parseDescriptor($this->descriptor);
    }

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }
}
