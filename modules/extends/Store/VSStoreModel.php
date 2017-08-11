<?php
/**
 * Class VSStoreModel
 * @category Module
 * @package Store
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
 */

class VSStoreModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'stores';
    protected $_primaryKey = 'stores_id';
    protected $_fieldPrefix = 'stores_';

    protected $_tableRole = TABLE_PREFIX.'store_roles';
    protected $_rolePrefix = 'store_roles_';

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

    public function __addRoles($storeId = 0, $data = array()) {
        if(empty($storeId))
            throw new VSException(__METHOD__.' - Store id is empty to add role');

        foreach($data['user_id'] as $key => $userId) {
            if(empty($userId)) continue;
            if(empty($data['group_id'][$key])) continue;

            $this->insert(array(
                $this->_rolePrefix.'store_id' => $storeId,
                $this->_rolePrefix.'user_id' => $userId,
                $this->_rolePrefix.'group_id' => $data['group_id'][$key]
            ), $this->_tableRole);
        }
    }

    public function __addTargets() {

    }

    public function add($data = array()) {
        $this->start();
        parent::setNoCommit();
        // First add store data
        $storeId = parent::add($data);

        // Add roles to store
        $this->__addRoles($storeId, $data['roles']);
        $this->__addTargets($storeId, $data['targets']);
        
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
