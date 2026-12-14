<?php
Yii::app()->clientScript->registerCss('_report', '

    .width2-1 { width: 2% }
    .width2-2 { width: 10% }
    .width2-3 { width: 8% }
    .width2-4 { width: 10% }
    .width2-5 { width: 7% }
    .width2-6 { width: 10% }
    .width2-7 { width: 15% }
    .width2-8 { width: 15% }
    .width2-9 { width: 10% }
    .width2-10 { width: 10% }
');
?>

<?php echo CHtml::beginForm(array(''), 'get'); ?>

<?php $coa = Coa::model()->findByPk($coaId); ?>
<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Transaction Detail</div>
    <div><?php echo CHtml::encode(CHtml::value($coa, 'code')); ?> - <?php echo CHtml::encode(CHtml::value($coa, 'name')); ?></div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))); ?> - <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<div class="clear"></div>

<div class="row buttons">
    <?php echo CHtml::hiddenField('CoaId', $coaId); ?>
    <?php echo CHtml::hiddenField('StartDate', $startDate); ?>
    <?php echo CHtml::hiddenField('EndDate', $endDate); ?>
    <?php echo CHtml::hiddenField('BranchId', $branchId); ?>
    <?php echo CHtml::hiddenField('Remark', $remark); ?>
    <?php echo CHtml::hiddenField('TransactionType', $transactionType); ?>
    <?php echo CHtml::submitButton('Simpan ke Excel', array('name' => 'SaveToExcel')); ?>
</div>

<?php echo CHtml::endForm(); ?>
<br />

<table class="report">
    <tr id="coa2">
        <th class="width2-1">No.</th>
        <th class="width2-2">Transaksi</th>
        <th class="width2-3">Tanggal</th>
        <th class="width2-4">WO #</th>
        <th class="width2-5">Nopol</th>
        <th class="width2-6">Invoice #</th>
        <th class="width2-7">Description</th>
        <th class="width2-8">Memo</th>
        <th class="width2-9">Debet</th>
        <th class="width2-10">Kredit</th>
    </tr>
    <?php $totalDebit = '0.00'; ?>
    <?php $totalCredit = '0.00'; ?>
    <?php foreach ($transactionJournalSummary->dataProvider->data as $i => $header): ?>
        <?php $debitAmount = $header->debet_kredit == 'D' ? $header->total : 0 ?>
        <?php $creditAmount = $header->debet_kredit == 'K' ? $header->total : 0 ?>
        <?php $workOrderExpenseHeader = WorkOrderExpenseHeader::model()->findByAttributes(array('transaction_number' => $header->kode_transaksi)); ?>
        <?php $registrationTransaction = RegistrationTransaction::model()->findByPk(array('id' => $workOrderExpenseHeader->registration_transaction_id)); ?>
        <?php $invoiceHeader = InvoiceHeader::model()->findByAttributes(array(
            'registration_transaction_id' => $registrationTransaction->id, 
            'user_id_cancelled' => null,
        )); ?>
        <tr class="items2">
            <td style="text-align: center">
                <?php echo $i+1; ?>
            </td>
            <td>
                <?php echo CHtml::link($header->kode_transaksi, Yii::app()->createUrl("report/generalLedger/redirectTransaction", array("codeNumber" => $header->kode_transaksi)), array('target' => '_blank')); ?>
            </td>
            <td>
                <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->tanggal_transaksi))); ?>
            </td>
            <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'work_order_number')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($registrationTransaction, 'vehicle.plate_number')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($invoiceHeader, 'invoice_number')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'transaction_subject')); ?></td>
            <td><?php echo CHtml::encode(CHtml::value($header, 'remark')); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $debitAmount)); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $creditAmount)); ?></td>
        </tr>
        <?php $totalDebit += $debitAmount; ?>
        <?php $totalCredit += $creditAmount; ?>
    <?php endforeach; ?>
    <tr>
        <td style="font-weight: bold" colspan="8">Total</td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalDebit)); ?>
        </td>
        <td style="text-align: right; font-weight: bold">
            <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalCredit)); ?>
        </td>
    </tr>
</table>
