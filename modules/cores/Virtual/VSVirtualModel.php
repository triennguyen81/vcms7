<?php
/**
 * Class VSVirtualModel
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSVirtualModel extends VSVirtual
{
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
     * Overwrite add method of VSModel (parent).
     * @param array $data - Data to add.
     * @param boolean $createMenu - Create menu or not.
     * @return Return of parent::add() method.
     */
    public function add($data = array(), $createMenu = true)
    {
        // Init virtual module
        $virtual = $this->getEntity($data);

        if($this->hasModule($virtual->getClass())) {
            throw new VSException("Tên lớp module mà bạn muốn tạo đã tồn tại",'virtual_class_existed');
        }

        // Getting parent model
        $parentModel  = VSModel::getInstance()->load($virtual->getParentClass());
        $parentEntity = $parentModel->getEntity(array());

        // Begin transaction
        $this->start();
        // Checking if modules has virtual field
        if (!$parentEntity->hasField('virtual')
            && !$parentModel instanceof VSBinaryTree) {
            // If not, adding it
            $result = $parentModel->addColumn(array(
                'name'  => "virtual",
                'type'  => "VARCHAR(32)",
                'after' => "id",
                'index' => "virtual",
            ));
            if ($result === false) {
                $this->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình thêm cột virtual cho module cha %s",
                    'virtual_add_column_error', $virtual->getParentClass()
                );
            }

            // Updating old content with parent class for virtual field
            $sql = "UPDATE " . $parentModel->getTableName() . " SET " .
            $parentModel->getFieldPrefix() . "virtual = ?";
            $this->query($sql, array($virtual->getParentClass()));
        }
        // Creating menu
        try {
            if ($createMenu) {
                $menuModel = VSModel::getInstance()->load('Adminmenu');
                $menuData  = array(
                    'admin_menus_title'  => $virtual->getName(),
                    'admin_menus_path'   => strtolower($virtual->getClass()),
                    'admin_menus_icon'   => 'fa-android',
                    'admin_menus_status' => 'on',
                );

                $menuParentId = $menuModel->add($menuData);

                // Identify if module has category
                if ($parentModel->entityHasParents() || $parentEntity->hasField('categories_id')) {
                    $language = VSLanguageBackend::getInstance();
                    // Category menu
                    $menuData = array(
                        'admin_menus_title'     => $language->t('global_category', "Danh mục"),
                        'admin_menus_path'      => 'category/index/' . strtolower($virtual->getClass()),
                        'admin_menus_icon'      => 'fa-bars',
                        'admin_menus_status'    => 'on',
                        'admin_menus_parent_id' => $menuParentId,
                    );
                    $menuModel->add($menuData);
                    // List menu
                    $menuData = array(
                        'admin_menus_title'     => $language->t('global_list', "Danh sách"),
                        'admin_menus_path'      => strtolower($virtual->getClass()) . '/index',
                        'admin_menus_icon'      => 'fa-list',
                        'admin_menus_status'    => 'on',
                        'admin_menus_parent_id' => $menuParentId,
                    );
                    $menuModel->add($menuData);
                }
            }
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        return parent::add($data);
    }

    /**
     * Get real module specified by class name of virtual module.
     * @param  string $className - Class name of virtual module.
     * @return VSModuleEntity
     */
    public function getModule($className = "")
    {
        $data = $this->get(array(), array($this->_fieldPrefix . 'class' => $className));

        $virtual = $this->getEntity(current($data));

        $moduleModel = VSModel::getInstance()->load('Module');

        return $moduleModel->getModuleByClass($virtual->getParentClass());
    }

    /**
     * Get list of virtual modules.
     * @param  boolean $getActive - Just get active module or all.
     * @return array of VSVirtualEntity - List of virtual modules.
     */
    public function getAll($all = false, $getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'] = array($this->_fieldPrefix . 'status' => 1);
        }
        $elms['order'] = $this->_fieldPrefix . 'class';

        if($all) $data = $this->get(array(),$where, $elms['order']);
        else $data  = $this->getPaging($elms);

        $items = array();
        foreach ($data as $k => $v) {
            $item                  = clone $this->_entity->init($v);
            $items[$item->getId()] = $item;
        }

        $this->_items += $items;

        return $items;
    }

    public function all()
    {
        $list = parent::all();
        $data = array();

        foreach ($list as $k => $v) {
            $item                 = clone $this->_entity->init($v);
            $data[$item->getId()] = $this->_items[$item->getId()] = $item;
        }

        return $data;
    }
}
