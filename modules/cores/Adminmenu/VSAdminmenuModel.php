<?php
/**
 * Class VSAdminMenuModel
 */

class VSAdminmenuModel extends VSModelBackend
{
    protected $_tableName = TABLE_PREFIX."admin_menus";
    protected $_primaryKey = "admin_menus_id";
    protected $_menu = array();

    /**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

    public function __construct()
    {
        parent::__construct();
        $this->entity = VSEntity::getInstance()->load($this, 'VSAdminmenuEntity');
    }

    public function reset() {
        $this->_menu = array();
    }

    public function updateMenu($menuId=0, $data = array()) {
        $menuItem = $this->getMenu($menuId);
        if(!$menuItem) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Menu with specified id does not exist: ".__LINE__);
            return;
        }

        $menuItem = $this->_makeMenuItem($data);
        $result = $this->update($menuItem->getMappingData(),array($this->_primaryKey => $menuItem->getId()));
        if($result === false) return;

        if(!$menuItem->setTitle($data['admin_menus_title'])) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while set menu title: ".__LINE__);
            return;
        }

        return true;
    }

    public function deleteMenu($menuId=0) {
        $menuItem = $this->getMenu($menuId);
        if(!$menuItem) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Menu with specified id does not exist: ".__LINE__);
            return;
        }

        // Saving title so that we can set it back if deleting error later
        $menuTitle = $menuItem->getTitle();
        if(!$menuItem->removeTitle()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while removing menu title (#".$menuItem->getId()."): ".__LINE__);
            return;
        }

        // Error deleting?
        if(!$this->delete($menuId)) {
            // Set back the menu title
            $menuItem->setTitle($menuTitle);
            return;
        }

        unset($this->_menu[$menuItem->getId()]);

        return true;
    }

    public function getMenu($menuId=0) {
        $menuId = intval($menuId);

        if(isset($this->_menu[$menuId])) return $this->_menu[$menuId];

        $menuData = $this->get(array(),array($this->_primaryKey => $menuId));

        if(empty($menuData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Menu with specified id does not exist: ".__LINE__);
            return;
        }

        $menuItem = $this->_makeMenuItem(current($menuData));
        $this->_menu[$menuItem->getId()] = $menuItem;

        return $menuItem;
    }

    public function insertMenu($data = array()) {
        $menuItem = $this->_makeMenuItem($data);

        // Start transaction
        $this->start();
        $menuId = $this->insert($menuItem->getMappingData());

        if(!$menuId) return;

        $menuItem->setId($menuId);
        if(!$menuItem->setTitle($data['admin_menus_title'])) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while set menu title: ".__LINE__);
            $this->back(); // Transaction rollback
            return;
        }

        $this->end(); // Commit transaction
        return $menuId;
    }

    public function getAll($getActive=FALSE,$setActive=FALSE) {

        $condition = array();
        if($getActive) {
            $condition = array('admin_menus_status' => 1);
        }

        $requestPath = null;
        if($setActive) {
            $requestPath = VSRequest::getInstance()->vs();
        }

        $menuData = $this->get(array(),$condition,"ORDER BY admin_menus_parent_id, admin_menus_order");
        foreach($menuData as $k => $v) {
            $menuItem = clone $this->entity->init($v);//ddd($this->entity);//$this->_makeMenuItem($v);
            if($requestPath !== null && $requestPath == $menuItem->getPath()) $menuItem->setActive();
            if($menuItem->getParentId()) {
                if($menuItem->isActive())
                    $this->_menu[$menuItem->getParentId()]->setActive();
                $this->_menu[$menuItem->getParentId()]->addChild($menuItem);
            }
            else
                $this->_menu[$menuItem->getId()] = $menuItem;
        }

        return $this->_menu;
    }

    protected function _makeMenuItem($data=array()) {
        // $menuItem = new VSAdminMenuEntity();

        $this->entity->setId($data['admin_menus_id']);
        $this->entity->setParentId($data['admin_menus_parent_id']);
        $this->entity->setPath($data['admin_menus_path']);
        $this->entity->setIcon($data['admin_menus_icon']);
        $this->entity->setOrder($data['admin_menus_order']);
        $this->entity->setStatus($data['admin_menus_status']);

        return $this->entity;
    }
}
