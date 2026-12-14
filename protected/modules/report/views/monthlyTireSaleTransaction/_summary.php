<div style="font-weight: bold; text-align: center">
    <div style="font-size: larger">Raperind Motor</div>
    <div style="font-size: larger">Penjualan Ban Bulanan</div>
    <div><?php echo 'Periode: ' . CHtml::encode($monthList[$month]) . ' ' . CHtml::encode($year); ?></div>
</div>

<br />

<?php $numberOfDays = cal_days_in_month(CAL_GREGORIAN, $month, $year); ?>

<div class="table_wrapper">
    <table class="responsive">
        <thead>
            <tr>
                <th colspan="8"></th>
                <?php foreach ($branches as $branch): ?>
                    <th style="text-align: center" colspan="5"><?php echo CHtml::encode(CHtml::value($branch, 'code')); ?></th>
                <?php endforeach; ?>
                <th style="text-align: center" colspan="5">All Branch</th>
            </tr>
            <tr>
                <th style="width: 10px">No.</th>
                <th style="text-align: center">ID</th>
                <th style="text-align: center">Code</th>
                <th style="text-align: center">Name</th>
                <th style="text-align: center">Size</th>
                <th style="text-align: center">Brand</th>
                <th style="text-align: center">Category</th>
                <th style="text-align: center">Unit</th>
                <?php foreach ($branches as $branch): ?>
                    <th style="text-align: center">Total Jual</th>
                    <th style="text-align: center">Average Jual</th>
                    <th style="text-align: center">Klasifikasi</th>
                    <th style="text-align: center">Min Stok</th>
                    <th style="text-align: center">Posisi Stok</th>
                <?php endforeach; ?>
                <th style="text-align: center">Total Jual</th>
                <th style="text-align: center">Average Jual</th>
                <th style="text-align: center">Klasifikasi</th>
                <th style="text-align: center">Min Stok</th>
                <th style="text-align: center">Posisi Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php $ordinal = 0; ?>
            <?php foreach ($monthlyTireSaleTransactionReportData as $productId => $monthlyTireSaleTransactionReportDataItem): ?>
                <?php $product = Product::model()->findByPk($productId); ?>
                <tr>
                    <td style="text-align: center"><?php echo ++$ordinal; ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($product, 'id')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($product, 'manufacturer_code')); ?></td>
                    <td><?php echo $monthlyTireSaleTransactionReportDataItem['product_name']; ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($product, 'tireSize.tireName')); ?></td>
                    <td>
                        <?php echo CHtml::encode(CHtml::value($product, 'brand.name')); ?> - 
                        <?php echo CHtml::encode(CHtml::value($product, 'subBrand.name')); ?> - 
                        <?php echo CHtml::encode(CHtml::value($product, 'subBrandSeries.name')); ?>
                    </td>
                    <td>
                        <?php echo CHtml::encode(CHtml::value($product, 'productMasterCategory.name')); ?> -
                        <?php echo CHtml::encode(CHtml::value($product, 'productSubMasterCategory.name')); ?> -
                        <?php echo CHtml::encode(CHtml::value($product, 'productSubCategory.name')); ?>
                    </td>
                    <td><?php echo CHtml::encode(CHtml::value($product, 'unit.name')); ?></td>

                    <?php $invoiceTotals = array(); ?>
                    <?php $quantityStocks = array(); ?>
                    <?php foreach ($branches as $branch): ?>
                        <?php $minimumStock = $product->minimum_stock; ?>
                        <?php $invoiceTotal = isset($monthlyTireSaleTransactionReportDataItem['totals'][$branch->id]) ? $monthlyTireSaleTransactionReportDataItem['totals'][$branch->id] : '0.00'; ?>
                        <?php $quantityStock = isset($inventoryAllBranchCurrentStockData[$productId][$branch->id]) ? $inventoryAllBranchCurrentStockData[$productId][$branch->id] : '0.00'; ?>
                        <td style="text-align: right">
                            <?php echo CHtml::link(Yii::app()->numberFormatter->format('#,##0', $invoiceTotal), array(
                                'transactionInfo', 
                                'productId' => $productId, 
                                'branchId' => $branch->id, 
                                'year' => $year, 
                                'month' => $month
                            ), array('target' => '_blank')); ?>
                        </td>
                        <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $invoiceTotal / $numberOfDays)); ?></td>
                        <td style="text-align: right"></td>
                        <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $minimumStock)); ?></td>
                        <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantityStock)); ?></td>
                        <?php $invoiceTotals[] = $invoiceTotal; ?>
                        <?php $quantityStocks[] = $quantityStock; ?>
                    <?php endforeach; ?>
                    <?php $invoiceTotalSum = array_sum($invoiceTotals); ?>
                    <?php $quantityStockSum = array_sum($quantityStocks); ?>
                    <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $invoiceTotalSum)); ?></td>
                    <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $invoiceTotalSum / $numberOfDays)); ?></td>
                    <td style="text-align: right"></td>
                    <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $minimumStock)); ?></td>
                    <td style="text-align: right"><?php echo CHtml::encode(Yii::app()->numberFormatter->format('#,##0', $quantityStockSum)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>