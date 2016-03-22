<?php
/**
 * Class VSHelperModel
 */

class VSVirtualModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "virtuals";
    protected $_primaryKey  = "virtuals_id";
    protected $_fieldPrefix = "virtuals_";
    public $lang;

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
        $this->lang = VSLanguageBackend::getInstance();
    }

    public function add($data=array()) {
        // Init virtual module
        $virtual = $this->getEntity($data);
        // Getting parent model
        $parentModel = VSModel::getInstance()->load($virtual->getParentClass());
        $parentEntity = $parentModel->getEntity(array());

        // Begin transaction
        $this->start();
        // Checking if modules has virtual field
        if(!$parentEntity->hasField('virtual')) {
            // If not, adding it
            $result = $parentModel->addColumn(array(
                'name' => "virtual",
                'type' => "VARCHAR(32)",
                'after' => "id",
                'index' => "virtual"
            ));
            if($result === false) {
                $this->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình thêm cột virtual cho module cha %s",
                    'virtual_add_column_error', $virtual->getParentClass()
                );
            }
        }
        // Creating menu
        try {
            $menuModel = VSModel::getInstance()->load('Adminmenu');
            $menuData = array(
                'admin_menus_title' => $virtual->getName(),
                'admin_menus_path' => strtolower($virtual->getClass()),
                'admin_menus_icon' => 'fa-android',
                'admin_menus_status' => 'on'
            );

            $menuParentId = $menuModel->add($menuData);

            // Identify if module has category
            if($parentModel->hasMultipleCategories() || $parentEntity->hasField('categories_id')) {
                // Category menu
                $menuData = array(
                    'admin_menus_title' => $this->lang->t('global_category',"Danh mục"),
                    'admin_menus_path' => 'category/index/'.strtolower($virtual->getClass()),
                    'admin_menus_icon' => 'fa-bars',
                    'admin_menus_status' => 'on',
                    'admin_menus_parent_id' => $menuParentId
                );
                $menuModel->add($menuData);
                // List menu
                $menuData = array(
                    'admin_menus_title' => $this->lang->t('global_list',"Danh sách"),
                    'admin_menus_path' => strtolower($virtual->getClass()).'/index',
                    'admin_menus_icon' => 'fa-list',
                    'admin_menus_status' => 'on',
                    'admin_menus_parent_id' => $menuParentId
                );
                $menuModel->add($menuData);
            }
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }

        return parent::add($data);
    }

    public function getModule($className = "") {
        $data = $this->get(array(),array($this->_fieldPrefix.'class' => $className));

        $virtual = $this->getEntity(current($data));

        $moduleModel = VSModel::getInstance()->load('Module');

        return $moduleModel->getModuleByClass($virtual->getParentClass());
    }

    public function hasModule($moduleName = "") {
        $moduleName = strtolower($moduleName);
        $result = $this->count($this->_fieldPrefix.'class='.$this->doQuote($moduleName));
        if($result > 0) return true;
        return false;
    }

    public function getAll($getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'] = array($this->_fieldPrefix.'status' => 1);
        }
        $elms['order'] = $this->_fieldPrefix.'class';

        $data = $this->getPaging($elms);
        $items = array();
        foreach ($data as $k => $v) {
            $item = clone $this->_entity->init($v);
            $items[$item->getId()] = $item;
        }

        $this->_items = array_merge($items,$this->_items);

        return $items;
    }
}
