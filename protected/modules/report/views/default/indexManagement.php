<div id="content">
    <div class="row">
        <div class="small-12 columns">
            <div class="breadcrumbs">
                <a href="#">Home</a>
                <span>Report</span>
            </div>
        </div>
    </div>
    <style type="text/css">
        /*.small-1a { width: 12%; border:0px solid #ccc; border-radius: 5px; margin-right:20px; float: left !important; }*/
        #noliststyle ul {
            list-style: none;
            margin: 0;
            padding: 0px;
            height: auto;
        }
        #noliststyle ul li a:hover { text-decoration: underline;}
    </style>

    <hr />

    <div class="row">
        <div class="small-12 columns" >
            <div id="maincontent">
                <div class="row" style="margin-top:20px" id="noliststyle">
                    
                    <div class="small-4 columns">
                        <?php if (Yii::app()->user->checkAccess('director')): ?>
                            <h2>Financial</h2>
                            <?php $this->widget('zii.widgets.CMenu', array(
                                'items' => array(
                                    array(
                                        'label' => 'Laba Rugi (Induk)', 
                                        'url' => array('/report/profitLoss/summary'), 
                                        'visible' => (Yii::app()->user->checkAccess('director')),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Laba Rugi (Standar)', 
                                        'url' => array('/report/profitLossDetail/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Laba Rugi (Multi Periode)', 
                                        'url' => array('/report/profitLossMonthly/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Neraca (Induk)', 
                                        'url' => array('/report/balanceSheet/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Neraca (Standar)', 
                                        'url' => array('/report/balanceSheetDetail/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Neraca (Multi Periode)', 
                                        'url' => array('/report/balanceSheetMonthly/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Kertas Kerja', 
                                        'url' => array('/report/workingSheet/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Cash Flow', 
                                        'url' => array('/report/cashFlow/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Bank Multi Bulan', 
                                        'url' => array('/report/paymentByBankMonthToMonth/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Rincian Transaksi Bulanan Multi Bank', 
                                        'url' => array('/report/bankingLedgerMonthly/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Rincian Transaksi Bank Multi Bulan', 
                                        'url' => array('/report/bankingLedgerMultipleMonths/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Ringkasan Buku Besar Semua Cabang', 
                                        'url' => array('/report/ledgerSummaryMultipleBranch/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Ringkasan Buku Besar Semua PT', 
                                        'url' => array('/report/ledgerSummaryMultipleCompany/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                ),
                            )); ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="small-4 columns">
                        <?php if (Yii::app()->user->checkAccess('director')): ?>
                            <h2>Sales</h2>
                            <?php $this->widget('zii.widgets.CMenu', array(
                                'items' => array(
                                    array(
                                        'label' => 'Penjualan Tahunan', 
                                        'url' => array('/report/yearlySaleSummary/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Penjualan Project (HPP + COGS)', 
                                        'url' => array('/report/saleInvoiceProject/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Transaksi Harian', 
                                        'url' => array('/report/dailyTransaction/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Payment Type Bulanan', 
                                        'url' => array('/report/paymentMonthly/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Konfirmasi Transaksi Harian', 
                                        'url' => array('/report/dailyTransactionConfirmation/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Penjualan Body Repair - Cost', 
                                        'url' => array('/report/bodyRepairCosting/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Body Repair - Panel Report - Monthly', 
                                        'url' => array('/report/bodyRepairPanelTransaction/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Body Repair - Panel Report - Yearly', 
                                        'url' => array('/report/bodyRepairPanelYearlyTransaction/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Body Repair Monthly Transaction', 
                                        'url' => array('/report/bodyRepairMonthlyTransaction/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Body Repair Yearly Transaction', 
                                        'url' => array('/report/bodyRepairYearlyTransaction/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Fast Moving Items on Low Stocks', 
                                        'url' => array('/report/minimumAndFastMovingProduct/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Piutang Overview', 
                                        'url' => array('/report/receivableOverview/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                    ),
                                ),
                            )); ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="small-4 columns">
                        <?php if (Yii::app()->user->checkAccess('director')): ?>
                            <h2>Management</h2>
                            <?php $this->widget('zii.widgets.CMenu', array(
                                'items' => array(
                                    array(
                                        'label' => 'Outstanding Purchase Order', 
                                        'url' => array('/report/outstandingPurchaseOrder/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Outstanding Sales Transaction', 
                                        'url' => array('/report/outstandingSaleRetail/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Outstanding Sales Invoice', 
                                        'url' => array('/report/outstandingSaleInvoice/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Outstanding Work Order', 
                                        'url' => array('/report/outstandingWorkOrder/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Outstanding Sales Order', 
                                        'url' => array('/report/outstandingSaleOrder/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Outstanding Registration Transaction', 
                                        'url' => array('/report/outstandingRegistrationTransaction/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Outstanding Downpayment', 
                                        'url' => array('/report/outstandingSaleDownpayment/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
//                                    array(
//                                        'label' => 'Outstanding Sub Pekerjaan Luar', 
//                                        'url' => array('/report/outstandingWorkOrderExpense/summary'), 
//                                        'visible' => Yii::app()->user->checkAccess('director'),
//                                        // 'linkOptions' => array('target' => '_blank'), 
//                                    ),
                                    array(
                                        'label' => 'User Performance', 
                                        'url' => array('/report/transactionLogUserCounter/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'User Transaction Input', 
                                        'url' => array('/report/userPerformanceDetail/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Log Transaksi', 
                                        'url' => array('/report/transactionLog/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Log Master', 
                                        'url' => array('/report/masterLog/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                ),
                            )); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <hr />

    <div class="row">
        <div class="small-12 columns" >
            <div id="maincontent">
                <div class="row" style="margin-top:20px" id="noliststyle">
                    <div class="small-4 columns">
                        <?php if (Yii::app()->user->checkAccess('director')): ?>
                            <h2>Transaksi Table</h2>
                            <?php $this->widget('zii.widgets.CMenu', array(
                                'items' => array(
                                    array(
                                        'label' => 'Pembelian Harian Summary', 
                                        'url' => array('/report/purchaseFlowSummary/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Pembelian WO Summary', 
                                        'url' => array('/report/purchaseWorkOrder/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Perpindahan Barang Summary', 
                                        'url' => array('/report/warehouseFlowSummary/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Daftar Aset Tetap', 
                                        'url' => array('/report/fixedAsset/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Penyesuaian Stok Gudang', 
                                        'url' => array('/report/stockAdjustment/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                    array(
                                        'label' => 'Sub Pekerjaan Luar Summary', 
                                        'url' => array('/report/workOrderExpenseOverview/summary'), 
                                        'visible' => Yii::app()->user->checkAccess('director'),
                                        // 'linkOptions' => array('target' => '_blank'), 
                                    ),
                                ),
                            )); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>