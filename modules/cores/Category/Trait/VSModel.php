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

trait VSCategoryModelTrait
{
    /**
     * For product suggestion.
     * @param  string  $keyword
     * @param  string  $ignoreIds
     * @param  integer $limit
     * @return array - List of VSCategoryEntity
     */
    public function suggest($keyword = '', $ingoreIds = '', $limit = 30)
    {
        $conditions   = [];
        $conditions[] = $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%');
        $conditions[] = $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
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
     * @return array - all categories entity of module
     */
    public function getByModule($arg = null, $getDisable = false)
    {
        if (empty($arg)) {
            throw new VSException('Argument must be specified to get categories');
        }

        $moduleName = VSModule::parseName($arg);
        if (isset($this->_moduleCategories[$moduleName])) {
            return $this->_moduleCategories[$moduleName];
        }

        // First getting root module category
        $rootCategory = $this->getModuleRoot($moduleName);
        $rootCategory->setKey('@' . $moduleName);

        $levels = $this->getLevels($rootCategory->getId());

        $categories = array();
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
    public function getModuleRoot($moduleName = '')
    {
        $moduleName = ucfirst($moduleName);

        if (isset($this->_rootModules[$moduleName])) {
            return $this->_rootModules[$moduleName];
        }

        $key  = strtolower($moduleName);
        $root = $this->getRoot();
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'parent_id' => $root->getId(),
            $this->_fieldPrefix . 'key'       => $key,
        ));
        if (!empty($data)) {
            $node                            = $this->parseEntity(VSArray::first($data));
            $this->_rootModules[$moduleName] = $node;
            return $node;
        }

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
     * Get categories by list objects.
     * @param  array  $objects - List objects has categories
     * @return array - List categories.
     */
    public function getByObjects($objects = array(), $getDisable = false)
    {
        if (empty($objects)) {
            return array();
        }
        // Identify module name
        $moduleName = VSModule::parseName(VSArray::current($objects));
        // Build the query
        $sqlString = 'SELECT c.* FROM ' . $this->_coTable . ' AS co ' .
        'LEFT JOIN ' . $this->_tableName . ' AS c ON co.' . $this->_coPrefix . 'category_id=c.' . $this->_fieldPrefix . 'id ' .
        'WHERE co.' . $this->_coPrefix . 'object_type=' . $this->doQuote($moduleName) . ' AND co.' . $this->_coPrefix . 'object_id IN (' . VSString::implode(',', VSArray::keys($objects)) . ')';

        if ($getDisable === false) {
            $sqlString .= ' AND c.' . $this->_fieldPrefix . 'status=1';
        }

        $sqlString .= ' ORDER BY c.' . $this->_fieldPrefix . 'left';

        $data = $this->query($sqlString, array($moduleName, $itemId));

        $categories = $this->parseEntities($data);

        return $categories;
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
