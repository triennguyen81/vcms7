<?php
/**
 * Class VSPermissionModel
 */

 class VSPermissionModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'permissions';
    protected $_primaryKey  = 'permissions_id';
    protected $_fieldPrefix = 'permissions_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function checkExist($path="") {
        if(empty($path)) throw new VSException("Path cannot be empty to check exist");

        $result = $this->count($this->_fieldPrefix."path='".$path."'");
        if($result > 0) return true;

        return false;
    }

    public function getAll($active=false)
    {
        $where = array();
        if($active) $where[$this->_fieldPrefix.'status'] = 1;

        $permissionsData = $this->get(array(), array(), "ORDER BY permissions_path");
        foreach ($permissionsData as $k => $v) {
            $permissionItem = clone $this->_entity->init($v);
            $this->_items[$permissionItem->getId()] = $permissionItem;
        }

        return $this->_items;
    }
}
