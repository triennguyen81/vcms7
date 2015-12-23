<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSModel
{
    protected $tableName   = TABLE_PREFIX . 'menus';
    protected $primaryKey  = 'menus_id';
    protected $currentLang = 'vi'; // just for testing can delete later

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all children menus of language menu as root
     */
    public function getAllMenus()
    {
        return;
    }

    public function createMenu($parentId = 0, $menuData = array())
    {
        return $this->insert($this->table, $menuData);
    }
}
