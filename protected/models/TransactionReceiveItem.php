<?php

/**
 * This is the model class for table "{{transaction_receive_item}}".
 *
 * The followings are the available columns in table '{{transaction_receive_item}}':
 * @property integer $id
 * @property string $receive_item_no
 * @property string $receive_item_date
 * @property string $arrival_date
 * @property integer $recipient_id
 * @property integer $recipient_branch_id
 * @property string $request_type
 * @property string $request_date
 * @property string $estimate_arrival_date
 * @property integer $destination_branch
 * @property integer $supplier_id
 * @property integer $purchase_order_id
 * @property integer $transfer_request_id
 * @property integer $consignment_in_id
 * @property integer $delivery_order_id
 * @property string $invoice_number
 * @property string $invoice_date
 * @property string $invoice_due_date
 * @property string $invoice_tax_number
 * @property string $invoice_sub_total
 * @property string $invoice_tax_nominal
 * @property string $invoice_grand_total
 * @property string $supplier_delivery_number
 * @property string $note
 * @property integer $movement_out_id
 * @property integer $user_id_receive
 * @property integer $user_id_invoice
 * @property string $invoice_rounding_nominal
 * @property string $invoice_grand_total_rounded
 * @property string $invoice_date_created
 * @property string $invoice_time_created
 * @property string $created_datetime
 * @property integer $movement_type
 * @property string $cancelled_datetime
 * @property integer $user_id_cancelled
 * @property string $updated_datetime
 * @property integer $user_id_updated
 * @property integer $user_id_approval_invoice
 * @property integer $is_approved_invoice
 * @property string $date_approval_invoice
 * @property string $time_approval_invoice
 * @property integer $is_verified
 * @property integer $user_id_verified
 * @property string $verified_datetime
 * @property string $invoice_payment_amount
 * @property string $invoice_payment_remaining
 * @property string $purchase_return_amount
 *
 * The followings are the available model relations:
 * @property MovementInHeader[] $movementInHeaders
 * @property Branch $recipientBranch
 * @property Branch $destinationBranch
 * @property Supplier $supplier
 * @property TransactionPurchaseOrder $purchaseOrder
 * @property TransactionTransferRequest $transferRequest
 * @property ConsignmentInHeader $consignmentIn
 * @property TransactionDeliveryOrder $deliveryOrder
 * @property MovementOutHeader $movementOut
 * @property Users $userIdReceive
 * @property Users $userIdInvoice
 * @property TransactionReceiveItemDetail[] $transactionReceiveItemDetails
 * @property TransactionReturnOrder[] $transactionReturnOrders
 * @property PayOutDetail[] $payOutDetails
 * @property UserIdCancelled $userIdCancelled
 * @property UserIdUpdated $userIdUpdated
 * @property UserIdApprovalInvoice $userIdApprovalInvoice
 * @property UserIdVerified $userIdVerified
 */
class TransactionReceiveItem extends MonthlyTransactionActiveRecord {

    const CONSTANT = 'RCI';
    public $search_product;

    /**
     * Returns the static model of the specified AR class.
     * @param string $className active record class name.
     * @return TransactionReceiveItem the static model class
     */
    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

    /**
     * @return string the associated database table name
     */
    public $purchase_order_no;
    public $transfer_request_no;
    public $delivery_order_no;
    public $consignment_in_no;
    public $movement_out_no;
    public $supplier_name;
    public $destination_branch_name;
    public $branch_name;
    public $coa_id;
    public $coa_name;
    public $payment_type;

    public function tableName() {
        return '{{transaction_receive_item}}';
    }

    /**
     * @return array validation rules for model attributes.
     */
    public function rules() {
        // NOTE: you should only define rules for those attributes that
        // will receive user inputs.
        return array(
            array('receive_item_no, receive_item_date, user_id_receive, recipient_branch_id, movement_type, is_verified', 'required'),
            array('recipient_id, recipient_branch_id, destination_branch, supplier_id, movement_type, purchase_order_id, transfer_request_id, consignment_in_id, delivery_order_id, movement_out_id, user_id_receive, user_id_invoice, user_id_cancelled, user_id_updated, is_approved_invoice, user_id_approval_invoice, is_verified, user_id_verified', 'numerical', 'integerOnly' => true),
            array('receive_item_no, request_type', 'length', 'max' => 30),
            array('invoice_number, invoice_tax_number, supplier_delivery_number', 'length', 'max' => 50),
            array('invoice_sub_total, invoice_tax_nominal, invoice_grand_total, invoice_grand_total_rounded, invoice_rounding_nominal, invoice_payment_amount, invoice_payment_remaining, purchase_return_amount', 'length', 'max' => 18),
            array('receive_item_no', 'unique'),
            array('receive_item_date, arrival_date, request_date, estimate_arrival_date, invoice_date, invoice_due_date, purchase_order_no, transfer_request_no, delivery_order_no, consignment_in_no, movement_out_no, note, invoice_date_created, invoice_time_created, updated_datetime, cancelled_datetime, date_approval_invoice, time_approval_invoice, verified_datetime', 'safe'),
            // The following rule is used by search().
            // Please remove those attributes that should not be searched.
            array('id, receive_item_no, receive_item_date, arrival_date, created_datetime, movement_type, recipient_id, recipient_branch_id, request_type, request_date, estimate_arrival_date, destination_branch, supplier_id, purchase_order_id, transfer_request_id, consignment_in_id,branch_name, delivery_order_id, supplier_name,invoice_number, invoice_date, movement_out_id, transfer_request_no, delivery_order_no, consignment_in_no, movement_out_no, invoice_tax_number, invoice_sub_total, invoice_tax_nominal, invoice_grand_total, note, supplier_delivery_number, invoice_grand_total_rounded, invoice_rounding_nominal, user_id_receive, user_id_invoice, invoice_date_created, invoice_time_created, cancelled_datetime, user_id_cancelled, updated_datetime, user_id_updated, is_approved_invoice, user_id_approval_invoice, date_approval_invoice, time_approval_invoice, is_verified, user_id_verified, verified_datetime, invoice_payment_amount, invoice_payment_remaining, purchase_return_amount', 'safe', 'on' => 'search'),
        );
    }

