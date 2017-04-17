<?php
/**
 * Class VSPurchaseModel
 */

class VSFridgeDetailModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'fridges_details';
    protected $_primaryKey = 'fridges_details_id';
    // protected $_fieldPrefix = 'purchases_details_';
    protected $_purchases_details = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSFridgeDetailEntity');
    }

    public function getAll() {
        $purchasesDetailsData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($purchasesDetailsData as $k => $v) {
            $purchaseDetailsItem = clone $this->_entity->init($v);
            $this->_purchases_details[$purchaseDetailsItem->getId()] = $purchaseDetailsItem;
        }

        return $this->_purchases_details;
    }

    public function getDetail($orderId){
        if(!is_numeric($orderId) || empty($orderId) || !isset($orderId)){
            return array();
        }

        $sql = 'SELECT ' . $this->_tableName . '.* FROM ' . $this->_tableName .' WHERE fridges_details_fridge_id = ' . $orderId;

        $data = $this->query($sql);
        $order_detail = array();
        foreach ($data as $orderData) {
            $item                         = $this->parseEntity($orderData);
            $this->_items[$item->getId()] = $item;
            $order_detail[$item->getId()]       = $item;
        }
        return $order_detail;
    }
}
