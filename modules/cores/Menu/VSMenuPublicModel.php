<?php
/**
 * Class VSMenuModel
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSMenuPublicModel extends VSMenu
{
    private static $__instance = null;
    protected $_menuTree;
    protected $_customLinkObjectName = 'CustomLink';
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
            $rootId = $this->getRoot();
            $childrenIds = $this->_getChildren($rootId);
        }
        catch(VSException $e) { return []; }

        $menus = [];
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
            $levels = $this->getLevels($menuId);
        }
        catch(VSException $e) { return []; }

        $menuItems = [];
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
            $root = $this->getRoot();
            $levels = $this->getLevels($root->getId());
        }
        catch(VSException $e) { return []; }

        $menuItems = [];
        foreach($levels as $item) {
            if($item->getLevel() < 2 || $item->getVisible() != 2) continue;
            if(VSString::has($item->getPath(),'//') && !VSString::has($item->getPath(),VSURL::base())) continue;
            
            $item->setLevel($item->getLevel()-1);
            $menuItems[$item->getId()] = $item;
        }

        return $menuItems;
    }
}