    /**
     * @return array relational rules.
     */
    public function relations() {
        // NOTE: you may need to adjust the relation name and the related
        // class name for the relations automatically generated below.
        return array(
            'movementInHeaders' => array(self::HAS_MANY, 'MovementInHeader', 'receive_item_id'),
            'recipientBranch' => array(self::BELONGS_TO, 'Branch', 'recipient_branch_id'),
            'destinationBranch' => array(self::BELONGS_TO, 'Branch', 'destination_branch'),
            'supplier' => array(self::BELONGS_TO, 'Supplier', 'supplier_id'),
            'user' => array(self::BELONGS_TO, 'User', 'recipient_id'),
            'purchaseOrder' => array(self::BELONGS_TO, 'TransactionPurchaseOrder', 'purchase_order_id'),
            'transferRequest' => array(self::BELONGS_TO, 'TransactionTransferRequest', 'transfer_request_id'),
            'consignmentIn' => array(self::BELONGS_TO, 'ConsignmentInHeader', 'consignment_in_id'),
            'deliveryOrder' => array(self::BELONGS_TO, 'TransactionDeliveryOrder', 'delivery_order_id'),
            'movementOut' => array(self::BELONGS_TO, 'MovementOutHeader', 'movement_out_id'),
            'userIdReceive' => array(self::BELONGS_TO, 'Users', 'user_id_receive'),
            'userIdInvoice' => array(self::BELONGS_TO, 'Users', 'user_id_invoice'),
            'userIdCancelled' => array(self::BELONGS_TO, 'Users', 'user_id_cancelled'),
            'userIdUpdated' => array(self::BELONGS_TO, 'Users', 'user_id_updated'),
            'userIdApprovalInvoice' => array(self::BELONGS_TO, 'Users', 'user_id_approval_invoice'),
            'transactionReceiveItemDetails' => array(self::HAS_MANY, 'TransactionReceiveItemDetail', 'receive_item_id'),
            'transactionReturnOrders' => array(self::HAS_MANY, 'TransactionReturnOrder', 'receive_item_id'),
            'payOutDetails' => array(self::HAS_MANY, 'PayOutDetail', 'receive_item_id'),
            'userIdVerified' => array(self::BELONGS_TO, 'Users', 'user_id_verified'),
        );
    }

