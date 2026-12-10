<?php

class YearlyServiceSaleTransactionController extends Controller {

    public $layout = '//layouts/column1';
    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('saleOilDailyReport'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');
        
        $yearNow = date('Y');
        $monthNow = date('m');
        $year = (isset($_GET['Year'])) ? $_GET['Year'] : $yearNow;
        $serviceId = isset($_GET['ServiceId']) ? $_GET['ServiceId'] : '';
        $serviceCode = isset($_GET['ServiceCode']) ? $_GET['ServiceCode'] : '';
        $serviceName = isset($_GET['ServiceName']) ? $_GET['ServiceName'] : '';
        $serviceCategoryId = isset($_GET['ServiceCategoryId']) ? $_GET['ServiceCategoryId'] : '';
        $serviceTypeId = (isset($_GET['ServiceTypeId'])) ? $_GET['ServiceTypeId'] : '';
        
        $yearlyServiceSaleTransactionReportData = array();
        $yearlyServiceSaleTransactionReport = InvoiceDetail::getYearlyServiceSaleTransactionReport($year, $serviceId, $serviceCode, $serviceName, $serviceCategoryId, $serviceTypeId);
        foreach ($yearlyServiceSaleTransactionReport as $reportItem) {
            $monthValue = intval($reportItem['invoice_month']);
            $yearlyServiceSaleTransactionReportData[$reportItem['service_id']]['service_id'] = $reportItem['service_id'];
            $yearlyServiceSaleTransactionReportData[$reportItem['service_id']]['service_name'] = $reportItem['service_name'];
            $yearlyServiceSaleTransactionReportData[$reportItem['service_id']]['service_code'] = $reportItem['service_code'];
            $yearlyServiceSaleTransactionReportData[$reportItem['service_id']]['service_type_name'] = $reportItem['service_type_name'];
            $yearlyServiceSaleTransactionReportData[$reportItem['service_id']]['service_category_name'] = $reportItem['service_category_name'];
            $yearlyServiceSaleTransactionReportData[$reportItem['service_id']]['totals'][$monthValue] = $reportItem['total_price'];
        }
        
        $yearList = array();
        for ($y = $yearNow - 4; $y <= $yearNow; $y++) {
            $yearList[$y] = $y;
        }
        
        if (isset($_GET['ResetFilter'])) {
            $this->redirect(array('summary'));
        }
        
//        if (isset($_GET['SaveExcel'])) {
//            $this->saveToExcel($yearlyServiceSaleTransactionReportData, $inventoryCurrentStockData, $year, $yearNow, $monthNow, $unitConversion);
//        }
        
        $this->render('summary', array(
            'yearlyServiceSaleTransactionReportData' => $yearlyServiceSaleTransactionReportData,
            'yearList' => $yearList,
            'year' => $year,
            'yearNow' => $yearNow,
            'monthNow' => $monthNow,
            'serviceId' => $serviceId,
            'serviceCode' => $serviceCode,
            'serviceName' => $serviceName,
            'serviceCategoryId' => $serviceCategoryId,
            'serviceTypeId' => $serviceTypeId,
        ));
    }
    
    public function actionTransactionInfo($serviceId, $startDate, $endDate, $branchId) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $page = (isset($_GET['page'])) ? $_GET['page'] : 1;
        
        $dataProvider = InvoiceDetail::model()->searchByTransactionInfo($serviceId, $startDate, $endDate, $branchId, $page);
        $service = Service::model()->findByPk($serviceId);
        
