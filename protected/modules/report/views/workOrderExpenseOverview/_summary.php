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
        RAPERIND MOTOR <?php echo CHtml::encode(CHtml::value($branch, 'name')); ?>
    </div>
    <div style="font-size: larger">Sub Pekerjaan Luar</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<div class="table_wrapper">
    <table class="responsive">
        <tr id="header1">
            <th class="width1-1">Sub Pekerjaan #</th>
            <th class="width1-2">Tanggal</th>
            <th class="width1-2">Plat #</th>
            <th class="width1-3">Supplier</th>
            <th class="width1-4">WO #</th>
            <th class="width1-2">Tanggal WO</th>
            <th class="width1-5">Invoice #</th>
            <th class="width1-6">Tanggal Invoice </th>
            <th class="width1-7">Payment Out #</th>
            <th class="width1-8">Tanggal Payment</th>
            <th class="width1-9">Tagih?</th>
        </tr>
        <?php foreach ($workOrderExpenseSummary->dataProvider->data as $header): ?>
            <?php $invoiceHeader = InvoiceHeader::model()->findByAttributes(array(
                'registration_transaction_id' => $header->registration_transaction_id,
                'user_id_cancelled' => null,
            )); ?>
            <tr class="items1">
                <td>
                    <?php echo CHtml::link(CHtml::value($header, 'transaction_number'), array(
                        "/accounting/workOrderExpense/view", 
                        "id"=>$header->id,
                    ), array("target" => "_blank")); ?>
                </td>
                <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->transaction_date))); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($header, 'registrationTransaction.vehicle.plate_number')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($header, 'supplier.name')); ?></td>
                <td>
                    <?php echo CHtml::link(CHtml::value($header, 'registrationTransaction.work_order_number'), array(
                        "/frontDesk/registrationTransaction/view", 
                        "id" => $header->registration_transaction_id
                    ), array("target" => "_blank")); ?>
                </td>
                <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->registrationTransaction->work_order_date))); ?></td>
                <td>
                    <?php echo empty($invoiceHeader) ? '' : CHtml::link(CHtml::value($invoiceHeader, 'invoice_number'), array(
                        "/transaction/invoiceHeader/show", 
                        "id" => $invoiceHeader->id
                    ), array("target" => "_blank")); ?>
                </td>
                <td><?php echo empty($invoiceHeader) ? '' : CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime(CHtml::value($invoiceHeader, 'invoice_date')))); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($header, 'paymentNumberLists')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($header, 'paymentDateLists')); ?></td>
                <td><?php echo empty($invoiceHeader) ? '' : $invoiceHeader->is_sent_to_customer == 1 ? 'Sudah' : 'Belum'; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>