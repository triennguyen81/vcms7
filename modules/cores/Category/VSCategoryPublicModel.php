<?php
/**
 * Class VSCategoryModel
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Category 1.0
 */

class VSCategoryPublicModel extends VSCategory
{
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
    protected $_dataModel        = null;

    /**
     * Get products by an attribute value.
     * @param  integer $attributeId    - Attribute id.
     * @param  string  $attributeValue - Value of attribute.
     * @param  array   $filters    - Data filters.
     * @return array                  - List of VSProductEntity.
     */
    public function getByAttributeValue($attributeId = 0, $attributeValue = "", $filters = array())
    {
        if (empty($attributeId) || empty($attributeValue)) {
            throw new VSException(__METHOD__ . " - Attribute id or item value is empty");
        }

        $attributeId = intval($attributeId);

        $tableAttributeObject = TABLE_PREFIX."attributes_objects";
        $attribtributeObjectPrefix = "attributes_objects_";
        $sql = "SELECT c.* FROM " . $this->_tableName . " c " .
            "LEFT JOIN " . $tableAttributeObject . " ao ON c." . $this->_primaryKey . "=ao." . $attribtributeObjectPrefix . "object_id ";

        $condition = array();
        // Main condition filter
        $condition[] = "c.".$this->_fieldPrefix."status=1 AND ao." . $attribtributeObjectPrefix . "attribute_id=" . $attributeId .
            " AND ao." . $attribtributeObjectPrefix . "value=" . $this->doQuote($attributeValue) .
            " AND ao." . $attribtributeObjectPrefix . "object_type=".$this->doQuote('Category');

        if(!empty($filters['parent'])) {
            $parent = $filters['parent'];
            if($parent instanceof VSCategoryEntity) {
                $condition[] = "c.".$this->_fieldPrefix."left>".$parent->getLeft().
                    " AND c.".$this->_fieldPrefix."right<".$parent->getRight();
            }
        }

        // Attribute groups filter
        if (!empty($filters['attribute_groups']) && $groupIds = $filters['attribute_groups']) {
            $sql .= "LEFT JOIN " . $this->_tableAttributeGroupObject . " gr " .
            "ON gr." . $this->_attributeGroupObjectPrefix . "object_id=ao." . $attribtributeObjectPrefix . "object_id ";

            $condition[] = $this->_attributeGroupObjectPrefix . "group_id IN (" . VSString::implode(",", $groupIds) . ")";
            unset($filters['attribute_groups']);
        }

        $sql .= "WHERE ".VSString::implode(" AND ",$condition);


        // Ordering
        if (empty($filters['sort'])) {
            $sql .= " ORDER BY " . $this->_fieldPrefix . "order DESC," . $this->_primaryKey . " DESC";
        } else {
            $sql .= " ORDER BY ".$this->_buildSortQuery($filters['sort']);
        }
// ddd($sql);
        $limit = !empty($filters['limit']) ? $filters['limit'] : 12;
        $data  = $this->getPagingByCustomSQL($sql, $limit);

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

    /**
     * Get list of categories by title.
     * @param  array  $titles - List of title to get categories.
     * @return array         - List of VSCategoryEntity.
     */
    public function getByTitle($titles = array(), $order = array()) {
        $orderString = " ORDER BY ".$this->_fieldPrefix."left";
        if(!empty($order)) $orderString = " ORDER BY ".VSString::implode(",",$order,$this->_fieldPrefix."%s");

        $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."title IN(".VSString::implode(",",$titles,"'%s'").")".
            $orderString;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }
    /**
     * Retrieve all the descendants of a category
     * @param $id (int or NULL) - id of the category whose descendants we’re searching for, or NULL to start from the category root.
     * @return array -  list items of descendants
     */
    public function getDescendants($id)
    {
        $ids = $this->_getDescendants($id);
        $data    = array();

        foreach ($ids as $v) {
            $data[$v] = $this->_items[$v];
        }

        return $data;
    }

    /**
     * Retrieve all the descendants of a category
     * @param $id (int or NULL) - id of the category whose descendants we’re searching for, or NULL to start from the category root.
     * @return array -  ids of category descendants
     */
    public function getDescendantIds($id)
    {
        return $this->_getDescendants($id);
    }

    /**
     * Load categories for an item.
     * @param  mixed  $object - Object to identify module name load categories.
     * @param  integer $itemId - Object id.
     * @return array - Loaded categories.
     */
    public function getByItem($object, $itemId = 0)
    {
        if (empty($itemId)) {
            return array();
        }
        // Identify module name
        $moduleName = VSModule::parseModuleName($object);
        // Build the query
        $sqlString = "SELECT c.* FROM " . $this->_coTable . " AS co " .
        "LEFT JOIN " . $this->_tableName . " AS c ON co." . $this->_coPrefix . "categories_id=c." . $this->_fieldPrefix . "id " .
        "WHERE co." . $this->_coPrefix . "object_type=? AND co." . $this->_coPrefix . "item_id=? " .
        "ORDER BY c." . $this->_fieldPrefix . "left";

        $data = $this->query($sqlString, array($moduleName, $itemId));

        $categories = $this->parseEntities($data);

        return $categories;
    }

    public function getItemCategories($object, $itemId = 0)
    {
        if (empty($itemId)) {
            return array();
        }

        $moduleName = VSModule::parseModuleName($object);

        $sqlString = "SELECT c.* FROM " . $this->_coTable . " AS co " .
        "LEFT JOIN " . $this->_tableName . " AS c ON co." . $this->_coPrefix . "categories_id=c." . $this->_fieldPrefix . "id " .
        "WHERE co." . $this->_coPrefix . "object_type=? AND co." . $this->_coPrefix . "item_id=? " .
        "ORDER BY c." . $this->_fieldPrefix . "left";

        $results = $this->query($sqlString, array($moduleName, $itemId));

        $categories = array();
        foreach ($results as $data) {
            $category                       = clone $this->_entity->init($data);
            $categories[$category->getId()] = $category;
        }

        $this->_items = VSArray::add($categories, $this->_items);

        return $categories;
    }

    /**
     * Search category by title.
     * @param  string $keyword
     * @param  VSCategoryEntity $parentCategory
     * @return array
     */
    public function searchTitle($keyword = "", $parentCategory = null) {
        if(!$parentCategory instanceof VSCategoryEntity) {
            $parentCategoryId = $this->_getRoot();
            $parentCategory = $this->_items[$parentCategoryId];
        }

        $sql = "SELECT * FROM ".TABLE_PREFIX."categories c
            WHERE c.".$this->_fieldPrefix."title LIKE '%".$keyword."%'
            AND c.".$this->_fieldPrefix."left > ".$parentCategory->getLeft()."
            AND c.".$this->_fieldPrefix."right < ".$parentCategory->getRight();
        $data = $this->query($sql);

        return $this->parseEntities($data);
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
        $rootId = $this->_getRoot();
        $data   = $this->get(array(), array(
            $this->_fieldPrefix . 'parent_id' => $rootId,
            $this->_keyField                  => $key,
        ));

        if (!empty($data)) {
            $node                            = clone $this->_entity->init(current($data));
            $this->_items[$node->getId()]    = $node;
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
        );
        $itemId                          = $this->_appendChild($rootId, $data);
        $node                            = $this->_getNode($itemId);
        $this->_rootModules[$moduleName] = $node;

        return $node;
    }

    /**
     * Get all top level category of a module.
     * @param  mixed $arg - String of module name or instance object of an module.
     * @return array      - all top level categories of module.
     */
    public function getModuleTopLevelCategories($arg = null) {
        if (empty($arg)) {
            throw new VSException("Argument must be specified to get categories");
        }

        $moduleName = VSModule::parseModuleName($arg);

        // First getting root module category
        $rootCategory = $this->getModuleRootCategory($moduleName);
        $rootCategory->setKey('@' . $moduleName);
        $categoryIds = $this->_getChildren($rootCategory->getId());

        $categories = array();
        foreach ($categoryIds as $id) {
            $node = $this->_items[$id];

            if (!$node->getStatus()) {
                continue;
            }

            $categories[$id] = $node;
        }

        return $categories;
    }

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
        $levels = $this->_getLevels($rootCategory->getId());

        $categories = array();
        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];

