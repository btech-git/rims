<?php

$this->breadcrumbs = array(
    'General Repair' => array('admin'),
    $model->id,
);
?>

<?php echo CHtml::beginForm(); ?>
<div class="small-12 columns">
    <div id="maincontent">
        <div class="clearfix page-action">

            <?php $ccontroller = Yii::app()->controller->id; ?>
            <?php $ccaction = Yii::app()->controller->action->id; ?>
            <?php $invoices = InvoiceHeader::model()->findAllByAttributes(array('registration_transaction_id' => $model->id, 'user_id_cancelled' => null)); ?>
            
            <?php if ($model->user_id_cancelled == null): ?>
                <div class="row">
                    <div class="large-12 columns">
                        <?php echo CHtml::link('<span class="fa fa-list"></span> Manage', array("admin"), array(
                            'class' => 'button cbutton left', 
                            'style' => 'margin-right:10px', 
//                            'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit") || Yii::app()->user->checkAccess("generalRepairView")
                        )); ?>

                        <?php if (!empty($model->work_order_number) && $model->total_service > 0 && $model->status !== 'Finished'): ?>
                            <?php echo CHtml::link('<span class="fa fa-print"></span> WO', array("pdfWorkOrder", "id" => $model->id), array(
                                'class'=>'button info right', 
                                'style' => 'margin-right:10px', 
                                'target' =>'_blank',
//                                'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                            )); ?>
                        <?php endif; ?>

                        <?php if (!empty($model->sales_order_number) && $model->status !== 'Finished'): ?>
                            <?php echo CHtml::link('<span class="fa fa-print"></span> SO', array("pdfSaleOrder", "id" => $model->id), array(
                                'class'=>'button info right', 
                                'style' => 'margin-right:10px', 
                                'target' =>'_blank',
//                                'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                            )); ?>
                        <?php endif; ?>

                        <?php if ($model->status !== 'Finished'): ?>
                            <?php if (count($invoices) == 0): ?>
                                <?php echo CHtml::link('<span class="fa fa-edit"></span> Edit', array("update", "id" => $model->id), array(
                                    'class' => 'button warning left',
                                    'style' => 'margin-right:10px', 
//                                    'visible' => Yii::app()->user->checkAccess("generalRepairEdit")
                                )); ?>
                            <?php endif; ?>

                            <?php if (empty($model->sales_order_number) && !empty($model->registrationProducts)): ?>
                                <?php echo CHtml::button('Generate SO', array(
                                    'id' => 'detail-button',
                                    'name' => 'Detail',
                                    'class' => 'button cbutton left',
                                    'style' => 'margin-right:10px',
//                                    'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit"),
                                    'onclick' => '$.ajax({
                                        type: "POST",
                                        //dataType: "JSON",
                                        url: "' . CController::createUrl('generateSalesOrder', array('id' => $model->id)) . '",
                                        data: $("form").serialize(),
                                        success: function(html) {
                                            alert("Sales Order Succesfully Generated");
                                            location.reload();
                                        },
                                    })'
                                )); ?>
                            <?php endif; ?>

                            <?php $servicesReg = RegistrationService::model()->findAllByAttributes(array('registration_transaction_id' => $model->id)); ?>

                            <?php if (count($model->registrationServices) > 0 && empty($model->work_order_number)): ?>
                                <?php echo CHtml::link('<span class="fa fa-check"></span> Generate WO', array("generateWorkOrder", "id" => $model->id), array(
                                    'class' => 'button success left', 
                                    'style' => 'margin-right:10px',
//                                    'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                                )); ?>
                            <?php endif; ?>

                            <?php /*if (empty($invoices) && !($model->status == 'Approved' || $model->status == 'Finished')): ?>
                                <?php if (!empty($model->registrationServices) && (!empty($model->registrationProducts) && $model->getTotalQuantityMovementLeft() == 0)): ?>
                                    <?php echo CHtml::link('<span class="fa fa-plus"></span> Generate Invoice', array("/transaction/invoiceHeader/create", "registrationId" => $model->id), array(
                                        'class' => 'button success left', 
                                        'style' => 'margin-right:10px',
//                                        'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                                    )); ?>
                                <?php elseif (!empty($model->registrationServices) && empty($model->registrationProducts)): ?>
                                    <?php echo CHtml::link('<span class="fa fa-plus"></span> Generate Invoice', array("/transaction/invoiceHeader/create", "registrationId" => $model->id), array(
                                        'class' => 'button success left', 
                                        'style' => 'margin-right:10px',
//                                        'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                                    )); ?>
                                <?php elseif (empty($model->registrationServices) && !empty($model->registrationProducts) && $model->getTotalQuantityMovementLeft() == 0): ?>
                                    <?php echo CHtml::link('<span class="fa fa-plus"></span> Generate Invoice', array("/transaction/invoiceHeader/create", "registrationId" => $model->id), array(
                                        'class' => 'button success left', 
                                        'style' => 'margin-right:10px',
//                                        'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                                    )); ?>
                                <?php endif; ?>
                            <?php endif;*/ ?>

                            <?php if (empty($invoices) && !empty($model->insurance_company_id)): ?>
                                <?php echo CHtml::link('<span class="fa fa-plus"></span> Generate Invoice OR', array("/accounting/saleInvoiceInsuranceOwnRisk/create", "registrationId" => $model->id), array(
                                    'class' => 'button success left', 
                                    'style' => 'margin-right:10px',
//                                    'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                                )); ?>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (Yii::app()->user->checkAccess("generalRepairApproval")): ?>
                            <?php echo CHtml::link('<span class="fa fa-minus"></span>Cancel Transaction', array("cancel", "id" => $model->id), array(
                                'class' => 'button alert right', 
                                'style' => 'margin-right:10px',
//                                'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit"),
                            )); ?> 
                        <?php endif; ?>

                        <?php if (empty($invoices) && $model->is_downpayment_paid == 0): ?>
                            <?php $downpaymentText = $model->downpayment_amount == 0 ? '<span class="fa fa-plus"></span> Downpayment' : 'Edit DP'; ?>
                            <?php echo CHtml::link($downpaymentText, array("addDownpayment", "id" => $model->id), array(
                                'class' => 'button success left', 
                                'style' => 'margin-left:10px', 
//                                'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                            )); ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <h1>View Registration Transaction #<?php echo $model->transaction_number; ?></h1>

            <fieldset>
                <legend>Information</legend>
                <?php if ($model->user_id_cancelled == null): ?>
                    <div class="row">
                        <?php if (empty($invoices)): ?>
                            <?php echo CHtml::link('<span class="fa fa-plus"></span> KM Kendaraan', array("updateMileage", "id" => $model->id), array(
                                'class' => 'button success left', 
                                'style' => 'margin-right:10px',
//                                'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                            )); ?>

                            <?php echo CHtml::link('<span class="fa fa-plus"></span> Problem', array("updateProblem", "id" => $model->id), array(
                                'class' => 'button success left', 
                                'style' => 'margin-right:10px',
//                                'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                            )); ?>
                        
                            <?php echo CHtml::link('<span class="fa fa-plus"></span> SPK Customer', array("updateCustomerWorkOrder", "id" => $model->id), array(
                                'class' => 'button success left', 
                                'style' => 'margin-right:10px',
//                                'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                            )); ?>
                        <?php else: ?>
                            <?php echo CHtml::link('WO Rework', array("reworkTransaction", "id" => $model->id), array(
                                'class' => 'button warning right', 
                                'style' => 'margin-right:10px',
//                                'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                            )); ?>
                        <?php endif; ?>

                        <?php echo CHtml::link('<span class="fa fa-plus"></span> Claim Warranty', array("updateWarrantyClaim", "id" => $model->id), array(
                            'class' => 'button success left', 
                            'style' => 'margin-right:10px',
//                            'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                        )); ?>
                        
                        <?php echo CHtml::link('<span class="fa fa-plus"></span> V-TAG', array("updateTechnicalNumber", "id" => $model->id), array(
                            'class' => 'button success left', 
                            'style' => 'margin-right:10px',
//                            'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                        )); ?>
                        
                        <?php $registrationWarrantyChecklist = RegistrationWarrantyChecklist::model()->findByAttributes(array(
                            'registration_transaction_id' => $model->id, 
                        )); ?>
                        <?php if (empty($registrationWarrantyChecklist)): ?>
                            <?php echo CHtml::link('<span class="fa fa-plus"></span> Checklist Kendaraan', array("addVehicleChecklist", "id" => $model->id), array(
                                'class' => 'button success left', 
                                'style' => 'margin-right:10px',
    //                            'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                            )); ?>
                        <?php endif; ?>
                        
                        <?php echo CHtml::link('<span class="fa fa-edit"></span> Posisi Mobil + Service', array("updateVehicleServicePosition", "id" => $model->id), array(
                            'class' => 'button warning left', 
                            'style' => 'margin-right:10px',
//                            'visible' => Yii::app()->user->checkAccess("bodyRepairCreate") || Yii::app()->user->checkAccess("bodyRepairEdit")
                        )); ?>
                    </div>
                <?php endif; ?>

                <br />
                
                <div class="row" style="height: 1100px">
                    <?php $this->widget('zii.widgets.jui.CJuiTabs', array(
                        'tabs' => array(
                            'Registration' => array(
                                'id' => 'info1',
                                'content' => $this->renderPartial('_viewRegistration', array(
                                    'model' => $model,
                                ), true)
                            ),
                            'Billing Estimation' => array(
                                'id' => 'info2',
                                'content' => $this->renderPartial('_viewBilling', array(
                                    'model' => $model,
                                ), true)
                            ),
                            'Vehicle Info' => array(
                                'id' => 'info4',
                                'content' => $this->renderPartial('_viewVehicle', array(
                                    'model' => $model,
                                ), true)
                            ),
                            'Downpayment Info' => array(
                                'id' => 'info3',
                                'content' => $this->renderPartial('_viewDownpayment', array(
                                    'model' => $model,
                                ), true)
                            ),
                            'Checklist Data' => array(
                                'id' => 'info5',
                                'content' => $this->renderPartial('_viewChecklist', array(
                                    'model' => $model,
                                ), true)
                            ),
                        ),
                        // additional javascript options for the tabs plugin
                        'options' => array(
                            'collapsible' => true,
                        ),
                        // set id for this widgets
                        'id' => 'view_tab',
                    )); ?>  
                </div>
            </fieldset>
        </div>
    </div>
    
    <hr /><br />
    
    <div class="detail">
        <fieldset>
            <legend>Details</legend>
            <?php if (count($invoices) == 0 && $model->user_id_cancelled == null): ?>
                <div class="row">
                    <?php echo CHtml::link('<span class="fa fa-plus"></span> Parts & Service', array('updateProductService', 'registrationId' => $model->id), array(
                        'class' => 'button success left', 
                        'style' => 'margin-right:10px', 
//                        'visible' => Yii::app()->user->checkAccess("generalRepairCreate") || Yii::app()->user->checkAccess("generalRepairEdit")
                    )); ?>
                </div>
            <?php endif; ?>
            <?php
            $tabsArray = array();
            $tabsArray['Service'] = array(
                'id' => 'service',
                'content' => $this->renderPartial('_viewServices', array(
                    'services' => $services
                ), TRUE)
            );
            $tabsArray['Parts'] = array(
                'id' => 'product',
                'content' => $this->renderPartial('_viewProducts', array(
                    'products' => $products,
                    'model' => $model
                ), TRUE)
            );
            $tabsArray['Paket'] = array(
                'id' => 'package',
                'content' => $this->renderPartial('_viewPackage', array(
                    'packages' => $packages,
                    'ccontroller' => $ccontroller,
                    'model' => $model
                ), TRUE)
            );
            $tabsArray['Movement'] = array(
                'id' => 'movement',
                'content' => $this->renderPartial('_viewMovement', array(
                    'model' => $model
                ), TRUE)
            );
            $tabsArray['History'] = array(
                'id' => 'history',
                'content' => $this->renderPartial('_viewHistory', array(
                    'model' => $model
                ), TRUE)
            );
            
            ?>
            <?php $this->widget('zii.widgets.jui.CJuiTabs', array(
                'tabs' => $tabsArray,
                // additional javascript options for the tabs plugin
                'options' => array('collapsible' => true),
            )); ?>
        </fieldset>
    </div>
</div>

<?php echo CHtml::endForm(); ?>

<?php $this->beginWidget('zii.widgets.jui.CJuiDialog', array(
    'id' => 'cancel-message-dialog',
    // additional javascript options for the dialog plugin
    'options' => array(
        'title' => 'Cancel Message',
        'autoOpen' => false,
        'width' => 'auto',
        'modal' => false,
    ),
));?>
<div>
    <?php $hasFlash = Yii::app()->user->hasFlash('message'); ?>
    <?php if ($hasFlash): ?>
        <div class="flash-error">
            <?php echo Yii::app()->user->getFlash('message'); ?>
        </div>
    <?php endif; ?>
</div>
<?php $this->endWidget('zii.widgets.jui.CJuiDialog'); ?>

<script>
    $(document).ready(function() {
        var hasFlash = <?php echo $hasFlash ? 'true' : 'false' ?>;
        if (hasFlash) {
            $("#cancel-message-dialog").dialog({modal: 'false'});
        }
    });
</script>