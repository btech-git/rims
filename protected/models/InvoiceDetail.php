<?php

/**
 * This is the model class for table "{{invoice_detail}}".
 *
 * The followings are the available columns in table '{{invoice_detail}}':
 * @property integer $id
 * @property integer $invoice_id
 * @property integer $service_id
 * @property integer $product_id
 * @property integer $sale_package_header_id
 * @property integer $quick_service_id
 * @property string $quantity
 * @property string $discount
 * @property string $unit_price
 * @property string $total_price
 * @property string $production_year
 *
 * The followings are the available model relations:
 * @property InvoiceHeader $invoice
 * @property Service $service
 * @property Product $product
 * @property SalePackageHeader $salePackageHeader
 * @property QuickService $quickService
 */
class InvoiceDetail extends CActiveRecord {

    /**
     * Returns the static model of the specified AR class.
     * @param string $className active record class name.
     * @return InvoiceDetail the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    /**
     * @return string the associated database table name
     */
    public function tableName() {
        return '{{invoice_detail}}';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('invoice_id, unit_price, total_price, production_year', 'required'),
            array('invoice_id, service_id, product_id, sale_package_header_id, quick_service_id, production_year', 'numerical', 'integerOnly' => true),
            array('unit_price, total_price, discount', 'length', 'max' => 18),
            array('quantity', 'length', 'max' => 10),
            // The following rule is used by search().
            // Please remove those attributes that should not be searched.
            array('id, invoice_id, service_id, product_id, quick_service_id, sale_package_header_id, quantity, unit_price, total_price, discount, production_year', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'invoice' => array(self::BELONGS_TO, 'InvoiceHeader', 'invoice_id'),
            'service' => array(self::BELONGS_TO, 'Service', 'service_id'),
            'product' => array(self::BELONGS_TO, 'Product', 'product_id'),
            'salePackageHeader' => array(self::BELONGS_TO, 'SalePackageHeader', 'sale_package_header_id'),
            'quickService' => array(self::BELONGS_TO, 'QuickService', 'quick_service_id'),
            'invoiceHeader' => array(self::BELONGS_TO, 'InvoiceHeader', 'invoice_id'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'invoice_id' => 'Invoice',
            'service_id' => 'Service',
            'product_id' => 'Product',
            'sale_package_header_id' => 'Package',
            'quick_service_id' => 'Quick Service',
            'quantity' => 'Quantity',
            'unit_price' => 'Unit Price',
            'total_price' => 'Total Price',
            'production_year' => 'Tahun Produksi',
        );
    }

    /**
     * Retrieves a list of models based on the current search/filter conditions.
     * @return CActiveDataProvider the data provider that can return the models based on the search/filter conditions.
     */
    public function search() {
        // Warning: Please modify the following code to remove attributes that
        // should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('invoice_id', $this->invoice_id);
        $criteria->compare('service_id', $this->service_id);
        $criteria->compare('product_id', $this->product_id);
        $criteria->compare('sale_package_header_id', $this->sale_package_header_id);
        $criteria->compare('quick_service_id', $this->quick_service_id);
        $criteria->compare('quantity', $this->quantity);
        $criteria->compare('discount', $this->discount, true);
        $criteria->compare('unit_price', $this->unit_price, true);
        $criteria->compare('total_price', $this->total_price, true);
        $criteria->compare('production_year', $this->production_year, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
        ));
    }
    
    public function getPriceAfterDiscount() {
        return $this->quantity * $this->unit_price - $this->discount;
    }
    
    public function getUnitPriceAfterDiscount() {
        $discount = $this->discount / $this->quantity;
        
        return $this->unit_price - $discount;
    }
    
    public function getTotalWithTax() {

        return round($this->total_price * ($this->invoiceHeader->tax_percentage / 100), 0);
    }

    public function getTotalWithCoretax() {

        return round($this->total_price * 11 / 12, 2);
    }

    public static function graphAverageQuantitySalePerBranch() {
        
        $sql = "SELECT b.code AS branch_name, SUM(d.quantity)/12 AS average_quantity
                FROM " . InvoiceHeader::model()->tableName() . " h
                INNER JOIN " . InvoiceDetail::model()->tableName() . " d ON h.id = d.invoice_id
                INNER JOIN " . Branch::model()->tableName() . " b ON b.id = h.branch_id
                WHERE d.product_id IS NOT null AND h.invoice_date > '" . AppParam::BEGINNING_TRANSACTION_DATE . "'
                GROUP BY h.branch_id";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true);
        
        return $resultSet;
    }
    
