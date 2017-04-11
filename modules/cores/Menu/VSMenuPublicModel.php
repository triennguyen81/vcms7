<?php
/**
 * Class VSMenuModel
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSMenuPublicModel extends VSMenu
{
    private static $__instance = null;
    protected $_menuTree;
    protected $_customLinkObjectName = "CustomLink";
    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Getting top level menus under language root
     * @return array - top level menus
     * @author BabyWolf (Tony Nguyen)
     */
    public function getMenus() {
        try {
            $rootId = $this->_getRoot();
            $childrenIds = $this->_getChildren($rootId);
        }
        catch(VSException $e) { return array(); }

        $menus = array();
        foreach($childrenIds as $id) {
            $menus[$id] = $this->_items[$id];
        }

        return $menus;
    }

    /**
     * Getting items of a menu.
     * @return array - VSMenuEntity objects.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getMenuItems($menuId) {
        try {
            $levels = $this->_getLevels($menuId);
        }
        catch(VSException $e) { return array(); }

        $menuItems = array();
        foreach($levels as $id => $level) {
            if($id == $menuId) continue;
            $node = $this->_items[$id];
            $node->setLevel($level-1);
            $menuItems[$id] = $node;
        }

        return $menuItems;
    }

    public function getForSitemap() {
        try {
            $rootId = $this->_getRoot();
            $levels = $this->_getLevels($rootId);
        }
        catch(VSException $e) { return array(); }

        $menuItems = array();
        foreach($levels as $id => $level) {
            if($id == $rootId || $level < 2) continue;
            $node = $this->_items[$id];
            $node->setLevel($level-1);
            $menuItems[$id] = $node;
        }

        return $menuItems;
    }
}
