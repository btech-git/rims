<?php

class WorkOrderExpenseOverviewController extends Controller {

    public $layout = '//layouts/column1';
    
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

        $workOrderExpense = Search::bind(new WorkOrderExpenseHeader('search'), isset($_GET['WorkOrderExpenseHeader']) ? $_GET['WorkOrderExpenseHeader'] : array());
        $branchId = isset($_GET['BranchId']) ? $_GET['BranchId'] : (Yii::app()->user->checkAccess('director') || Yii::app()->user->branch_id == 6 ? '' : Yii::app()->user->branch_id);

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-d');
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $workOrderExpenseSummary = new WorkOrderExpenseSummary($workOrderExpense->search());
        $workOrderExpenseSummary->setupLoading();
        $workOrderExpenseSummary->setupPaging($pageSize, $currentPage);
        $workOrderExpenseSummary->setupSorting();
        $workOrderExpenseSummary->setupFilter($startDate, $endDate, $branchId);

        $supplier = Search::bind(new Supplier('search'), isset($_GET['Supplier']) ? $_GET['Supplier'] : array());
        $supplierDataProvider = $supplier->search();

        if (isset($_GET['ResetFilter'])) {
            $this->redirect(array('summary'));
        }
        
        if (isset($_GET['SaveExcel'])) {
            $this->saveToExcel($branchId, $workOrderExpenseSummary->dataProvider, array('startDate' => $startDate, 'endDate' => $endDate));
        }

        $this->render('summary', array(
            'workOrderExpense' => $workOrderExpense,
            'workOrderExpenseSummary' => $workOrderExpenseSummary,
            'branchId' => $branchId,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'supplier'=>$supplier,
            'supplierDataProvider'=>$supplierDataProvider,
        ));
    }

    protected function saveToExcel($branchId, $dataProvider, array $options = array()) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Sub Pekerjaan Luar');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Sub Pekerjaan Luar');

        $worksheet->mergeCells('A1:K1');
        $worksheet->mergeCells('A2:K2');
        $worksheet->mergeCells('A3:K3');
        
        $worksheet->getStyle('A1:K5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:K5')->getFont()->setBold(true);

        $branch = Branch::model()->findByPk($branchId);
        $worksheet->setCellValue('A1', 'Raperind Motor ' . CHtml::value($branch, 'name'));
        $worksheet->setCellValue('A2', 'Sub Pekerjaan Luar');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['startDate'])) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', strtotime($options['endDate'])));

        $worksheet->getStyle('A5:K5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue('A5', 'Sub Pekerjaan #');
        $worksheet->setCellValue('B5', 'Tanggal');
        $worksheet->setCellValue('C5', 'Plat #');
        $worksheet->setCellValue('D5', 'Supplier');
        $worksheet->setCellValue('E5', 'WO #');
        $worksheet->setCellValue('F5', 'Tanggal WO');
        $worksheet->setCellValue('G5', 'Invoice #');
        $worksheet->setCellValue('H5', 'Tanggal Invoice');
        $worksheet->setCellValue('I5', 'Payment Out #');
        $worksheet->setCellValue('J5', 'Tanggal Payment');
        $worksheet->setCellValue('K5', 'Tagih?');

        $worksheet->getStyle('A5:K5')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $counter = 6;
        foreach ($dataProvider->data as $header) {
            $invoiceHeader = InvoiceHeader::model()->findByAttributes(array(
                'registration_transaction_id' => $header->registration_transaction_id,
                'user_id_cancelled' => null,
            ));
            $worksheet->setCellValue("A{$counter}", CHtml::value($header, 'transaction_number'));
            $worksheet->setCellValue("B{$counter}", CHtml::value($header, 'transaction_date'));
            $worksheet->setCellValue("C{$counter}", CHtml::value($header, 'registrationTransaction.vehicle.plate_number'));
            $worksheet->setCellValue("D{$counter}", CHtml::value($header, 'supplier.name'));
            $worksheet->setCellValue("E{$counter}", CHtml::value($header, 'registrationTransaction.work_order_number'));
            $worksheet->setCellValue("F{$counter}", CHtml::value($header, 'registrationTransaction.work_order_date'));
            $worksheet->setCellValue("G{$counter}", CHtml::value($invoiceHeader, 'invoice_number'));
            $worksheet->setCellValue("H{$counter}", empty($invoiceHeader) ? '' : CHtml::value($invoiceHeader, 'invoice_date'));
            $worksheet->setCellValue("I{$counter}", CHtml::value($header, 'paymentNumberLists'));
            $worksheet->setCellValue("J{$counter}", CHtml::value($header, 'paymentDateLists'));
            $worksheet->setCellValue("K{$counter}", empty($invoiceHeader) ? '' : $invoiceHeader->is_sent_to_customer == 1 ? 'Sudah' : 'Belum');

            $counter++;
        }

        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }
        
        ob_end_clean();
        // We'll be outputting an excel file
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="sub_pekerjaan_luar.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}