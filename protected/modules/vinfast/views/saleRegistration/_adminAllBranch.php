<div class="reportDisplay">
    <?php echo ReportHelper::summaryText($dataProvider); ?>
</div>

<br />

<div class="table_wrapper">
    <table class="responsive">
        <thead>
            <tr>
                <th>No</th>
                <th>RG #</th>
                <th>Tanggal RG</th>
                <th>Plat #</th>
                <th>Kendaraan</th>
                <th>Customer</th>
                <th>Asuransi</th>
                <th>SPK Customer #</th>
                <th>WO #</th>
                <th>Tanggal WO</th>
                <th>Status WO</th>
                <th>Service Status</th>
                <th>Invoice #</th>
                <th>Payment Status</th>
                <th>Vehicle Status</th>
                <th>Problem</th>
                <th>Warranty Report</th>
            </tr>
        </thead>
        
        <tbody>
            <?php $runningNumber = 1; ?>
            <?php foreach ($dataProvider->data as $activeRegistrationItem): ?>
                <?php $invoiceHeader = InvoiceHeader::model()->findByAttributes(array(
                    'registration_transaction_id' => $activeRegistrationItem->id,
                    'user_id_cancelled' => null,
                )); ?>
                <?php $backgroundColor = ''; ?>
                <?php if (!empty($invoiceHeader) && $invoiceHeader->payment_left > 0): ?>
                    <?php $backgroundColor = 'yellow'; ?>
                <?php elseif ($activeRegistrationItem->status == 'Finished'): ?>
                    <?php $backgroundColor = 'greenyellow'; ?>
                <?php elseif (empty($invoiceHeader) && $activeRegistrationItem->user_id_cancelled == null): ?>
                    <?php $backgroundColor = 'salmon'; ?>
                <?php else: ?>
                    <?php $backgroundColor = 'white'; ?>
                <?php endif; ?>
                <tr style="background-color: <?php echo $backgroundColor; ?>">
                    <td><?php echo CHtml::encode($runningNumber); ?></td>
                    <td>
                        <?php echo CHtml::link($activeRegistrationItem->transaction_number, array("view", "id"=>$activeRegistrationItem->id), array(
                            "class" => "page-link", 
                            "data-record-id" => $activeRegistrationItem->id, 
                            'target' => '_blank', 
                            'style' => 'color:blue; text-decoration:underline'
                        )); ?>
                    </td>
                    <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy HH:mm:ss", strtotime(CHtml::value($activeRegistrationItem, 'transaction_date')))); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'vehicle.plate_number')); ?></td>
                    <td>
                        <?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'vehicle.carMake.name')); ?> -
                        <?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'vehicle.carModel.name')); ?> -
                        <?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'vehicle.carSubModel.name')); ?>
                    </td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'customer.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'insuranceCompany.name')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'customer_work_order_number')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'work_order_number')); ?></td>
                    <td><?php echo CHtml::encode(Yii::app()->dateFormatter->format("d MMM yyyy", strtotime(CHtml::value($activeRegistrationItem, 'work_order_date')))); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'status')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'service_status')); ?></td>
                    <td><?php echo CHtml::encode($activeRegistrationItem->getInvoice($activeRegistrationItem)); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'payment_status')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'vehicle.status_location')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'problem')); ?></td>
                    <td><?php echo CHtml::encode(CHtml::value($activeRegistrationItem, 'warranty_report')); ?></td>
                </tr>
                <?php $runningNumber++; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="right">
        <?php $this->widget('system.web.widgets.pagers.CLinkPager', array(
            'pages' => $dataProvider->pagination,
        )); ?>
        <span style="display: none"><?php echo $tabIndex; ?></span>
    </div>
    <br /><br />
</div>