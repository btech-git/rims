<style> 
 .table_wrapper{
    display: block;
    overflow-x: auto;
    white-space: nowrap;
}
</style>

<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger"><?php echo Yii::app()->name; ?></div>
    <div style="font-size: larger">Faktur Belum Lunas Supplier</div>
    <div><?php echo 'Per tanggal: ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime(date('Y-m-d')))); ?></div>
</div>

<br />

<div class="table_wrapper">
    <table class="responsive">
        <thead style="position: sticky; top: 0">
            <tr id="header1">
                <th>Code</th>
                <th>Company</th>
                <th>Akun</th>
            </tr>
            <tr id="header2">
                <td colspan="3">
                    <table>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jatuh Tempo</th>
                            <th>Umur (hari)</th>
                            <th>Invoice #</th>
                            <th>PO #</th>
                            <th>Penerimaan #</th>
                            <th>DPP</th>
                            <th>Ppn</th>
                            <th>Grand Total</th>
                            <th>Payment</th>
                            <th>Remaining</th>
                        </tr>
                    </table>
                </td>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payableSummary->dataProvider->data as $header): ?>
                <tr class="items1">
                    <td><?php echo CHtml::encode($header->code); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($header, 'company')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($header, 'coa.name')); ?></td>
                </tr>
                <tr class="items2">
                    <td colspan="3">
                        <table>
                            <?php $payableData = $header->getPayableReport($endDate, $branchId); ?>
                            <?php $payableWorkOrderExpenseData = $header->getPayableWorkOrderExpenseReport($endDate, $branchId); ?>
                            <?php $totalPurchase = '0.00'; ?>
                            <?php $totalPayment = '0.00'; ?>
                            <?php $totalPayable = '0.00'; ?>

                            <?php foreach ($payableData as $payableRow): ?>
                                <?php $purchase = $payableRow['total_price']; ?>
                                <?php $paymentAmount = $payableRow['amount']; ?>
                                <?php $paymentLeft = $payableRow['remaining']; ?>
                                <tr>
                                    <td>
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($payableRow['invoice_date']))); ?>
                                    </td>
                                    <td>
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($payableRow['invoice_due_date']))); ?>
                                    </td>
                                    <td>
                                        <?php $agingDays = date_diff(date_create($payableRow['invoice_due_date']), date_create(date('Y-m-d'))); ?>
                                        <?php echo CHtml::encode($agingDays->format("%a days")); ?>
                                    </td>
                                    <td><?php echo CHtml::encode($payableRow['invoice_number']); ?></td>
                                    <td>
                                        <?php echo CHtml::link($payableRow['purchase_order_no'], Yii::app()->createUrl("report/payable/redirectTransaction", array(
                                            "codeNumber" => $payableRow['purchase_order_no']
                                        )), array('target' => '_blank'));?>
                                    </td>
                                    <td>
                                        <?php echo CHtml::link($payableRow['receive_item_no'], Yii::app()->createUrl("report/payable/redirectTransaction", array(
                                            "codeNumber" => $payableRow['receive_item_no']
                                        )), array('target' => '_blank'));?>
                                    </td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $payableRow['invoice_sub_total'])); ?>
                                    </td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $payableRow['invoice_tax_nominal'])); ?>
                                    </td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchase)); ?>
                                    </td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $paymentAmount)); ?>
                                    </td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $paymentLeft)); ?>
                                    </td>
                                </tr>
                                <?php $totalPurchase += $purchase; ?>
                                <?php $totalPayment += $paymentAmount; ?>
                                <?php $totalPayable += $paymentLeft; ?>
                            <?php endforeach; ?>

                            <?php foreach ($payableWorkOrderExpenseData as $payableRow): ?>
                                <?php $purchase = $payableRow['total_price']; ?>
                                <?php $paymentAmount = $payableRow['amount']; ?>
                                <?php $paymentLeft = $payableRow['remaining']; ?>
                                <tr>
                                    <td>
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($payableRow['transaction_date']))); ?>
                                    </td>
                                    <td>
                                        <?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($payableRow['transaction_date']))); ?>
                                    </td>
                                    <td>
                                        <?php $agingDays = date_diff(date_create($payableRow['transaction_date']), date_create(date('Y-m-d'))); ?>
                                        <?php echo CHtml::encode($agingDays->format("%a days")); ?>
                                    </td>
                                    <td>
                                        <?php echo CHtml::link($payableRow['transaction_number'], Yii::app()->createUrl("report/payable/redirectTransaction", array(
                                            "codeNumber" => $payableRow['transaction_number']
                                        )), array('target' => '_blank')); ?>
                                    </td>
                                    <td>
                                        <?php echo CHtml::link($payableRow['registration_number'], Yii::app()->createUrl("report/payable/redirectTransaction", array(
                                            "codeNumber" => $payableRow['registration_number']
                                        )), array('target' => '_blank')); ?>
                                    </td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td>&nbsp;</td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $purchase)); ?>
                                    </td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $paymentAmount)); ?>
                                    </td>
                                    <td style="text-align: right">
                                        <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $paymentLeft)); ?>
                                    </td>
                                </tr>
                                <?php $totalPurchase += $purchase; ?>
                                <?php $totalPayment += $paymentAmount; ?>
                                <?php $totalPayable += $paymentLeft; ?>
                            <?php endforeach; ?>
                            <tr>
                                <td colspan="8" style="text-align: right; font-weight: bold">TOTAL</td>
                                <td style="text-align: right; font-weight: bold"> 
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPurchase)); ?>
                                </td>
                                <td style="text-align: right; font-weight: bold"> 
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment)); ?>
                                </td>
                                <td style="text-align: right; font-weight: bold"> 
                                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayable)); ?>
                                </td>
                            </tr>     
                        </table>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>