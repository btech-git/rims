<?php

/**
 * Builds the data for the balance sheet reports (Neraca Induk and Neraca Standar).
 *
 * - Balance sheet accounts are shown as of the end date (all journals since
 *   AppParam::BEGINNING_TRANSACTION_DATE), not only the movement inside the period.
 * - Each account is signed by the section it belongs to (assets: debit - credit,
 *   liabilities and equity: credit - debit), so contra accounts such as accumulated
 *   depreciation reduce their section total whatever normal balance they are set to.
 * - Net profit of the period is added to the current year profit account (303.00.001)
 *   instead of replacing what is posted there, and profit/loss from before the start date
 *   that has not been closed to equity is shown as its own equity line.
 * - Totals and the difference between assets and liabilities + equity are computed from
 *   every journal line, and accounts that cannot be placed in the tree are listed.
 */
class BalanceSheetReportBuilder extends CComponent {

    const CURRENT_PROFIT_COA_CODE = '303.00.001';
    const PRIOR_PROFIT_ROW_CODE = '303.00.001*';

    public static function build($startDate, $endDate, $branchId) {
        $balanceSheetCoaReport = Coa::getBalanceSheetCoaReport();
        $balanceSheetPositionReport = JurnalUmum::getBalanceSheetPositionReport($endDate, $branchId);

        $netProfit = JurnalUmum::getNetProfitAmount($startDate, $endDate, $branchId);
        $priorProfit = '0.00';
        if ($startDate > AppParam::BEGINNING_TRANSACTION_DATE) {
            $dayBeforeStart = date('Y-m-d', strtotime($startDate . ' -1 day'));
            $priorProfit = JurnalUmum::getNetProfitAmount(AppParam::BEGINNING_TRANSACTION_DATE, $dayBeforeStart, $branchId);
        }

        $reportData = array();
        foreach ($balanceSheetCoaReport as $item) {
            $reportData[$item['code']] = array(
                'id' => $item['id'],
                'name' => $item['name'],
                'parent_code' => $item['parent_code'],
                'node_type' => isset($item['node_type']) ? $item['node_type'] : 'account',
                'level' => 1,
            );
        }
        foreach ($reportData as $code => $item) {
            $currentCode = $code;
            $guard = 0;
            while (isset($reportData[$currentCode]) && $reportData[$currentCode]['parent_code'] !== null && $guard++ < 20) {
                $reportData[$code]['level']++;
                $currentCode = $reportData[$currentCode]['parent_code'];
            }
        }

        $totals = array('1' => 0, '2' => 0, '3' => 0);
        $unmappedAccounts = array();
        foreach ($balanceSheetPositionReport as $item) {
            $code = (string) $item['coa_code'];
            $section = substr($code, 0, 1);
            $balance = $section === '1' ? $item['debit_total'] - $item['credit_total'] : $item['credit_total'] - $item['debit_total'];

            if (isset($totals[$section])) {
                $totals[$section] += $balance;
            }

            if (self::isMappedAccount($reportData, $code)) {
                $reportData[$code]['balance'] = $balance;
            } else if (round($balance, 2) != 0) {
                $unmappedAccounts[$code] = array('name' => $item['coa_name'], 'balance' => $balance);
            }
        }

        // Accounts with no path to a category cannot be rendered; keep them out of the tree (they are listed instead).
        $unrenderableCodes = array();
        foreach ($reportData as $code => $item) {
            if ($item['node_type'] === 'account' && !self::isMappedAccount($reportData, $code)) {
                $unrenderableCodes[] = $code;
            }
        }
        foreach ($unrenderableCodes as $code) {
            unset($reportData[$code]);
        }

        $totals['3'] += $netProfit + $priorProfit;

        $missingProfitAccount = !isset($reportData[self::CURRENT_PROFIT_COA_CODE]);
        if (!$missingProfitAccount) {
            $currentProfitItem = $reportData[self::CURRENT_PROFIT_COA_CODE];
            $currentBalance = isset($currentProfitItem['balance']) ? $currentProfitItem['balance'] : 0;
            $reportData[self::CURRENT_PROFIT_COA_CODE]['balance'] = $currentBalance + $netProfit;

            if (round($priorProfit, 2) != 0) {
                $reportData = self::insertAfter($reportData, self::CURRENT_PROFIT_COA_CODE, self::PRIOR_PROFIT_ROW_CODE, array(
                    'id' => null,
                    'name' => 'Laba / Rugi s/d ' . date('d-m-Y', strtotime($startDate . ' -1 day')) . ' (belum ditutup ke ekuitas)',
                    'parent_code' => $currentProfitItem['parent_code'],
                    'node_type' => 'virtual',
                    'level' => $currentProfitItem['level'],
                    'balance' => $priorProfit,
                ));
            }
        }

        return array(
            'reportData' => $reportData,
            'netProfit' => $netProfit,
            'priorProfit' => $priorProfit,
            'totalAssets' => $totals['1'],
            'totalLiabilities' => $totals['2'],
            'totalEquity' => $totals['3'],
            'difference' => $totals['1'] - ($totals['2'] + $totals['3']),
            'unmappedAccounts' => $unmappedAccounts,
            'missingProfitAccount' => $missingProfitAccount,
        );
    }

    public static function writeCheckRowsToExcel($worksheet, $counter, $result) {
        $counter++;
        $rows = array(
            'Total Aset' => $result['totalAssets'],
            'Total Kewajiban' => $result['totalLiabilities'],
            'Total Ekuitas (termasuk laba/rugi)' => $result['totalEquity'],
            'Total Kewajiban + Ekuitas' => $result['totalLiabilities'] + $result['totalEquity'],
            'Selisih (Aset - Kewajiban - Ekuitas)' => $result['difference'],
        );
        foreach ($rows as $label => $amount) {
            $worksheet->setCellValue("A{$counter}", $label);
            $worksheet->setCellValue("B{$counter}", $amount);
            $worksheet->getStyle("A{$counter}:B{$counter}")->getFont()->setBold(true);
            $counter++;
        }
        foreach ($result['unmappedAccounts'] as $code => $item) {
            $worksheet->setCellValue("A{$counter}", 'Akun tidak terpetakan: ' . $code . ' - ' . $item['name']);
            $worksheet->setCellValue("B{$counter}", $item['balance']);
            $counter++;
        }
        if ($result['missingProfitAccount']) {
            $worksheet->setCellValue("A{$counter}", 'Akun ' . self::CURRENT_PROFIT_COA_CODE . ' tidak ditemukan, laba/rugi tidak tampil di ekuitas');
            $counter++;
        }

        return $counter;
    }

    /**
     * An account can be rendered only if its chain of parents ends at a top-level category.
     */
    private static function isMappedAccount($reportData, $code) {
        if (!isset($reportData[$code]) || $reportData[$code]['node_type'] !== 'account') {
            return false;
        }

        $currentCode = $code;
        for ($guard = 0; $guard < 20; $guard++) {
            $parentCode = $reportData[$currentCode]['parent_code'];
            if ($parentCode === null) {
                return $reportData[$currentCode]['node_type'] === 'category';
            }
            if (!isset($reportData[$parentCode])) {
                return false;
            }
            $currentCode = $parentCode;
        }

        return false;
    }

    private static function insertAfter($array, $afterKey, $newKey, $newValue) {
        $result = array();
        foreach ($array as $key => $value) {
            $result[$key] = $value;
            if ((string) $key === (string) $afterKey) {
                $result[$newKey] = $newValue;
            }
        }

        return $result;
    }
}
