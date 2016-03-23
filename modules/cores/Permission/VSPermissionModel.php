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
        if(empty($path)) return true;

        $result = $this->count($this->_fieldPrefix."path='".$path."'");
        if($result > 0) return true;

        return false;
    }
}
