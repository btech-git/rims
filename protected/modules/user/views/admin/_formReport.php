<table>
    <tr>
        <td colspan="2" style="text-align: center;">
            <?php //echo $counter; ?>
            <?php echo CHtml::checkBox("User[roles][reportHead]", CHtml::resolveValue($model, "roles[reportHead]"), array(
                'id' => 'User_roles_' . $counter, 
                'value' => 'reportHead'
            )); ?>
            <?php echo CHtml::label('SELECT ALL', 'User_roles_' . $counter++, array('style' => 'display: inline')); ?>
        </td>
    </tr>
    <tr>
        <td>
            <table>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow">Gudang</td>
                    <td style="text-align: center">View</td>
                    <td style="text-align: center">Approval</td>
                </tr>
                <tr>
                    <td>Kartu Stok Gudang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][warehouseStockReport]", CHtml::resolveValue($model, "roles[warehouseStockReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'warehouseStockReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Mutasi per Barang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][stockCardItemReport]", CHtml::resolveValue($model, "roles[stockCardItemReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'stockCardItemReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Mutasi per Gudang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][stockCardWarehouseReport]", CHtml::resolveValue($model, "roles[stockCardWarehouseReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'stockCardWarehouseReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Pengiriman Barang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][deliveryReport]", CHtml::resolveValue($model, "roles[deliveryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'deliveryReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Penerimaan Barang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][receiveItemReport]", CHtml::resolveValue($model, "roles[receiveItemReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'receiveItemReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="3">Persediaan</td>
                </tr>
                <tr>
                    <td>Nilai Stok Persediaan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][stockValueReport]", CHtml::resolveValue($model, "roles[stockValueReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'stockValueReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Stok Quantity + Nilai Stok Persediaan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][stockQuantityValueReport]", CHtml::resolveValue($model, "roles[stockQuantityValueReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'stockQuantityValueReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Posisi Stok Gudang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][stockPositionReport]", CHtml::resolveValue($model, "roles[stockPositionReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'stockPositionReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Stok Ban per Tahun Produksi</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][stockTireReport]", CHtml::resolveValue($model, "roles[stockTireReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'stockTireReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Stok Oli</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][stockOilReport]", CHtml::resolveValue($model, "roles[stockOilReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'stockOilReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="3">Pekerjaan Pesanan</td>
                </tr>
                <tr>
                    <td>Penyelesaian Pesanan per Pekerjaan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][workOrderServiceReport]", CHtml::resolveValue($model, "roles[workOrderServiceReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'workOrderServiceReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Penyelesaian Pesanan per Kendaraan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][workOrderVehicleReport]", CHtml::resolveValue($model, "roles[workOrderVehicleReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'workOrderVehicleReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Mekanik Performance</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][mechanicPerformanceReport]", CHtml::resolveValue($model, "roles[mechanicPerformanceReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'mechanicPerformanceReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Salesman Performance</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][salesmanPerformanceReport]", CHtml::resolveValue($model, "roles[salesmanPerformanceReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'salesmanPerformanceReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Sub Pekerjaan Luar</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][workOrderExpenseReport]", CHtml::resolveValue($model, "roles[workOrderExpenseReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'workOrderExpenseReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="3">Buku Besar</td>
                </tr>
                <tr>
                    <td>Jurnal Umum</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][transactionJournalReport]", CHtml::resolveValue($model, "roles[transactionJournalReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'transactionJournalReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Ringkasan Buku Besar</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][journalSummaryReport]", CHtml::resolveValue($model, "roles[journalSummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'journalSummaryReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Pembelian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryPurchaseReport]", CHtml::resolveValue($model, "roles[summaryPurchaseReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryPurchaseReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Pelunasan Pembelian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryPaymentOutReport]", CHtml::resolveValue($model, "roles[summaryPaymentOutReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryPaymentOutReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Penjualan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summarySaleReport]", CHtml::resolveValue($model, "roles[summarySaleReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summarySaleReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Penerimaan Penjualan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryPaymentInReport]", CHtml::resolveValue($model, "roles[summaryPaymentInReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryPaymentInReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Pemasukan Cabang - Barang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryMovementInReport]", CHtml::resolveValue($model, "roles[summaryMovementInReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryMovementInReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Pengeluaran Cabang - Barang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryMovementOutReport]", CHtml::resolveValue($model, "roles[summaryMovementOutReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryMovementOutReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Sub Pekerjaan Luar</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryWorkOrderExpenseReport]", CHtml::resolveValue($model, "roles[summaryWorkOrderExpenseReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryWorkOrderExpenseReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Material</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryMovementOutMaterialReport]", CHtml::resolveValue($model, "roles[summaryMovementOutMaterialReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryMovementOutMaterialReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Kas</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryCashReport]", CHtml::resolveValue($model, "roles[summaryCashReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryCashReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rekap Jurnal Umum Aset Tetap</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][summaryAssetReport]", CHtml::resolveValue($model, "roles[summaryAssetReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'summaryAssetReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rincian Buku Besar</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][generalLedgerReport]", CHtml::resolveValue($model, "roles[generalLedgerReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'generalLedgerReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="3">Kas</td>
                </tr>
                <tr>
                    <td>Approval Kas Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][cashDailyApprovalReport]", CHtml::resolveValue($model, "roles[cashDailyApprovalReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'cashDailyApprovalReport'
                        )); ?>
                    </td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][cashDailyApprovalAction]", CHtml::resolveValue($model, "roles[cashDailyApprovalAction]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'cashDailyApprovalAction'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Summary Kas Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][cashDailySummaryReport]", CHtml::resolveValue($model, "roles[cashDailySummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'cashDailySummaryReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Financial Forecast</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][financialForecastReport]", CHtml::resolveValue($model, "roles[financialForecastReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'financialForecastReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Transaksi Kas</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][cashTransactionReport]", CHtml::resolveValue($model, "roles[cashTransactionReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'cashTransactionReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Transaksi Kas Khusus</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][cashTransactionRestrictedReport]", CHtml::resolveValue($model, "roles[cashTransactionRestrictedReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'cashTransactionRestrictedReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Bank Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlyBankingReport]", CHtml::resolveValue($model, "roles[monthlyBankingReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlyBankingReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Jurnal Penyesuaian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][adjustmentJournalReport]", CHtml::resolveValue($model, "roles[adjustmentJournalReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'adjustmentJournalReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="3">Hutang</td>
                </tr>
                <tr>
                    <td>Buku Besar Pembantu Hutang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][payableJournalReport]", CHtml::resolveValue($model, "roles[payableJournalReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'payableJournalReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Faktur Belum Lunas Supplier</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][supplierPayableReport]", CHtml::resolveValue($model, "roles[supplierPayableReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'supplierPayableReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Hutang Supplier</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][payableReport]", CHtml::resolveValue($model, "roles[payableReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'payableReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Rincian Pembayaran Hutang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][paymentOutReport]", CHtml::resolveValue($model, "roles[paymentOutReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'paymentOutReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="3">Pembelian</td>
                </tr>
                <tr>
                    <td>Faktur Pembelian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][purchaseSummaryReport]", CHtml::resolveValue($model, "roles[purchaseSummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'purchaseSummaryReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Pembelian per Supplier</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][purchaseSupplierSummaryReport]", CHtml::resolveValue($model, "roles[purchaseSupplierSummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'purchaseSupplierSummaryReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Pembelian per Parts</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][purchaseProductSummaryReport]", CHtml::resolveValue($model, "roles[purchaseProductSummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'purchaseProductSummaryReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="3">Stock Analysis & Order</td>
                </tr>
                <tr>
                    <td>Penjualan Parts Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlyProductSaleReport]", CHtml::resolveValue($model, "roles[monthlyProductSaleReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlyProductSaleReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Penjualan Jasa Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlyServiceSaleReport]", CHtml::resolveValue($model, "roles[monthlyServiceSaleReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlyServiceSaleReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Analisis Penjualan Parts</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][productCategoryStatisticsReport]", CHtml::resolveValue($model, "roles[productCategoryStatisticsReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'productCategoryStatisticsReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Penjualan Parts & Components</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][partsComponentSaleTransactionReport]", CHtml::resolveValue($model, "roles[partsComponentSaleTransactionReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'partsComponentSaleTransactionReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
                <tr>
                    <td>Pemakaian Bahan Material</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlyMaterialServiceUsageReport]", CHtml::resolveValue($model, "roles[monthlyMaterialServiceUsageReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlyMaterialServiceUsageReport'
                        )); ?>
                    </td>
                    <td>&nbsp;</td>
                </tr>
            </table>
        </td>
        
        <td style="vertical-align: top">
            <table>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow">Piutang</td>
                    <td style="text-align: center">View</td>
                </tr>
                <tr>
                    <td>Buku Besar Pembantu Piutang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][receivableJournalReport]", CHtml::resolveValue($model, "roles[receivableJournalReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'receivableJournalReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Faktur Belum Lunas Customer</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][customerUnpaidInvoiceReport]", CHtml::resolveValue($model, "roles[customerUnpaidInvoiceReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'customerUnpaidInvoiceReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Piutang Customer</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][customerReceivableReport]", CHtml::resolveValue($model, "roles[customerReceivableReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'customerReceivableReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Faktur Belum Lunas Asuransi</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][insuranceUnpaidInvoiceReport]", CHtml::resolveValue($model, "roles[insuranceUnpaidInvoiceReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'insuranceUnpaidInvoiceReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Piutang Asuransi</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][insuranceReceivableReport]", CHtml::resolveValue($model, "roles[insuranceReceivableReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'insuranceReceivableReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Rincian Penerimaan Penjualan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][paymentInReport]", CHtml::resolveValue($model, "roles[paymentInReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'paymentInReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="2">Penjualan</td>
                </tr>
                <tr>
                    <td>Faktur Penjualan Summary</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleSummaryReport]", CHtml::resolveValue($model, "roles[saleSummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleSummaryReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Barang</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleProductSummaryReport]", CHtml::resolveValue($model, "roles[saleProductSummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleProductSummaryReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Jasa</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleServiceSummaryReport]", CHtml::resolveValue($model, "roles[saleServiceSummaryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleServiceSummaryReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan Jasa + Kategori Produk</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleServiceProductCategoryReport]", CHtml::resolveValue($model, "roles[saleServiceProductCategoryReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleServiceProductCategoryReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Customer</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleCustomerReport]", CHtml::resolveValue($model, "roles[saleCustomerReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleCustomerReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Asuransi</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleInsuranceReport]", CHtml::resolveValue($model, "roles[saleInsuranceReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleInsuranceReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="2">Penjualan Cabang</td>
                </tr>
                <tr>
                    <td>Penjualan per Cabang Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][dailySaleBranchReport]", CHtml::resolveValue($model, "roles[dailySaleBranchReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'dailySaleBranchReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Cabang Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][dailySaleAllBranchReport]", CHtml::resolveValue($model, "roles[dailySaleAllBranchReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'dailySaleAllBranchReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Cabang Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlySaleBranchReport]", CHtml::resolveValue($model, "roles[monthlySaleBranchReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlySaleBranchReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Cabang Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlySaleAllBranchReport]", CHtml::resolveValue($model, "roles[monthlySaleAllBranchReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlySaleAllBranchReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Cabang Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][yearlySaleBranchReport]", CHtml::resolveValue($model, "roles[yearlySaleBranchReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'yearlySaleBranchReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Cabang Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][yearlySaleAllBranchReport]", CHtml::resolveValue($model, "roles[yearlySaleAllBranchReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'yearlySaleAllBranchReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="2">Penjualan Front</td>
                </tr>
                <tr>
                    <td>Penjualan per Front Office Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][dailySaleFrontReport]", CHtml::resolveValue($model, "roles[dailySaleFrontReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'dailySaleFrontReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Front Office Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][dailySaleAllFrontReport]", CHtml::resolveValue($model, "roles[dailySaleAllFrontReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'dailySaleAllFrontReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Front Office Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlySaleFrontReport]", CHtml::resolveValue($model, "roles[monthlySaleFrontReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlySaleFrontReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Front Office Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlySaleAllFrontReport]", CHtml::resolveValue($model, "roles[monthlySaleAllFrontReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlySaleAllFrontReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Front Office Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][yearlySaleFrontReport]", CHtml::resolveValue($model, "roles[yearlySaleFrontReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'yearlySaleFrontReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Front Office Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][yearlySaleAllFrontReport]", CHtml::resolveValue($model, "roles[yearlySaleAllFrontReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'yearlySaleAllFrontReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="2">Penjualan Mechanic</td>
                </tr>
                <tr>
                    <td>Penjualan per Mechanic Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][dailySaleMechanicReport]", CHtml::resolveValue($model, "roles[dailySaleMechanicReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'dailySaleMechanicReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Mechanic Harian</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][dailySaleAllMechanicReport]", CHtml::resolveValue($model, "roles[dailySaleAllMechanicReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'dailySaleAllMechanicReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Mechanic Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlySaleMechanicReport]", CHtml::resolveValue($model, "roles[monthlySaleMechanicReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlySaleMechanicReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Mechanic Bulanan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][monthlySaleAllMechanicReport]", CHtml::resolveValue($model, "roles[monthlySaleAllMechanicReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'monthlySaleAllMechanicReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Mechanic Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][yearlySaleMechanicReport]", CHtml::resolveValue($model, "roles[yearlySaleMechanicReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'yearlySaleMechanicReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan All Mechanic Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][yearlySaleAllMechanicReport]", CHtml::resolveValue($model, "roles[yearlySaleAllMechanicReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'yearlySaleAllMechanicReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="2">Pajak</td>
                </tr>
                <tr>
                    <td>Faktur Penjualan Harian (Rincian & Detail)</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleInvoiceDailyReport]", CHtml::resolveValue($model, "roles[saleInvoiceDailyReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleInvoiceDailyReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Faktur Penjualan PPn</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleTaxReport]", CHtml::resolveValue($model, "roles[saleTaxReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleTaxReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Faktur Pembelian PPn</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][purchaseTaxReport]", CHtml::resolveValue($model, "roles[purchaseTaxReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'purchaseTaxReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Faktur Penjualan Non-PPn</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleNonTaxReport]", CHtml::resolveValue($model, "roles[saleNonTaxReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleNonTaxReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Faktur Pembelian Non-PPn</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][purchaseNonTaxReport]", CHtml::resolveValue($model, "roles[purchaseNonTaxReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'purchaseNonTaxReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: center; font-weight: bold; background-color: greenyellow" colspan="2">Customer Data</td>
                </tr>
                <tr>
                    <td>Penjualan per Customer Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleCustomerYearlyReport]", CHtml::resolveValue($model, "roles[saleCustomerYearlyReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleCustomerYearlyReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Asuransi Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleInsuranceYearlyReport]", CHtml::resolveValue($model, "roles[saleInsuranceYearlyReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleInsuranceYearlyReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Model Kendaraan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleVehicleMonthlyReport]", CHtml::resolveValue($model, "roles[saleVehicleMonthlyReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleVehicleMonthlyReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Rincian Penjualan per Brand Kendaraan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleVehicleBrandReport]", CHtml::resolveValue($model, "roles[saleVehicleBrandReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleVehicleBrandReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan per Kendaraan Customer Tahunan</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleVehicleCustomerReport]", CHtml::resolveValue($model, "roles[saleVehicleCustomerReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleVehicleCustomerReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Customer Follow Up + Warranty</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][customerFollowUpReport]", CHtml::resolveValue($model, "roles[customerFollowUpReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'customerFollowUpReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan Ban</td>
                    <td style="text-align: center">
                        <?php echo CHtml::checkBox("User[roles][saleTireDailyReport]", CHtml::resolveValue($model, "roles[saleTireDailyReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleTireDailyReport'
                        )); ?>
                    </td>
                </tr>
                <tr>
                    <td>Penjualan Oli</td>
                    <td style="text-align: center">
                        <?php //echo $counter; ?>
                        <?php echo CHtml::checkBox("User[roles][saleOilDailyReport]", CHtml::resolveValue($model, "roles[saleOilDailyReport]"), array(
                            'id' => 'User_roles_' . $counter++, 
                            'value' => 'saleOilDailyReport'
                        )); ?>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
