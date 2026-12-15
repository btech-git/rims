<?php

class CashFlowController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('director'))) {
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
        
        $startDate = $year . '-01-01';
        $endDate = $year . '-12-31';
        
        $coas = Coa::model()->findAll(array(
            'with' => 'coaSubCategory', 
            'condition' => 'coaSubCategory.cashflow_position IS NOT NULL', 
            'order' => 'coaSubCategory.cashflow_position ASC, t.code ASC',
        )); 
        
        $coaIds = array_map(function($coa) { return $coa->id; }, $coas);
        $workingSheetBeginningBalances = JurnalUmum::getWorkingSheetBeginningBalances($coaIds, $startDate);
        $workingSheetBalances = JurnalUmum::getWorkingSheetBalances($coaIds, $startDate, $endDate);
        
        $workingSheetReportData = array();
        
        foreach ($coas as $coa) {
            $workingSheetReportData[$coa->id]['cashflow_position'] = $coa->coaSubCategory->cashflow_position;
            $workingSheetReportData[$coa->id]['beginning_balance'] = '0.00';
            $workingSheetReportData[$coa->id]['debit_total'] = '0.00';
            $workingSheetReportData[$coa->id]['credit_total'] = '0.00';
            $workingSheetReportData[$coa->id]['positive_debit_total'] = '0.00';
            $workingSheetReportData[$coa->id]['positive_credit_total'] = '0.00';
            $workingSheetReportData[$coa->id]['ending_balance'] = '0.00';
            $workingSheetReportData[$coa->id]['balance_difference'] = '0.00';
            $workingSheetReportData[$coa->id]['profit_loss_balance'] = '0.00';
        }
        
        foreach ($workingSheetBeginningBalances as $workingSheetBeginningBalanceItem) {
            if ($workingSheetReportData[$workingSheetBeginningBalanceItem['coa_id']]['cashflow_position'] !== 'Laba Bersih') {
                $workingSheetReportData[$workingSheetBeginningBalanceItem['coa_id']]['beginning_balance'] = $workingSheetBeginningBalanceItem['beginning_balance'];
            }
        }
        
        foreach ($workingSheetBalances as $workingSheetBalanceItem) {
            $workingSheetReportData[$workingSheetBalanceItem['coa_id']]['debit_total'] = $workingSheetBalanceItem['debit_total'];
            $workingSheetReportData[$workingSheetBalanceItem['coa_id']]['credit_total'] = $workingSheetBalanceItem['credit_total'];
        }
        
        foreach ($coas as $coa) {
            $workingSheetReportData[$coa->id]['positive_debit_total'] = abs($workingSheetReportData[$coa->id]['debit_total']);
            $workingSheetReportData[$coa->id]['positive_credit_total'] = abs($workingSheetReportData[$coa->id]['credit_total']);
            $workingSheetReportData[$coa->id]['ending_balance'] = $workingSheetReportData[$coa->id]['beginning_balance'] + $workingSheetReportData[$coa->id]['debit_total'] + $workingSheetReportData[$coa->id]['credit_total'];
            if ($workingSheetReportData[$coa->id]['cashflow_position'] !== 'Laba Bersih') {
                $workingSheetReportData[$coa->id]['balance_difference'] = $workingSheetReportData[$coa->id]['ending_balance'] - $workingSheetReportData[$coa->id]['beginning_balance'];
            }
            if ($workingSheetReportData[$coa->id]['cashflow_position'] === 'Laba Bersih') {
                $workingSheetReportData[$coa->id]['profit_loss_balance'] = $workingSheetReportData[$coa->id]['positive_credit_total'] - $workingSheetReportData[$coa->id]['positive_debit_total'];
            }
        }
        
        $cashFlowReportData = array();
        
