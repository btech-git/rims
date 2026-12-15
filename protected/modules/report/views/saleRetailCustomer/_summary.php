<?php
Yii::app()->clientScript->registerCss('_report', '
    .width1-1 { width: 10% }
    .width1-2 { width: 25% }
    .width1-3 { width: 15% }
    .width1-4 { width: 15% }
');
?>

<div style="font-weight: bold; text-align: center">
    <?php $branch = Branch::model()->findByPk($branchId); ?>
    <div style="font-size: larger">Raperind Motor <?php echo CHtml::encode(CHtml::value($branch, 'name'));?></div>
    <div style="font-size: larger">Penjualan per Customer Summary</div>
    <div><?php echo CHtml::encode(Yii::app()->dateFormatter->format('d MMM yyyy', strtotime($startDate))) . ' &nbsp;&ndash;&nbsp; ' . CHtml::encode(Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($endDate))); ?></div>
</div>

<br />

<table class="report">
    <thead style="position: sticky; top: 0">
        <tr id="header1">
            <th class="width1-1">ID</th>
            <th class="width1-2">Customer</th>
            <th class="width1-3">Type</th>
            <th class="width1-4">Total Sales</th>
            <th class="width1-4">Total Payment</th>
            <th class="width1-4">Total Outstanding</th>
        </tr>
    </thead>
    
    <tbody>
        <tr>
            <?php $totalInvoiceIndividual = Customer::getTotalReportSaleIndividual($startDate, $endDate, $branchId, $taxValue); ?>
            <?php $totalPaymentIndividual = Customer::getTotalReportPaymentIndividual($startDate, $endDate, $branchId, $taxValue); ?>
            <?php $totalRemainingIndividual = Customer::getTotalReportRemainingIndividual($startDate, $endDate, $branchId, $taxValue); ?>
            <td colspan="3" style="text-align: center">
                <?php echo CHtml::link('Individual', array(
                    'transactionRetailInfo', 
                    'startDate' => $startDate, 
                    'endDate' => $endDate,
                    'branchId' => empty($branchId) ? null : $branch->id,
                ), array('target' => '_blank')); ?>
            </td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalInvoiceIndividual)); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPaymentIndividual)); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalRemainingIndividual)); ?></td>
        </tr>
        <?php $totalSale = '0.00'; ?>
        <?php $totalPayment = '0.00'; ?>
        <?php $totalReceivable = '0.00'; ?>
        
        <?php foreach ($customerSaleReport as $i => $dataItem): ?>
            <?php $grandTotal = CHtml::encode($dataItem['grand_total']); ?>
            <?php $paymentAmount = CHtml::encode($dataItem['payment_amount']); ?>
            <?php $paymentLeft = CHtml::encode($dataItem['payment_left']); ?>
        
            <tr class="items1">
                <td class="width1-1"><?php echo CHtml::encode($dataItem['customer_id']); ?></td>
                <td class="width1-2">
                    <?php echo CHtml::link($dataItem['customer_name'], array(
                        '/report/saleRetailCustomer/transactionInfo', 
                        'customerId' => $dataItem['customer_id'], 
                        'startDate' => $startDate, 
                        'endDate' => $endDate,
                        'branchId' => empty($branchId) ? null : $branch->id,
                    ), array('target' => '_blank')); ?>
                </td>
                <td class="width1-3"><?php echo CHtml::encode($dataItem['customer_type']); ?></td>
                <td class="width1-4" style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $grandTotal)); ?>
                </td>
                <td class="width1-4" style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $paymentAmount)); ?>
                </td>
                <td class="width1-4" style="text-align: right">
                    <?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $paymentLeft)); ?>
                </td>
            </tr>
            
            <?php $totalSale += $grandTotal; ?>
            <?php $totalPayment += $paymentAmount; ?>
            <?php $totalReceivable += $paymentLeft; ?>
        <?php endforeach; ?>
    </tbody>
    
    <tfoot>
        <tr>
            <td style="text-align: right" colspan="3">Total Customer PT</td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalSale)); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment)); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalReceivable)); ?></td>
        </tr>
        <tr>
            <td style="text-align: right" colspan="3">Total Retail + PT</td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalSale + $totalInvoiceIndividual)); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalPayment + $totalPaymentIndividual)); ?></td>
            <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $totalReceivable + $totalRemainingIndividual)); ?></td>
        </tr>
    </tfoot>
</table>