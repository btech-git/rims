<?php Yii::app()->clientScript->registerCss('_report', '
    .width1-1 { width: 3% }
    .width1-2 { width: 10% }
    .width1-3 { width: 10% }
    .width1-4 { width: 7% }
    .width1-5 { width: 20% }
    .width1-6 { width: 10% }
    .width1-7 { width: 10% }
'); ?>

<style> 
 .table_wrapper{
    display: block;
    overflow-x: auto;
    white-space: nowrap;
}
</style>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">
        <?php $branch = Branch::model()->findByPk($branchId); ?>
        Raperind Motor <?php echo CHtml::encode(CHtml::value($branch, 'name')); ?>
    </div>
    <div style="font-size: larger">Outstanding Sub Pekerjaan Luar</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<div style="white-space: nowrap">
    <table class="report">
        <thead style="position: sticky; top: 0">
            <tr id="header1">
                <th class="width1-1">No</th>
                <th class="width1-2">Sub Pekerjaan #</th>
                <th class="width1-3">Tanggal</th>
                <th class="width1-4">Umur (hari)</th>
                <th class="width1-5">Supplier</th>
                <th class="width1-6">WO #</th>
                <th class="width1-7">Invoice #</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($outstandingWorkOrderExpenseSummary->dataProvider->data as $i => $header): ?>
                <tr class="items1">
                    <td><?php echo CHtml::encode($i + 1); ?></td>
                    <td>
                        <?php echo CHtml::link(CHtml::value($header, 'transaction_number'), array("/accounting/workOrderExpense/view", "id"=>$header->id), array("target" => "_blank")); ?>
                    </td>
                    <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->transaction_date))); ?></td>
                    <td><?php echo CHtml::encode($header->outstandingDays); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($header, 'supplier.name')); ?></td>
                    <td>
                        <?php echo CHtml::link(CHtml::value($header, 'registrationTransaction.work_order_number'), array("/frontDesk/registrationTransaction/view", "id"=>$header->registration_transaction_id), array("target" => "_blank")); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>