    public static function getYearlyStatisticsData($year, $branchId, $masterCategoryId, $subMasterCategoryId, $subCategoryId, $brandId, $subBrandId, $subBrandSeriesId) {
        $branchConditionSql = '';
        $brandConditionSql = ''; 
        $categoryConditionSql = '';
        $brandCategoryConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND h.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        if (!empty($subBrandSeriesId)) {
            $brandConditionSql = ' AND p.sub_brand_series_id = :sub_brand_series_id';
            $params[':sub_brand_series_id'] = $subBrandSeriesId;
        } else if (!empty($subBrandId)) {
            $brandConditionSql = ' AND p.sub_brand_id = :sub_brand_id';
            $params[':sub_brand_id'] = $subBrandId;
        } else if (!empty($brandId)) {
            $brandConditionSql = ' AND p.brand_id = :brand_id';
            $params[':brand_id'] = $brandId;
        }
        
        if (!empty($subCategoryId)) {
            $categoryConditionSql = ' AND p.product_sub_category_id = :product_sub_category_id';
            $params[':product_sub_category_id'] = $subCategoryId;
        } else if (!empty($subMasterCategoryId)) {
            $categoryConditionSql = ' AND p.product_sub_master_category_id = :product_sub_master_category_id';
            $params[':product_sub_master_category_id'] = $subMasterCategoryId;
        } else if (!empty($masterCategoryId)) {
            $categoryConditionSql = ' AND p.product_master_category_id = :product_master_category_id';
            $params[':product_master_category_id'] = $masterCategoryId;
        }
        
        if (empty($brandConditionSql) && empty($categoryConditionSql)) {
            $brandCategoryConditionSql = ' AND FALSE';
        } else {
            $brandCategoryConditionSql = $brandConditionSql . $categoryConditionSql;
        }
        
        $sql = "SELECT d.product_id, MONTH(h.invoice_date) AS invoice_month, MAX(p.manufacturer_code) AS product_code, MAX(p.name) AS product_name, 
                    MAX(b.name) AS brand_name, MAX(sb.name) AS sub_brand_name, MAX(sbs.name) AS sub_brand_series_name, MAX(mc.name) AS master_category_name, 
                    MAX(smc.name) AS sub_master_category_name, MAX(sc.name) AS sub_category_name, GROUP_CONCAT(d.quantity) AS quantities, 
                    GROUP_CONCAT(d.total_price) AS total_prices
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Brand::model()->tableName() . " b ON b.id = p.brand_id
                INNER JOIN " . SubBrand::model()->tableName() . " sb ON sb.id = p.sub_brand_id
                INNER JOIN " . SubBrandSeries::model()->tableName() . " sbs ON sbs.id = p.sub_brand_series_id
                INNER JOIN " . ProductMasterCategory::model()->tableName() . " mc ON mc.id = p.product_master_category_id
                INNER JOIN " . ProductSubMasterCategory::model()->tableName() . " smc ON smc.id = p.product_sub_master_category_id
                INNER JOIN " . ProductSubCategory::model()->tableName() . " sc ON sc.id = p.product_sub_category_id
                WHERE YEAR(h.invoice_date) = :year AND d.product_id IS NOT null" . $branchConditionSql . $brandCategoryConditionSql . " 
                GROUP BY d.product_id, MONTH(h.invoice_date), p.name
                ORDER BY p.name ASC";
        
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getDailyMultipleBranchSaleProductReport($startDate, $endDate, $branchIds) {
        $branchIdList = empty($branchIds) ? 'NULL' :  implode(',', $branchIds);
        
        $params = array(
            ':start_date' => $startDate,
            ':end_date' => $endDate,
        );
        
        $sql = "SELECT h.branch_id, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id BETWEEN 636 AND 649 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price,
                    COUNT(d.service_id) AS service_quantity, SUM(CASE WHEN d.service_id IS NOT NULL THEN d.total_price ELSE 0 END) AS service_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                LEFT OUTER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                LEFT OUTER JOIN " . Service::model()->tableName() . " s ON s.id = d.service_id
                WHERE h.branch_id IN (" . $branchIdList . ") AND h.invoice_date BETWEEN :start_date AND :end_date AND h.status NOT LIKE '%CANCEL%'
                GROUP BY h.branch_id";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlySingleBranchSaleProductReport($year, $month, $branchId) {
        $params = array(
            ':year' => $year,
            ':month' => $month,
            ':branch_id' => $branchId,
        );
        
        $sql = "SELECT DAY(h.invoice_date) AS day, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE h.branch_id = :branch_id AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND h.status NOT LIKE '%CANCEL%'
                GROUP BY DAY(h.invoice_date)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlySingleBranchSaleOilQuantityReport($year, $month, $branchId) {
        $params = array(
            ':year' => $year,
            ':month' => $month,
            ':branch_id' => $branchId,
        );
        
        $sql = "SELECT DAY(h.invoice_date) AS day, d.quantity, p.unit_id
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE h.branch_id = :branch_id AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND h.status NOT LIKE '%CANCEL%' AND 
                    p.product_sub_category_id = 540
                ORDER BY DAY(h.invoice_date) ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlyMultipleBranchSaleProductReport($year, $month, $branchIds) {
        $branchIdList = empty($branchIds) ? 'NULL' :  implode(',', $branchIds);
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        $sql = "SELECT h.branch_id, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price,
                    COUNT(d.service_id) AS service_quantity, SUM(CASE WHEN d.service_id IS NOT NULL THEN d.total_price ELSE 0 END) AS service_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                LEFT OUTER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                LEFT OUTER JOIN " . Service::model()->tableName() . " s ON s.id = d.service_id
                WHERE h.branch_id IN (" . $branchIdList . ") AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND h.status NOT LIKE '%CANCEL%'
                GROUP BY h.branch_id";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlyMultipleBranchSaleOilQuantityReport($year, $month, $branchIds) {
        $branchIdList = empty($branchIds) ? 'NULL' :  implode(',', $branchIds);
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        $sql = "SELECT h.branch_id, d.quantity, p.unit_id
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                LEFT OUTER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE h.branch_id IN (" . $branchIdList . ") AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND 
                    h.status NOT LIKE '%CANCEL%' AND p.product_sub_category_id = 540
                ORDER BY h.branch_id ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlySingleBranchSaleProductReport($year, $branchId) {
        $params = array(
            ':year' => $year,
            ':branch_id' => $branchId,
        );
        
        $sql = "SELECT MONTH(h.invoice_date) AS month, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price,
                    COUNT(d.service_id) AS service_quantity, SUM(CASE WHEN d.service_id IS NOT NULL THEN d.total_price ELSE 0 END) AS service_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                LEFT OUTER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                LEFT OUTER JOIN " . Service::model()->tableName() . " s ON s.id = d.service_id
                WHERE h.branch_id = :branch_id AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%'
                GROUP BY MONTH(h.invoice_date)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlySingleBranchSaleOilQuantityReport($year, $branchId) {
        $params = array(
            ':year' => $year,
            ':branch_id' => $branchId,
        );
        
        $sql = "SELECT MONTH(h.invoice_date) AS month, d.quantity, p.unit_id
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                LEFT OUTER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE h.branch_id = :branch_id AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%' AND p.product_sub_category_id = 540
                ORDER BY MONTH(h.invoice_date) ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlyMultipleBranchSaleProductReport($year, $branchIds) {
        $branchIdList = empty($branchIds) ? 'NULL' :  implode(',', $branchIds);
        
        $params = array(
            ':year' => $year,
        );
        
        $sql = "SELECT h.branch_id, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price,
                    COUNT(d.service_id) AS service_quantity, SUM(CASE WHEN d.service_id IS NOT NULL THEN d.total_price ELSE 0 END) AS service_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                LEFT OUTER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                LEFT OUTER JOIN " . Service::model()->tableName() . " s ON s.id = d.service_id
                WHERE h.branch_id IN (" . $branchIdList . ") AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%'
                GROUP BY h.branch_id";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlyMultipleBranchSaleOilQuantityReport($year, $branchIds) {
        $branchIdList = empty($branchIds) ? 'NULL' :  implode(',', $branchIds);
        
        $params = array(
            ':year' => $year,
        );
        
        $sql = "SELECT h.branch_id, d.quantity, p.unit_id
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                LEFT OUTER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE h.branch_id IN (" . $branchIdList . ") AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%' AND 
                    p.product_sub_category_id = 540
                ORDER BY h.branch_id ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getDailyMultipleEmployeeSaleProductReport($startDate, $endDate, $employeeIds) {
        $employeeIdList = empty($employeeIds) ? 'NULL' :  implode(',', $employeeIds);
        
        $params = array(
            ':start_date' => $startDate,
            ':end_date' => $endDate,
        );
        
        $sql = "SELECT r.employee_id_sales_person, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id BETWEEN 636 AND 649 THEN d.quantity ELSE 0 END) AS accessories_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE r.employee_id_sales_person IN (" . $employeeIdList . ") AND h.invoice_date BETWEEN :start_date AND :end_date AND 
                    h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY r.employee_id_sales_person";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlyMultipleEmployeeSaleProductReport($year, $month, $employeeIds) {
        $employeeIdList = empty($employeeIds) ? 'NULL' :  implode(',', $employeeIds);
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        $sql = "SELECT r.employee_id_sales_person, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE r.employee_id_sales_person IN (" . $employeeIdList . ") AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY r.employee_id_sales_person";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlyMultipleEmployeeSaleProductReport($year, $employeeIds) {
        $employeeIdList = empty($employeeIds) ? 'NULL' :  implode(',', $employeeIds);
        
        $params = array(
            ':year' => $year,
        );
        
        $sql = "SELECT r.employee_id_sales_person, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE r.employee_id_sales_person IN (" . $employeeIdList . ") AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY r.employee_id_sales_person";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlySingleEmployeeSaleProductReport($year, $month, $employeeId) {
        $params = array(
            ':year' => $year,
            ':month' => $month,
            ':employee_id_sales_person' => $employeeId,
        );
        
        $sql = "SELECT DAY(h.invoice_date) AS day, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE r.employee_id_sales_person = :employee_id_sales_person AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY DAY(h.invoice_date)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlySingleEmployeeSaleProductReport($year, $employeeId) {
        $params = array(
            ':year' => $year,
            ':employee_id_sales_person' => $employeeId,
        );
        
        $sql = "SELECT MONTH(h.invoice_date) AS month, SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.quantity ELSE 0 END) AS tire_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.quantity ELSE 0 END) AS oil_quantity, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.quantity ELSE 0 END) AS accessories_quantity, 
                    SUM(CASE WHEN p.product_sub_category_id IN (442, 444) THEN d.total_price ELSE 0 END) AS tire_price, 
                    SUM(CASE WHEN p.product_sub_category_id = 540 THEN d.total_price ELSE 0 END) AS oil_price, 
                    SUM(CASE WHEN p.product_master_category_id = 9 THEN d.total_price ELSE 0 END) AS accessories_price
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                WHERE r.employee_id_sales_person = :employee_id_sales_person AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY MONTH(h.invoice_date)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getDailyMultipleMechanicTransactionServiceReport($startDate, $endDate, $employeeIds) {
        $employeeIdList = empty($employeeIds) ? 'NULL' :  implode(',', $employeeIds);
        
        $params = array(
            ':start_date' => $startDate,
            ':end_date' => $endDate,
        );
        
        $sql = "SELECT r.employee_id_assign_mechanic, COUNT(d.service_id) AS service_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                WHERE r.employee_id_assign_mechanic IN (" . $employeeIdList . ") AND h.invoice_date BETWEEN :start_date AND :end_date AND h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY r.employee_id_assign_mechanic";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlyMultipleMechanicTransactionServiceReport($year, $month, $employeeIds) {
        $employeeIdList = empty($employeeIds) ? 'NULL' :  implode(',', $employeeIds);
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        $sql = "SELECT r.employee_id_assign_mechanic, COUNT(d.service_id) AS service_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                WHERE r.employee_id_assign_mechanic IN (" . $employeeIdList . ") AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND 
                    h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY r.employee_id_assign_mechanic";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlyMultipleMechanicTransactionServiceReport($year, $employeeIds) {
        $employeeIdList = empty($employeeIds) ? 'NULL' :  implode(',', $employeeIds);
        
        $params = array(
            ':year' => $year,
        );
        
        $sql = "SELECT r.employee_id_assign_mechanic, COUNT(d.service_id) AS service_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                WHERE r.employee_id_assign_mechanic IN (" . $employeeIdList . ") AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY r.employee_id_assign_mechanic";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getMonthlySingleMechanicTransactionServiceReport($year, $month, $employeeId) {
        $params = array(
            ':year' => $year,
            ':month' => $month,
            ':employee_id_assign_mechanic' => $employeeId,
        );
        
        $sql = "SELECT DAY(h.invoice_date) AS day, COUNT(d.service_id) AS service_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                WHERE r.employee_id_assign_mechanic = :employee_id_assign_mechanic AND YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND 
                    h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY DAY(h.invoice_date)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public static function getYearlySingleMechanicTransactionServiceReport($year, $employeeId) {
        $params = array(
            ':year' => $year,
            ':employee_id_assign_mechanic' => $employeeId,
        );
        
        $sql = "SELECT MONTH(h.invoice_date) AS month, COUNT(d.service_id) AS service_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                WHERE r.employee_id_assign_mechanic = :employee_id_assign_mechanic AND YEAR(h.invoice_date) = :year AND h.status NOT LIKE '%CANCEL%' AND r.status NOT LIKE '%CANCEL%'
                GROUP BY MONTH(h.invoice_date)";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public function searchByTransactionDetailInfo($employeeId, $startDate, $endDate, $productSubCategoryIds, $page) {
        $criteria = new CDbCriteria;

        $criteria->together = 'true';
        $criteria->with = array(
            'invoiceHeader' => array(
                'with' => array(
                    'registrationTransaction',
                ),
            ),
            'product',
        );

        $criteria->compare('registrationTransaction.employee_id_sales_person', $employeeId);
        $criteria->addInCondition('product.product_sub_category_id', $productSubCategoryIds);
        $criteria->addBetweenCondition('invoiceHeader.invoice_date', $startDate, $endDate);
        $criteria->addCondition("invoiceHeader.status NOT LIKE '%CANCEL%' AND registrationTransaction.status NOT LIKE '%CANCEL%'");
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'invoiceHeader.invoice_date DESC',
            ),
            'pagination' => array(
                'pageSize' => 100,
                'currentPage' => $page - 1,
            ),
        ));
    }
    
    public function searchByTransactionDetailBranchInfo($branchId, $startDate, $endDate, $productSubCategoryIds, $page) {
        $criteria = new CDbCriteria;

        $criteria->together = 'true';
        $criteria->with = array(
            'invoiceHeader',
            'product',
        );

        $criteria->compare('invoiceHeader.branch_id', $branchId);
        $criteria->addInCondition('product.product_sub_category_id', $productSubCategoryIds);
        $criteria->addBetweenCondition('invoiceHeader.invoice_date', $startDate, $endDate);
        $criteria->addCondition("invoiceHeader.status NOT LIKE '%CANCEL%'");
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'invoiceHeader.invoice_date DESC',
            ),
            'pagination' => array(
                'pageSize' => 100,
                'currentPage' => $page - 1,
            ),
        ));
    }
    
    public function searchByTransactionInfo($productId, $startDate, $endDate, $branchId, $page) {
        $branchConditionSql = '';
        
        $criteria = new CDbCriteria;

        $criteria->together = 'true';
        $criteria->with = array(
            'invoice',
            'product',
        );

        if (!empty($branchId)) {
            $branchConditionSql = ' AND invoice.branch_id = :branch_id';
            $criteria->params[':branch_id'] = $branchId;
        }
        
        $criteria->compare('t.product_id', $productId);
        $criteria->addBetweenCondition('invoice.invoice_date', $startDate, $endDate);
        $criteria->addCondition("invoice.status NOT LIKE '%CANCEL%'" . $branchConditionSql);
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'invoice.invoice_date ASC',
            ),
            'pagination' => array(
                'pageSize' => 500,
                'currentPage' => $page - 1,
            ),
        ));
    }
    
    public function searchByServiceTransactionInfo($serviceId, $startDate, $endDate, $branchId, $page) {
        $branchConditionSql = '';
        
        $criteria = new CDbCriteria;

        $criteria->together = 'true';
        $criteria->with = array(
            'invoice',
            'product',
        );

        if (!empty($branchId)) {
            $branchConditionSql = ' AND invoice.branch_id = :branch_id';
            $criteria->params[':branch_id'] = $branchId;
        }
        
        $criteria->compare('t.service_id', $serviceId);
        $criteria->addBetweenCondition('invoice.invoice_date', $startDate, $endDate);
        $criteria->addCondition("invoice.user_id_cancelled IS NULL" . $branchConditionSql);
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'invoice.invoice_date ASC',
            ),
            'pagination' => array(
                'pageSize' => 500,
                'currentPage' => $page - 1,
            ),
        ));
    }
    
    public function searchByCustomerTransactionTireInfo($customerId, $startDate, $endDate, $branchId, $page) {
        $branchConditionSql = '';
        
        $criteria = new CDbCriteria;

        $criteria->together = 'true';
        $criteria->with = array(
            'invoice',
            'product',
        );

        if (!empty($branchId)) {
            $branchConditionSql = ' AND invoice.branch_id = :branch_id';
            $criteria->params[':branch_id'] = $branchId;
        }
        
        $criteria->compare('invoice.customer_id', $customerId);
        $criteria->addBetweenCondition('invoice.invoice_date', $startDate, $endDate);
        $criteria->addCondition("invoice.status NOT LIKE '%CANCEL%' AND product.product_sub_category_id IN (440, 441, 442, 443, 444)" . $branchConditionSql);
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'invoice.invoice_date ASC',
            ),
            'pagination' => array(
                'pageSize' => 500,
                'currentPage' => $page - 1,
            ),
        ));
    }
    
    public static function getYearlyTireSaleTransactionReport($year, $productId, $productCode, $productName, $branchId, $brandId, $subBrandId, $subBrandSeriesId, $subCategoryId, $subMasterCategoryId) {
        $productIdConditionSql = '';
        $productNameConditionSql = '';
        $productCodeConditionSql = '';
        $branchConditionSql = '';
        $brandConditionSql = '';
        $subBrandConditionSql = '';
        $subBrandSeriesConditionSql = '';
        $subCategoryConditionSql = '';
        $subMasterCategoryConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($productId)) {
            $productIdConditionSql = ' AND d.product_id = :product_id';
            $params[':product_id'] = $productId;
        }
        
        if (!empty($productCode)) {
            $productCodeConditionSql = ' AND p.manufacturer_code = :manufacturer_code';
            $params[':manufacturer_code'] = $productCode;
        }
        
        if (!empty($productName)) {
            $productNameConditionSql = ' AND p.name LIKE :product_name';
            $params[':product_name'] = "%$productName%";
        }
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        if (!empty($brandId)) {
            $brandConditionSql = ' AND p.brand_id = :brand_id';
            $params[':brand_id'] = $brandId;
        }
        
        if (!empty($subBrandId)) {
            $subBrandConditionSql = ' AND p.sub_brand_id = :sub_brand_id';
            $params[':sub_brand_id'] = $subBrandId;
        }
         
        if (!empty($subBrandSeriesId)) {
            $subBrandSeriesConditionSql = ' AND p.sub_brand_series_id = :sub_brand_series_id';
            $params[':sub_brand_series_id'] = $subBrandSeriesId;
        }
        
        if (!empty($subCategoryId)) {
            $subCategoryConditionSql = ' AND p.product_sub_category_id = :product_sub_category_id';
            $params[':product_sub_category_id'] = $subCategoryId;
        }
        
        if (!empty($subMasterCategoryId)) {
            $subMasterCategoryConditionSql = ' AND p.product_sub_master_category_id = :product_sub_master_category_id';
            $params[':product_sub_master_category_id'] = $subMasterCategoryId;
        }
        
        $sql = "SELECT MONTH(i.invoice_date) AS invoice_month, d.product_id AS product_id, p.name AS product_name, 
                    p.manufacturer_code AS product_code, b.name AS brand_name, sb.name AS sub_brand_name, sbs.name AS sub_brand_series_name, 
                    mc.name AS master_category_name, sc.name AS sub_category_name, smc.name AS sub_master_category_name, SUM(d.quantity) AS total_quantity, 
                    CONCAT(ts.section_width, '/', ts.aspect_ratio, ' ', ts.construction_type, '', ts.rim_diameter, ' ', ts.load_rating, ' ', 
                    ts.speed_rating) AS tire_name, u.name AS unit_name
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " i ON i.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Brand::model()->tableName() . " b ON b.id = p.brand_id
                INNER JOIN " . SubBrand::model()->tableName() . " sb ON sb.id = p.sub_brand_id
                INNER JOIN " . SubBrandSeries::model()->tableName() . " sbs ON sbs.id = p.sub_brand_series_id
                INNER JOIN " . ProductMasterCategory::model()->tableName() . " mc ON mc.id = p.product_master_category_id
                INNER JOIN " . ProductSubCategory::model()->tableName() . " sc ON sc.id = p.product_sub_category_id
                INNER JOIN " . ProductSubMasterCategory::model()->tableName() . " smc ON smc.id = p.product_sub_master_category_id
                INNER JOIN " . Unit::model()->tableName() . " u ON u.id = p.unit_id
                LEFT OUTER JOIN " . TireSize::model()->tableName() . " ts ON ts.id = p.tire_size_id
                WHERE YEAR(i.invoice_date) = :year AND i.status NOT LIKE '%CANCELLED%' AND p.product_sub_category_id IN (440, 441, 442, 443, 444)" . $branchConditionSql . 
                    $productIdConditionSql . $productCodeConditionSql . $productNameConditionSql . $brandConditionSql . $subBrandConditionSql . 
                    $subBrandSeriesConditionSql . $subCategoryConditionSql . $subMasterCategoryConditionSql . "
                GROUP BY MONTH(i.invoice_date), d.product_id
                ORDER BY p.name ASC, invoice_month ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getYearlyServiceSaleTransactionReport($year, $serviceId, $serviceCode, $serviceName, $serviceCategoryId, $serviceTypeId) {
        $serviceIdConditionSql = '';
        $serviceNameConditionSql = '';
        $serviceCodeConditionSql = '';
        $serviceTypeConditionSql = '';
        $serviceCategoryConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($serviceId)) {
            $serviceIdConditionSql = ' AND d.service_id = :service_id';
            $params[':service_id'] = $serviceId;
        }
        
        if (!empty($serviceCode)) {
            $serviceCodeConditionSql = ' AND s.code = :service_code';
            $params[':service_code'] = $serviceCode;
        }
        
        if (!empty($serviceName)) {
            $serviceNameConditionSql = ' AND s.name LIKE :service_name';
            $params[':service_name'] = "%$serviceName%";
        }
        
        if (!empty($serviceCategoryId)) {
            $serviceCategoryConditionSql = ' AND s.service_category_id = :service_category_id';
            $params[':service_category_id'] = $serviceCategoryId;
        }
        
        if (!empty($serviceTypeId)) {
            $serviceTypeConditionSql = ' AND s.service_type_id = :service_type_id';
            $params[':service_type_id'] = $serviceTypeId;
        }
        
        $sql = "SELECT MONTH(i.invoice_date) AS invoice_month, d.service_id AS service_id, MAX(s.name) AS service_name, MAX(s.code) AS service_code, 
                    MAX(t.name) AS service_type_name, MAX(c.name) AS service_category_name, SUM(d.total_price) AS total_price
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " i ON i.id = d.invoice_id
                INNER JOIN " . Service::model()->tableName() . " s ON s.id = d.service_id
                INNER JOIN " . ServiceType::model()->tableName() . " t ON t.id = s.service_type_id
                INNER JOIN " . ServiceCategory::model()->tableName() . " c ON c.id = s.service_category_id
                WHERE YEAR(i.invoice_date) = :year AND i.user_id_cancelled IS NULL" .
                    $serviceIdConditionSql . $serviceCodeConditionSql . $serviceNameConditionSql . $serviceCategoryConditionSql . $serviceTypeConditionSql . "
                GROUP BY MONTH(i.invoice_date), d.service_id
                ORDER BY s.name ASC, invoice_month ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getYearlyOilSaleTransactionReport($year, $productId, $productCode, $productName, $branchId, $brandId, $subBrandId, $subBrandSeriesId, $subCategoryId, $subMasterCategoryId, $oilSaeId) {
        $productIdConditionSql = '';
        $productNameConditionSql = '';
        $productCodeConditionSql = '';
        $branchConditionSql = '';
        $brandConditionSql = '';
        $subBrandConditionSql = '';
        $subBrandSeriesConditionSql = '';
        $subCategoryConditionSql = '';
        $subMasterCategoryConditionSql = '';
        $oilSaeConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($productId)) {
            $productIdConditionSql = ' AND d.product_id = :product_id';
            $params[':product_id'] = $productId;
        }
        
        if (!empty($productCode)) {
            $productCodeConditionSql = ' AND p.manufacturer_code = :manufacturer_code';
            $params[':manufacturer_code'] = $productCode;
        }
        
        if (!empty($productName)) {
            $productNameConditionSql = ' AND p.name LIKE :product_name';
            $params[':product_name'] = "%$productName%";
        }
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        if (!empty($brandId)) {
            $brandConditionSql = ' AND p.brand_id = :brand_id';
            $params[':brand_id'] = $brandId;
        }
        
        if (!empty($subBrandId)) {
            $subBrandConditionSql = ' AND p.sub_brand_id = :sub_brand_id';
            $params[':sub_brand_id'] = $subBrandId;
        }
         
        if (!empty($subBrandSeriesId)) {
            $subBrandSeriesConditionSql = ' AND p.sub_brand_series_id = :sub_brand_series_id';
            $params[':sub_brand_series_id'] = $subBrandSeriesId;
        }
        
        if (!empty($subCategoryId)) {
            $subCategoryConditionSql = ' AND p.product_sub_category_id = :product_sub_category_id';
            $params[':product_sub_category_id'] = $subCategoryId;
        }
        
        if (!empty($subMasterCategoryId)) {
            $subMasterCategoryConditionSql = ' AND p.product_sub_master_category_id = :product_sub_master_category_id';
            $params[':product_sub_master_category_id'] = $subMasterCategoryId;
        }
        
        if (!empty($oilSaeId)) {
            $oilSaeConditionSql = ' AND p.oil_sae_id = :oil_sae_id';
            $params[':oil_sae_id'] = $oilSaeId;
        }
        
        $sql = "SELECT MONTH(i.invoice_date) AS invoice_month, d.product_id AS product_id, MAX(p.name) AS product_name, MAX(p.manufacturer_code) AS product_code, 
                    MAX(b.name) AS brand_name, MAX(sb.name) AS sub_brand_name, MAX(sbs.name) AS sub_brand_series_name, MAX(mc.name) AS master_category_name, 
                    MAX(sc.name) AS sub_category_name, MAX(smc.name) AS sub_master_category_name, SUM(d.quantity) AS total_quantity, u.name AS unit_name
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " i ON i.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Brand::model()->tableName() . " b ON b.id = p.brand_id
                INNER JOIN " . SubBrand::model()->tableName() . " sb ON sb.id = p.sub_brand_id
                INNER JOIN " . SubBrandSeries::model()->tableName() . " sbs ON sbs.id = p.sub_brand_series_id
                INNER JOIN " . ProductMasterCategory::model()->tableName() . " mc ON mc.id = p.product_master_category_id
                INNER JOIN " . ProductSubCategory::model()->tableName() . " sc ON sc.id = p.product_sub_category_id
                INNER JOIN " . ProductSubMasterCategory::model()->tableName() . " smc ON smc.id = p.product_sub_master_category_id
                INNER JOIN " . Unit::model()->tableName() . " u ON u.id = p.unit_id
                WHERE YEAR(i.invoice_date) = :year AND i.user_id_cancelled IS NULL AND p.product_sub_master_category_id IN (39, 40, 42)" .
                    $productIdConditionSql . $productCodeConditionSql . $productNameConditionSql . $brandConditionSql . $subBrandConditionSql . 
                    $subBrandSeriesConditionSql . $subCategoryConditionSql . $subMasterCategoryConditionSql . $branchConditionSql . $oilSaeConditionSql . "
                GROUP BY MONTH(i.invoice_date), d.product_id
                ORDER BY p.name ASC, invoice_month ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getYearlyProductSaleTransactionReport($year, $productId, $productCode, $productName, $branchId, $brandId, $subBrandId, $subBrandSeriesId, $masterCategoryId, $subCategoryId, $subMasterCategoryId) {
        $productIdConditionSql = '';
        $productNameConditionSql = '';
        $productCodeConditionSql = '';
        $branchConditionSql = '';
        $brandConditionSql = '';
        $subBrandConditionSql = '';
        $subBrandSeriesConditionSql = '';
        $masterCategoryConditionSql = '';
        $subCategoryConditionSql = '';
        $subMasterCategoryConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($productId)) {
            $productIdConditionSql = ' AND d.product_id = :product_id';
            $params[':product_id'] = $productId;
        }
        
        if (!empty($productCode)) {
            $productCodeConditionSql = ' AND p.manufacturer_code = :manufacturer_code';
            $params[':manufacturer_code'] = $productCode;
        }
        
        if (!empty($productName)) {
            $productNameConditionSql = ' AND p.name LIKE :product_name';
            $params[':product_name'] = "%$productName%";
        }
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        if (!empty($brandId)) {
            $brandConditionSql = ' AND p.brand_id = :brand_id';
            $params[':brand_id'] = $brandId;
        }
        
        if (!empty($subBrandId)) {
            $subBrandConditionSql = ' AND p.sub_brand_id = :sub_brand_id';
            $params[':sub_brand_id'] = $subBrandId;
        }
         
        if (!empty($subBrandSeriesId)) {
            $subBrandSeriesConditionSql = ' AND p.sub_brand_series_id = :sub_brand_series_id';
            $params[':sub_brand_series_id'] = $subBrandSeriesId;
        }
        
        if (!empty($masterCategoryId)) {
            $masterCategoryConditionSql = ' AND p.product_master_category_id = :product_master_category_id';
            $params[':product_master_category_id'] = $masterCategoryId;
        }
        
        if (!empty($subCategoryId)) {
            $subCategoryConditionSql = ' AND p.product_sub_category_id = :product_sub_category_id';
            $params[':product_sub_category_id'] = $subCategoryId;
        }
        
        if (!empty($subMasterCategoryId)) {
            $subMasterCategoryConditionSql = ' AND p.product_sub_master_category_id = :product_sub_master_category_id';
            $params[':product_sub_master_category_id'] = $subMasterCategoryId;
        }
        
        $sql = "SELECT MONTH(i.invoice_date) AS invoice_month, d.product_id AS product_id, MAX(p.name) AS product_name, MAX(p.manufacturer_code) AS product_code, 
                    MAX(b.name) AS brand_name, MAX(sb.name) AS sub_brand_name, MAX(sbs.name) AS sub_brand_series_name, MAX(mc.name) AS master_category_name, 
                    MAX(sc.name) AS sub_category_name, MAX(smc.name) AS sub_master_category_name, SUM(d.quantity) AS total_quantity, u.name AS unit_name
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " i ON i.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Brand::model()->tableName() . " b ON b.id = p.brand_id
                INNER JOIN " . SubBrand::model()->tableName() . " sb ON sb.id = p.sub_brand_id
                INNER JOIN " . SubBrandSeries::model()->tableName() . " sbs ON sbs.id = p.sub_brand_series_id
                INNER JOIN " . ProductMasterCategory::model()->tableName() . " mc ON mc.id = p.product_master_category_id
                INNER JOIN " . ProductSubCategory::model()->tableName() . " sc ON sc.id = p.product_sub_category_id
                INNER JOIN " . ProductSubMasterCategory::model()->tableName() . " smc ON smc.id = p.product_sub_master_category_id
                INNER JOIN " . Unit::model()->tableName() . " u ON u.id = p.unit_id
                WHERE YEAR(i.invoice_date) = :year AND i.status NOT LIKE '%CANCELLED%'" . $branchConditionSql . $masterCategoryConditionSql .
                    $productIdConditionSql . $productCodeConditionSql . $productNameConditionSql . $brandConditionSql . $subBrandConditionSql . 
                    $subBrandSeriesConditionSql . $subCategoryConditionSql . $subMasterCategoryConditionSql . "
                GROUP BY MONTH(i.invoice_date), d.product_id
                ORDER BY p.name ASC, invoice_month ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getMonthlyProductSaleTransactionReport($year, $month, $productId, $productCode, $productName, $brandId, $subBrandId, $subBrandSeriesId, $masterCategoryId, $subCategoryId, $subMasterCategoryId) {
        $productIdConditionSql = '';
        $productNameConditionSql = '';
        $productCodeConditionSql = '';
        $brandConditionSql = '';
        $subBrandConditionSql = '';
        $subBrandSeriesConditionSql = '';
        $masterCategoryConditionSql = '';
        $subCategoryConditionSql = '';
        $subMasterCategoryConditionSql = '';
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        if (!empty($productId)) {
            $productIdConditionSql = ' AND d.product_id = :product_id';
            $params[':product_id'] = $productId;
        }
        
        if (!empty($productCode)) {
            $productCodeConditionSql = ' AND p.manufacturer_code = :manufacturer_code';
            $params[':manufacturer_code'] = $productCode;
        }
        
        if (!empty($productName)) {
            $productNameConditionSql = ' AND p.name LIKE :product_name';
            $params[':product_name'] = "%$productName%";
        }
        
        if (!empty($brandId)) {
            $brandConditionSql = ' AND p.brand_id = :brand_id';
            $params[':brand_id'] = $brandId;
        }
        
        if (!empty($subBrandId)) {
            $subBrandConditionSql = ' AND p.sub_brand_id = :sub_brand_id';
            $params[':sub_brand_id'] = $subBrandId;
        }
         
        if (!empty($subBrandSeriesId)) {
            $subBrandSeriesConditionSql = ' AND p.sub_brand_series_id = :sub_brand_series_id';
            $params[':sub_brand_series_id'] = $subBrandSeriesId;
        }
        
        if (!empty($masterCategoryId)) {
            $masterCategoryConditionSql = ' AND p.product_master_category_id = :product_master_category_id';
            $params[':product_master_category_id'] = $masterCategoryId;
        }
        
        if (!empty($subCategoryId)) {
            $subCategoryConditionSql = ' AND p.product_sub_category_id = :product_sub_category_id';
            $params[':product_sub_category_id'] = $subCategoryId;
        }
        
        if (!empty($subMasterCategoryId)) {
            $subMasterCategoryConditionSql = ' AND p.product_sub_master_category_id = :product_sub_master_category_id';
            $params[':product_sub_master_category_id'] = $subMasterCategoryId;
        }
        
        $sql = "SELECT d.product_id, i.branch_id, MAX(p.name) AS product_name, MAX(p.manufacturer_code) AS product_code, 
                    MAX(b.name) AS brand_name, MAX(sb.name) AS sub_brand_name, MAX(sbs.name) AS sub_brand_series_name, MAX(mc.name) AS master_category_name, 
                    MAX(sc.name) AS sub_category_name, MAX(smc.name) AS sub_master_category_name, SUM(d.quantity) AS total_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " i ON i.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Brand::model()->tableName() . " b ON b.id = p.brand_id
                INNER JOIN " . SubBrand::model()->tableName() . " sb ON sb.id = p.sub_brand_id
                INNER JOIN " . SubBrandSeries::model()->tableName() . " sbs ON sbs.id = p.sub_brand_series_id
                INNER JOIN " . ProductMasterCategory::model()->tableName() . " mc ON mc.id = p.product_master_category_id
                INNER JOIN " . ProductSubCategory::model()->tableName() . " sc ON sc.id = p.product_sub_category_id
                INNER JOIN " . ProductSubMasterCategory::model()->tableName() . " smc ON smc.id = p.product_sub_master_category_id
                WHERE YEAR(i.invoice_date) = :year AND MONTH(i.invoice_date) = :month AND i.status NOT LIKE '%CANCELLED%'" . $masterCategoryConditionSql .
                    $productIdConditionSql . $productCodeConditionSql . $productNameConditionSql . $brandConditionSql . $subBrandConditionSql . 
                    $subBrandSeriesConditionSql . $subCategoryConditionSql . $subMasterCategoryConditionSql . "
                GROUP BY d.product_id, i.branch_id
                ORDER BY p.name ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getMonthlyTireSaleTransactionReport($year, $month, $productId, $productCode, $productName, $brandId, $subBrandId, $subBrandSeriesId, $subCategoryId, $subMasterCategoryId) {
        $productIdConditionSql = '';
        $productNameConditionSql = '';
        $productCodeConditionSql = '';
        $brandConditionSql = '';
        $subBrandConditionSql = '';
        $subBrandSeriesConditionSql = '';
        $subCategoryConditionSql = '';
        $subMasterCategoryConditionSql = '';
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        if (!empty($productId)) {
            $productIdConditionSql = ' AND d.product_id = :product_id';
            $params[':product_id'] = $productId;
        }
        
        if (!empty($productCode)) {
            $productCodeConditionSql = ' AND p.manufacturer_code = :manufacturer_code';
            $params[':manufacturer_code'] = $productCode;
        }
        
        if (!empty($productName)) {
            $productNameConditionSql = ' AND p.name LIKE :product_name';
            $params[':product_name'] = "%$productName%";
        }
        
        if (!empty($brandId)) {
            $brandConditionSql = ' AND p.brand_id = :brand_id';
            $params[':brand_id'] = $brandId;
        }
        
        if (!empty($subBrandId)) {
            $subBrandConditionSql = ' AND p.sub_brand_id = :sub_brand_id';
            $params[':sub_brand_id'] = $subBrandId;
        }
         
        if (!empty($subBrandSeriesId)) {
            $subBrandSeriesConditionSql = ' AND p.sub_brand_series_id = :sub_brand_series_id';
            $params[':sub_brand_series_id'] = $subBrandSeriesId;
        }
        
        if (!empty($subCategoryId)) {
            $subCategoryConditionSql = ' AND p.product_sub_category_id = :product_sub_category_id';
            $params[':product_sub_category_id'] = $subCategoryId;
        }
        
        if (!empty($subMasterCategoryId)) {
            $subMasterCategoryConditionSql = ' AND p.product_sub_master_category_id = :product_sub_master_category_id';
            $params[':product_sub_master_category_id'] = $subMasterCategoryId;
        }
        
        $sql = "SELECT d.product_id, i.branch_id, MAX(p.name) AS product_name, MAX(p.manufacturer_code) AS product_code, 
                    MAX(b.name) AS brand_name, MAX(sb.name) AS sub_brand_name, MAX(sbs.name) AS sub_brand_series_name, MAX(mc.name) AS master_category_name, 
                    MAX(sc.name) AS sub_category_name, MAX(smc.name) AS sub_master_category_name, SUM(d.quantity) AS total_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " i ON i.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Brand::model()->tableName() . " b ON b.id = p.brand_id
                INNER JOIN " . SubBrand::model()->tableName() . " sb ON sb.id = p.sub_brand_id
                INNER JOIN " . SubBrandSeries::model()->tableName() . " sbs ON sbs.id = p.sub_brand_series_id
                INNER JOIN " . ProductMasterCategory::model()->tableName() . " mc ON mc.id = p.product_master_category_id
                INNER JOIN " . ProductSubCategory::model()->tableName() . " sc ON sc.id = p.product_sub_category_id
                INNER JOIN " . ProductSubMasterCategory::model()->tableName() . " smc ON smc.id = p.product_sub_master_category_id
                WHERE YEAR(i.invoice_date) = :year AND MONTH(i.invoice_date) = :month AND i.user_id_cancelled IS NULL AND 
                    p.product_sub_category_id IN (440, 441, 442, 443, 444)" . $subMasterCategoryConditionSql . $productIdConditionSql . $productCodeConditionSql . 
                    $productNameConditionSql . $brandConditionSql . $subBrandConditionSql . $subBrandSeriesConditionSql . $subCategoryConditionSql . "
                GROUP BY d.product_id, i.branch_id
                ORDER BY p.name ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getMonthlyOilSaleTransactionReport($year, $month, $productId, $productCode, $productName, $brandId, $subBrandId, $subBrandSeriesId, $subCategoryId, $subMasterCategoryId, $oilSaeId) {
        $productIdConditionSql = '';
        $productNameConditionSql = '';
        $productCodeConditionSql = '';
        $brandConditionSql = '';
        $subBrandConditionSql = '';
        $subBrandSeriesConditionSql = '';
        $subCategoryConditionSql = '';
        $subMasterCategoryConditionSql = '';
        $oilSaeConditionSql = '';
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        if (!empty($productId)) {
            $productIdConditionSql = ' AND d.product_id = :product_id';
            $params[':product_id'] = $productId;
        }
        
        if (!empty($productCode)) {
            $productCodeConditionSql = ' AND p.manufacturer_code = :manufacturer_code';
            $params[':manufacturer_code'] = $productCode;
        }
        
        if (!empty($productName)) {
            $productNameConditionSql = ' AND p.name LIKE :product_name';
            $params[':product_name'] = "%$productName%";
        }
        
        if (!empty($brandId)) {
            $brandConditionSql = ' AND p.brand_id = :brand_id';
            $params[':brand_id'] = $brandId;
        }
        
        if (!empty($subBrandId)) {
            $subBrandConditionSql = ' AND p.sub_brand_id = :sub_brand_id';
            $params[':sub_brand_id'] = $subBrandId;
        }
         
        if (!empty($subBrandSeriesId)) {
            $subBrandSeriesConditionSql = ' AND p.sub_brand_series_id = :sub_brand_series_id';
            $params[':sub_brand_series_id'] = $subBrandSeriesId;
        }
        
        if (!empty($subCategoryId)) {
            $subCategoryConditionSql = ' AND p.product_sub_category_id = :product_sub_category_id';
            $params[':product_sub_category_id'] = $subCategoryId;
        }
        
        if (!empty($subMasterCategoryId)) {
            $subMasterCategoryConditionSql = ' AND p.product_sub_master_category_id = :product_sub_master_category_id';
            $params[':product_sub_master_category_id'] = $subMasterCategoryId;
        }
        
        if (!empty($oilSaeId)) {
            $oilSaeConditionSql = ' AND p.oil_sae_id = :oil_sae_id';
            $params[':oil_sae_id'] = $oilSaeId;
        }
        
        $sql = "SELECT d.product_id, i.branch_id, MAX(p.name) AS product_name, MAX(p.manufacturer_code) AS product_code, 
                    MAX(b.name) AS brand_name, MAX(sb.name) AS sub_brand_name, MAX(sbs.name) AS sub_brand_series_name, MAX(mc.name) AS master_category_name, 
                    MAX(sc.name) AS sub_category_name, MAX(smc.name) AS sub_master_category_name, SUM(d.quantity) AS total_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " i ON i.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Brand::model()->tableName() . " b ON b.id = p.brand_id
                INNER JOIN " . SubBrand::model()->tableName() . " sb ON sb.id = p.sub_brand_id
                INNER JOIN " . SubBrandSeries::model()->tableName() . " sbs ON sbs.id = p.sub_brand_series_id
                INNER JOIN " . ProductMasterCategory::model()->tableName() . " mc ON mc.id = p.product_master_category_id
                INNER JOIN " . ProductSubCategory::model()->tableName() . " sc ON sc.id = p.product_sub_category_id
                INNER JOIN " . ProductSubMasterCategory::model()->tableName() . " smc ON smc.id = p.product_sub_master_category_id
                WHERE YEAR(i.invoice_date) = :year AND MONTH(i.invoice_date) = :month AND i.user_id_cancelled IS NULL AND 
                    p.product_sub_master_category_id IN (39, 40, 42)" . $subMasterCategoryConditionSql . $productIdConditionSql . $productCodeConditionSql . 
                    $productNameConditionSql . $brandConditionSql . $subBrandConditionSql . $subBrandSeriesConditionSql . $subCategoryConditionSql . $oilSaeConditionSql . "
                GROUP BY d.product_id, i.branch_id
                ORDER BY p.name ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getMonthlyTireCustomerSaleTransactionReport($year, $month, $customerName, $productSubCategoryIds) {
        
        $customerNameConditionSql = '';
        $productSubCategoryIdsSql = empty($productSubCategoryIds) ? 'NULL' : implode(',', $productSubCategoryIds);
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        if (!empty($customerName)) {
            $customerNameConditionSql = ' AND c.name LIKE :customer_name';
            $params[':customer_name'] = '%' . $customerName . '%';
        }
        
        $sql = "SELECT h.customer_id, h.branch_id, MIN(c.name) AS customer_name, SUM(d.quantity) AS sale_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . Product::model()->tableName() . " p ON p.id = d.product_id
                INNER JOIN " . Customer::model()->tableName() . " c ON c.id = h.customer_id
                WHERE p.product_sub_category_id IN ({$productSubCategoryIdsSql}) AND c.customer_type = 'Company' AND h.user_id_cancelled IS NULL AND 
                    YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month" . $customerNameConditionSql . "
                GROUP BY h.customer_id, h.branch_id
                ORDER BY customer_name ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getAverageQuantityProductYearly($productId) {
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        $sql = "SELECT SUM(d.quantity) AS total_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                WHERE ((YEAR(h.invoice_date) = :year_start AND MONTH(h.invoice_date) >= :month_start) OR (YEAR(h.invoice_date) = :year_end AND MONTH(h.invoice_date) <= :month_end)) AND d.product_id = :product_id
                GROUP BY YEAR(h.invoice_date), MONTH(h.invoice_date)";
                
        $totals = Yii::app()->db->createCommand($sql)->queryColumn(array(
            ':year_start' => $currentYear - 1,
            ':month_start' => $currentMonth,
            ':year_end' => $currentYear,
            ':month_end' => $currentMonth - 1,
            ':product_id' => $productId,
        ));
        
        $average = array_sum($totals) / 12;

        return $average;
    }
    
    public static function getAverageQuantityServiceYearly($serviceId) {
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        $sql = "SELECT COUNT(d.service_id) AS total_quantity
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                WHERE ((YEAR(h.invoice_date) = :year_start AND MONTH(h.invoice_date) >= :month_start) OR (YEAR(h.invoice_date) = :year_end AND MONTH(h.invoice_date) <= :month_end)) AND d.service_id = :service_id
                GROUP BY YEAR(h.invoice_date), MONTH(h.invoice_date)";
                
        $totals = Yii::app()->db->createCommand($sql)->queryColumn(array(
            ':year_start' => $currentYear - 1,
            ':month_start' => $currentMonth,
            ':year_end' => $currentYear,
            ':month_end' => $currentMonth - 1,
            ':service_id' => $serviceId,
        ));
        
        $average = array_sum($totals) / 12;

        return $average;
    }
    
    public static function getServiceTransactionCountData($year, $month, $branchId) {
        $branchConditionSql = '';
        
        $params = array(
            ':year' => $year,
            ':month' => $month,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND h.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        $sql = "SELECT DATE(h.invoice_date) AS transaction_date, COUNT(DISTINCT h.invoice_number, d.service_id) AS service_count
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                WHERE YEAR(h.invoice_date) = :year AND MONTH(h.invoice_date) = :month AND r.repair_type = 'BR' AND h.user_id_cancelled IS NULL" . $branchConditionSql . " 
                GROUP BY DATE(h.invoice_date)";

        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getFastMovingAverageProductQuantities($productIds, $startDate, $endDate) {
        $productIdsSql = empty($productIds) ? 'NULL' : implode(',', $productIds);
        
        $sql = "SELECT d.product_id, SUM(d.quantity) / 6 AS average_quantity 
                FROM rims_invoice_detail d
                INNER JOIN rims_invoice_header h ON h.id = d.invoice_id
                WHERE d.product_id IN ({$productIdsSql}) AND d.product_id IS NOT NULL AND h.invoice_date BETWEEN :start_date AND :end_date
                GROUP BY d.product_id";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(
            ':start_date' => $startDate,
            ':end_date' => $endDate,
        ));

        return $resultSet;
    }
    
    public static function getServiceYearlyTransactionCountData($year, $branchId) {
        $branchConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND h.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        $sql = "SELECT MONTH(h.invoice_date) AS transaction_month, COUNT(DISTINCT h.invoice_number, d.service_id) AS service_count
                FROM " . InvoiceDetail::model()->tableName() . " d
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                INNER JOIN " . RegistrationTransaction::model()->tableName() . " r ON r.id = h.registration_transaction_id
                WHERE YEAR(h.invoice_date) = :year AND r.repair_type = 'BR' AND h.user_id_cancelled IS NULL" . $branchConditionSql . " 
                GROUP BY MONTH(h.invoice_date)";

        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getProductLatestTransactionReport($productIds) {
        $productIdsSql = empty($productIds) ? 'NULL' : implode(',', $productIds);
        
        $sql = "SELECT d.product_id, h.invoice_date, h.invoice_number
                FROM " . InvoiceDetail::model()->tableName() . " d 
                INNER JOIN " . InvoiceHeader::model()->tableName() . " h ON h.id = d.invoice_id
                WHERE d.product_id IN ({$productIdsSql}) AND h.invoice_date = (
                    SELECT MAX(oh.invoice_date)
                    FROM " . InvoiceDetail::model()->tableName() . " od
                    INNER JOIN " . InvoiceHeader::model()->tableName() . " oh ON oh.id = od.invoice_id
                    WHERE od.product_id = d.product_id
                )";

        $value = Yii::app()->db->createCommand($sql)->queryAll(true);

        return $value;
    }
    
    public function searchByTireTransactionInfo($productId, $branchId, $year, $month, $page) {
        $criteria = new CDbCriteria;

        $criteria->together = 'true';
        $criteria->with = array(
            'invoice',
            'product',
        );

        $criteria->compare('t.product_id', $productId);
        $criteria->addCondition("YEAR(invoice.invoice_date) = :year AND MONTH(invoice.invoice_date) = :month AND invoice.user_id_cancelled IS NULL AND
            product.product_sub_category_id IN (440, 441, 442, 443, 444) AND invoice.branch_id = :branch_id");
        $criteria->params[':year'] = $year;
        $criteria->params[':month'] = $month;
        $criteria->params[':branch_id'] = $branchId;
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'invoice.invoice_date ASC',
            ),
            'pagination' => array(
                'pageSize' => 500,
                'currentPage' => $page - 1,
            ),
        ));
    }
}