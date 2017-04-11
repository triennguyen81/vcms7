<?php
/**
 * Class VSPurchaseModel
 */

class VSPurchaseDetailModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'purchases_details';
    protected $_primaryKey = 'purchases_details_id';
    // protected $_fieldPrefix = 'purchases_details_';
    protected $_purchases_details = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPurchaseDetailEntity');
    }

    public function getAll() {
        $purchasesDetailsData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($purchasesDetailsData as $k => $v) {
            $purchaseDetailsItem = clone $this->_entity->init($v);
            $this->_purchases_details[$purchaseDetailsItem->getId()] = $purchaseDetailsItem;
        }

        return $this->_purchases_details;
    }
    /**
     * get info detail of purchase.
     * @param  integer $orderId - purchase detail id.
     */
    public function getOrderDetail($orderId){
        if(!is_numeric($orderId) || empty($orderId) || !isset($orderId)){
            return array();
        }

        $sql = 'SELECT ' . $this->_tableName . '.* FROM ' . $this->_tableName .' WHERE purchases_details_purchase_id = ' . $orderId;

        $data = $this->query($sql);
        $order_detail = array();
        foreach ($data as $orderData) {
            $item                         = $this->parseEntity($orderData);
            $this->_items[$item->getId()] = $item;
            $order_detail[$item->getId()]       = $item;
        }
        return $order_detail;
    }

    /**
     * Get info detail purchase detail .
     * @param  array $filters - date, store_id, type purchase.
     * @return array purchase detail
     */
    public function getPurchaseDetail($filters = array()){
        $sql ="SELECT purchases_details_id, purchases_details_purchase_id,  purchases_details_product_id, SUM(purchases_details_quantity) AS purchases_details_quantity 
            FROM " . $this->_tableName .  
            " AS pu_de INNER JOIN vcms_purchases AS pu ON pu.purchases_id = pu_de.purchases_details_purchase_id ";

        $condition = array();
        if(!empty($filters['from']))  {
            $condition[] = "pu_de.purchases_details_created_at >=".$this->doQuote($filters['from']);
        }

        if(!empty($filters['to'])) {
            $condition[] = "AND pu_de.purchases_details_created_at <=".$this->doQuote($filters['to']);
        }

        if(!empty($filters['store_id'])) {
            $condition[] = "AND pu.purchases_stores_id =".$this->doQuote($filters['store_id']);
        }

        if(!empty($filters['type'])) {
            $condition[] = "AND pu.purchases_stores_id =".$this->doQuote($filters['type']);
        }
        $sql .= " WHERE ".VSString::implode(" ",$condition) . " GROUP BY(pu_de.purchases_details_product_id)" ;
        
        $result = $this->query($sql);
        $purchaseDetail = array();
        
        foreach( $result as $data){           
            $item                         = $this->parseEntity($data);
            $this->_items[$item->getId()] = $item;
            $purchaseDetail[$item->getId()]       = $item;
        }
        return $purchaseDetail;
    }

    /**
     * Count row purchase detail .
     * @param  $purchasesId.
     * @return number row of table 
     */
    public function countRow($purchasesId){
        if(empty($purchasesId) || !isset($purchasesId) || $purchasesId == NULL ){
            return 0;
        }
        $sql ='SELECT count(*) as total FROM ' . $this->_tableName .' WHERE purchases_details_purchase_id =' . $purchasesId;

        $data = $this->query($sql);
        return reset(reset($data));
    }

    /**
     * Get info purchase for general report .
     * @param  array $filters - date, store_id, type purchase.
     * @return array purchase detail
     */
    public function getPurchaseManager($filters = array()){
        $sql ="SELECT purchases_details_id, purchases_details_purchase_id,  purchases_details_product_id, SUM(purchases_details_quantity) AS purchases_details_quantity 
            FROM " . $this->_tableName .  
            " AS pu_de INNER JOIN vcms_purchases AS pu ON pu.purchases_id = pu_de.purchases_details_purchase_id ";

        $condition = array();
        if(!isset($filters['from_limit']) || !$filters['from_limit']){
            if(!empty($filters['from']))  {
            $condition[] = "pu_de.purchases_details_created_at >=".$this->doQuote($filters['from']);
            }
        }
        

        if(!empty($filters['to'])) {
            $condition[] = "pu_de.purchases_details_created_at <=".$this->doQuote($filters['to']);
        }

        if(!empty($filters['store'])){
            $condition[] = "pu.". "purchases_stores_id IN (" . VSString::implode(",", $filters['store']) . ")"; 
        }

        if(!empty($filters['type'])) {
            $condition[] = "pu.purchases_type =".$this->doQuote($filters['type']);
        }

        $sql .= " WHERE ".VSString::implode(" AND ",$condition) . " GROUP BY(pu_de.purchases_details_product_id)" ;
        
        $result = $this->query($sql);
        $purchaseManager = array();
        
        foreach( $result as $data){           
            $item                         = $this->parseEntity($data);
            $this->_items[$item->getId()] = $item;
            $purchaseManager[$item->getProductId()]       = $item;
        }
        return $purchaseManager;
    }
}
