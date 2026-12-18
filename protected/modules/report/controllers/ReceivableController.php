<?php

class ReceivableController extends Controller {

    public $layout = '//layouts/column1';
    
    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('customerUnpaidInvoiceReport'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';
        $branchId = (isset($_GET['BranchId'])) ? $_GET['BranchId'] : (Yii::app()->user->checkAccess('director') || Yii::app()->user->branch_id == 6 ? '' : Yii::app()->user->branch_id);
        $customerId = (isset($_GET['CustomerId'])) ? $_GET['CustomerId'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        $tabIndex = (isset($_GET['TabIndex'])) ? $_GET['TabIndex'] : 0;
        
        if (isset($_GET['ResetFilter'])) {
            $pageSize = '';
            $currentPage = '';
            $currentSort = '';
            $branchId = '';
            $customerId = '';
            $endDate = date('Y-m-d');
        }
        
        $customer = Search::bind(new Customer('search'), isset($_GET['Customer']) ? $_GET['Customer'] : array());
        $customerDataProvider = $customer->search();
        $customerDataProvider->pagination->pageVar = 'page_dialog';
        
        $receivableCompanySummary = new ReceivableSummary($customer->search());
        $receivableCompanySummary->setupLoading();
        $receivableCompanySummary->setupPaging($pageSize, $currentPage);
        $receivableCompanySummary->setupSorting();
        $receivableCompanySummary->setupFilterCompany(array(
            'endDate' => $endDate,
            'branchId' => $branchId,
            'customerId' => $customerId,
        ));
        
        $customerCompanyIds = array_map(function($customer) { return $customer->id; }, $receivableCompanySummary->dataProvider->data);
        $receivableCompanyReport = InvoiceHeader::getReceivableCompanyReport($endDate, $branchId, $customerCompanyIds);
        $invoiceHeaderCompanyIds = array_map(function($receivableCompanyReportItem) { return $receivableCompanyReportItem['id']; }, $receivableCompanyReport);
        $receivableCompanyPaymentReport = PaymentInDetail::getReceivableCompanyPaymentReport($endDate, $invoiceHeaderCompanyIds);
        
        $receivableCompanyReportData = array();
        foreach ($receivableCompanyReport as $receivableCompanyReportItem) {
            if (!isset($receivableCompanyReportData[$receivableCompanyReportItem['customer_id']])) {
                $receivableCompanyReportData[$receivableCompanyReportItem['customer_id']] = array();
            }
            $receivableCompanyReportData[$receivableCompanyReportItem['customer_id']][] = $receivableCompanyReportItem;
        }
        
        $receivableCompanyPaymentReportData = array();
        foreach ($receivableCompanyPaymentReport as $receivableCompanyPaymentReportItem) {
            $receivableCompanyPaymentReportData[$receivableCompanyPaymentReportItem['invoice_header_id']] = $receivableCompanyPaymentReportItem['payment_amount'];
        }
        
        $receivableIndividualSummary = new ReceivableSummary($customer->search());
        $receivableIndividualSummary->setupLoading();
        $receivableIndividualSummary->setupPaging($pageSize, $currentPage);
        $receivableIndividualSummary->setupSorting();
        $receivableIndividualSummary->setupFilterIndividual(array(
            'endDate' => $endDate,
            'branchId' => $branchId,
            'customerId' => $customerId,
        ));
        
        $customerIndividualIds = array_map(function($customer) { return $customer->id; }, $receivableIndividualSummary->dataProvider->data);
        $receivableIndividualReport = InvoiceHeader::getReceivableIndividualReport($endDate, $branchId, $customerIndividualIds);
        $invoiceHeaderIndividualIds = array_map(function($receivableIndividualReportItem) { return $receivableIndividualReportItem['id']; }, $receivableIndividualReport);
        $receivableIndividualPaymentReport = PaymentInDetail::getReceivableIndividualPaymentReport($endDate, $invoiceHeaderIndividualIds);
        
        $receivableIndividualReportData = array();
        foreach ($receivableIndividualReport as $receivableIndividualReportItem) {
            if (!isset($receivableIndividualReportData[$receivableIndividualReportItem['customer_id']])) {
                $receivableIndividualReportData[$receivableIndividualReportItem['customer_id']] = array();
            }
            $receivableIndividualReportData[$receivableIndividualReportItem['customer_id']][] = $receivableIndividualReportItem;
        }
        
        $receivableIndividualPaymentReportData = array();
        foreach ($receivableIndividualPaymentReport as $receivableIndividualPaymentReportItem) {
            $receivableIndividualPaymentReportData[$receivableIndividualPaymentReportItem['invoice_header_id']] = $receivableIndividualPaymentReportItem['payment_amount'];
        }
        
        if (isset($_GET['SaveExcel'])) {
            $this->saveToExcel(
                $receivableCompanySummary, 
                $receivableCompanyReportData, 
                $receivableCompanyPaymentReportData, 
                $receivableIndividualSummary, 
                $receivableIndividualReportData, 
                $receivableIndividualPaymentReportData, 
                $endDate
            );
        }

        $this->render('summary', array(
            'receivableCompanySummary' => $receivableCompanySummary,
            'receivableCompanyReportData' => $receivableCompanyReportData,
            'receivableCompanyPaymentReportData' => $receivableCompanyPaymentReportData,
            'receivableIndividualSummary' => $receivableIndividualSummary,
            'receivableIndividualReportData' => $receivableIndividualReportData,
            'receivableIndividualPaymentReportData' => $receivableIndividualPaymentReportData,
            'customer' => $customer,
            'customerDataProvider' => $customerDataProvider,
            'customerId' => $customerId,
            'branchId' => $branchId,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
            'currentPage' => $currentPage,
            'tabIndex' => $tabIndex,
        ));
    }

    public function actionTransactionInfo($invoiceId, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $startDate = AppParam::BEGINNING_TRANSACTION_DATE;
        $invoiceHeader = InvoiceHeader::model()->find(array(
            'condition' => 't.invoice_date BETWEEN :start_date AND :end_date AND t.id = :invoice_id AND t.user_id_cancelled IS NULL',
            'params' => array(
                ':start_date' => $startDate,
                ':end_date' => $endDate,
                ':invoice_id' => $invoiceId,
            )
        ));
        $paymentInDetails = PaymentInDetail::model()->with('paymentIn')->findAll(array(
            'condition' => 't.invoice_header_id = :invoice_id AND paymentIn.payment_date BETWEEN :start_date AND :end_date AND paymentIn.user_id_cancelled IS NULL',
            'params' => array(
                ':start_date' => $startDate,
                ':end_date' => $endDate,
                ':invoice_id' => $invoiceId,
            )
        ));
        
//        if (isset($_GET['SaveExcelDetail'])) {
//            $this->saveToExcelDetailTransaction($dataProvider, $endDate, $customer);
//        }

        $this->render('transactionInfo', array(
            'invoiceHeader' => $invoiceHeader,
            'paymentInDetails' => $paymentInDetails,
            'endDate' => $endDate,
        ));
    }

    public function actionAjaxJsonCustomer() {
        if (Yii::app()->request->isAjaxRequest) {
            $customerId = (isset($_POST['CustomerId'])) ? $_POST['CustomerId'] : '';
            $customer = Customer::model()->findByPk($customerId);

            $object = array(
                'customer_id' => CHtml::value($customer, 'id'),
                'customer_name' => CHtml::value($customer, 'name'),
            );
            echo CJSON::encode($object);
        }
    }

    protected function saveToExcel($receivableCompanySummary, $receivableCompanyReportData, $receivableCompanyPaymentReportData, $receivableIndividualSummary, $receivableIndividualReportData, $receivableIndividualPaymentReportData, $endDate) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Faktur Belum Lunas Customer');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Faktur Belum Lunas Customer');

