<?php
/**
 * Class VSCategoryModelTrait
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Category 1.1
 */

trait VSCategoryModelTrait
{
    private static $__instance = null;

    // Schema config
    protected $_tableObject  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixObject = 'categories_objects_';

    protected $_menuTree;
    protected $_rootModules      = [];
    protected $_moduleCategories = [];

    /**
     * Count level of category under module root category.
     *
     * @param VSCategoryEntity $category
     * @return int
     */
    public function countLevel(VSBinaryTreeEntity $category = null):?int {
        $level = parent::countLevel($category);
        if(null === $level) return $level;

        return $level - 3;
    }

    /**
     * Load categories for an item.
     * @param  mixed  $object - Object to identify module name load categories.
     * @param  integer $itemId - Object id.
     * @return array - Loaded categories.
     */
    public function getByItem(VSEntity $object)
    {
        // Identify module name
        $moduleName = $object->getModuleName();
        // Build the query
        $sql = 'SELECT c.* FROM ' . $this->_tableObject . ' co
            LEFT JOIN ' . $this->_tableName . ' c
                ON co.' . $this->_prefixObject . 'category_id = c.' . $this->_fieldPrefix . 'id
            WHERE co.' . $this->_prefixObject . 'object_type = ' . $this->doQuote($moduleName) . '
                AND co.' . $this->_prefixObject . 'object_id = ' . $object->getId() . '
            ORDER BY c.' . $this->_fieldPrefix . 'left';
        $data = $this->query($sql);
        
        $categories = $this->parseEntities($data);

        return $categories;
    }

    public function getRootOfPath($categoryId = 0) {
        return VSArray::first(parent::getPath($categoryId));
    }

    /**
     * Get categories in path go from category with specified id to root.
     *
     * @param integer $categoryId
     * @return array
     */
    public function getPath($categoryId = 0):array {
        $items = parent::getPath($categoryId);
        foreach($items as $item) {
            if(!empty($item->getKey())) unset($items[$item->getId()]);
        }

        return $items;
    }
    /**
     * For product suggestion.
     * @param  string  $keyword
     * @param  string  $ignoreIds
     * @param  integer $limit
     * @return array - List of VSCategoryEntity
     */
    public function suggest($keyword = '', $ingoreIds = '', $limit = 30, $root = 0)
    {
        $conditions   = [];
        $conditions[] = $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%');
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        if ($root instanceof VSCategoryEntity) {
            $conditions[] = $this->_fieldPrefix . 'left > ' . $root->getLeft() .
            ' AND ' . $this->_fieldPrefix . 'right < ' . $root->getRight();
        }

        $sql  = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Getting all categories of a module.
     * @return array - all categories entity of module
     */
    public function getModuleCategories($arg = null, $getDisable = false)
    {
        VSException::deprecated(__METHOD__, __CLASS__ . '::getByModule()');
    }

    /**
     * Getting root category of a module.
     * @return VSCategoryEntity - root category of module.
     */
    public function getModuleRootCategory($moduleName = '')
    {
        VSException::deprecated(__METHOD__, __CLASS__ . '::getModuleRoot()');
    }

    /**
     * Getting all categories of a module.
     *
     * @param mixed $moduleName String name of module or object to identify module.
     * @param boolean $getDisable
     * @return array
     */
    public function getByModule($arg = null, $getDisable = false):array
    {
        if (empty($arg)) {
            throw new VSException('Argument must be specified to get categories');
        }

        $moduleName = VSString::replace(VSModule::parseName($arg), '@');

        if (isset($this->_moduleCategories[$moduleName])) {
            return $this->_moduleCategories[$moduleName];
        }

        // First getting root module category
        $rootCategory = $this->getModuleRoot($moduleName);
        $rootCategory->setKey('@' . $moduleName);

        $levels     = $this->getLevels($rootCategory->getId());
        
        $categories = [];
        foreach ($levels as $categoryId => $category) {
            if (false === $getDisable && ($category->getStatus() == 0
                || (isset($this->_items[$category->getParentId()])
                    && $this->_items[$category->getParentId()]->getStatus() == 0))) {
                $category->setStatus(0);
                continue;
            }

            $categories[$categoryId] = $category;
        }

        $this->_moduleCategories[$moduleName] = $categories;

        return $categories;
    }

    /**
     * Getting root category of a module.
     * @return VSCategoryEntity - root category of module.
     */
    public function getModuleRoot($moduleName = '', $autoCreated = true)
    {
        $moduleName = ucfirst($moduleName);

        if (isset($this->_rootModules[$moduleName])) {
            return $this->_rootModules[$moduleName];
        }

        $key  = strtolower($moduleName);
        $root = parent::getRoot();
        $data = $this->get([], array(
            $this->_fieldPrefix . 'parent_id' => $root->getId(),
            $this->_fieldPrefix . 'key'       => $key,
        ));
        if (!empty($data)) {
            $node                            = $this->parseEntity(VSArray::first($data));
            $this->_rootModules[$moduleName] = $node;
            return $node;
        }

        if(true !== $autoCreated) return null;

        // Root category doesn't existed?
        $moduleModel = VSModel::load('Module');
        $moduleTitle = 'Root';
        if ($module = $moduleModel->getByClass($moduleName)) {
            $moduleTitle = $module->getTitle();
        } else {
            $virtualModel = VSModel::load('Virtual');
            try {
                $module = $virtualModel->getByClass($moduleName);
                if ($module === false) {
                    $moduleTitle = $moduleName;
                } else {
                    $moduleTitle = $module->getName();
                }

            } catch (VSException $e) {
                $moduleTitle = $moduleName;
            }
        }

        $data = array(
            'key'    => $key,
            'title'  => $moduleTitle,
            'status' => 1,
        );

        $this->start();
        $rootCategory = $this->appendChild($root->getId(), $data);
        $this->end();

        $this->_rootModules[$moduleName] = $rootCategory;

        return $rootCategory;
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
