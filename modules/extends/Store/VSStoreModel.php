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

    public function getStoreUser(){
       
        $adminId = VSSession::get('admin_id');
        $filters['status'] = true;
        if($adminId < 0) return $this->getAll($filters);

        $modelAdmin = VSModel::getInstance()->load('VSAdminModel'); 
        $group = $modelAdmin->getAdmin($adminId)->Groups()->getTitle();
        if( $group == 'admin') return $this->getAll($filters);
        
        $clauseSqlManager = "(stores_manager_id LIKE '$adminId' OR stores_manager_id LIKE '%$adminId|%' OR stores_manager_id LIKE '%|$adminId|%' OR stores_manager_id LIKE '%|$adminId%')";

        $clauseSqlCasher = "(stores_casher_id LIKE '$adminId' OR stores_casher_id LIKE '%$adminId|%' OR stores_casher_id LIKE '%|$adminId|%' OR stores_casher_id LIKE '%|$adminId%')";

        $clauseSqlStaff = "(stores_staff_id LIKE '$adminId' OR stores_staff_id LIKE '%$adminId|%' OR stores_staff_id LIKE '%|$adminId|%' OR stores_staff_id LIKE '%|$adminId%')";

        $sql = 'SELECT ' . $this->_tableName 
               . '.* FROM ' . $this->_tableName 
               . " WHERE  $clauseSqlManager OR $clauseSqlCasher OR $clauseSqlStaff";
        
        $data = $this->query($sql);
        foreach ($data as $key => $value) {
            $storeItem =clone $this->_entity->init($value);
            $this->_stores[$storeItem->getId()] = $storeItem;
        }
        return $this->_stores;
    }
}