        foreach ($workingSheetReportData as $coaId => $workingSheetReportDataItem) {
            if (!isset($cashFlowReportData[$workingSheetReportDataItem['cashflow_position']])) {
                if ($workingSheetReportDataItem['cashflow_position'] === 'Kas') {
                    $cashFlowReportData[$workingSheetReportDataItem['cashflow_position']]['beginning_balance'] = '0.00';
                    $cashFlowReportData[$workingSheetReportDataItem['cashflow_position']]['ending_balance'] = '0.00';
                } else {
                    $cashFlowReportData[$workingSheetReportDataItem['cashflow_position']] = '0.00';
                }
            }
            
            if ($workingSheetReportDataItem['cashflow_position'] === 'Kas') {
                $cashFlowReportData[$workingSheetReportDataItem['cashflow_position']]['beginning_balance'] += $workingSheetReportDataItem['beginning_balance'];
                $cashFlowReportData[$workingSheetReportDataItem['cashflow_position']]['ending_balance'] += $workingSheetReportDataItem['ending_balance'];
            } else {
                $field = $workingSheetReportDataItem['cashflow_position'] === 'Laba Bersih' ? 'profit_loss_balance' : 'balance_difference';

                $cashFlowReportData[$workingSheetReportDataItem['cashflow_position']] += $workingSheetReportDataItem[$field];
            }
        }

        $yearList = array();
        for ($y = $yearNow - 4; $y <= $yearNow; $y++) {
            $yearList[$y] = $y;
        }
        
        if (isset($_GET['ResetFilter'])) {
            $this->redirect(array('summary'));
        }
        
        if (isset($_GET['SaveExcel'])) {
            $this->saveToExcel($cashFlowReportData, $year, $yearNow);
        }
        
        $this->render('summary', array(
            'cashFlowReportData' => $cashFlowReportData,
            'yearList' => $yearList,
            'year' => $year,
            'yearNow' => $yearNow,
        ));
    }
    
    public function actionTransactionInfo($cashflowPosition, $year) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $startDate = $year . '-01-01';
        $endDate = $year . '-12-31';
        
        $coas = Coa::model()->findAll(array(
            'with' => 'coaSubCategory', 
            'condition' => "coaSubCategory.cashflow_position IS NOT NULL AND coaSubCategory.cashflow_position = :cashflow_position", 
            'params' => array(':cashflow_position' => $cashflowPosition),
            'order' => 'coaSubCategory.cashflow_position ASC, t.code ASC',
        )); 
        
        $coaIds = array_map(function($coa) { return $coa->id; }, $coas);
        $workingSheetBeginningBalances = JurnalUmum::getWorkingSheetBeginningBalances($coaIds, $startDate);
        $workingSheetBalances = JurnalUmum::getWorkingSheetBalances($coaIds, $startDate, $endDate);
        
        $workingSheetReportData = array();
        
        foreach ($workingSheetBeginningBalances as $workingSheetBeginningBalanceItem) {
            $workingSheetReportData[$workingSheetBeginningBalanceItem['coa_id']]['beginning_balance'] = $workingSheetBeginningBalanceItem['beginning_balance'];
        }
        
        foreach ($workingSheetBalances as $workingSheetBalanceItem) {
            $workingSheetReportData[$workingSheetBalanceItem['coa_id']]['debit_total'] = $workingSheetBalanceItem['debit_total'];
            $workingSheetReportData[$workingSheetBalanceItem['coa_id']]['credit_total'] = $workingSheetBalanceItem['credit_total'];
        }

