<?php

class WorkingSheetSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->together = TRUE;
        $this->dataProvider->criteria->with = array(
            'coa',
        );
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 5000 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
//        $this->dataProvider->sort->defaultOrder = 't.kode_transaksi ASC, t.tanggal_transaksi ASC';
        $this->dataProvider->criteria->order = 't.tanggal_transaksi ASC, t.kode_transaksi ASC';
    }

    public function setupFilter($startDate, $endDate, $coaCode, $branchId = '') {
        $this->dataProvider->criteria->addCondition("t.tanggal_transaksi BETWEEN :start_date AND :end_date AND t.is_coa_category = 0");
        $this->dataProvider->criteria->params[':start_date'] = $startDate;
        $this->dataProvider->criteria->params[':end_date'] = $endDate;
        $this->dataProvider->criteria->compare('coa.code', $coaCode);
        if (!empty($branchId)) {
            $this->dataProvider->criteria->addCondition('t.branch_id = :branch_id');
            $this->dataProvider->criteria->params[':branch_id'] = $branchId;
        }
    }
}
