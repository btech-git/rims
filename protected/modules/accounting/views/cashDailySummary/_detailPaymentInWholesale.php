<table>
    <thead>
        <tr>
            <th style="text-align: center">No</th>
            <th style="text-align: center">Branch</th>
            <th style="text-align: center">Customer</th>
            <th style="text-align: center">Payment #</th>
            <th style="text-align: center">Notes</th>
            <th style="text-align: center">Payment Type</th>
            <th style="text-align: center">Status</th>
            <th style="text-align: center">Amount</th>
        </tr>
    </thead>
    
    <tbody>
        <?php $grandTotal = '0.00'; ?>
        <?php foreach ($paymentInWholesaleDataProvider->data as $i => $paymentIn): ?>
            <?php $totalAmount = $paymentIn->totalAmountPaid; ?>
            <tr>
                <td><?php echo CHtml::encode($i + 1); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($paymentIn, 'branch.name')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($paymentIn, 'customer.name')); ?></td>
                <td>
                    <?php echo CHtml::link($paymentIn->payment_number, array('javascript:;'), array(
                        'onclick' => 'window.open("' . CController::createUrl('/accounting/cashDailySummary/redirectTransaction', array(
                            "codeNumber" => $paymentIn->payment_number
                        )) . '", "_blank", "top=100, left=225, width=900, height=650"); return false;'
                    )); ?>
                </td>
                <td><?php echo CHtml::encode(CHtml::value($paymentIn, 'notes')); ?></td>
                <td style="text-align: center"><?php echo CHtml::encode(CHtml::value($paymentIn, 'paymentType.name')); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($paymentIn, 'status')); ?></td>
                <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalAmount)); ?></td>
            </tr>
            <?php $grandTotal += $totalAmount; ?>
        <?php endforeach; ?>
    </tbody>
    
    <tfoot>
        <tr>
            <td colspan="7" style="text-align: right; border-top: 1px solid">Total</td>
            <td style="text-align: right; border-top: 1px solid"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?></td>
        </tr>
    </tfoot>
</table>