<?php
Yii::app()->clientScript->registerCss('_report', '
    .width1-1 { width: 10% }
    .width1-2 { width: 7% }
    .width1-3 { width: 30% }
    .width1-4 { width: 10% }
    .width1-5 { width: 10% }
    .width1-6 { width: 15% }
    .width1-7 { width: 13% }
    .width1-8 { width: 5% }
');
?>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">
        <?php $branch = Branch::model()->findByPk($branchId); ?>
        RAPERIND MOTOR <?php echo CHtml::encode(CHtml::value($branch, 'name')); ?>
    </div>
    <div style="font-size: larger">Sub Pekerjaan Luar</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <tr id="header1">
        <th class="width1-1">Sub Pekerjaan #</th>
        <th class="width1-2">Tanggal</th>
        <th class="width1-3">Supplier</th>
        <th class="width1-4">WO #</th>
        <th class="width1-5">Invoice #</th>
        <th class="width1-6">Payment #</th>
        <th class="width1-7">Tanggal Payment</th>
        <th class="width1-8">Tagih?</th>
    </tr>
    <?php foreach ($workOrderExpenseSummary->dataProvider->data as $header): ?>
        <tr class="items1">
            <td>
                <?php echo CHtml::link(CHtml::value($header, 'transaction_number'), array("/accounting/workOrderExpense/view", "id"=>$header->id), array("target" => "_blank")); ?>
            </td>
            <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->transaction_date))); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'supplier.name')); ?></td>
            <td>
                <?php echo CHtml::link(CHtml::value($header, 'registrationTransaction.work_order_number'), array("/frontDesk/registrationTransaction/view", "id"=>$header->registration_transaction_id), array("target" => "_blank")); ?>
            </td>
            <td>&nbsp;</td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'paymentNumberLists')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'paymentDateLists')); ?></td>
            <td>&nbsp;</td>
        </tr>
    <?php endforeach; ?>
</table>