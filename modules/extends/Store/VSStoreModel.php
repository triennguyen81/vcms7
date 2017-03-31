<?php
/**
 * Class VSStoreModel
 */

class VSStoreModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'stores';
    protected $_primaryKey = 'stores_id';
    protected $_fieldPrefix = 'stores_';
    protected $_stores = array();
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSStoreEntity');
    }

    public function getAlls() {
        $storesData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($storesData as $k => $v) {
            $storeItem = clone $this->_entity->init($v);
            $this->_stores[$storeItem->getId()] = $storeItem;
        }

        return $this->_stores;
    }

    public function getAll($filters = array())
     {        
         $elements = array();
         $where    = array();
         if (isset($filters['status']) && $filters['status'] === true) {
             $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         }

        $elements['where'] = $where;

        $data     = $this->getPaging($elements);
        $this->_stores  = $this->parseEntities($data);

        return $this->_stores;
     }

    public function add($data = array()) {
        $this->start();
        parent::setNoCommit();
        $storeId = parent::add($data);

        // Add quanity to store product
        if($data['product'] && count($data['product'])){

            $modelStoreProduct = VSModel::getInstance()->load($this, "StoreProduct");
            $modelStoreProduct->addToItems($storeId, $data);
        }
        $this->end();
    }

    public function edit($id=0, $data = array()){
        $this->start();
        parent::setNoCommit();
        parent::edit($id, $data);

        // Add quanity to store product
        if($data['product'] && count($data['product'])){

            $modelStoreProduct = VSModel::getInstance()->load($this, "StoreProduct");
            $modelStoreProduct->removeItem($id);
            $modelStoreProduct->addToItems($id, $data);
        }
        $this->end();
    }
    
    public function getItem($itemId = 0, $reload = false){
        $store = parent::getItem($itemId, $reload);

        $modelStoreProduct = VSModel::getInstance()->load($this, "StoreProduct");
        $storeProduct = $modelStoreProduct->getStoreProduct($itemId);
       
        $store->addProduct($storeProduct);
        
        return $store;
    }

}
