<?php
/* @var $this RegistrationTransactionController */
/* @var $model RegistrationTransaction */

$this->breadcrumbs=array(
	'General Repair Registration'=>array('admin'),
	'Add Product Service',
);
?>
<div id="maincontent">
    <div class="clearfix page-action">
        <a class="button cbutton right" href="<?php echo Yii::app()->baseUrl.'/vinfast/saleRegistration/admin';?>"><span class="fa fa-th-list"></span>Manage</a>
        <h3>Daftar / List Photo (Video) untuk unit Vinfast Retail / Stock / Taxi GSM  ( Service Berkala / Warranty Claim )</h3>
        <div class="form">
            <?php $form=$this->beginWidget('CActiveForm', array(
                'id'=>'registration-transaction-form',
                'htmlOptions' => array('enctype' => 'multipart/form-data'),
                'enableAjaxValidation'=>false,
            )); ?>

            <p class="note">Fields with <span class="required">*</span> are required.</p>

            <?php Yii::app()->clientScript->registerCoreScript('jquery'); ?>
            <?php Yii::app()->clientScript->registerCoreScript('jquery.ui'); ?>

            <div class="row">
                <div class="medium-12 columns">
                    <div class="row">
                        <table>
                            <thead>
                                <tr>
                                    <td>Plate #</td>
                                    <td>Vehicle</td>
                                    <td>Color</td>
                                    <td>Machine #</td>
                                    <td>Frame #</td>
                                    <td>KM Sebelum</td>
                                    <td>KM Sekarang</td>
                                    <td>KM Selanjutnya</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'plate_number')); ?></td>
                                    <td>
                                        <?php echo CHtml::encode(CHtml::value($vehicle, 'carMake.name')); ?>
                                        <?php echo CHtml::encode(CHtml::value($vehicle, 'carModel.name')); ?>
                                        <?php echo CHtml::encode(CHtml::value($vehicle, 'carSubModel.name')); ?>
                                    </td>
                                    <td>
                                        <?php $color = Colors::model()->findByPk($vehicle->color_id); ?>
                                        <?php echo CHtml::encode(CHtml::value($color, 'name')); ?>
                                    </td>
                                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'machine_number')); ?></td>
                                    <td><?php echo CHtml::encode(CHtml::value($vehicle, 'frame_number')); ?></td>
                                    <td><?php echo number_format(CHtml::value($registrationTransaction->header, 'previous_mileage'), 0); ?></td>
                                    <td><?php echo number_format(CHtml::value($registrationTransaction->header, 'vehicle_mileage'), 0); ?></td>
                                    <td><?php echo number_format(CHtml::value($registrationTransaction->header, 'next_mileage'), 0); ?></td>
                                </tr>
                            </tbody>
                        </table>

                        <hr />

                        <table>
                            <thead>
                                <tr>
                                    <td>Customer</td>
                                    <td>Type</td>
                                    <td>Address</td>
                                    <td>Phone</td>
                                    <td>Email</td>
                                    <td>Birth Date</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo CHtml::encode(CHtml::value($customer, 'name')); ?></td>
                                    <td><?php echo CHtml::encode(CHtml::value($customer, 'customer_type')); ?></td>
                                    <td><?php echo CHtml::encode(CHtml::value($customer, 'address')); ?></td>
                                    <td><?php echo CHtml::encode(CHtml::value($customer, 'mobile_phone')); ?></td>
                                    <td><?php echo CHtml::encode(CHtml::value($customer, 'email')); ?></td>
                                    <td><?php echo CHtml::encode(CHtml::value($customer, 'birthdate')); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- END ROW -->
                    <br />

                    <div class="row">
                        <div class="medium-12 columns">
                            <h3>Transaction</h3>
                            
                            <hr />
                            
                            <table>
                                <thead>
                                    <tr>
                                        <th>Transaction #</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Car Mileage (KM)</th>
                                        <th>User</th>
                                        <th colspan="2">PPn</th>
                                        <th>WO #</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php echo CHtml::encode(CHtml::value($registrationTransaction->header, 'transaction_number')); ?></td>
                                        <td><?php echo CHtml::encode(CHtml::value($registrationTransaction->header, 'transaction_date')); ?></td>
                                        <td><?php echo CHtml::encode(CHtml::value($registrationTransaction->header, 'repair_type')); ?></td>
                                        <td><?php echo CHtml::encode(CHtml::value($registrationTransaction->header, 'vehicle_mileage')); ?></td>
                                        <td><?php echo CHtml::encode(CHtml::value($registrationTransaction->header, 'user.username')); ?></td>
                                        <td><?php echo CHtml::encode(CHtml::value($registrationTransaction->header, 'work_order_number')); ?></td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="medium-12 columns">
                                <div class="detail">                                    
                                    <div class="field">
                                        <div class="row collapse">
                                            <div class="small-2 columns">
                                                <label class="prefix"><?php echo $form->labelEx($registrationTransaction->header,'problem'); ?></label>
                                            </div>
                                            <div class="small-10 columns">
                                                <?php echo CHtml::encode(CHtml::value($registrationTransaction->header, 'problem')); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br />
                            </div>
                            
                            <hr />

                            <div class="row">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Area</th>
                                            <th>List Photo</th>
                                            <th>Checklist</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($registrationTransaction->checklistDetails as $i => $checklistDetail): ?>
                                            <tr>
                                                <td><?php echo $i + 1; ?></td>
                                                <td>
                                                    <?php echo CHtml::activeHiddenField($checklistDetail, "[$i]warranty_checklist_item_id"); ?>
                                                    <?php echo CHtml::encode(CHtml::value($checklistDetail, 'warrantyChecklistItem.category')); ?>
                                                </td>
                                                <td><?php echo CHtml::encode(CHtml::value($checklistDetail, 'warrantyChecklistItem.name')); ?></td>
                                                <td style="text-align: center; width: 5%">
                                                    <?php echo CHtml::activeCheckBox($checklistDetail, "[$i]is_checked"); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div><!-- end row -->
                            
                            <hr />
                            
                            <div class="row">
                                <div class="medium-12 columns">
                                    <div class="field buttons text-center">
                                        <?php //echo CHtml::hiddenField('_FormSubmit_', ''); ?>
                                        <?php echo CHtml::submitButton('Cancel', array('name' => 'Cancel', 'confirm' => 'Are you sure you want to cancel?')); ?>
                                        <?php echo CHtml::submitButton('Submit', array('name' => 'Submit', 'confirm' => 'Are you sure you want to save?', 'class'=>'button success')); ?>
                                    </div>
                                </div>
                            </div>
                            <?php echo IdempotentManager::generate(); ?>
                        </div>
                    </div>
                    
                </div>
            </div>
            <?php $this->endWidget(); ?>
        </div><!-- form -->
    </div>
</div>
