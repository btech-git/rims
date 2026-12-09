<?php

/**
 * Laporan Arus Kas (Cash Flow Statement), metode tidak langsung (indirect method).
 *
 * Built entirely from the accounting journal (JurnalUmum). Each COA is assigned to a
 * cash flow activity through its sub category's cashflow_position:
 *   - Kas          : cash & cash equivalent accounts
 *   - Laba Bersih  : profit & loss accounts (summed into net profit)
 *   - Operasional  : working capital / non-cash operating accounts
 *   - Investasi    : fixed asset & investment accounts
 *   - Pendanaan    : loans and shareholder equity
 *   - Saldo Laba   : retained earnings (dividends), shown under financing
 *
 * For every non-cash account the cash effect of the period is (credit - debit): an asset that
 * grows (net debit) consumed cash, a liability/equity that grows (net credit) provided cash.
 * Net profit is likewise (credit - debit) over the Laba Bersih accounts. Because every journal
 * balances, the total equals the change of the Kas accounts (debit - credit); any difference is
 * shown as "Selisih" together with the accounts that are not mapped yet.
 */
class CashFlowController extends Controller {

    public $layout = '//layouts/column1';

    public static $activityLabels = array(
        'Operasional' => 'AKTIVITAS OPERASIONAL',
        'Investasi' => 'AKTIVITAS INVESTASI',
        'Pendanaan' => 'AKTIVITAS PENDANAAN',
    );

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

        if (isset($_GET['ResetFilter'])) {
            $this->redirect(array('summary'));
        }

        $branchId = (isset($_GET['BranchId'])) ? $_GET['BranchId'] : '';
        $startDate = (isset($_GET['StartDate']) && $this->isValidDate($_GET['StartDate'])) ? $_GET['StartDate'] : date('Y-m-01');
        $endDate = (isset($_GET['EndDate']) && $this->isValidDate($_GET['EndDate'])) ? $_GET['EndDate'] : date('Y-m-d');
        if ($startDate > $endDate) {
            list($startDate, $endDate) = array($endDate, $startDate);
        }
        if ($startDate < AppParam::BEGINNING_TRANSACTION_DATE) {
            $startDate = AppParam::BEGINNING_TRANSACTION_DATE;
        }

        $cashFlowReportData = self::getCashFlowReportData($startDate, $endDate, $branchId);

        if (isset($_GET['SaveExcel'])) {
            $this->saveToExcel($cashFlowReportData, $startDate, $endDate, $branchId);
        }

