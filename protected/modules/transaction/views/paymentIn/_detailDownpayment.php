<table>
    <thead>
        <tr>
            <th style="width: 10%">Invoice DP #</th>
            <th style="width: 7%">Tanggal</th>
            <th style="width: 8%">Plat #</th>
            <th>Note</th>
            <th style="width: 10%">DP Amount</th>
            <th style="width: 10%">Paid</th>
            <th style="width: 10%">Remaining</th>
            <th style="width: 10%">Payment</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($paymentIn->details as $i => $detail): ?>
            <tr>
                <td>
                    <?php echo CHtml::activeHiddenField($detail, "[$i]registration_transaction_id"); ?>
                    <?php echo CHtml::encode(CHtml::value($detail, "registrationTransaction.downpayment_transaction_number")); ?>
                </td>
                <td>
                    <?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy", strtotime(CHtml::value($detail, "registrationTransaction.downpayment_transaction_date")))); ?>
                </td>
                <td><?php echo CHtml::encode(CHtml::value($detail, "registrationTransaction.vehicle.plate_number")); ?></td>
                <td><?php echo CHtml::encode(CHtml::value($detail, "registrationTransaction.downpayment_note")); ?></td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, "registrationTransaction.downpayment_amount"))); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, "registrationTransaction.downpayment_paid_amount"))); ?>
                </td>
                <td style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0.00', CHtml::value($detail, "registrationTransaction.downpayment_remaining_amount"))); ?>
                </td>
                <td style="text-align: right"><?php echo CHtml::activeTextField($detail, "[$i]downpayment_amount"); ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
