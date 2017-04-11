<?php
/**
 * Class VSPurchaseModel
 */

class VSPurchaseModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'purchases';
    protected $_primaryKey = 'purchases_id';
    protected $_purchases = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPurchaseEntity');
    }

    public function getAll() {
        $purchasesData = $this->get(array(),array(),"ORDER BY purchases_created_at DESC LIMIT 0,20");
        foreach($purchasesData as $k => $v) {
            $purchaseItem = clone $this->_entity->init($v);
            $this->_purchases[$purchaseItem->getId()] = $purchaseItem;
        }

        return $this->_purchases;
    }

    public function getPurchaseUser($type){

        $adminId = VSSession::get('admin_id');
        try{
            $modelAdmin = VSModel::getInstance()->load('VSAdminModel');
            $group = $modelAdmin->getAdmin($adminId)->Groups()->getTitle();
        }catch(VSException $e){
           $group = ''; 
        }
        
        $sql_clause_user = 1;
        if($adminId && $group != 'admin'){
            $sql_clause_user = 'purchases_admin_id=' . $adminId;
        }

        $sql =  'SELECT ' . $this->_tableName .'.* FROM ' . $this->_tableName 
                .' WHERE purchases_type =' . $type . ' AND ' . $sql_clause_user . ' ORDER BY purchases_created_at DESC';
        
        $query = $this->getPagingByCustomSQL($sql);
        $OrderInfo = array();
        foreach ($query as $orderData) {
            $item                         = $this->parseEntity($orderData);
            $this->_items[$item->getId()] = $item;
            $OrderInfo[$item->getId()]       = $item;
        }
        return $OrderInfo;

    }
    public function gePurchaseInfo($orderId){
        if(!is_numeric($orderId) || !isset($orderId) || empty($orderId)){
            return array();
        }

        $sql =  'SELECT ' . $this->_tableName .'.* FROM ' . $this->_tableName 
                .' WHERE ' . $this->_primaryKey .'=' . $orderId;
        $query = $this->query($sql);

        $OrderInfo = array();
        foreach ($query as $orderData) {
            $item                         = $this->parseEntity($orderData);
            $this->_items[$item->getId()] = $item;
            $OrderInfo[$item->getId()]       = $item;
        }
        return $OrderInfo;
    }

    public function getPurchaseInputOrderAuto($purchaseId, $storeId){
        if(!is_numeric($purchaseId) || $purchaseId == NULL || empty($purchaseId)){
            
            $sql = 'SELECT * FROM '. $this->_tableName .
                ' WHERE purchases_stores_id =' . $storeId . ' AND purchases_type = 1  ORDER BY purchases_created_at DESC limit 0,1';
            $data = reset($this->query($sql));
            $purchaseId = $data['purchases_id'];
        }

        if(!is_numeric($purchaseId)){
            return false;
        }

        $sql ='SELECT * FROM ' . TABLE_PREFIX .'purchases_details 
            WHERE purchases_details_purchase_id =' . $purchaseId;
        $data = $this->query($sql);
        return $data;
    }
}
