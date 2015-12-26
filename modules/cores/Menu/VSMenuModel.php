<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSBinaryTree
{
    protected $_tableName = TABLE_PREFIX."menus";
    protected $_menuTree;

    public function __construct()
    {
        parent::__construct();
        self::_setPrimaryKey("menus_id");
        self::_setKeyField("menus_key");
        self::_setFieldPrefix("menus_");
    }

    public function getAllMenus()
    {
        return $this->_getAll();
    }
}
