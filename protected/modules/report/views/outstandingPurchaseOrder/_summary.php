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
    <div style="font-size: larger">Outstanding Purchase</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<div class="table_wrapper">
    <table class="responsive">
        <thead style="position: sticky; top: 0">
            <tr id="header1">
                <th>No</th>
                <th>PO #</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Type</th>
                <th>Status</th>
                <th>Receive #</th>
                <th>Invoice #</th>
                <th>Payment #</th>
                <th>Total PO (Rp)</th>
                <th>Total Invoice (Rp)</th>
                <th>Outstanding PO (Rp)</th>
                <th>Total Payment (Rp)</th>
                <th>Outstanding Payment (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php $totalPurchaseAmount = '0.00'; ?>
            <?php $totalInvoiceAmount = '0.00'; ?>
            <?php $totalOutstandingPurchase = '0.00'; ?>
            <?php $totalPaymentAmount = '0.00'; ?>
            <?php $totalRemainingAmount = '0.00'; ?>
            
            <?php foreach ($outstandingPurchaseOrderSummary->dataProvider->data as $i => $header): ?>
                <?php $receiveItems = $header->transactionReceiveItems; ?>
                <?php $receiveItemCodeNumbers = array_map(function($receiveItem) { return $receiveItem->receive_item_no; }, $receiveItems); ?>
                <?php $invoiceCodeNumbers = array_map(function($receiveItem) { return $receiveItem->invoice_number; }, $receiveItems); ?>
                <?php $paymentOuts = $header->paymentOuts; ?>
                <?php $totalPurchase = CHtml::value($header, 'total_price'); ?>
                <?php $totalInvoice = CHtml::value($header, 'totalInvoiceAmount'); ?>
                <?php $outstandingPurchase = $totalPurchase - $totalInvoice; ?>
                <?php $totalPayment = CHtml::value($header, 'totalInvoicePayment'); ?>
                <?php $outstandingPayment = CHtml::value($header, 'totalInvoiceRemaining'); ?>
            
                <tr class="items1">
                    <td><?php echo CHtml::encode($i + 1); ?></td>
                    <td>
                        <?php echo CHtml::link(CHtml::encode($header->purchase_order_no), array(
                            "/transaction/transactionPurchaseOrder/show", 
                            "id"=>$header->id
                        ), array("target" => "_blank")); ?>
                    </td>
                    <td>
                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($header->purchase_order_date))); ?>
                    </td>
                    <td><?php echo CHtml::encode(CHtml::value($header, 'supplier.name')); ?></td>
                    <td><?php echo CHtml::encode($header->getPurchaseStatus($header->purchase_type)); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($header, 'status_document')); ?></td>
                    <td><?php echo CHtml::encode(implode(', ', $receiveItemCodeNumbers)); ?></td>
                    <td><?php echo CHtml::encode(implode(', ', $invoiceCodeNumbers)); ?></td>
                    <td><?php echo CHtml::encode($header->paymentLists); ?></td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPurchase)); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalInvoice)); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $outstandingPurchase)); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPayment)); ?>
                    </td>
                    <td style="text-align: right">
                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $outstandingPayment)); ?>
                    </td>
                </tr>
                <?php $totalPurchaseAmount += $totalPurchase; ?>
                <?php $totalInvoiceAmount += $totalInvoice; ?>
                <?php $totalOutstandingPurchase += $outstandingPurchase; ?>
                <?php $totalPaymentAmount += $totalPayment; ?>
                <?php $totalRemainingAmount += $outstandingPayment; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9">TOTAL</td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPurchaseAmount)); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalInvoiceAmount)); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalOutstandingPurchase)); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalPaymentAmount)); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', $totalRemainingAmount)); ?>
                </td>
            </tr>
        </tfoot>
    </table>
</div>