        $worksheet->mergeCells('A1:U1');
        $worksheet->mergeCells('A2:U2');
        $worksheet->mergeCells('A3:U3');
        
        $worksheet->getStyle('A1:U5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:U5')->getFont()->setBold(true);
        
        $worksheet->setCellValue('A1', 'Raperind Motor ');
        $worksheet->setCellValue('A2', 'Faktur Belum Lunas Customer');
        $worksheet->setCellValue('A3', 'Per Tanggal ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $worksheet->getStyle("A5:U5")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle("A5:U5")->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        
        $worksheet->setCellValue('A5', 'Name');
        $worksheet->setCellValue('B5', 'Type');
        $worksheet->setCellValue('C5', 'Akun');
        $worksheet->setCellValue('D5', 'Tanggal');
        $worksheet->setCellValue('E5', 'Faktur #');
        $worksheet->setCellValue('F5', 'Rekap #');
        $worksheet->setCellValue('G5', 'Resi Kirim #');
        $worksheet->setCellValue('H5', 'Plat #');
        $worksheet->setCellValue('I5', 'Kendaraan');
        $worksheet->setCellValue('J5', 'Parts (Rp)');
        $worksheet->setCellValue('K5', 'Jasa (Rp)');
        $worksheet->setCellValue('L5', 'DPP Parts');
        $worksheet->setCellValue('M5', 'DPP Jasa');
        $worksheet->setCellValue('N5', 'Total DPP');
        $worksheet->setCellValue('O5', 'Ppn');
        $worksheet->setCellValue('P5', 'Pph');
        $worksheet->setCellValue('Q5', 'Grand Total');
        $worksheet->setCellValue('R5', 'Payment');
        $worksheet->setCellValue('S5', 'Remaining');
        $worksheet->setCellValue('T5', 'Jatuh Tempo');
        $worksheet->setCellValue('U5', 'Umur (hari)');
       
        $counter = 6;
        $totalRevenue = '0.00';
        $totalPayment = '0.00';
        $totalReceivable = '0.00';
        
        foreach ($receivableCompanySummary->dataProvider->data as $customer) {
            foreach ($receivableCompanyReportData[$customer->id] as $receivableReportItem) {
                $revenue = $receivableReportItem['invoice_amount'];
                $saleReceiptDetail = SaleReceiptDetail::model()->findByAttributes(array('invoice_header_id' => $receivableReportItem['id']));
                $paymentAmount = isset($receivableCompanyPaymentReportData[$receivableReportItem['id']]) ? $receivableCompanyPaymentReportData[$receivableReportItem['id']] : '0.00';
                $paymentLeft = round($revenue - $paymentAmount, 2);
                $agingDays = date_diff(date_create($receivableReportItem['due_date']), date_create(date('Y-m-d')));
                
                $worksheet->setCellValue("A{$counter}", CHtml::value($customer, 'name'));
                $worksheet->setCellValue("B{$counter}", CHtml::value($customer, 'customer_type'));
                $worksheet->setCellValue("C{$counter}", CHtml::value($customer, 'coa.name'));
                $worksheet->setCellValue("D{$counter}", $receivableReportItem['invoice_date']);
                $worksheet->setCellValue("E{$counter}", $receivableReportItem['invoice_number']);
                $worksheet->setCellValue("F{$counter}", CHtml::value($saleReceiptDetail, 'saleReceiptHeader.transaction_number'));
                $worksheet->setCellValue("G{$counter}", CHtml::value($saleReceiptDetail, 'saleReceiptHeader.delivery_receipt_number'));
                $worksheet->setCellValue("H{$counter}", $receivableReportItem['plate_number']);
                $worksheet->setCellValue("I{$counter}", $receivableReportItem['car_make'] . ' - ' . $receivableReportItem['car_model'] . ' - ' . $receivableReportItem['car_sub_model']);
                $worksheet->setCellValue("J{$counter}", $receivableReportItem['product_price_after_tax']);
                $worksheet->setCellValue("K{$counter}", $receivableReportItem['service_price_after_tax']);
                $worksheet->setCellValue("L{$counter}", $receivableReportItem['product_price']);
                $worksheet->setCellValue("M{$counter}", $receivableReportItem['service_price']);
                $worksheet->setCellValue("N{$counter}", $receivableReportItem['subtotal']);
                $worksheet->setCellValue("O{$counter}", $receivableReportItem['ppn_total']);
                $worksheet->setCellValue("P{$counter}", $receivableReportItem['pph_total']);
                $worksheet->setCellValue("Q{$counter}", $revenue);
                $worksheet->setCellValue("R{$counter}", $paymentAmount);
                $worksheet->setCellValue("S{$counter}", $paymentLeft);
                $worksheet->setCellValue("T{$counter}", $receivableReportItem['due_date']);
                $worksheet->setCellValue("U{$counter}", $agingDays->format("%a days"));
                
                $totalRevenue += $revenue;
                $totalPayment += $paymentAmount;
                $totalReceivable += $paymentLeft;
                $counter++;
            }
        }
        
        foreach ($receivableIndividualSummary->dataProvider->data as $customer) {
            foreach ($receivableIndividualReportData[$customer->id] as $receivableReportItem) {
                $revenue = $receivableReportItem['invoice_amount'];
                $saleReceiptDetail = SaleReceiptDetail::model()->findByAttributes(array('invoice_header_id' => $receivableReportItem['id']));
                $paymentAmount = isset($receivableIndividualPaymentReportData[$receivableReportItem['id']]) ? $receivableIndividualPaymentReportData[$receivableReportItem['id']] : '0.00';
                $paymentLeft = round($revenue - $paymentAmount, 2);
                $agingDays = date_diff(date_create($receivableReportItem['due_date']), date_create(date('Y-m-d')));
                
                $worksheet->setCellValue("A{$counter}", CHtml::value($customer, 'name'));
                $worksheet->setCellValue("B{$counter}", CHtml::value($customer, 'customer_type'));
                $worksheet->setCellValue("C{$counter}", CHtml::value($customer, 'coa.name'));
                $worksheet->setCellValue("D{$counter}", $receivableReportItem['invoice_date']);
                $worksheet->setCellValue("E{$counter}", $receivableReportItem['invoice_number']);
                $worksheet->setCellValue("F{$counter}", CHtml::value($saleReceiptDetail, 'saleReceiptHeader.transaction_number'));
                $worksheet->setCellValue("G{$counter}", CHtml::value($saleReceiptDetail, 'saleReceiptHeader.delivery_receipt_number'));
                $worksheet->setCellValue("H{$counter}", $receivableReportItem['plate_number']);
                $worksheet->setCellValue("I{$counter}", $receivableReportItem['car_make'] . ' - ' . $receivableReportItem['car_model'] . ' - ' . $receivableReportItem['car_sub_model']);
                $worksheet->setCellValue("J{$counter}", $receivableReportItem['product_price_after_tax']);
                $worksheet->setCellValue("K{$counter}", $receivableReportItem['service_price_after_tax']);
                $worksheet->setCellValue("L{$counter}", $receivableReportItem['product_price']);
                $worksheet->setCellValue("M{$counter}", $receivableReportItem['service_price']);
                $worksheet->setCellValue("N{$counter}", $receivableReportItem['subtotal']);
                $worksheet->setCellValue("O{$counter}", $receivableReportItem['ppn_total']);
                $worksheet->setCellValue("P{$counter}", $receivableReportItem['pph_total']);
                $worksheet->setCellValue("Q{$counter}", $revenue);
                $worksheet->setCellValue("R{$counter}", $paymentAmount);
                $worksheet->setCellValue("S{$counter}", $paymentLeft);
                $worksheet->setCellValue("T{$counter}", $receivableReportItem['due_date']);
                $worksheet->setCellValue("U{$counter}", $agingDays->format("%a days"));
                
                $totalRevenue += $revenue;
                $totalPayment += $paymentAmount;
                $totalReceivable += $paymentLeft;
                $counter++;
            }
        }
        
        $worksheet->getStyle("A{$counter}:U{$counter}")->getFont()->setBold(true);
        $worksheet->getStyle("A{$counter}:U{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $worksheet->setCellValue("P{$counter}", 'Grand Total');
        $worksheet->setCellValue("Q{$counter}", $totalRevenue);
        $worksheet->setCellValue("R{$counter}", $totalPayment);
        $worksheet->setCellValue("S{$counter}", $totalReceivable);
        
        for ($col = 'A'; $col !== 'Z'; $col++) {
            $objPHPExcel->getActiveSheet()
            ->getColumnDimension($col)
            ->setAutoSize(true);
        }

        ob_end_clean();
        // We'll be outputting an excel file
        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="faktur_belum_lunas_customer.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }

}
