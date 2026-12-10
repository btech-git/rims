<?php

/**
 * Kertas Kerja (working sheet) behind the cash flow statement (Laporan Arus Kas).
 *
 * Uses the same journal query (JurnalUmum::getCashFlowMovements), the same date/branch rules
 * and the same Posisi Cashflow mapping as CashFlowController, so every subtotal here can be
 * traced to a line of the cash flow report:
 *   - Pengaruh Kas of a non-cash account = credit - debit of the period
 *     (Laba Bersih accounts roll up into net profit under Operasional)
 *   - Saldo Laba is reported under Pendanaan
 *   - accounts without a Posisi Cashflow are listed as "Belum Dipetakan" (cause of "Selisih")
 *   - Kas accounts show the actual change in cash (debit - credit), which the activities must explain
 */
class WorkingSheetController extends Controller {

    const UNMAPPED = 'Belum Dipetakan';

    public static $activityLabels = array(
        'Operasional' => 'Aktivitas Operasional',
        'Investasi' => 'Aktivitas Investasi',
        'Pendanaan' => 'Aktivitas Pendanaan',
        self::UNMAPPED => 'Belum Dipetakan ke Posisi Cashflow',
        'Kas' => 'Kas & Setara Kas',
    );

    public static $cashflowPositionList = array(
        'Kas' => 'Kas',
        'Laba Bersih' => 'Laba Bersih',
        'Operasional' => 'Operasional',
        'Investasi' => 'Investasi',
        'Pendanaan' => 'Pendanaan',
        'Saldo Laba' => 'Saldo Laba',
        self::UNMAPPED => '(Belum Dipetakan)',
    );

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary' || $filterChain->action->id === 'jurnalTransaction') {
            if (!(Yii::app()->user->checkAccess('director'))) {
                $this->redirect(array('/site/login'));
            }
        }

        $filterChain->run();
    }

    public function actionSummary() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        if (isset($_GET['ResetFilter'])) {
            $this->redirect(array('summary'));
        }

        list($startDate, $endDate) = $this->getDateRange(date('Y-m-01'), date('Y-m-d'));
        $branchId = (isset($_GET['BranchId'])) ? $_GET['BranchId'] : '';
        $cashflowPosition = (isset($_GET['CashflowPosition'])) ? $_GET['CashflowPosition'] : '';
        $coaCategoryId = (isset($_GET['CoaCategoryId'])) ? $_GET['CoaCategoryId'] : '';
        $coaSubCategoryId = (isset($_GET['CoaSubCategoryId'])) ? $_GET['CoaSubCategoryId'] : '';

        $workingSheetReportData = self::getWorkingSheetReportData($startDate, $endDate, $branchId, $cashflowPosition, $coaCategoryId, $coaSubCategoryId);

        if (isset($_GET['SaveExcel'])) {
            $this->saveToExcel($workingSheetReportData, $startDate, $endDate, $branchId);
        }

        $this->render('summary', array(
            'workingSheetReportData' => $workingSheetReportData,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'branchId' => $branchId,
            'coaCategoryId' => $coaCategoryId,
            'coaSubCategoryId' => $coaSubCategoryId,
            'cashflowPosition' => $cashflowPosition,
        ));
    }

    public function actionJurnalTransaction() {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $jurnalUmum = new JurnalUmum('search');

        $coaCode = (isset($_GET['CoaCode'])) ? $_GET['CoaCode'] : '';
        $branchId = (isset($_GET['BranchId'])) ? $_GET['BranchId'] : '';
        list($startDate, $endDate) = $this->getDateRange(date('Y-m-d'), date('Y-m-d'));

        $workingSheetSummary = new WorkingSheetSummary($jurnalUmum->search());
        $workingSheetSummary->setupLoading();
        $workingSheetSummary->setupPaging(5000, 1);
        $workingSheetSummary->setupSorting();
        $workingSheetSummary->setupFilter($startDate, $endDate, $coaCode, $branchId);

        $this->render('jurnalTransaction', array(
            'workingSheetSummary' => $workingSheetSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'coaCode' => $coaCode,
            'branchId' => $branchId,
        ));
    }

    /**
     * Same date rules as the cash flow report: valid Y-m-d only, swapped when reversed,
     * and never before AppParam::BEGINNING_TRANSACTION_DATE.
     */
    protected function getDateRange($defaultStartDate, $defaultEndDate) {
        $startDate = (isset($_GET['StartDate']) && $this->isValidDate($_GET['StartDate'])) ? $_GET['StartDate'] : $defaultStartDate;
        $endDate = (isset($_GET['EndDate']) && $this->isValidDate($_GET['EndDate'])) ? $_GET['EndDate'] : $defaultEndDate;
        if ($startDate > $endDate) {
            list($startDate, $endDate) = array($endDate, $startDate);
        }
        if ($startDate < AppParam::BEGINNING_TRANSACTION_DATE) {
            $startDate = AppParam::BEGINNING_TRANSACTION_DATE;
        }

        return array($startDate, $endDate);
    }

    protected function isValidDate($date) {
        $dateTime = DateTime::createFromFormat('Y-m-d', $date);
        return $dateTime !== false && $dateTime->format('Y-m-d') === $date;
    }

    public static function getActivity($cashflowPosition) {
        if ($cashflowPosition === 'Kas') {
            return 'Kas';
        } else if ($cashflowPosition === 'Laba Bersih' || $cashflowPosition === 'Operasional') {
            return 'Operasional';
        } else if ($cashflowPosition === 'Investasi') {
            return 'Investasi';
        } else if ($cashflowPosition === 'Pendanaan' || $cashflowPosition === 'Saldo Laba') {
            return 'Pendanaan';
        }

        return self::UNMAPPED;
    }

    /**
     * Returns the rows grouped by cash flow activity (filtered for display) and a
     * reconciliation over ALL accounts that equals the cash flow report for the same
     * date range and branch.
     */
    public static function getWorkingSheetReportData($startDate, $endDate, $branchId, $cashflowPosition, $coaCategoryId, $coaSubCategoryId) {
        $movements = JurnalUmum::getCashFlowMovements($startDate, $endDate, $branchId);

        $coaIds = array();
        foreach ($movements as $row) {
            $coaIds[] = $row['coa_id'];
        }
        $coas = array();
        if (!empty($coaIds)) {
            foreach (Coa::model()->with('coaCategory', 'coaSubCategory')->findAllByPk($coaIds) as $coa) {
                $coas[$coa->id] = $coa;
            }
        }

        $data = array(
            'groups' => array(),
            'group_totals' => array(),
            'row_count' => 0,
            'is_filtered' => !empty($cashflowPosition) || !empty($coaCategoryId) || !empty($coaSubCategoryId),
            'net_profit' => 0,
            'activity_totals' => array('Operasional' => 0, 'Investasi' => 0, 'Pendanaan' => 0),
            'unmapped_total' => 0,
            'cash_beginning' => 0,
            'cash_ending' => 0,
        );
        foreach (self::$activityLabels as $activity => $label) {
            $data['groups'][$activity] = array();
            $data['group_totals'][$activity] = array('beginning' => 0, 'debit' => 0, 'credit' => 0, 'ending' => 0, 'cash_effect' => 0, 'profit' => 0);
        }

        foreach ($movements as $row) {
            $position = $row['cashflow_position'];
            $activity = self::getActivity($position);
            $beginningDebit = (float) $row['beginning_debit'];
            $beginningCredit = (float) $row['beginning_credit'];
            $debit = (float) $row['debit'];
            $credit = (float) $row['credit'];

            // Reconciliation over all accounts, same rules as CashFlowController::getCashFlowReportData()
            if ($activity === 'Kas') {
                $cashBeginning = $beginningDebit - $beginningCredit;
                $data['cash_beginning'] += $cashBeginning;
                $data['cash_ending'] += $cashBeginning + $debit - $credit;
                $cashEffect = $debit - $credit;
            } else {
                $cashEffect = $credit - $debit;
                if (round($cashEffect, 2) != 0) {
                    if ($position === 'Laba Bersih') {
                        $data['net_profit'] += $cashEffect;
                    } else if ($activity === self::UNMAPPED) {
                        $data['unmapped_total'] += $cashEffect;
                    } else {
                        $data['activity_totals'][$activity] += $cashEffect;
                    }
                }
            }

            // Display rows (filters apply here only)
            $coa = isset($coas[$row['coa_id']]) ? $coas[$row['coa_id']] : null;
            if ($coa === null) {
                continue;
            }
            if (!empty($cashflowPosition) && $cashflowPosition !== ($activity === self::UNMAPPED ? self::UNMAPPED : $position)) {
                continue;
            }
            if (!empty($coaCategoryId) && $coa->coa_category_id != $coaCategoryId) {
                continue;
            }
            if (!empty($coaSubCategoryId) && $coa->coa_sub_category_id != $coaSubCategoryId) {
                continue;
            }

            // Balances follow the account's normal balance. Profit & loss accounts show the period only.
            $sign = ($row['normal_balance'] === 'Kredit') ? -1 : 1;
            $beginning = ($position === 'Laba Bersih') ? 0 : $sign * ($beginningDebit - $beginningCredit);
            $ending = $beginning + $sign * ($debit - $credit);
            $profit = ($position === 'Laba Bersih') ? $credit - $debit : 0;

            if (round($beginning, 2) == 0 && round($debit, 2) == 0 && round($credit, 2) == 0) {
                continue;
            }

            $item = array(
                'coa' => $coa,
                'position' => $position,
                'activity' => $activity,
                'beginning' => $beginning,
                'debit' => $debit,
                'credit' => $credit,
                'ending' => $ending,
                'cash_effect' => $cashEffect,
                'profit' => $profit,
            );
            $data['groups'][$activity][] = $item;
            foreach ($data['group_totals'][$activity] as $key => $value) {
                $data['group_totals'][$activity][$key] = $value + $item[$key];
            }
            $data['row_count']++;
        }

        $data['activity_totals']['Operasional'] += $data['net_profit'];
        $data['net_cash_change'] = array_sum($data['activity_totals']);
        $data['cash_ending_calculated'] = $data['cash_beginning'] + $data['net_cash_change'];
        $data['difference'] = $data['cash_ending_calculated'] - $data['cash_ending'];

        return $data;
    }

    /**
     * Reconciliation lines shared by the screen and the Excel export.
     */
    public static function getReconciliationLines($data) {
        return array(
            array('Laba (Rugi) Bersih', $data['net_profit'], false),
            array('Kas Bersih dari Aktivitas Operasional', $data['activity_totals']['Operasional'], true),
            array('Kas Bersih dari Aktivitas Investasi', $data['activity_totals']['Investasi'], true),
            array('Kas Bersih dari Aktivitas Pendanaan', $data['activity_totals']['Pendanaan'], true),
            array('KENAIKAN (PENURUNAN) KAS BERSIH', $data['net_cash_change'], true),
            array('Kas & setara kas awal periode', $data['cash_beginning'], false),
            array('Kas & setara kas akhir periode (perhitungan)', $data['cash_ending_calculated'], true),
            array('Kas & setara kas akhir periode (buku besar)', $data['cash_ending'], false),
            array('Selisih', $data['difference'], true),
            array('Akun belum dipetakan (penyebab selisih)', $data['unmapped_total'], false),
        );
    }

    protected function saveToExcel($data, $startDate, $endDate, $branchId) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Kertas Kerja');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Kertas Kerja');

        $worksheet->mergeCells('A1:M1');
        $worksheet->mergeCells('A2:M2');
        $worksheet->mergeCells('A3:M3');
        $worksheet->getStyle('A1:M5')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:M5')->getFont()->setBold(true);

        $branch = Branch::model()->findByPk($branchId);
        $worksheet->setCellValue('A1', 'Raperind Motor ' . ($branch === null ? '' : $branch->name));
        $worksheet->setCellValue('A2', 'Kertas Kerja Arus Kas');
        $worksheet->setCellValue('A3', Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate) . ' - ' . Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate));

        $headers = array('Kode', 'Nama Akun', 'Category', 'Sub Category', 'Normal Balance', 'Pos Arus Kas', 'Aktivitas', 'Saldo Awal', 'Debit', 'Kredit', 'Saldo Akhir', 'Pengaruh Kas', 'Kontribusi Laba');
        $col = 'A';
        foreach ($headers as $header) {
            $worksheet->setCellValue("{$col}5", $header);
            $col++;
        }
        $worksheet->getStyle('A5:M5')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);
        $worksheet->getStyle('A5:M5')->getBorders()->getBottom()->setBorderStyle(PHPExcel_Style_Border::BORDER_THICK);

        $numberFormat = '#,##0.00;[Red]-#,##0.00';
        $amountKeys = array('H' => 'beginning', 'I' => 'debit', 'J' => 'credit', 'K' => 'ending', 'L' => 'cash_effect', 'M' => 'profit');
        $counter = 6;

        foreach (self::$activityLabels as $activity => $label) {
            if (empty($data['groups'][$activity])) {
                continue;
            }
            $worksheet->setCellValue("A{$counter}", strtoupper($label));
            $worksheet->getStyle("A{$counter}")->getFont()->setBold(true);
            $counter++;

            foreach ($data['groups'][$activity] as $item) {
                $coa = $item['coa'];
                $worksheet->setCellValueExplicit("A{$counter}", CHtml::value($coa, 'code'), PHPExcel_Cell_DataType::TYPE_STRING);
                $worksheet->setCellValue("B{$counter}", CHtml::value($coa, 'name'));
                $worksheet->setCellValue("C{$counter}", CHtml::value($coa, 'coaCategory.name'));
                $worksheet->setCellValue("D{$counter}", CHtml::value($coa, 'coaSubCategory.name'));
                $worksheet->setCellValue("E{$counter}", CHtml::value($coa, 'normal_balance'));
                $worksheet->setCellValue("F{$counter}", $item['position'] === null ? '-' : $item['position']);
                $worksheet->setCellValue("G{$counter}", $activity);
                foreach ($amountKeys as $amountCol => $key) {
                    $worksheet->setCellValue("{$amountCol}{$counter}", round($item[$key], 2));
                }
                $worksheet->getStyle("H{$counter}:M{$counter}")->getNumberFormat()->setFormatCode($numberFormat);
                $counter++;
            }

            $worksheet->setCellValue("B{$counter}", 'Total ' . $label);
            foreach ($amountKeys as $amountCol => $key) {
                if ($key !== 'beginning' && $key !== 'ending') {
                    $worksheet->setCellValue("{$amountCol}{$counter}", round($data['group_totals'][$activity][$key], 2));
                }
            }
            $worksheet->getStyle("A{$counter}:M{$counter}")->getFont()->setBold(true);
            $worksheet->getStyle("A{$counter}:M{$counter}")->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
            $worksheet->getStyle("H{$counter}:M{$counter}")->getNumberFormat()->setFormatCode($numberFormat);
            $counter += 2;
        }

        $worksheet->setCellValue("A{$counter}", 'REKONSILIASI KE LAPORAN ARUS KAS' . ($data['is_filtered'] ? ' (semua akun, tanpa filter Posisi/Category/Sub Category)' : ''));
        $worksheet->getStyle("A{$counter}")->getFont()->setBold(true);
        $counter++;
        foreach (self::getReconciliationLines($data) as $line) {
            $worksheet->setCellValue("B{$counter}", $line[0]);
            $worksheet->setCellValue("L{$counter}", round($line[1], 2));
            $worksheet->getStyle("L{$counter}")->getNumberFormat()->setFormatCode($numberFormat);
            if ($line[2]) {
                $worksheet->getStyle("A{$counter}:M{$counter}")->getFont()->setBold(true);
            }
            $counter++;
        }

        foreach (range('A', 'M') as $columnName) {
            $worksheet->getColumnDimension($columnName)->setAutoSize(true);
        }

        ob_end_clean();

        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="kertas_kerja.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}
