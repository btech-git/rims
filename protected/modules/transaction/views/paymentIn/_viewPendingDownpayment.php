<div class="grid-view">
    <?php $this->widget('zii.widgets.grid.CGridView', array(
        'id' => 'downpayment-grid',
        // 'dataProvider'=>$vehicleDataProvider,
        'dataProvider' => $downpaymentDataProvider,
        'filter' => $registrationTransaction,
        'template' => '{items}<div class="clearfix">{summary}{pager}</div>',
        'pager' => array(
            'cssFile' => false,
            'header' => '',
        ),
        'columns' => array(
            array(
                'name' => 'downpayment_transaction_number',
                'header' => 'DP #',
                'value' => '$data->downpayment_transaction_number',
                'type' => 'raw'
            ),
            array(
                'name' => 'downpayment_transaction_date',
                'header' => 'Tanggal',
                'value' => 'Yii::app()->dateFormatter->format("d MMM yyyy", $data->downpayment_transaction_date)',
            ),
            array(
                'header' => 'Umur (hari)', 
                'value' => '$data->downpaymentOutstandingDays',
                'htmlOptions' => array('style' => 'text-align: center'),
            ),
            array(
                'name' => 'customer_id',
                'value' => 'CHtml::encode(CHtml::value($data, "customer.name"))',
            ),
            array(
                'name' => 'vehicle_id',
                'value' => 'CHtml::encode(CHtml::value($data, "vehicle.carMakeModelSubCombination"))',
            ),
            'vehicle.plate_number',
//            array(
//                'name' => 'downpayment_note',
//                'header' => 'Note',
//                'value' => '$data->downpayment_note',
//            ),
            array(
                'name' => 'downpayment_amount', 
                'header' => 'Amount',
                'value' => 'AppHelper::formatMoney($data->downpayment_amount)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
            array(
                'name' => 'downpayment_paid_amount', 
                'header' => 'Paid',
                'value' => 'AppHelper::formatMoney($data->downpayment_paid_amount)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
            array(
                'name' => 'downpayment_remaining_amount', 
                'header' => 'Remaining',
                'value' => 'AppHelper::formatMoney($data->downpayment_remaining_amount)',
                'htmlOptions' => array('style' => 'text-align: right'),
            ),
            array(
                'header' => '',
                'type' => 'raw',
                'value' => 'CHtml::link("Create", array("createDownpayment", "registrationId"=>$data->id))',
                'htmlOptions' => array(
                    'style' => 'text-align: center;'
                ),
            ),
        ),
    )); ?>
</div>