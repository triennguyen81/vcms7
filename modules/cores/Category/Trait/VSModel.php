<?php
/**
 * Class VSCategoryModelTrait
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Category 1.1
 */

trait VSCategoryModelTrait {
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'categories';
    protected $_primaryKey  = 'categories_id';
    protected $_fieldPrefix = 'categories_';
    protected $_keyField    = 'categories_key';
    protected $_coTable     = TABLE_PREFIX . 'categories_objects';
    protected $_coPrefix    = "categories_objects_";

    protected $_menuTree;
    protected $_rootModules      = array();
    protected $_moduleCategories = array();

    /**
     * Getting all categories of a module.
     * @return array - all categories entity of module
     */
    public function getModuleCategories($arg = null, $getDisable = false)
    {
        if (empty($arg)) {
            throw new VSException("Argument must be specified to get categories");
        }

        $moduleName = VSModule::parseModuleName($arg);
        if (isset($this->_moduleCategories[$moduleName])) {
            return $this->_moduleCategories[$moduleName];
        }

        // First getting root module category
        $rootCategory = $this->getModuleRootCategory($moduleName);
        $rootCategory->setKey('@' . $moduleName);
        $levels = $this->getLevels($rootCategory->getId());

        $categories = array();
        foreach ($levels as $categoryId => $category) {
            if(true === $getDisable && ($category->getStatus() == 0
            || $this->_items[$category->getParentId()]->getStatus() == 0)) {
                $category->setStatus(0);
                continue;
            }

            $category->setLevel($category->getLevel()-1);
            $categories[$categoryId] = $category;
        }

        $this->_moduleCategories[$moduleName] = $categories;

        return $categories;
    }

    /**
     * Getting root category of a module.
     * @return VSCategoryEntity - root category of module.
     */
    public function getModuleRootCategory($moduleName = "")
    {
        $moduleName = ucfirst($moduleName);

        if (isset($this->_rootModules[$moduleName])) {
            return $this->_rootModules[$moduleName];
        }

        $key    = strtolower($moduleName);
        $root = $this->getRoot();
        $data   = $this->get(array(), array(
            $this->_fieldPrefix . 'parent_id' => $root->getId(),
            $this->_keyField                  => $key,
        ));

        if (!empty($data)) {
            $node                            = $this->parseEntity(VSArray::first($data));
            $this->_rootModules[$moduleName] = $node;
            return $node;
        }

        // Root category doesn't existed?
        $moduleModel = VSModel::getInstance()->load('Module');
        $moduleTitle = "Root";
        if ($module = $moduleModel->getByClass($moduleName)) {
            $moduleTitle = $module->getTitle();
        } else {
            $virtualModel = VSModel::getInstance()->load('Virtual');
            try {
                $module      = $virtualModel->getByClass($moduleName);
                if($module === false) $moduleTitle = $moduleName;
                else $moduleTitle = $module->getName();
            } catch (VSException $e) {
                $moduleTitle = $moduleName;
            }
        }

        $data = array(
            $this->_keyField              => $key,
            $this->_fieldPrefix . 'title' => $moduleTitle,
            $this->_fieldPrefix.'status' => 1
        );
        $itemId                          = $this->appendChild($root->getId(), $data);
        $node                            = $this->getNode($itemId);
        $this->_rootModules[$moduleName] = $node;

        return $node;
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

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
