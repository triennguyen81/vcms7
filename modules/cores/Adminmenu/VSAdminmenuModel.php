<?php
/**
 * Class VSAdminmenuModel
 * @category Module
 * @package Adminmenu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAdminmenuModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'admin_menus';
    protected $_primaryKey  = 'admin_menus_id';
    protected $_fieldPrefix = 'admin_menus_';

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

    public function move($id = 0, $parentId = 0, $order = 0)
    {
        if (empty($id)) {
            throw new VSException(__METHOD__ . ' - Menu id cannot be empty');
        }
        $order = intval($order);
        $item  = $this->getItem($id);
        $item->setParentId($parentId);

        $data = $this->get([], array(
            $this->_fieldPrefix . 'parent_id' => $item->getParentId(),
            $this->_fieldPrefix . 'status'    => 1,
        ), 'ORDER BY ' . $this->_fieldPrefix . 'order LIMIT ' . intval($order) . ',1');

        if (empty($data) || $order == 0) {
            $maxId = $this->max($this->_fieldPrefix . 'id');
            $after = $this->getItem($maxId);
            $item->setOrder($after->getOrder() - 1);
        } else {
            $before = clone $this->_entity->init(current($data));
            $item->setOrder($before->getOrder() + 1);
        }

        $result = $this->update(
            array(
                $this->_fieldPrefix . 'order'     => $item->getOrder(),
                $this->_fieldPrefix . 'parent_id' => $item->getParentId(),
            ),
            array($this->_primaryKey => $item->getId())
        );

        if ($result == false) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình cập nhật vị trí menu',
                'adminmenu_move_error'
            );
        }

        return true;
    }

    public function getLastId()
    {
        return $this->getLastRowId();
    }

    private function __countChildren($menuId = 0)
    {
        $menuId = intval($menuId);
        return $this->count($this->_fieldPrefix . 'parent_id=' . $menuId);
    }

    /**
     * Edit a menu.
     * @param  integer $menuId
     * @param  array   $data
     * @return VSAdminMenuEntity
     */
    public function edit($menuId = 0, $data = [])
    {
        $menuId = intval($menuId);
        $menu   = $this->_entity->init($data);
        // Check if user choose itself as parent
        if ($menu->getParentId() == $menuId) {
            throw new VSException(
                'Menu id và parent id không thể trùng nhau',
                'adminmenu_parent_error'
            );
        }

        // Check if this menu has children
        if ($this->__countChildren($menuId) > 0 && $menu->getParentId() != 0) {
            throw new VSException(
                'Hệ thống menu hai cấp, chỉ menu không có con mới có thể làm con của menu khác',
                'adminmenu_child_error'
            );
        }

        parent::edit($menuId, $data);
        $menu->setTitle($data['title']);

        return $menu;
    }

    private function __deleteChildren($parentId = 0)
    {
        $parentId = intval($parentId);
        // First getting all children
        $childrenData = $this->get([], array($this->_fieldPrefix . 'parent_id' => $parentId));
        foreach ($childrenData as $data) {
            $menu = $this->_entity->init($data);
            $menu->removeTitle();
        }

        $this->massDelete(array($this->_fieldPrefix . 'parent_id' => $parentId));
    }

    public function remove($menuId = 0)
    {
        $menuItem = $this->getItem($menuId);

        // Saving title so that we can set it back if deleting error later
        $menuTitle = $menuItem->getTitle();
        $menuItem->removeTitle();

        // Error deleting?
        if (!$this->delete($menuId)) {
            // Set back the menu title
            $menuItem->setTitle($menuTitle);
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá dữ liệu menu',
                'adminmenu_delete_error'
            );
        }

        if ($menuItem->getParentId() == 0) {
            $this->__deleteChildren($menuItem->getId());
        }
        unset($this->_items[$menuItem->getId()]);

        return true;
    }

    public function getMenuByPath($path = '')
    {
        $menuData = $this->get([], array($this->_fieldPrefix . 'path' => $path));

        if (empty($menuData)) {
            return false;
        }

        $menuItem                         = clone $this->_entity->init(current($menuData));
        $this->_items[$menuItem->getId()] = $menuItem;

        return $menuItem;
    }

    /**
     * Add an adminmenu. Override method of parent.
     * @param  array $data
     * @return integer - Admin menu id.
     */
    public function add($data = [])
    {
        if (empty($data['title']) && empty($data['path'])) {
            throw new VSException(__METHOD__ . ' - Title and path are empty');
        }
        // ddd($data);
        // Start transaction
        $this->start();

        $menuId = parent::add($data);
        $menu   = $this->getItem($menuId);
        $menu->setTitle($data['title']);

        $this->end(); // Commit transaction
        return $menuId;
    }

    public function getAll($getActive = false, $setActive = false)
    {

        $condition = [];
        if ($getActive) {
            $condition = array($this->_fieldPrefix . 'status' => 1);
        }

        $requestPath = null;
        if ($setActive) {
            $requestPath = VSRequest::getInstance()->vs();
        }

        $list = $this->get([], $condition,
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC');
        $menus = $this->parseEntities($list);

        foreach ($menus as $menuId => $menu) {
            if ($requestPath !== null && $requestPath == $menu->getPath()) {
                $menu->setActive();
            }

            if ($menu->getParentId() > 0) {
                if (!isset($menus[$menu->getParentId()])) {
                    continue;
                }

                $menus[$menu->getParentId()]->addChild($menu);
                unset($menus[$menuId]);
            }
        }
        /*foreach ($data as $row) {
        $menuItem = $this->parseEntity($row);

        if ($requestPath !== null && $requestPath == $menuItem->getPath()) {
        $menuItem->setActive();
        }

        if ($menuItem->getParentId() > 0) {
        if (!isset($menus[$menuItem->getParentId()])) {
        continue;
        }

        $menus[$menuItem->getParentId()]->addChild($menuItem);
        } else {
        $menus[$menuItem->getId()] = $menuItem;
        }

        }*/

        $this->_items = $menus;

        return $menus;
    }
}