        $this->render('summary', array(
            'cashFlowReportData' => $cashFlowReportData,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'branchId' => $branchId,
        ));
    }

    protected function isValidDate($date) {
        $dateTime = DateTime::createFromFormat('Y-m-d', $date);
        return $dateTime !== false && $dateTime->format('Y-m-d') === $date;
    }

    public static function getCashFlowReportData($startDate, $endDate, $branchId) {
        $movements = JurnalUmum::getCashFlowMovements($startDate, $endDate, $branchId);

        $data = array(
            'net_profit' => 0,
            'activities' => array('Operasional' => array(), 'Investasi' => array(), 'Pendanaan' => array()),
            'activity_totals' => array('Operasional' => 0, 'Investasi' => 0, 'Pendanaan' => 0),
            'cash_accounts' => array(),
            'cash_beginning' => 0,
            'cash_ending' => 0,
            'unmapped' => array(),
            'unmapped_total' => 0,
        );

        foreach ($movements as $row) {
            $debit = (float) $row['debit'];
            $credit = (float) $row['credit'];
            $position = $row['cashflow_position'];

            if ($position === 'Kas') {
                $beginning = (float) $row['beginning_debit'] - (float) $row['beginning_credit'];
                $ending = $beginning + $debit - $credit;
                if (round($beginning, 2) == 0 && round($ending, 2) == 0) {
                    continue;
                }
                $data['cash_accounts'][] = array(
                    'coa_id' => $row['coa_id'],
                    'code' => $row['coa_code'],
                    'name' => $row['coa_name'],
                    'beginning' => $beginning,
                    'ending' => $ending,
                );
                $data['cash_beginning'] += $beginning;
                $data['cash_ending'] += $ending;
                continue;
            }

            $amount = $credit - $debit;
            if (round($amount, 2) == 0) {
                continue;
            }

            if ($position === 'Laba Bersih') {
                $data['net_profit'] += $amount;
                continue;
            }

            $item = array(
                'coa_id' => $row['coa_id'],
                'code' => $row['coa_code'],
                'name' => $row['coa_name'],
                'position' => $position,
                'amount' => $amount,
            );

            if ($position === 'Operasional' || $position === 'Investasi') {
                $activity = $position;
            } else if ($position === 'Pendanaan' || $position === 'Saldo Laba') {
                $activity = 'Pendanaan';
            } else {
                $data['unmapped'][] = $item;
                $data['unmapped_total'] += $amount;
                continue;
            }

            $data['activities'][$activity][] = $item;
            $data['activity_totals'][$activity] += $amount;
        }

        $data['activity_totals']['Operasional'] += $data['net_profit'];
        $data['net_cash_change'] = array_sum($data['activity_totals']);
        $data['cash_ending_calculated'] = $data['cash_beginning'] + $data['net_cash_change'];
        $data['difference'] = $data['cash_ending_calculated'] - $data['cash_ending'];

        return $data;
    }

    protected function saveToExcel($data, $startDate, $endDate, $branchId) {
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $startDateString = Yii::app()->dateFormatter->format('d MMMM yyyy', $startDate);
        $endDateString = Yii::app()->dateFormatter->format('d MMMM yyyy', $endDate);

        spl_autoload_unregister(array('YiiBase', 'autoload'));
        include_once Yii::getPathOfAlias('ext.phpexcel.Classes') . DIRECTORY_SEPARATOR . 'PHPExcel.php';
        spl_autoload_register(array('YiiBase', 'autoload'));

        $objPHPExcel = new PHPExcel();

        $documentProperties = $objPHPExcel->getProperties();
        $documentProperties->setCreator('Raperind Motor');
        $documentProperties->setTitle('Laporan Arus Kas');

        $worksheet = $objPHPExcel->setActiveSheetIndex(0);
        $worksheet->setTitle('Arus Kas');

        $worksheet->mergeCells('A1:C1');
        $worksheet->mergeCells('A2:C2');
        $worksheet->mergeCells('A3:C3');
        $worksheet->getStyle('A1:C3')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1:C3')->getFont()->setBold(true);

        $branch = Branch::model()->findByPk($branchId);
        $worksheet->setCellValue('A1', 'Raperind Motor ' . ($branch === null ? '' : $branch->name));
        $worksheet->setCellValue('A2', 'Laporan Arus Kas (Metode Tidak Langsung)');
        $worksheet->setCellValue('A3', $startDateString . ' - ' . $endDateString);

        $counter = 5;
        $writeRow = function($code, $name, $amount, $bold = false) use ($worksheet, &$counter) {
            $worksheet->setCellValue("A{$counter}", $code);
            $worksheet->setCellValue("B{$counter}", $name);
            if ($amount !== null) {
                $worksheet->setCellValue("C{$counter}", round($amount, 2));
                $worksheet->getStyle("C{$counter}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00');
            }
            if ($bold) {
                $worksheet->getStyle("A{$counter}:C{$counter}")->getFont()->setBold(true);
            }
            $counter++;
        };

        foreach (self::$activityLabels as $activity => $label) {
            $writeRow('', $label, null, true);
            if ($activity === 'Operasional') {
                $writeRow('', 'Laba (Rugi) Bersih', $data['net_profit']);
                if (!empty($data['activities'][$activity])) {
                    $writeRow('', 'Penyesuaian non-kas & perubahan modal kerja:', null);
                }
            }
            foreach ($data['activities'][$activity] as $item) {
                $writeRow($item['code'], $item['name'], $item['amount']);
            }
            $writeRow('', 'Kas Bersih dari ' . ucwords(strtolower($label)), $data['activity_totals'][$activity], true);
            $counter++;
        }

        $writeRow('', 'KENAIKAN (PENURUNAN) KAS BERSIH', $data['net_cash_change'], true);
        $writeRow('', 'Kas & setara kas awal periode', $data['cash_beginning']);
        $writeRow('', 'Kas & setara kas akhir periode (perhitungan)', $data['cash_ending_calculated'], true);
        $writeRow('', 'Kas & setara kas akhir periode (buku besar)', $data['cash_ending']);
        $writeRow('', 'Selisih', $data['difference'], true);
        $counter++;

        $writeRow('', 'RINCIAN KAS & SETARA KAS', null, true);
        $worksheet->setCellValue("C{$counter}", 'Saldo Awal');
        $worksheet->setCellValue("D{$counter}", 'Saldo Akhir');
        $worksheet->getStyle("A{$counter}:D{$counter}")->getFont()->setBold(true);
        $counter++;
        foreach ($data['cash_accounts'] as $item) {
            $worksheet->setCellValue("A{$counter}", $item['code']);
            $worksheet->setCellValue("B{$counter}", $item['name']);
            $worksheet->setCellValue("C{$counter}", round($item['beginning'], 2));
            $worksheet->setCellValue("D{$counter}", round($item['ending'], 2));
            $worksheet->getStyle("C{$counter}:D{$counter}")->getNumberFormat()->setFormatCode('#,##0.00;[Red]-#,##0.00');
            $counter++;
        }

        if (!empty($data['unmapped'])) {
            $counter++;
            $writeRow('', 'AKUN BELUM DIPETAKAN KE POSISI CASHFLOW (penyebab selisih)', null, true);
            foreach ($data['unmapped'] as $item) {
                $writeRow($item['code'], $item['name'], $item['amount']);
            }
            $writeRow('', 'Total', $data['unmapped_total'], true);
        }

        foreach (array('A', 'B', 'C', 'D') as $col) {
            $worksheet->getColumnDimension($col)->setAutoSize(true);
        }

        ob_end_clean();

        header('Content-type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="laporan_arus_kas.xls"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');

        Yii::app()->end();
    }
}
