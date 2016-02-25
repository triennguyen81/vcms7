<?php
/**
 * Class VSHelperModel
 */

class VSHelperModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "helpers";
    protected $_primaryKey  = "helpers_id";
    protected $_fieldPrefix = "helpers_";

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

    public function setStatus($menuId = 0, $status = 0)
    {
        $helper   = $this->getItem($menuId);
        $result = $this->update(array($this->_fieldPrefix . 'status' => $status),
            array($this->_primaryKey => $helper->getId()));

        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình thay đổi tình trạng menu",
                'adminmenu_update_status_error'
            );
        }

        return true;
    }

    public function updateMenu($menuId = 0, $data = array())
    {
        $helper = $this->_entity->init($data);

        if ($data['admin_menus_parent_id'] == $menuId) {
            throw new VSException(
                "Menu id và parent id không thể trùng nhau",
                'adminmenu_parent_error'
            );
        }

        $result = $this->update($helper->getMappingData(), array($this->_primaryKey => $helper->getId()));
        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu",
                'adminmenu_update_error'
            );
        }

        $helper->setTitle($data['admin_menus_title']);

        return true;
    }

    public function deleteMenu($menuId = 0)
    {
        $helper = $this->getItem($menuId);

        // Saving title so that we can set it back if deleting error later
        $menuTitle = $helper->getTitle();
        $helper->removeTitle();

        // Error deleting?
        if (!$this->delete($menuId)) {
            // Set back the menu title
            $helper->setTitle($menuTitle);
            throw new VSException(
                "Có lỗi xảy ra trong quá trình xoá dữ liệu menu",
                'adminmenu_delete_error'
            );
        }

        unset($this->_menu[$helper->getId()]);

        return true;
    }

    public function getMenuByPath($path = "")
    {
        $helperData = $this->get(array(), array('admin_menus_path' => $path));

        if (empty($helperData)) {
            throw new VSException(
                "Không tìm thấy menu với đường dẫn được xác định",
                'adminmenu_path_not_exist'
            );
        }

        $helper                        = clone $this->_entity->init(current($helperData));
        $this->_menu[$helper->getId()] = $helper;

        return $helper;
    }

    public function insertMenu($data = array())
    {
        $helper = clone $this->_entity->init($data);

        // Start transaction
        $this->start();
        $menuId = $this->insert($helper->getMappingData());

        if (!$menuId) {
            $this->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình insert menu",
                'adminmenu_insert_error'
            );
        }

        $helper->setId($menuId);
        try {
            $helper->setTitle($data['admin_menus_title']);
        } catch (VSException $e) {
            $this->back(); // Transaction rollback
            throw $e;
        }

        $this->end(); // Commit transaction
        return $menuId;
    }

    public function getAll($getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'] = array('admin_menus_status' => 1);
        }

        $elms['order'] = $this->_fieldPrefix.'path';

        $helperData = $this->getPaging($elms);
        $helpers = array();
        foreach ($helperData as $k => $v) {
            $helper = clone $this->_entity->init($v);
            $helpers[$helper->getId()] = $helper;
        }

        $this->_items = array_merge($helpers,$this->_items);

        return $helpers;
    }
}
