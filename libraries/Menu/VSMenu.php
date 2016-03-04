<?php
/**
 * Class VSMenu
 */

class VSMenu extends VSBinaryTree {
	protected $_tableName = TABLE_PREFIX."menus";
    protected $_primaryKey = "menus_id";
	protected $_fieldPrefix = "menus_";
    private static $__instance = null;

    public function getMenuByKey($menuKey = "") {
        if(empty($menuKey)) throw new VSException(__METHOD__." - No key specified to get menu");

        $menuData = $this->get(array(),array($this->_fieldPrefix.'key' => $menuKey));
        if(empty($menuData)) throw new VSException(__METHOD__." - Menu does not exist with specified key");

        $menu = clone $this->_entity->init(current($menuData));
        $this->_items[$menu->getId()] = $menu;

        return $menu;
    }

    public function render($menuKey="",$templateName="") {
        try {
            $menu = $this->getMenuByKey($menuKey);
            $descendantIds = $this->_getDescendants($menu->getId());
            $view = VSView::getInstance();

            if(empty($templateName)) $templateName = "Menu/menu";
            $view->renderFile($templateName,array('menuids' => $descendantIds,'menus' => $this->_items));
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