        $this->render('transactionInfo', array(
            'dataProvider' => $dataProvider,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'service' => $service,
        ));
    }

    public function actionAjaxHtmlUpdateServiceSubBrandSelect() {
        if (Yii::app()->request->isAjaxRequest) {
            $brandId = isset($_GET['BrandId']) ? $_GET['BrandId'] : '';
            $subBrandId = (isset($_GET['SubBrandId'])) ? $_GET['SubBrandId'] : '';

            $this->renderPartial('_serviceSubBrandSelect', array(
                'brandId' => $brandId,
                'subBrandId' => $subBrandId,
            ));
        }
    }

    public function actionAjaxHtmlUpdateServiceSubBrandSeriesSelect() {
        if (Yii::app()->request->isAjaxRequest) {
            $subBrandId = isset($_GET['SubBrandId']) ? $_GET['SubBrandId'] : '';
            $subBrandSeriesId = (isset($_GET['SubBrandSeriesId'])) ? $_GET['SubBrandSeriesId'] : '';

            $this->renderPartial('_serviceSubBrandSeriesSelect', array(
                'subBrandId' => $subBrandId,
                'subBrandSeriesId' => $subBrandSeriesId,
            ));
        }
    }

    public function actionAjaxHtmlUpdateServiceSubCategorySelect() {
        if (Yii::app()->request->isAjaxRequest) {
            $subMasterCategoryId = isset($_GET['SubMasterCategoryId']) ? $_GET['SubMasterCategoryId'] : '';
            $subCategoryId = isset($_GET['SubCategoryId']) ? $_GET['SubCategoryId'] : '';

            $this->renderPartial('_serviceSubCategorySelect', array(
                'subMasterCategoryId' => $subMasterCategoryId,
                'subCategoryId' => $subCategoryId,
            ));
        }
    }

    protected function saveToExcel($yearlyOilSaleTransactionReportData, $inventoryCurrentStockData, $year, $yearNow, $monthNow, $unitConversion) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Penjualan Oli Tahunan');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Penjualan Oli Tahunan');

        $worksheet->mergeCells('A1:U1');
        $worksheet->mergeCells('A2:U2');
        $worksheet->mergeCells('A3:U3');
        
        $worksheet->setCellValue('A1', 'Raperind Motor');
        $worksheet->setCellValue('A2', 'Penjualan Oli Tahunan');
        $worksheet->setCellValue('A3', $year);

        $maxMonthNum = (int) $year === (int) $yearNow ? $monthNow : 12;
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
        
        $worksheet->setCellValue("A5", 'No');
        $worksheet->setCellValue("B5", 'ID');
        $worksheet->setCellValue("C5", 'Code');
        $worksheet->setCellValue("D5", 'Name');
        $worksheet->setCellValue("E5", 'SAE');
        $worksheet->setCellValue("F5", 'Brand');
        $worksheet->setCellValue("G5", 'Category');
        $worksheet->setCellValue("H5", 'Satuan');
        $columnCounter = 'I';
        for ($month = 1; $month <= 12; $month++) {
            $worksheet->setCellValue("{$columnCounter}5", $monthList[$month]);
            $columnCounter++;
        }
        $worksheet->setCellValue("{$columnCounter}5", 'Total');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Jual Rata2');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Jual Min');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Jual Max');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Jual Median');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Klasifikasi');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Stock');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Min');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Target');
        $columnCounter++;
        $worksheet->setCellValue("{$columnCounter}5", 'Order Plan');
        
        $counter = 6;
        $ordinal = 0;
        $worksheet->getStyle("A5:{$columnCounter}5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:{$columnCounter}5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A1:{$columnCounter}5")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle("A1:{$columnCounter}5")->getFont()->setBold(true);

        foreach ($yearlyOilSaleTransactionReportData as $serviceId => $yearlyOilSaleTransactionReportDataItem) {
            $service = Service::model()->findByPk($serviceId);
            $multiplier = $unitConversion !== null && $unitConversion->unit_from_id == $service->unit_id ? $unitConversion->multiplier : 1;
            $unitName = $unitConversion !== null && $unitConversion->unit_from_id == $service->unit_id ? $unitConversion->unitTo->name : $service->unit->name;

            $worksheet->setCellValue("A{$counter}", ++$ordinal);
            $worksheet->setCellValue("B{$counter}", CHtml::value($service, 'id'));
            $worksheet->setCellValue("C{$counter}", CHtml::value($service, 'manufacturer_code'));
            $worksheet->setCellValue("D{$counter}", $yearlyOilSaleTransactionReportDataItem['service_name']);
            $worksheet->setCellValue("E{$counter}", CHtml::value($service, 'oilSae.oilName'));
            $worksheet->setCellValue("F{$counter}", CHtml::value($service, 'brand.name') . ' - ' . CHtml::value($service, 'subBrand.name') . ' - ' . CHtml::value($service, 'subBrandSeries.name'));
            $worksheet->setCellValue("G{$counter}", CHtml::value($service, 'serviceMasterCategory.name') . ' - ' . CHtml::value($service, 'serviceSubMasterCategory.name') . ' - ' . CHtml::value($service, 'serviceSubCategory.name'));
            $worksheet->setCellValue("H{$counter}", $unitName);
            
            $invoiceTotals = array();
            $columnCounter = 'I';
            for ($month = 1; $month <= 12; $month++) {
                $invoiceOriginal = isset($yearlyOilSaleTransactionReportDataItem['totals'][$month]) ? $yearlyOilSaleTransactionReportDataItem['totals'][$month] : '0.00';
                $invoiceTotal = $multiplier * $invoiceOriginal;
                
                if ($month <= $maxMonthNum) {
                    $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceTotal);
                } else {
                    $worksheet->setCellValue("{$columnCounter}{$counter}", '');
                }
                
                $invoiceTotals[] = $invoiceTotal;
                $columnCounter++;
            }
            
            $invoiceTotalSum = array_sum($invoiceTotals);
            $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceTotalSum);
            $columnCounter++;
            $invoiceMean = $multiplier * ($invoiceTotalSum / $maxMonthNum);
            $worksheet->setCellValue("{$columnCounter}{$counter}", round($invoiceMean, 2));
            $columnCounter++;
            $invoiceMinAmount = min($invoiceTotals);
            $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceMinAmount);
            $columnCounter++;
            $invoiceMaxAmount = max($invoiceTotals);
            $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceMaxAmount);
            $columnCounter++;
            sort($invoiceTotals);
            $invoiceMedian = $multiplier * (($invoiceTotals[5] + $invoiceTotals[6]) / 2);
            $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceMedian);
            $columnCounter++;$columnCounter++;
            $quantityStockOriginal = isset($inventoryCurrentStockData[$serviceId]) ? $inventoryCurrentStockData[$serviceId] : '0.00';
            $quantityStock = $multiplier * $quantityStockOriginal;
            $worksheet->setCellValue("{$columnCounter}{$counter}", $quantityStock);
            $columnCounter++;
            $worksheet->setCellValue("{$columnCounter}{$counter}", $service->minimum_stock);
            $columnCounter++;
            $worksheet->setCellValue("{$columnCounter}{$counter}", $invoiceMedian);
            $columnCounter++;
            $worksheet->setCellValue("{$columnCounter}{$counter}", $service->minimum_stock - $quantityStock);
            $columnCounter++;
            $counter++;
        }
        
        for ($col = 'A'; $col !== 'BZ'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        ob_end_clean();
        // We'll be outputting an excel file
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="penjualan_oli_tahunan.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}