//        if (isset($_GET['SaveToExcel'])) {
//            $this->saveToExcelTransactionInfo(array(
//                'dataProvider' => $dataProvider,
//                'startDate' => $startDate,
//                'endDate' => $endDate,
//                'branchId' => $branchId,
//                'customerId' => $customerId,
//            ));
//        }

        $this->render('transactionInfo', array(
            'workingSheetReportData' => $workingSheetReportData,
            'year' => $year,
            'coas' => $coas,
            'cashflowPosition' => $cashflowPosition,
        ));
    }

    protected function saveToExcel($cashFlowReportData, $year, $yearNow) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));
                
        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Cash Flow');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Cash Flow');

        $worksheet->mergeCells('A1:B1');
        $worksheet->mergeCells('A2:B2');
        $worksheet->mergeCells('A3:B3');
        
        $worksheet->getStyle('A1:A3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:A3')->getFont()->setBold(true);

        $worksheet->setCellValue('A1', 'Raperind Motor ');
        $worksheet->setCellValue('A2', 'Cash Flow');
        $worksheet->setCellValue('A3', 'Periode Tahun: ' . $year);
        
        $operationalSum = $cashFlowReportData['Laba Bersih'] + $cashFlowReportData['Operasional'];
        $worksheet->getStyle('A5')->getFont()->setBold(true);
        $worksheet->setCellValue('A5', 'AKTIVITAS OPERASIONAL');
        $worksheet->setCellValue('A6', 'Laba Bersih');
        $worksheet->setCellValue('B6', $cashFlowReportData['Laba Bersih']);
        $worksheet->setCellValue('A7', 'Penyesuaian non-kas & perubahan modal kerja');
        $worksheet->setCellValue('B7', $cashFlowReportData['Operasional']);
        $worksheet->getStyle('A8:B8')->getFont()->setBold(true);
        $worksheet->setCellValue('A8', 'Kas Bersih dari aktivitas Operasional');
        $worksheet->setCellValue('B8', $operationalSum);
        
        $investmentSum = $cashFlowReportData['Investasi']; 
        $worksheet->getStyle('A10')->getFont()->setBold(true);
        $worksheet->setCellValue('A10', 'AKTIVITAS INVESTASI');
        $worksheet->setCellValue('A11', 'Perolehan Aset Tetap (capex)');
        $worksheet->setCellValue('B11', $cashFlowReportData['Investasi']);
        $worksheet->getStyle('A12:B12')->getFont()->setBold(true);
        $worksheet->setCellValue('A12', 'Kas Bersih dari aktivitas Investasi');
        $worksheet->setCellValue('B12', $investmentSum);

        $financingSum = $cashFlowReportData['Pendanaan'] + $cashFlowReportData['Saldo Laba'];
        $worksheet->getStyle('A14')->getFont()->setBold(true);
        $worksheet->setCellValue('A14', 'AKTIVITAS PENDANAAN');
        $worksheet->setCellValue('A15', 'Perubahan Pinjaman KMK & pemegang saham');
        $worksheet->setCellValue('B15', $cashFlowReportData['Pendanaan']);
        $worksheet->setCellValue('A16', 'Dividen dibayar');
        $worksheet->setCellValue('B16', $cashFlowReportData['Saldo Laba']);
        $worksheet->getStyle('A17:B17')->getFont()->setBold(true);
        $worksheet->setCellValue('A17', 'Kas Bersih dari aktivitas Pendanaan');
        $worksheet->setCellValue('B17', $financingSum);
        
        $netCashSum = $operationalSum + $investmentSum + $financingSum;
        $endCashAmount = $netCashSum - $cashFlowReportData['Kas']['beginning_balance'];
        $cashAmountDifference = $endCashAmount - $cashFlowReportData['Kas']['ending_balance']; 
        $worksheet->getStyle('A19:B19')->getFont()->setBold(true);
        $worksheet->setCellValue('A19', 'KENAIKAN (PENURUNAN) KAS BERSIH');
        $worksheet->setCellValue('B19', $netCashSum);
        $worksheet->setCellValue('A20', 'Kas & setara kas awal tahun');
        $worksheet->setCellValue('B20', $cashFlowReportData['Kas']['beginning_balance']);
        $worksheet->setCellValue('A21', 'Kas & setara kas akhir (perhitungan)');
        $worksheet->setCellValue('B21', $endCashAmount);
        $worksheet->setCellValue('A22', 'Kas & setara kas menurut Neraca');
        $worksheet->setCellValue('B22', $cashFlowReportData['Kas']['ending_balance']);
        $worksheet->getStyle('A23:B23')->getFont()->setBold(true);
        $worksheet->setCellValue('A23', 'CEK SILANG');
        $worksheet->setCellValue('B23', $cashAmountDifference);
        
        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        ob_end_clean();

        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="cash_flow.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}