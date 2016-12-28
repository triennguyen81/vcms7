<?php
/**
 * Class VSStoreModel
 */

class VSStoreModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'stores';
    protected $_primaryKey = 'stores_id';
    protected $_stores = array();
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSStoreEntity');
    }

    public function getAll() {
        $storesData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($storesData as $k => $v) {
            $storeItem = clone $this->_entity->init($v);
            $this->_stores[$storeItem->getId()] = $storeItem;
        }

        return $this->_stores;
    }
}
