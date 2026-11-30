<?php

/**
 * This is the model class for table "{{registration_warranty_checklist}}".
 *
 * The followings are the available columns in table '{{registration_warranty_checklist}}':
 * @property integer $id
 * @property integer $warranty_checklist_item_id
 * @property integer $is_checked
 * @property integer $registration_transaction_id
 *
 * The followings are the available model relations:
 * @property WarrantyChecklistItem $warrantyChecklistItem
 * @property RegistrationTransaction $registrationTransaction
 */
class RegistrationWarrantyChecklist extends CActiveRecord {

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return '{{registration_warranty_checklist}}';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('warranty_checklist_item_id, is_checked, registration_transaction_id', 'required'),
            array('warranty_checklist_item_id, is_checked, registration_transaction_id', 'numerical', 'integerOnly' => true),
            // The following rule is used by search().
            // @todo Please remove those attributes that should not be searched.
            array('id, warranty_checklist_item_id, is_checked, registration_transaction_id', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'warrantyChecklistItem' => array(self::BELONGS_TO, 'WarrantyChecklistItem', 'warranty_checklist_item_id'),
            'registrationTransaction' => array(self::BELONGS_TO, 'RegistrationTransaction', 'registration_transaction_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'warranty_checklist_item_id' => 'Warranty Checklist Item',
            'is_checked' => 'Is Checked',
            'registration_transaction_id' => 'Registration Transaction',
        );
    }

    /**
     * Retrieves a list of models based on the current search/filter conditions.
     *
     * Typical usecase:
     * - Initialize the model fields with values from filter form.
     * - Execute this method to get CActiveDataProvider instance which will filter
     * models according to data in model fields.
     * - Pass data provider to CGridView, CListView or any similar widget.
     *
     * @return CActiveDataProvider the data provider that can return the models
     * based on the search/filter conditions.
     */
    public function search() {
        // @todo Please modify the following code to remove attributes that should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('warranty_checklist_item_id', $this->warranty_checklist_item_id);
        $criteria->compare('is_checked', $this->is_checked);
        $criteria->compare('registration_transaction_id', $this->registration_transaction_id);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }

    /**
     * Returns the static model of the specified AR class.
     * Please note that you should have this exact method in all your CActiveRecord descendants!
     * @param string $className active record class name.
     * @return RegistrationWarrantyChecklist the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

}