    /**
     * @return array customized attribute labels (name=>label)
     */
    public function attributeLabels() {
        return array(
            'id' => 'ID',
            'receive_item_no' => 'Receive Item No',
            'receive_item_date' => 'Receive Item Date',
            'arrival_date' => 'Arrival Date',
            'recipient_id' => 'Recipient',
            'recipient_branch_id' => 'Recipient Branch',
            'request_type' => 'Request Type',
            'request_date' => 'Request Date',
            'estimate_arrival_date' => 'Estimate Arrival Date',
            'destination_branch' => 'Destination Branch',
            'supplier_id' => 'Supplier',
            'purchase_order_id' => 'Purchase Order',
            'transfer_request_id' => 'Transfer Request',
            'consignment_in_id' => 'Consignment In',
            'delivery_order_id' => 'Delivery Order',
            'invoice_number' => 'Invoice Number',
            'invoice_date' => 'Invoice Date',
            'invoice_due_date' => 'Jatuh Tempo',
            'invoice_tax_number' => 'Faktur Pajak',
            'invoice_sub_total' => 'Sub Total',
            'invoice_tax_nominal' => 'PPn',
            'invoice_grand_total' => 'Grand Total',
            'movement_out_id' => 'Movement Out',
            'note' => 'Catatan',
            'supplier_delivery_number' => 'SJ #',
            'movement_type' => 'Movement Type',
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

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.receive_item_no', $this->receive_item_no, true);
        $criteria->compare('t.receive_item_date', $this->receive_item_date, true);
        $criteria->compare('t.arrival_date', $this->arrival_date, true);
        $criteria->compare('t.recipient_id', $this->recipient_id);
        $criteria->compare('t.recipient_branch_id', $this->recipient_branch_id);
        $criteria->compare('t.request_type', $this->request_type, true);
        $criteria->compare('t.request_date', $this->request_date, true);
        $criteria->compare('t.estimate_arrival_date', $this->estimate_arrival_date, true);
        $criteria->compare('t.destination_branch', $this->destination_branch);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.purchase_order_id', $this->purchase_order_id);
        $criteria->compare('t.transfer_request_id', $this->transfer_request_id);
        $criteria->compare('t.consignment_in_id', $this->consignment_in_id);
        $criteria->compare('t.delivery_order_id', $this->delivery_order_id);
        $criteria->compare('t.invoice_number', $this->invoice_number, true);
        $criteria->compare('t.invoice_date', $this->invoice_date, true);
        $criteria->compare('t.invoice_due_date', $this->invoice_due_date, true);
        $criteria->compare('t.invoice_tax_number', $this->invoice_tax_number, true);
        $criteria->compare('t.supplier_delivery_number', $this->supplier_delivery_number, true);
        $criteria->compare('t.movement_out_id', $this->movement_out_id);
        $criteria->compare('t.note', $this->note);
        $criteria->compare('t.user_id_receive', $this->user_id_receive);
        $criteria->compare('t.user_id_invoice', $this->user_id_invoice);
        $criteria->compare('t.invoice_grand_total_rounded', $this->invoice_grand_total_rounded);
        $criteria->compare('t.invoice_rounding_nominal', $this->invoice_rounding_nominal);
        $criteria->compare('t.movement_type', $this->movement_type);

        $criteria->together = 'true';
        $criteria->with = array('recipientBranch', 'supplier', 'deliveryOrder', 'purchaseOrder', 'consignmentIn', 'movementOut');
        $criteria->compare('recipientBranch.name', $this->branch_name, true);
        $criteria->compare('supplier.name', $this->supplier_name, true);
        $criteria->compare('purchaseOrder.purchase_order_no', $this->purchase_order_no, true);
        $criteria->compare('consignmentIn.consignment_in_no', $this->consignment_in_no, true);
        $criteria->compare('deliveryOrder.delivery_order_no', $this->delivery_order_no, true);
        $criteria->compare('movementOut.movement_out_no', $this->movement_out_no, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'arrival_date DESC',
                'attributes' => array(
                    'branch_name' => array(
                        'asc' => 'recipientBranch.name ASC',
                        'desc' => 'recipientBranch.name DESC',
                    ),
                    'supplier_name' => array(
                        'asc' => 'supplier.name ASC',
                        'desc' => 'supplier.name DESC',
                    ),
                    '*',
                ),
            ),
            'pagination' => array(
                'pageSize' => 100,
            ),
        ));
    }

    public function searchByMovementIn() {
        //search purchase header which purchased quantity is not fully received yet
        $criteria = new CDbCriteria;

        $criteria->condition = "EXISTS (
            SELECT COALESCE(SUM(d.quantity_movement_left), 0) AS quantity_remaining
            FROM " . TransactionReceiveItemDetail::model()->tableName() . " d
            WHERE t.id = d.receive_item_id
            GROUP BY d.receive_item_id
            HAVING quantity_remaining > 0
        ) AND t.receive_item_date > '" . AppParam::BEGINNING_TRANSACTION_DATE . "' AND t.cancelled_datetime is null";

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.receive_item_no', $this->receive_item_no, true);
        $criteria->compare('t.receive_item_date', $this->receive_item_date, true);
        $criteria->compare('t.arrival_date', $this->arrival_date, true);
        $criteria->compare('t.recipient_id', $this->recipient_id);
        $criteria->compare('t.recipient_branch_id', $this->recipient_branch_id);
        $criteria->compare('t.request_type', $this->request_type, true);
        $criteria->compare('t.request_date', $this->request_date, true);
        $criteria->compare('t.estimate_arrival_date', $this->estimate_arrival_date, true);
        $criteria->compare('t.destination_branch', $this->destination_branch);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.purchase_order_id', $this->purchase_order_id);
        $criteria->compare('t.transfer_request_id', $this->transfer_request_id);
        $criteria->compare('t.consignment_in_id', $this->consignment_in_id);
        $criteria->compare('t.delivery_order_id', $this->delivery_order_id);
        $criteria->compare('t.invoice_number', $this->invoice_number, true);
        $criteria->compare('t.invoice_date', $this->invoice_date, true);
        $criteria->compare('t.invoice_due_date', $this->invoice_due_date, true);
        $criteria->compare('t.invoice_tax_number', $this->invoice_tax_number, true);
        $criteria->compare('t.supplier_delivery_number', $this->supplier_delivery_number, true);
        $criteria->compare('t.movement_out_id', $this->movement_out_id);
        $criteria->compare('t.note', $this->note);
        $criteria->compare('t.user_id_receive', $this->user_id_receive);
        $criteria->compare('t.user_id_invoice', $this->user_id_invoice);
        $criteria->compare('t.invoice_grand_total_rounded', $this->invoice_grand_total_rounded);
        $criteria->compare('t.invoice_rounding_nominal', $this->invoice_rounding_nominal);

        $criteria->together = 'true';
        $criteria->with = array('recipientBranch', 'supplier', 'purchaseOrder', 'transferRequest', 'consignmentIn', 'deliveryOrder', 'movementOut');
        $criteria->compare('recipientBranch.name', $this->branch_name, true);
        $criteria->compare('supplier.name', $this->supplier_name, true);
        $criteria->compare('purchaseOrder.purchase_order_no', $this->purchase_order_no, true);
        $criteria->compare('transferRequest.transfer_request_no', $this->transfer_request_no, true);
        $criteria->compare('consignmentIn.consignment_in_no', $this->consignment_in_no, true);
        $criteria->compare('deliveryOrder.delivery_order_no', $this->delivery_order_no, true);
        $criteria->compare('movementOut.movement_out_no', $this->movement_out_no, true);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'receive_item_date DESC',
            ),
            'pagination' => array(
                'pageSize' => 10,
            ),
        ));
    }

    public function searchByReport() {
        // Warning: Please modify the following code to remove attributes that
        // should not be searched.

        $criteria = new CDbCriteria;

        $criteria->compare('t.id', $this->id);
        $criteria->compare('t.receive_item_no', $this->receive_item_no, true);
        $criteria->compare('t.receive_item_date', $this->receive_item_date, true);
        $criteria->compare('t.arrival_date', $this->arrival_date, true);
        $criteria->compare('t.recipient_id', $this->recipient_id);
        $criteria->compare('t.recipient_branch_id', $this->recipient_branch_id);
        $criteria->compare('t.request_type', $this->request_type, true);
        $criteria->compare('t.request_date', $this->request_date, true);
        $criteria->compare('t.estimate_arrival_date', $this->estimate_arrival_date, true);
        $criteria->compare('t.destination_branch', $this->destination_branch);
        $criteria->compare('t.supplier_id', $this->supplier_id);
        $criteria->compare('t.purchase_order_id', $this->purchase_order_id);
        $criteria->compare('t.transfer_request_id', $this->transfer_request_id);
        $criteria->compare('t.consignment_in_id', $this->consignment_in_id);
        $criteria->compare('t.delivery_order_id', $this->delivery_order_id);
        $criteria->compare('t.invoice_number', $this->invoice_number, true);
        $criteria->compare('t.invoice_date', $this->invoice_date, true);
        $criteria->compare('t.invoice_due_date', $this->invoice_due_date, true);
        $criteria->compare('t.invoice_tax_number', $this->invoice_tax_number, true);
        $criteria->compare('t.supplier_delivery_number', $this->supplier_delivery_number, true);
        $criteria->compare('t.movement_out_id', $this->movement_out_id);
        $criteria->compare('t.note', $this->note);
        $criteria->compare('t.user_id_receive', $this->user_id_receive);
        $criteria->compare('t.user_id_invoice', $this->user_id_invoice);
        $criteria->compare('t.invoice_grand_total_rounded', $this->invoice_grand_total_rounded);
        $criteria->compare('t.invoice_rounding_nominal', $this->invoice_rounding_nominal);
        $criteria->compare('t.movement_type', $this->movement_type);

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 'invoice_date ASC',
            ),
            'pagination' => array(
                'pageSize' => 1000,
            ),
        ));
    }

    public function getTotalRetailPrice() {
        $total = 0.00;

        foreach ($this->transactionReceiveItemDetails as $detail) {
            $total += $detail->purchaseRetailPrice;
        }

        return $total;
    }

    public function getTotalPurchaseDiscount() {
        $total = 0.00;

        foreach ($this->transactionReceiveItemDetails as $detail) {
            $total += $detail->purchaseDiscount;
        }

        return $total;
    }

    public function getSubTotal() {
        $total = 0.00;

        foreach ($this->transactionReceiveItemDetails as $detail) {
            $total += $detail->totalPrice;
        }

        return $total; //round($total / (1 + ($this->purchaseOrder->tax_percentage /100)), 2);
    }

    public function getTaxNominal() {
        return round($this->subTotal * $this->purchaseOrder->tax_percentage /100, 2);
    }

    public function getGrandTotal() {
        return $this->subTotal + $this->taxNominal;
    }

    public function getGrandTotalAfterRounding() {
        return $this->grandTotal + $this->invoice_rounding_nominal;
    }

    public function searchForPaymentOut() {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('receive_item_no', $this->receive_item_no, true);
        $criteria->compare('receive_item_date', $this->receive_item_date, true);
        $criteria->compare('arrival_date', $this->arrival_date, true);
        $criteria->compare('recipient_id', $this->recipient_id);
        $criteria->compare('request_type', $this->request_type, true);
        $criteria->compare('request_date', $this->request_date, true);
        $criteria->compare('estimate_arrival_date', $this->estimate_arrival_date, true);
        $criteria->compare('destination_branch', $this->destination_branch);
        $criteria->compare('supplier_id', $this->supplier_id);
        $criteria->compare('transfer_request_id', $this->transfer_request_id);
        $criteria->compare('consignment_in_id', $this->consignment_in_id);
        $criteria->compare('delivery_order_id', $this->delivery_order_id);
        $criteria->compare('invoice_number', $this->invoice_number, true);
        $criteria->compare('invoice_date', $this->invoice_date, true);
        $criteria->compare('invoice_due_date', $this->invoice_due_date, true);
        $criteria->compare('invoice_grand_total', $this->invoice_grand_total, true);
        $criteria->compare('supplier_delivery_number', $this->supplier_delivery_number, true);
        $criteria->compare('movement_out_id', $this->movement_out_id);
        $criteria->compare('user_id_receive', $this->user_id_receive);
        $criteria->compare('user_id_invoice', $this->user_id_invoice);

        $criteria->together = 'true';
        $criteria->with = array('recipientBranch', 'supplier', 'purchaseOrder', 'transferRequest', 'consignmentIn', 'deliveryOrder', 'movementOut');
        $criteria->compare('recipientBranch.name', $this->branch_name, true);
        $criteria->compare('supplier.name', $this->supplier_name, true);
        $criteria->compare('purchaseOrder.purchase_order_no', $this->purchase_order_no, true);
        $criteria->compare('transferRequest.transfer_request_no', $this->transfer_request_no, true);
        $criteria->compare('consignmentIn.consignment_in_no', $this->consignment_in_no, true);
        $criteria->compare('deliveryOrder.delivery_order_no', $this->delivery_order_no, true);
        $criteria->compare('movementOut.movement_out_no', $this->movement_out_no, true);

        $criteria->addCondition("t.invoice_payment_remaining > 100.00 AND t.cancelled_datetime IS null AND t.invoice_number IS NOT null AND t.receive_item_date > '2024-12-31'");

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'Pagination' => array(
                'PageSize' => 30
            ),
            'sort' => array(
                'defaultOrder' => 't.invoice_date DESC',
            ),
        ));
    }
    
    public function getDateTimeCreated() {
        return Yii::app()->dateFormatter->format("d MMM yyyy", $this->invoice_date_created) . ' ' . $this->invoice_time_created;
    }
    
    public static function totalPayables() {
        
        $sql = "SELECT SUM(r.invoice_grand_total) AS remaining
                FROM " . TransactionReceiveItem::model()->tableName() . " r 
                INNER JOIN " . TransactionPurchaseOrder::model()->tableName() . " p ON p.id = r.purchase_order_id
                WHERE p.payment_left > 100 AND r.invoice_number IS NOT NULL AND r.receive_item_date > '" . AppParam::BEGINNING_TRANSACTION_DATE . "'";
                
        $value = Yii::app()->db->createCommand($sql)->queryScalar(array());

        return ($value === false) ? 0 : $value;
    }

    public static function pendingJournal() {
        $sql = "SELECT p.id, p.receive_item_no, p.receive_item_date, s.name as supplier_name, b.name as branch_name, p.request_type
                FROM " . TransactionReceiveItem::model()->tableName() . " p
                INNER JOIN " . Supplier::model()->tableName() . " s ON s.id = p.supplier_id
                INNER JOIN " . Branch::model()->tableName() . " b ON b.id = p.recipient_branch_id
                WHERE p.receive_item_date > '2023-12-31' AND p.receive_item_no NOT IN (
                    SELECT kode_transaksi 
                    FROM " . JurnalUmum::model()->tableName() . "
                ) AND p.user_id_cancelled is null
                ORDER BY p.receive_item_date DESC";

        return $sql;
    }
    
    public function getApprovalStatus() {
        return $this->is_approved_invoice == 0 ? 'Not Approved' : 'Approved';
    }
    
    public static function getYearlyPurchaseTaxSummary($year) {
        $sql = "SELECT EXTRACT(YEAR_MONTH FROM invoice_date) AS year_month_value, p.main_branch_id, MIN(b.name) AS branch_name, SUM(invoice_grand_total) AS total_price
                FROM " . TransactionReceiveItem::model()->tableName() . " i 
                INNER JOIN " . TransactionPurchaseOrder::model()->tableName() . " p ON p.id = i.purchase_order_id
                INNER JOIN " . Branch::model()->tableName() . " b ON b.id = p.main_branch_id
                WHERE YEAR(invoice_date) = :year AND i.user_id_cancelled IS null AND p.user_id_cancelled IS null AND i.invoice_tax_nominal > 0
                GROUP BY EXTRACT(YEAR_MONTH FROM invoice_date), p.main_branch_id
                ORDER BY year_month_value ASC, p.main_branch_id ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, array(
            ':year' => $year,
        ));

        return $resultSet;
    }
    
    public static function getPurchaseInvoiceTaxYearlyReport($year, $branchId) {
        $branchConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.recipient_branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        $sql = "SELECT EXTRACT(YEAR_MONTH FROM invoice_date) AS year_month_value, COUNT(DISTINCT(i.purchase_order_id)) AS quantity_order, 
                    COUNT(*) AS quantity_invoice, SUM(i.invoice_sub_total) AS sub_total, SUM(i.invoice_tax_nominal) AS total_tax, SUM(i.invoice_grand_total) AS total_price 
                FROM " . TransactionReceiveItem::model()->tableName() . " i 
                WHERE YEAR(i.invoice_date) = :year AND i.user_id_cancelled IS NULL AND i.invoice_tax_nominal > 0 AND i.invoice_number <> ''" . $branchConditionSql . "
                GROUP BY EXTRACT(YEAR_MONTH FROM invoice_date)
                ORDER BY year_month_value ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getPurchaseInvoiceSupplierTaxMonthlyReport($year, $month, $branchId) {
        $branchConditionSql = '';
        
        $params = array(
            ':month' => $month,
            ':year' => $year,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.recipient_branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        $sql = "SELECT EXTRACT(YEAR_MONTH FROM invoice_date) AS year_month_value, i.supplier_id, MAX(c.name) AS supplier_name, COUNT(DISTINCT(i.purchase_order_id)) AS quantity_order, COUNT(*) AS quantity_invoice, SUM(i.invoice_sub_total) AS sub_total, SUM(i.invoice_tax_nominal) AS total_tax, SUM(i.invoice_grand_total) AS total_price 
                FROM " . TransactionReceiveItem::model()->tableName() . " i 
                INNER JOIN " . Supplier::model()->tableName() . " c ON c.id = i.supplier_id
                WHERE YEAR(i.invoice_date) = :year AND MONTH(i.invoice_date) = :month AND i.user_id_cancelled IS NULL AND i.invoice_tax_nominal > 0" . $branchConditionSql . "
                GROUP BY EXTRACT(YEAR_MONTH FROM invoice_date), i.supplier_id
                ORDER BY year_month_value ASC, c.name ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getPurchaseInvoiceNonTaxMonthlyReport($year, $month, $branchId) {
        $branchConditionSql = '';
        
        $params = array(
            ':month' => $month,
            ':year' => $year,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.recipient_branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        $sql = "SELECT EXTRACT(YEAR_MONTH FROM invoice_date) AS year_month_value, i.supplier_id, MAX(c.name) AS supplier_name, 
                    COUNT(DISTINCT(i.purchase_order_id)) AS quantity_order, COUNT(*) AS quantity_invoice, SUM(i.invoice_sub_total) AS sub_total, 
                    SUM(i.invoice_tax_nominal) AS total_tax, SUM(i.invoice_grand_total) AS total_price 
                FROM " . TransactionReceiveItem::model()->tableName() . " i 
                INNER JOIN " . Supplier::model()->tableName() . " c ON c.id = i.supplier_id
                WHERE YEAR(i.invoice_date) = :year AND MONTH(i.invoice_date) = :month AND i.user_id_cancelled IS NULL AND i.invoice_tax_nominal = 0" . $branchConditionSql . "
                GROUP BY EXTRACT(YEAR_MONTH FROM invoice_date), i.supplier_id
                ORDER BY year_month_value ASC, c.name ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public static function getPayableIncomingDueDate($supplierName, $startDate, $endDate, $supplierPaymentTerm, $startDueDate, $endDueDate) {
        $supplierConditionSql = '';
        $supplierPaymentTermConditionSql = '';
        $dueDateConditionSql = '';
        
        $params = array(
            ':start_date' => $startDate,
            ':end_date' => $endDate,
        );
        
        if (!empty($supplierName)) {
            $supplierConditionSql = ' AND s.name LIKE :supplier_name';
            $params[':supplier_name'] = "%{$supplierName}%";
        }
        
        if (!empty($supplierPaymentTerm)) {
            $supplierPaymentTermConditionSql = ' AND s.tenor <= :supplier_payment_term';
            $params[':supplier_payment_term'] = $supplierPaymentTerm;
        }
        
        if (!empty($startDueDate & $endDueDate)) {
            $dueDateConditionSql = ' AND r.invoice_due_date BETWEEN :start_due_date AND :end_due_date';
            $params[':start_due_date'] = $startDueDate;
            $params[':end_due_date'] = $endDueDate;
        }
        
        $sql = "SELECT r.id, r.invoice_number, r.invoice_date, r.invoice_due_date, s.name as supplier, r.invoice_grand_total, p.amount AS payment, 
                    r.invoice_grand_total - p.amount AS remaining, s.tenor, o.purchase_order_no, o.purchase_order_date, p.payment_number, p.payment_date,
                    o.id AS purchase_order_id, p.payment_id AS payment_id
                FROM " . TransactionReceiveItem::model()->tableName() . " r
                INNER JOIN " . TransactionPurchaseOrder::model()->tableName() . " o ON o.id = r.purchase_order_id
                INNER JOIN " . Supplier::model()->tableName() . " s ON s.id = r.supplier_id
                LEFT OUTER JOIN (
                    SELECT d.receive_item_id, SUM(d.amount) AS amount, MAX(h.payment_number) AS payment_number, MAX(h.payment_date) AS payment_date,
                        MAX(h.id) AS payment_id
                    FROM " . PayOutDetail::model()->tableName() . " d
                    INNER JOIN " . PaymentOut::model()->tableName() . " h ON h.id = d.payment_out_id
                    WHERE h.user_id_cancelled IS NULL AND h.status = 'Approved'
                    GROUP BY d.receive_item_id
                ) p ON r.id = p.receive_item_id
                WHERE r.invoice_date BETWEEN :start_date AND :end_date AND r.user_id_cancelled IS NULL AND r.invoice_payment_remaining > 0" . 
                    $supplierConditionSql . $supplierPaymentTermConditionSql . $dueDateConditionSql . " 
                ORDER BY r.invoice_date ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }
    
    public function searchByTransactionDetailInfo($year, $month, $branchId, $page) {

        $criteria = new CDbCriteria;
        $criteria->together = 'true';
        $criteria->with = array('purchaseOrder');

        $criteria->params = array(
            ':transaction_month' => $month, 
            ':transaction_year' => $year, 
            ':branch_id' => $branchId, 
        );
        
        $criteria->addCondition("MONTH(t.invoice_date) = :transaction_month AND YEAR(t.invoice_date) = :transaction_year AND t.invoice_tax_nominal > 0 AND t.user_id_cancelled IS NULL AND purchaseOrder.main_branch_id = :branch_id");
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 't.invoice_date ASC',
            ),
            'pagination' => array(
                'pageSize' => 500,
                'currentPage' => $page - 1,
            ),
        ));
    }
    
    public function getTotalPayment() {
        $total = '0.00';
        
        foreach ($this->payOutDetails as $payOutDetail) {
            $total += $payOutDetail->amount;
        }
        
        return $total;
    }
    
    public function getTotalRemaining() {
        
        return $this->invoice_grand_total - $this->invoice_payment_amount - $this->purchase_return_amount;
    }
    
    public function getOutstandingDays() {

        $date1 = new DateTime(date('Y-m-d'));
        $date2 = new DateTime($this->invoice_date);

        $diff = $date2->diff($date1)->format("%r%a");

        return (int)$diff;
    }
    
    public function getOutstandingReceiveDays() {

        $date1 = new DateTime(date('Y-m-d'));
        $date2 = new DateTime($this->receive_item_date);

        $diff = $date2->diff($date1)->format("%r%a");

        return (int)$diff;
    }
    
    public static function getPayableReport($endDate, $branchId, $supplierIds) {
        $supplierIdsSql = empty($supplierIds) ? 'NULL' : implode(',', $supplierIds);
        $branchConditionSql = '';
        
        $params = array(
            ':end_date' => $endDate,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND p.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        $sql = "SELECT i.id, i.supplier_id, i.invoice_number, i.invoice_date, i.invoice_grand_total
                FROM " . TransactionReceiveItem::model()->tableName() . " i
                INNER JOIN " . TransactionPurchaseOrder::model()->tableName() . " p ON p.id = i.purchase_order_id
                INNER JOIN " . Supplier::model()->tableName() . " c ON c.id = i.supplier_id
                WHERE i.supplier_id IN ({$supplierIdsSql}) AND i.user_id_cancelled IS NULL AND i.invoice_date BETWEEN '" . AppParam::BEGINNING_TRANSACTION_DATE . "' AND :end_date" . $branchConditionSql . "
                ORDER BY i.supplier_id ASC, i.invoice_date ASC";
        
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
//    public static function getPayableReport($endDate, $branchId, $supplierIds) {
//        $supplierIdsSql = empty($supplierIds) ? 'NULL' : implode(',', $supplierIds);
//        $branchConditionSql = '';
//        
//        $params = array(
//            ':end_date' => $endDate,
//        );
//        
//        if (!empty($branchId)) {
//            $branchConditionSql = ' AND p.branch_id = :branch_id';
//            $params[':branch_id'] = $branchId;
//        }
//        
//        $sql = "SELECT i.id, i.supplier_id, i.invoice_number, i.invoice_date, i.invoice_grand_total
//                FROM " . TransactionReceiveItem::model()->tableName() . " i
//                INNER JOIN " . TransactionPurchaseOrder::model()->tableName() . " p ON p.id = i.purchase_order_id
//                INNER JOIN " . Supplier::model()->tableName() . " c ON c.id = i.supplier_id
//                WHERE i.supplier_id IN ({$supplierIdsSql}) AND i.user_id_cancelled IS NULL AND i.invoice_date BETWEEN '" . AppParam::BEGINNING_TRANSACTION_DATE . "' AND :end_date AND 
//                    i.invoice_grand_total - (
//                        SELECT COALESCE(SUM(d.amount), 0)
//                        FROM " . PayOutDetail::model()->tableName() . " d
//                        INNER JOIN " . PaymentOut::model()->tableName() . " h ON h.id = d.payment_out_id
//                        WHERE i.id = d.receive_item_id AND h.user_id_cancelled IS NULL AND h.payment_date BETWEEN '" . AppParam::BEGINNING_TRANSACTION_DATE . "' AND :end_date
//                    ) > 100" . $branchConditionSql . "
//                ORDER BY i.supplier_id ASC, i.invoice_date ASC";
//        
//        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
//
//        return $resultSet;
//    }
    
    public function getProductLists() {
        $products = array();

        foreach ($this->transactionReceiveItemDetails as $detail) {
            $products[] = empty($detail->product_id) ? '' : $detail->product->name . ' - ' . $detail->qty_received . ', ';
        }

        return $this->search_product = implode('', $products);
    }
    
    public static function getYearlySupplierPurchase($year, $supplierName) {
        $supplierNameConditionSql = '';
        
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($supplierName)) {
            $supplierNameConditionSql = ' AND c.name LIKE :customer_name';
            $params[':customer_name'] = "%{$supplierName}%";;
        }
        
        $sql = "SELECT EXTRACT(YEAR_MONTH FROM invoice_date) AS year_month_value, recipient_branch_id, MIN(b.name) AS branch_name, 
                    SUM(i.invoice_grand_total) AS total_price
                FROM " . TransactionReceiveItem::model()->tableName() . " i 
                INNER JOIN " . Branch::model()->tableName() . " b ON b.id = i.recipient_branch_id
                INNER JOIN " . Supplier::model()->tableName() . " c ON c.id = i.supplier_id
                WHERE YEAR(invoice_date) = :year AND i.user_id_cancelled IS NULL" . $supplierNameConditionSql . "
                GROUP BY EXTRACT(YEAR_MONTH FROM invoice_date), recipient_branch_id
                ORDER BY year_month_value ASC, recipient_branch_id ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);

        return $resultSet;
    }
    
    public function searchByYearlyPurchaseTransactionInfo($year, $month, $branchId, $page) {
        $criteria = new CDbCriteria;

        $criteria->compare('t.recipient_branch_id', $branchId);
        $criteria->addCondition("t.user_id_cancelled IS NULL AND YEAR(t.invoice_date) = :year AND MONTH(t.invoice_date) = :month");
        $criteria->params[':year'] = $year;
        $criteria->params[':month'] = $month;
        
        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array(
                'defaultOrder' => 't.invoice_date ASC',
            ),
            'pagination' => array(
                'pageSize' => 5000,
                'currentPage' => $page - 1,
            ),
        ));
    }
    
    public static function getYearlySupplierInvoiceReport($year, $branchId) {
        $branchConditionSql = '';
      
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.recipient_branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
        
        $sql = "SELECT i.supplier_id, MONTH(i.invoice_date) AS invoice_month, MAX(s.name) AS supplier_name, SUM(i.invoice_grand_total) AS invoice_total
                FROM " . TransactionReceiveItem::model()->tableName() . " i 
                INNER JOIN " . Supplier::model()->tableName() . " s ON s.id = i.supplier_id
                WHERE YEAR(i.invoice_date) = :year AND i.user_id_cancelled IS NULL" . $branchConditionSql . "
                GROUP BY i.supplier_id, MONTH(i.invoice_date)
                ORDER BY supplier_name ASC, invoice_month ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }    
    
    public static function getYearlySupplierPaymentReport($year, $branchId) {
        $branchConditionSql = '';
      
        $params = array(
            ':year' => $year,
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND p.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
      
        $sql = "SELECT p.supplier_id, MONTH(p.payment_date) AS payment_month, MAX(s.name) AS supplier_name, SUM(p.payment_amount) AS payment_total
                FROM " . PaymentOut::model()->tableName() . " p
                INNER JOIN " . Supplier::model()->tableName() . " s ON s.id = p.supplier_id
                WHERE YEAR(p.payment_date) = :year AND p.user_id_cancelled IS NULL" . $branchConditionSql . "
                GROUP BY p.supplier_id, MONTH(p.payment_date)
                ORDER BY supplier_name ASC, payment_month ASC";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }    
    
    public static function getBeginningSupplierInvoiceReport($year, $branchId) {
        $branchConditionSql = '';
      
        $params = array(
            ':invoice_date' => $year . '-01-01',
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.recipient_branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
      
        $sql = "SELECT i.supplier_id, MAX(c.name) AS supplier_name, SUM(i.invoice_grand_total) AS beginning_invoice_total
                FROM " . TransactionReceiveItem::model()->tableName() . " i 
                INNER JOIN " . Supplier::model()->tableName() . " c ON c.id = i.supplier_id
                WHERE i.invoice_date >= '" . AppParam::BEGINNING_TRANSACTION_DATE . "' AND i.invoice_date < :invoice_date AND
                    i.user_id_cancelled IS NULL" . $branchConditionSql . "
                GROUP BY i.supplier_id";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }    
  
    public static function getBeginningSupplierPaymentReport($year, $branchId) {
        $branchConditionSql = '';
      
        $params = array(
            ':payment_date' => $year . '-01-01',
        );
        
        if (!empty($branchId)) {
            $branchConditionSql = ' AND i.branch_id = :branch_id';
            $params[':branch_id'] = $branchId;
        }
      
        $sql = "SELECT p.supplier_id, MAX(s.name) AS supplier_name, SUM(p.payment_amount) AS beginning_payment_total
                FROM " . PaymentOut::model()->tableName() . "  p
                INNER JOIN " . Supplier::model()->tableName() . " s ON s.id = p.supplier_id
                WHERE p.payment_date >= '" . AppParam::BEGINNING_TRANSACTION_DATE . "' AND p.payment_date < :payment_date AND 
                    p.user_id_cancelled IS NULL" . $branchConditionSql . "
                GROUP BY p.supplier_id";
                
        $resultSet = Yii::app()->db->createCommand($sql)->queryAll(true, $params);
        
        return $resultSet;
    }    
}