<?php
/**
 * Class VSMenu
 */

class VSMenu extends VSBinaryTree {
	protected $_tableName = TABLE_PREFIX."menus";
    protected $_primaryKey = "menus_id";
	protected $_fieldPrefix = "menus_";
	protected $_keyField = "menus_key";
    private static $__instance = null;

    public function getMenuByKey($menuKey = "", $autoCreate=false) {
        if(empty($menuKey)) throw new VSException(__METHOD__." - No key specified to get menu");

		$rootId = $this->_getRoot();
        $menuData = $this->get(array(), array(
						$this->_fieldPrefix.'key' => $menuKey,
						$this->_fieldPrefix.'parent_id' => $rootId
					));
        if(empty($menuData)) throw new VSException(__METHOD__." - Menu does not exist with specified key");

        $menu = clone $this->_entity->init(current($menuData));
        $this->_items[$menu->getId()] = $menu;

        return $menu;
    }

    public function render($menuName="",$templateName="") {
		$menuKey = strtolower(preg_replace('~[^a-z0-9]+~i', '', $menuName));

        try {
            $menu = $this->getMenuByKey($menuKey,true);
            $levels = $this->_getLevels($menu->getId());

			$menuItems = array();
	        foreach($levels as $id => $level) {
	            if($id == $menu->getId()) continue;
	            $node = $this->_items[$id];
	            $node->setLevel($level-1);
	            $menuItems[$id] = $node;
				if($level > 1) {
					$menuItems[$node->getParentId()]->setHasChildren();
				}
	        }

            $view = VSView::getInstance();

            if(empty($templateName)) $templateName = "Menu/menu";
            $view->renderFile($templateName,array('menuitems' => $menuItems));
        }
        catch(VSException $e) {
            return;
        }
    }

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

	public function __construct() {
		parent::__construct();

		$this->_entity = VSEntity::getInstance()->load($this);
	}
}
