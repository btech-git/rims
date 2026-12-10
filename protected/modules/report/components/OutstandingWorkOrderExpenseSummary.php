<?php

class OutstandingWorkOrderExpenseSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {
        $this->dataProvider->criteria->with = array(
            'supplier',
            'branch',
        );
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 1000 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {
        $this->dataProvider->sort->attributes = array('t.transaction_date', 't.transaction_number');
        $this->dataProvider->criteria->order = $this->dataProvider->sort->orderBy;
    }

    public function setupFilter($filters) {
        $startDate = (empty($filters['startDate'])) ? date('Y-m-d') : $filters['startDate'];
        $endDate = (empty($filters['endDate'])) ? date('Y-m-d') : $filters['endDate'];
        $branchId = (empty($filters['branchId'])) ? '' : $filters['branchId'];
        $supplierName = (empty($filters['supplierName'])) ? '' : $filters['supplierName'];
        
        $branchConditionSql = '';
        $supplierNameConditionSql = '';
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND t.branch_id = :branch_id';
        }

        if (!empty($supplierName)) {
            $supplierNameConditionSql = ' AND supplier.name LIKE :supplier_name';
        }

        $this->dataProvider->criteria->addCondition("NOT EXISTS (
            SELECT work_order_expense_header_id 
            FROM " . PayOutDetail::model()->tableName() . " 
            WHERE work_order_expense_header_id = t.id AND user_id_cancelled IS NULL
        ) AND substr(t.transaction_date, 1, 10) BETWEEN :start_date AND :end_date AND t.user_id_cancelled IS NULL" . 
        $branchConditionSql . $supplierNameConditionSql);
        $this->dataProvider->criteria->params[':start_date'] = $startDate;
        $this->dataProvider->criteria->params[':end_date'] = $endDate;
        
        if (!empty($branchId)) {
            $this->dataProvider->criteria->params[':branch_id'] = $branchId;
        }
        if (!empty($supplierName)) {
            $this->dataProvider->criteria->params[':supplier_name'] = "%{$supplierName}%";
        }
    }
}
