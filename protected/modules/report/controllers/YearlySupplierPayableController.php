<?php

class YearlySupplierPayableController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('cashTransactionRestrictedReport'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        
        $yearNow = date('Y');
        $year = (isset($_GET['Year'])) ? $_GET['Year'] : $yearNow;
        $branchId = (isset($_GET['BranchId'])) ? $_GET['BranchId'] : (Yii::app()->user->checkAccess('director') || Yii::app()->user->branch_id == 6 ? '' : Yii::app()->user->branch_id);
        
        $yearlySupplierInvoiceReport = TransactionReceiveItem::getYearlySupplierInvoiceReport($year, $branchId);
        $yearlySupplierPaymentReport = TransactionReceiveItem::getYearlySupplierPaymentReport($year, $branchId);
        $beginningSupplierInvoiceReport = TransactionReceiveItem::getBeginningSupplierInvoiceReport($year, $branchId);
        $beginningSupplierPaymentReport = TransactionReceiveItem::getBeginningSupplierPaymentReport($year, $branchId);
        
        $yearlySupplierReport = array();
        
        foreach ($yearlySupplierInvoiceReport as $yearlySupplierInvoiceReportItem) {
            $yearlySupplierReport[$yearlySupplierInvoiceReportItem['supplier_id']][$yearlySupplierInvoiceReportItem['invoice_month']]['invoice_total'] = $yearlySupplierInvoiceReportItem['invoice_total'];
            $yearlySupplierReport[$yearlySupplierInvoiceReportItem['supplier_id']]['supplier_name'] = $yearlySupplierInvoiceReportItem['supplier_name'];
        }
        
        foreach ($yearlySupplierPaymentReport as $yearlySupplierPaymentReportItem) {
            $yearlySupplierReport[$yearlySupplierPaymentReportItem['supplier_id']][$yearlySupplierPaymentReportItem['payment_month']]['payment_total'] = $yearlySupplierPaymentReportItem['payment_total'];
            $yearlySupplierReport[$yearlySupplierPaymentReportItem['supplier_id']]['supplier_name'] = $yearlySupplierPaymentReportItem['supplier_name'];
        }
        
        foreach ($beginningSupplierInvoiceReport as $beginningSupplierInvoiceReportItem) {
            $yearlySupplierReport[$beginningSupplierInvoiceReportItem['supplier_id']]['beginning_invoice_total'] = $beginningSupplierInvoiceReportItem['beginning_invoice_total'];
            $yearlySupplierReport[$beginningSupplierInvoiceReportItem['supplier_id']]['supplier_name'] = $beginningSupplierInvoiceReportItem['supplier_name'];
        }
        
        foreach ($beginningSupplierPaymentReport as $beginningSupplierPaymentReportItem) {
            $yearlySupplierReport[$beginningSupplierPaymentReportItem['supplier_id']]['beginning_payment_total'] = $beginningSupplierPaymentReportItem['beginning_payment_total'];
            $yearlySupplierReport[$beginningSupplierPaymentReportItem['supplier_id']]['supplier_name'] = $beginningSupplierPaymentReportItem['supplier_name'];
        }
        
        $yearlySupplierReportData = array();
        foreach ($yearlySupplierReport as $supplierId => $yearlySupplierReportItem) {
            $beginningInvoiceTotal = isset($yearlySupplierReportItem['beginning_invoice_total']) ? $yearlySupplierReportItem['beginning_invoice_total'] : '0.00';
            $beginningPaymentTotal = isset($yearlySupplierReportItem['beginning_payment_total']) ? $yearlySupplierReportItem['beginning_payment_total'] : '0.00';
            $beginningOutstanding = $beginningInvoiceTotal - $beginningPaymentTotal;
            
            $currentOutstanding = $beginningOutstanding;
            $allOustandingEmpty = true;
            for ($month = 1; $month <= 12; $month++) {
                $invoiceTotal = isset($yearlySupplierReportItem[$month]['invoice_total']) ? $yearlySupplierReportItem[$month]['invoice_total'] : '0.00';
                $paymentTotal = isset($yearlySupplierReportItem[$month]['payment_total']) ? $yearlySupplierReportItem[$month]['payment_total'] : '0.00';
                $currentOutstanding += $invoiceTotal - $paymentTotal;
                
                $allOustandingEmpty = $allOustandingEmpty && ($currentOutstanding == 0);
            }
            if (!$allOustandingEmpty) {
                $yearlySupplierReportData[$supplierId] = $yearlySupplierReportItem;
            }
        }
        
        $reportData = array();
        foreach ($yearlySupplierReportData as $supplierId => $yearlySupplierReportDataItem) {
            $dataItem = array('supplier_id' => $supplierId, 'supplier_name' => $yearlySupplierReportDataItem['supplier_name']);
            if (isset($yearlySupplierReportDataItem['beginning_invoice_total'])) {
                $dataItem['beginning_invoice_total'] = $yearlySupplierReportDataItem['beginning_invoice_total'];
            }
            if (isset($yearlySupplierReportDataItem['beginning_payment_total'])) {
                $dataItem['beginning_payment_total'] = $yearlySupplierReportDataItem['beginning_payment_total'];
            }
            for ($month = 1; $month <= 12; $month++) {
                if (isset($yearlySupplierReportDataItem[$month])) {
                    $dataItem[$month] = $yearlySupplierReportDataItem[$month];
                }
            }
            $reportData[] = $dataItem;
        }
        
        $this->sortReportData($reportData);
        
        $yearList = array();
        for ($y = $yearNow - 4; $y <= $yearNow; $y++) {
            $yearList[$y] = $y;
        }
        
        if (isset($_GET['ResetFilter'])) {
            $this->redirect(array('summary'));
        }
        
        if (isset($_GET['SaveExcel'])) {
            $this->saveToExcel($yearlySupplierReportData, $year);
        }
        
        $this->render('summary', array(
            'reportData' => $reportData,
            'yearList' => $yearList,
            'year' => $year,
            'branchId' => $branchId,
        ));
    }
    
    public function actionTransactionInfo($supplierId, $year, $month) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $supplier = Supplier::model()->findByPk($supplierId);
        $dataProvider = JurnalUmum::model()->searchByYearlySupplierPayableInfo($supplier->coa_id, $year, $month);
        $beginningBalance = JurnalUmum::model()->getYearlySupplierPayableBeginningBalance($supplier->coa_id, $year, $month);
        
        $monthList =  array(
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        );

        if (isset($_GET['SaveExcel'])) {
            $this->saveToExcelTransactionInfo($dataProvider, $year, $month, $monthList, $supplier, $beginningBalance);
        }
        
        $this->render('transactionInfo', array(
            'dataProvider' => $dataProvider,
            'beginningBalance' => $beginningBalance,
            'year' => $year,
            'month' => $month,
            'supplier' => $supplier,
            'monthList' => $monthList,
        ));
    }

    protected function saveToExcel($yearlySupplierReportData, $year) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));
        
        $monthList = array(
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'May',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Aug',
            9 => 'Sep',
            10 => 'Oct',
            11 => 'Nov',
            12 => 'Dec',
        );
        
        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Hutang Supplier Tahunan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Hutang Supplier Tahunan');

        $worksheet->mergeCells('A1:Z1');
        $worksheet->mergeCells('A2:Z2');
        $worksheet->mergeCells('A3:Z3');
        $worksheet->getStyle('A1:AO6')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:AO6')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'Raperind Motor ');
        $worksheet->setCellValue('A2', 'Hutang Supplier Tahunan');
        $worksheet->setCellValue('A3', 'Periode Tahun: ' . $year);
        
        $columnCounterStart = 'C';
        $columnCounterEnd = 'E';
        
        for ($month = 1; $month <= 12; $month++) {
            $worksheet->mergeCells("{$columnCounterStart}5:{$columnCounterEnd}5");
            $worksheet->setCellValue("{$columnCounterStart}5", $monthList[$month]);
            ++$columnCounterStart; ++$columnCounterStart; ++$columnCounterStart;
            ++$columnCounterEnd; ++$columnCounterEnd; ++$columnCounterEnd;
        }
        $worksheet->mergeCells("{$columnCounterStart}5:{$columnCounterEnd}5");
        $worksheet->setCellValue("{$columnCounterStart}5", 'TOTAL');
        
        $worksheet->setCellValue('A6', 'No');
        $worksheet->setCellValue('B6', 'Supplier');
        $worksheet->setCellValue('C6', 'Beginning');
        $columnCounter = 'D';
        for ($month = 1; $month <= 12; $month++) {
            $worksheet->setCellValue("{$columnCounter}6", 'Invoice');
            $columnCounter++;
            $worksheet->setCellValue("{$columnCounter}6", 'Payment');
            $columnCounter++;
            $worksheet->setCellValue("{$columnCounter}6", 'Outstanding');
            $columnCounter++;
            
        }
        $worksheet->setCellValue("{$columnCounter}6", 'Invoice');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}6", 'Payment');
        
        $worksheet->getStyle("A5:{$columnCounter}5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A6:{$columnCounter}6")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 7;
        $ordinal = 0;
        $invoiceTotalSums = array(); 
        $paymentTotalSums = array();
        $outstandingSums = array();
        
        foreach ($yearlySupplierReportData as $yearlySupplierReportDataItem) {
            $worksheet->getStyle("E{$counter}:J{$counter}")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

            $beginningInvoiceTotal = isset($yearlySupplierReportDataItem['beginning_invoice_total']) ? $yearlySupplierReportDataItem['beginning_invoice_total'] : '0.00';
            $beginningPaymentTotal = isset($yearlySupplierReportDataItem['beginning_payment_total']) ? $yearlySupplierReportDataItem['beginning_payment_total'] : '0.00';
            $beginningOutstanding = $beginningInvoiceTotal - $beginningPaymentTotal; 
            
            $worksheet->setCellValue("A{$counter}", ++$ordinal);
            $worksheet->setCellValue("B{$counter}", $yearlySupplierReportDataItem['supplier_name']);
            $worksheet->setCellValue("C{$counter}", $beginningOutstanding);
            
            $invoiceTotalSum = 0;
            $paymentTotalSum = 0;
            $currentOutstanding = $beginningOutstanding;
            $columnCounter = 'D';
            
            for ($month = 1; $month <= 12; $month++) {
                $invoiceTotal = isset($yearlySupplierReportDataItem[$month]['invoice_total']) ? $yearlySupplierReportDataItem[$month]['invoice_total'] : '0.00';
                $paymentTotal = isset($yearlySupplierReportDataItem[$month]['payment_total']) ? $yearlySupplierReportDataItem[$month]['payment_total'] : '0.00';
                $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceTotal);
                $columnCounter++;
                $worksheet->setCellValue("{$columnCounter}{$counter}", $paymentTotal);
                $columnCounter++;
                $currentOutstanding += $invoiceTotal - $paymentTotal;
                $worksheet->setCellValue("{$columnCounter}{$counter}", $currentOutstanding);
                $columnCounter++;
                
                $invoiceTotalSum += $invoiceTotal;
                $paymentTotalSum += $paymentTotal;
                
                if (!isset($invoiceTotalSums[$month])) {
                    $invoiceTotalSums[$month] = 0;
                }
                $invoiceTotalSums[$month] += $invoiceTotal;
                
                if (!isset($paymentTotalSums[$month])) {
                    $paymentTotalSums[$month] = 0;
                }
                $paymentTotalSums[$month] += $paymentTotal;
                
                if (!isset($outstandingSums[$month])) {
                    $outstandingSums[$month] = 0;
                }
                $outstandingSums[$month] += $currentOutstanding;
            }
            $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceTotalSum);
            $columnCounter++;
            $worksheet->setCellValue("{$columnCounter}{$counter}", $paymentTotalSum);
            $columnCounter++;
            
            $counter++;
        }

        $worksheet->getStyle("A{$counter}:AO{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A{$counter}:AO{$counter}")->getFont()->setBold(true);
        
        $worksheet->setCellValue("B{$counter}", 'TOTAL');
        
        $grandTotalInvoice = 0;
        $grandTotalPayment = 0;
        
        $columnCounter = 'D';
        for ($month = 1; $month <= 12; $month++) {
            if (!isset($invoiceTotalSums[$month])) {
                $invoiceTotalSums[$month] = 0;
            }
            $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceTotalSums[$month]);
            $columnCounter++;
            
            if (!isset($paymentTotalSums[$month])) {
                $paymentTotalSums[$month] = 0;
            }
            $worksheet->setCellValue("{$columnCounter}{$counter}", $paymentTotalSums[$month]);
            $columnCounter++;
            
            if (!isset($outstandingSums[$month])) {
                $outstandingSums[$month] = 0;
            }
            $worksheet->setCellValue("{$columnCounter}{$counter}", $outstandingSums[$month]);
            $columnCounter++;
            
            $grandTotalInvoice += $invoiceTotalSums[$month];
            $grandTotalPayment += $paymentTotalSums[$month];
        }
        
        $worksheet->setCellValue("{$columnCounter}{$counter}", $grandTotalInvoice);
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}{$counter}", $grandTotalPayment);
        $columnCounter++;

        for ($col = 'A'; $col !== 'AZ'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        ob_end_clean();

        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="hutang_supplier_tahunan.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
    
    protected function saveToExcelTransactionInfo($dataProvider, $year, $month, $monthList, $supplier, $beginningBalance) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));
        
        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Hutang Supplier ' . $monthList[$month] . ' ' . $year);

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Hutang Supplier ' . $monthList[$month] . ' ' . $year);

        $worksheet->mergeCells('A1:H1');
        $worksheet->mergeCells('A2:H2');
        $worksheet->mergeCells('A3:H3');
        
        $worksheet->getStyle('A1:H5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:H5')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'Raperind Motor ');
        $worksheet->setCellValue('A2', 'Hutang Supplier ' . CHtml::value($supplier, 'name'));
        $worksheet->setCellValue('A3', $monthList[$month] . ' ' . $year);
        
        $worksheet->setCellValue('A5', 'No');
        $worksheet->setCellValue('B5', 'Invoice #');
        $worksheet->setCellValue('C5', 'Tanggal');
        $worksheet->setCellValue('D5', 'Note');
        $worksheet->setCellValue('E5', 'Remarks');
        $worksheet->setCellValue('F5', 'Debit');
        $worksheet->setCellValue('G5', 'Credit');
        $worksheet->setCellValue('H5', 'Saldo');
        
        $worksheet->getStyle("A5:H5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:H5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 6;
        $ordinal = 0;
        $totalDebitSum = '0.00';
        $totalCreditSum = '0.00'; 
        $currentBalance = $beginningBalance;
        
        foreach ($dataProvider->data as $header) {
            $debitAmount = $header->debet_kredit == 'D' ? $header->total : 0;
            $creditAmount = $header->debet_kredit == 'K' ? $header->total : 0;
            $currentBalance += $debitAmount - $creditAmount;

            $worksheet->setCellValue("A{$counter}", ++$ordinal);
            $worksheet->setCellValue("B{$counter}", CHtml::value($header, 'kode_transaksi'));
            $worksheet->setCellValue("C{$counter}", CHtml::value($header, 'tanggal_transaksi'));
            $worksheet->setCellValue("D{$counter}", CHtml::value($header, 'transaction_subject'));
            $worksheet->setCellValue("E{$counter}", CHtml::value($header, 'remark'));
            $worksheet->setCellValue("F{$counter}", $debitAmount);
            $worksheet->setCellValue("G{$counter}", $creditAmount);
            $worksheet->setCellValue("H{$counter}", $currentBalance);
            
            $totalDebitSum += $debitAmount;
            $totalCreditSum += $creditAmount;
            
            $counter++;
        }

        $worksheet->getStyle("A{$counter}:H{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A{$counter}:H{$counter}")->getFont()->setBold(true);
        
        $worksheet->setCellValue("E{$counter}", 'TOTAL');
        $worksheet->setCellValue("F{$counter}", $totalDebitSum);
        $worksheet->setCellValue("G{$counter}", $totalCreditSum);
        
        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        ob_end_clean();

        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="hutang_supplier_' . CHtml::value($supplier, 'name') . '.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
    
    protected function sortReportData(&$reportData) {
        $count = count($reportData);
        for ($i = 0; $i < $count; $i++) {
            for ($j = 0; $j < $count - $i - 1; $j++) {
                if (ucwords($reportData[$j]['supplier_name']) > ucwords($reportData[$j + 1]['supplier_name'])) {
                    $temp = $reportData[$j];
                    $reportData[$j] = $reportData[$j + 1];
                    $reportData[$j + 1] = $temp;
                }
            }
        }
    }
}