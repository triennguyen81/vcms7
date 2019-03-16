<?php
/**
 * Class VSCategoryModel
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Category 1.0
 */

require_once 'Trait/VSModel.php';

class VSCategoryPublicModel extends VSCategory
{
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'categories';
    protected $_primaryKey  = 'categories_id';
    protected $_fieldPrefix = 'categories_';
    protected $_keyField    = 'key';
    protected $_coTable     = TABLE_PREFIX . 'categories_objects';
    protected $_coPrefix    = 'categories_objects_';

    protected $_menuTree;
    protected $_rootModules      = array();
    protected $_moduleCategories = array();

    use VSCategoryModelTrait;

    public function getForSitemap() {
        // Check if there is specified module
        $moduleName = VSString::removeLast(VSString::removeFirst(VSRequest::vs(2)));
        if($moduleName != 'xml') {
            $moduleCategories = $this->getByModule($moduleName);
            VSArray::shift($moduleCategories);

            return $moduleCategories;
        }


        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'key IS NULL
                AND '.$this->_fieldPrefix.'status = 1';

        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Get categories by an attribute value.
     * @param  VSAttributeEntity $attribute - Attribute to get by its value.
     * @param  string  $attributeValue      - Value of attribute.
     * @param  array   $filters             - Data filters.
     * @return array                        - List of VSCategoryEntity.
     */
    public function getByAttributeValue(VSAttributeEntity $attribute = null, $attributeValue = '', $filters = array())
    {
        if (null === $attribute || empty($attributeValue)) {
            throw new VSException(__METHOD__ . ' - Attribute id or item value is empty');
        }

        $tableAttributeObject      = TABLE_PREFIX . 'attributes_objects';
        $attribtributeObjectPrefix = 'attributes_objects_';
        $sql                       = 'SELECT c.* FROM ' . $this->_tableName . ' c
            LEFT JOIN ' . $tableAttributeObject . ' ao ON c.' . $this->_primaryKey . ' = ao.' . $attribtributeObjectPrefix . 'object_id';

        $condition = array();
        // Main condition filter
        $condition[] = 'c.' . $this->_fieldPrefix . 'status = 1 AND ao.' . $attribtributeObjectPrefix . 'attribute_id = ' . $attribute->getId() .'
            AND ao.' . $attribtributeObjectPrefix . 'value = ' . $this->doQuote($attributeValue) .'
            AND ao.' . $attribtributeObjectPrefix . 'object_type = ' . $this->doQuote('Category');

        if (!empty($filters['parent'])) {
            $parent = $filters['parent'];
            if ($parent instanceof VSCategoryEntity) {
                $condition[] = 'c.' . $this->_fieldPrefix . 'left>' . $parent->getLeft() .
                ' AND c.' . $this->_fieldPrefix . 'right<' . $parent->getRight();
            }
        }

        // Attribute groups filter
        if (!empty($filters['attribute_groups']) && $groupIds = $filters['attribute_groups']) {
            $sql .= 'LEFT JOIN ' . $this->_tableAttributeGroupObject . ' gr
                ON gr.' . $this->_attributeGroupObjectPrefix . 'object_id=ao.' . $attribtributeObjectPrefix . 'object_id ';

            $condition[] = $this->_attributeGroupObjectPrefix . 'group_id IN (' . VSString::implode(',', $groupIds) . ')';
            unset($filters['attribute_groups']);
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $condition);

        // Ordering
        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'left';
        } else {
            $sql .= ' ORDER BY ' . $this->_buildSortQuery($filters['sort']);
        }

        $data       = $this->query($sql);
        $categories = $this->parseEntities($data);

        return $categories;
    }

    /**
     * Get list of categories by title.
     * @param  array  $titles - List of title to get categories.
     * @return array         - List of VSCategoryEntity.
     */
    public function getByTitle($titles = array(), $order = array())
    {
        $orderString = ' ORDER BY ' . $this->_fieldPrefix . 'left';
        if (!empty($order)) {
            $orderString = ' ORDER BY ' . VSString::implode(',', $order, $this->_fieldPrefix . '%s');
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'title IN(' . VSString::implode(',', $titles, '\'%s\'') . ')' .
            $orderString;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Load categories for an item.
     * @param  mixed  $object - Object to identify module name load categories.
     * @param  integer $itemId - Object id.
     * @return array - Loaded categories.
     */
    public function getByItem($object, $itemId = 0)
    {
        if (empty($object)) {
            return array();
        }
        // Identify module name
        $moduleName = VSModule::parseName($object);
        // Build the query
        $sqlString = 'SELECT c.* FROM ' . $this->_coTable . ' AS co ' .
        'LEFT JOIN ' . $this->_tableName . ' AS c ON co.' . $this->_coPrefix . 'category_id=c.' . $this->_fieldPrefix . 'id ' .
        'WHERE co.' . $this->_coPrefix . 'object_type=? AND co.' . $this->_coPrefix . 'object_id=? ' .
        'ORDER BY c.' . $this->_fieldPrefix . 'left';

        $data = $this->query($sqlString, array($moduleName, $itemId));

        $categories = $this->parseEntities($data);

        return $categories;
    }

    public function getItemCategories($object, $itemId = 0)
    {
        if (empty($itemId)) {
            return array();
        }

        $moduleName = VSModule::parseName($object);

        $sqlString = 'SELECT c.* FROM ' . $this->_coTable . ' AS co ' .
        'LEFT JOIN ' . $this->_tableName . ' AS c ON co.' . $this->_coPrefix . 'categories_id=c.' . $this->_fieldPrefix . 'id ' .
        'WHERE co.' . $this->_coPrefix . 'object_type=? AND co.' . $this->_coPrefix . 'item_id=? ' .
        'ORDER BY c.' . $this->_fieldPrefix . 'left';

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
    public function searchTitle($keyword = '', $parentCategory = null)
    {
        if (!$parentCategory instanceof VSCategoryEntity) {
            $parentCategory = $this->getRoot();
        }

        $sql = 'SELECT * FROM ' . TABLE_PREFIX . 'categories c
            WHERE c.' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%') . '
            AND c.' . $this->_fieldPrefix . 'left > ' . $parentCategory->getLeft() . '
            AND c.' . $this->_fieldPrefix . 'right < ' . $parentCategory->getRight();
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Get all top level category of a module.
     * @param  mixed $arg - String of module name or instance object of an module.
     * @return array      - all top level categories of module.
     */
    public function getModuleTopLevelCategories($arg = null)
    {
        if (empty($arg)) {
            throw new VSException(__METHOD__ . ' - Argument must be specified to get categories');
        }

        $moduleName = VSModule::parseName($arg);

        // First getting root module category
        $rootCategory = $this->getModuleRoot($moduleName);
        $rootCategory->setKey('@' . $moduleName);
        $categories = $this->getChildren($rootCategory->getId());

        return $categories;
    }

    /**
     * Getting root categories of all modules
     * @return array - root module categories
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleRootCategories()
    {
        $rootId      = $this->getRoot();
        $childrenIds = $this->_getChildren($rootId);

        $categories = array();
        foreach ($childrenIds as $id) {
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    public function getAll()
    {
        try {
            $rootId = $this->getRoot();
            $levels = $this->getLevels($rootId);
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