            if (!$getDisable && (!$this->_items[$node->getParentId()]->getStatus() || !$node->getStatus())) {
                $node->setStatus(0);
                continue;
            }

            $node->setLevel($level - 1);

            $categories[$id] = $node;
        }

        $this->_moduleCategories[$moduleName] = $categories;

        return $categories;
    }

    /**
     * Getting root categories of all modules
     * @return array - root module categories
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleRootCategories()
    {
        $rootId      = $this->_getRoot();
        $childrenIds = $this->_getChildren($rootId);

        $categories = array();
        foreach ($childrenIds as $id) {
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    /**
     * Get children of a category.
     * @param  integer $parentId - Id of category to get its children.
     * @return array            - List of VSCategoryEntity.
     */
    public function getChildren($parentId = 0, $getDisable = false)
    {
        $childrenIds = $this->_getChildren($parentId);

        $categories = array();
        foreach ($childrenIds as $id) {
            $category = $this->_items[$id];
            if(!$getDisable && $category->getStatus()==0) continue;

            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    public function getAll()
    {
        try {
            $rootId = $this->_getRoot();
            $levels = $this->_getLevels($rootId);
        } catch (VSException $e) {return array();}

        $categories = array();
        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level - 1);
            $categories[$id] = $node;
        }

        return $categories;
    }
}
