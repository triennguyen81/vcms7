<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSBinaryTree
{
    protected $tableName = TABLE_PREFIX."menus";
    protected $currentLang = 'vi'; // just for testing can delete later
    protected $menuTree;

    public function __construct()
    {
        self::_setPrimaryKey("menus_id");
        self::_setKeyField("menus_key");
        self::_setFieldPrefix("menus_");
    }

    public function getAllMenus()
    {
        return $this->_getAll();
    }
}
