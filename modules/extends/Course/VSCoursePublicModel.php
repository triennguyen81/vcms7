<?php
/**
 * Class VSCoursePublicModel
 * @category Module
 * @package Course
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
require_once 'Trait/VSModel.php';
require_once __DIR__ . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSCoursePublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'course';
    protected $_primaryKey     = 'course_id';
    protected $_fieldPrefix    = 'course_';
    protected $_useCategory    = true;
    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    private $__tableObject  = TABLE_PREFIX . 'course_objects';
    private $__objectPrefix = 'course_objects_';

    protected $_tableAttributeObject       = TABLE_PREFIX . 'attributes_objects';
    protected $_prefixAttributeObject      = 'attributes_objects_';
    protected $_tableAttributeGroupObject  = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_attributeGroupObjectPrefix = 'attribute_groups_objects_';

    protected $_tableUserGroupPrice  = TABLE_PREFIX . 'course_user_group_price';
    protected $_userGroupPricePrefix = 'course_user_group_price_';

    const VIEWED = 'viewed_course';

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
     * Get course by price range.
     * @param  array  $range - List of range (min,max).
     * @return array        - List of VScourseEntity.
     */
    public function getByPriceRange($range = array(), $filters = array())
    {
        if (empty($range)) {
            return array();
        }

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';

        $condition = array();
        if (!empty($filters['attribute_groups'])) {
            $modelAttribute      = VSModel::load('Attribute');
            $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');
            $attributeGroups     = $modelAttributeGroup->getByKeys($filters['attribute_groups']);

            $sql .= 'LEFT JOIN ' . $this->_tableAttributeGroupObject . ' gr ' .
            'ON gr.' . $this->_attributeGroupObjectPrefix . 'object_id=p.' . $this->_primaryKey . ' ';
            $condition[] = $this->_attributeGroupObjectPrefix . 'group_id IN (' . VSString::implode(',', VSArray::keys($attributeGroups)) . ') ';
            unset($filters['attribute_groups']);
        }

        // User price
        $userPriceSql = '';
        if (VSSetting::s('course_use_user_group_price', 0) == 1) {
            $modelUser = VSModel::load('User');
            $user      = $modelUser->getLoggedIn();
            if (false !== $user) {
                $sql .= 'LEFT JOIN ' . $this->_tableUserGroupPrice . ' up ' .
                'ON up.' . $this->_userGroupPricePrefix . 'course_id=p.' . $this->_primaryKey . ' ';
                $userPriceSql = '(up.' . $this->_userGroupPricePrefix . 'price >= ' . $range[0];
                if (!empty($range[1])) {
                    $userPriceSql .= ' AND up.' . $this->_userGroupPricePrefix . 'price <= ' . $range[1];
                }

                $userPriceSql .= ')';
            }
        }

        $mainSql    = 'WHERE p.' . $this->_fieldPrefix . 'status = 1  AND p.' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode());
        $priceSql   = '(p.' . $this->_fieldPrefix . 'price >= ' . $range[0];
        $specialSql = '(p.' . $this->_fieldPrefix . 'special_from <= NOW() ' .
        'AND (p.' . $this->_fieldPrefix . 'special_to >= NOW() ' .
        'OR p.' . $this->_fieldPrefix . 'special_to = ' . $this->doQuote('0000-00-00 00:00:00') . ') ' .
        'AND p.' . $this->_fieldPrefix . 'special_price >= ' . $range[0];
        if (!empty($range[1])) {
            $priceSql .= ' AND p.' . $this->_fieldPrefix . 'price <= ' . $range[1];
            $specialSql .= ' AND p.' . $this->_fieldPrefix . 'special_price <= ' . $range[1];
        }
        $priceSql .= ')';
        $specialSql .= ')';

        $sql .= $mainSql . ' AND (' . $priceSql . ' OR ' . $specialSql;
        if (!empty($userPriceSql)) {
            $sql .= ' OR ' . $userPriceSql;
        }

        $sql .= ')';

        // Visibility filters
        if (!empty($filters['visibility'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'visibility IN(' . VSString::implode(',', $filters['visibility']) . ')';
        }

        if (!empty($condition)) {
            $sql .= ' AND ' . VSString::implode(' AND ', $condition);
        }

        // Ordering
        if (empty($filters['sort'])) {
            $sql .= 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        } else {
            $sql .= 'ORDER BY ' . $this->_buildSortQuery($filters['sort']);
        }

        $limit = !empty($filters['limit']) ? $filters['limit'] : 12;
        $data  = $this->getPagingByCustomSQL($sql);

        $course = $this->parseEntities($data);

        return $course;
    }

    /**
     * Get course by an attribute value.
     * @param  integer $attributeId    - Attribute id.
     * @param  string  $attributeValue - Value of attribute.
     * @param  array   $filters        - Data filters.
     * @return array                   - List of VScourseEntity.
     */
    public function getByAttributeValue(VSAttributeEntity $attribute, $value = '', $filters = array())
    {
        if (empty($value)) {
            throw new VSException(__METHOD__ . ' - Object, attribute id or item value is empty');
        }

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableAttributeObject . ' ao
                ON p.' . $this->_primaryKey . ' = ao.' . $this->_prefixAttributeObject . 'object_id';

        $condition = array();
        // Main condition filter
        $condition[] = 'p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode()) . '
            AND p.' . $this->_fieldPrefix . 'status = 1 AND ao.' . $this->_prefixAttributeObject . 'attribute_id = ' . $attribute->getId() . '
            AND ao.' . $this->_prefixAttributeObject . 'value = ' . $this->doQuote($value) . '
            AND ao.' . $this->_prefixAttributeObject . 'object_type = ' . $this->doQuote('course');

        // Attribute groups filter
        if (!empty($filters['attribute_groups']) && $groupIds = $filters['attribute_groups']) {
            $sql .= ' LEFT JOIN ' . $this->_tableAttributeGroupObject . ' gr ' .
            'ON gr.' . $this->_attributeGroupObjectPrefix . 'object_id = ao.' . $this->_prefixAttributeObject . 'object_id ';

            $condition[] = $this->_attributeGroupObjectPrefix . 'group_id IN (' . VSString::implode(',', $groupIds) . ')';
            unset($filters['attribute_groups']);
        }

        // Add category filters
        if (!empty($filters['categories']) && VSArray::valid($filters['categories'])) {
            $sql .= ' LEFT JOIN ' . $this->_tableCategory . ' co ' .
            'ON co.' . $this->_prefixCategory . 'object_id=p.' . $this->_primaryKey . ' ';
            $condition[] = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::keys($filters['categories'])) . ') ';

            unset($filters['categories']);
        }

        // Visibility filters
        if (!empty($filters['visibility'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'visibility IN(' . VSString::implode(',', $filters['visibility']) . ')';
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $condition);

        // Ordering
        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        } else {
            $sql .= ' ORDER BY ' . $this->_buildSortQuery($filters['sort']);
        }

        $limit = !empty($filters['limit']) ? $filters['limit'] : 12;
        $data  = $this->getPagingByCustomSQL($sql, $limit);

        $course = $this->parseEntities($data);

        return $course;
    }

    /**
     * Get min price of an attribute item.
     * @param  integer $attributeId      - Attribute id.
     * @param  array   $attributeItemIds - List of attribute items' id.
     * @return array                    - List of min price (object_id => min_price).
     */
    public function getMinPriceOfAttributeItem($attributeId = 0, $attributeItemIds = array())
    {
        if (empty($attributeId) || empty($attributeItemIds)) {
            return array();
        }

        $prefixAttributeObject = 'attributes_objects_';

        $sql = 'SELECT ap.' . $prefixAttributeObject . 'value AS object_id, MIN(ap.course_price) AS min_price
            FROM (SELECT ao.attributes_objects_value,p.course_price FROM ' . $this->_tableName . ' p
                LEFT JOIN ' . TABLE_PREFIX . 'attributes_objects ao
                ON p.' . $this->_primaryKey . ' = ao.' . $prefixAttributeObject . 'object_id
                WHERE p.' . $this->_fieldPrefix . 'status = 1 AND ao.' . $prefixAttributeObject . 'object_type= ' . $this->doQuote('course') . '
                AND ao.' . $prefixAttributeObject . 'value IN(' . VSString::implode(',', $attributeItemIds) . ')
                AND ao.' . $prefixAttributeObject . 'attribute_id=' . intval($attributeId) . '
            ) ap GROUP BY ap.' . $prefixAttributeObject . 'value';

        $data   = $this->query($sql);
        $result = array();
        foreach ($data as $row) {
            $result[$row['object_id']] = $row['min_price'];
        }

        return $result;
    }

    /**
     * Load related course for objects.
     * @param array $objects
     * @return array - List of objects after loaded related course.
     */
    public function loadRelatedcourse($objects = array())
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseName(current($objects));

        $sql = 'SELECT p.*,o.' . $this->__objectPrefix . 'object_id AS id FROM ' . $this->_tableName . ' p' .
        ' LEFT JOIN ' . $this->__tableObject . ' o' .
        ' ON p.' . $this->_primaryKey . '=o.' . $this->__objectPrefix . 'course_id' .
        ' WHERE p.' . $this->_fieldPrefix . 'status=1 AND o.' . $this->__objectPrefix . 'object_type=' . $this->doQuote($moduleName) .
        ' AND o.' . $this->__objectPrefix . 'object_id IN(' . VSString::implode(',', VSArray::keys($objects)) . ')' .
        ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql);

        foreach ($data as $row) {
            $course = clone $this->_entity->init($row);
            $objects[$row['id']]->addRelatedcourse($course);
            $this->_items[$course->getId()] = $course;
        }

        return $objects;
    }

    /**
     * Get a course by id.
     * @param  integer $id     - Id of course.
     * @param  boolean  $reload - Reload data from database or cache.
     * @return VScourseEntity
     */
    public function getItem($id = 0, $reload = false)
    {
        $item = parent::getItem($id, $reload);
        if ($item->getStatus() == 0) {
            throw new VSException('Không tìm thấy sản phẩm mà bạn yêu cầu', 'course_not_exist');
        }

        if ($item->getType() == VSProductType::BUNDLE) {
            // Loading bundle models
            $bundleOptionModel = VSModel::load($this, 'Bundle/BundleOption');
            $item->addBundleOptions($bundleOptionModel->getBycourseId($item->getId()));
        }

        $this->loadConfigurableData($item);

        // Get related course
        $this->loadRelatedcourse(array($item->getId() => $item));

        // Get related articles
        if (!empty(VSRequest::vs(0)) && VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)) {
            $modelArticle = VSModel::load('Article');
            $modelArticle->loadRelatedArticles(array($item->getId() => $item));
        }

        if (VSModule::checkInstall('Business') && VSSetting::s(VSRequest::vs(0) . '_use_business', 0)) {
            $modelBusiness = VSModel::load('Business');
            $modelBusiness->loadByObject($item);
        }

        // Location
        if (VSModule::checkInstall('Location') && VSSetting::s(VSRequest::vs(0) . '_use_location', 0)) {
            $modelLocation = VSModel::load('Location');
            $modelLocation->loadByObject($item);
        }

        return $item;
    }

    public function getByIds($courseIds = array(), $filters = array())
    {
        $courseIds = VSArray::parseInt($courseIds);

        if (empty($courseIds)) {
            return array();
        }

        $sql = 'SELECT * FROM `' . $this->_tableName . '` ' .
        'WHERE ' . $this->_fieldPrefix . 'status=1 ' .
        'AND ' . $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode()) . ' ' .
        'AND ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $courseIds) . ') ';

        if (isset($filters['visibility'])) {
            $sql .= 'AND ' . $this->_fieldPrefix . 'visibility IN (' . VSString::implode(',', $filters['visibility']) . ') ';
        }

        /**
         * For sorting
         */
        if (isset($filters['sort']) && $this->_entity->hasField($filters['sort'])) {
            $sql .= 'ORDER BY ' . $this->_fieldPrefix . $filters['sort'];

            if (!empty($filters['order'])) {
                $sql .= ' ' . $filters['order'];
            }
        } else {
            $sql .= 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        }

        if (empty($filters['limit'])) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $filters['limit']);
        }

        $course = $this->parseEntities($data);
        foreach ($course as $key => $value) {
            $this->loadRelatedcourse(array($value->getId() => $value));
        }

        return $course;
    }

    public function getAll($filters = array())
    {
        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';

        $condition = array();
        /**
         * Build condition
         */
        $condition   = array();
        $condition[] = 'p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode()) .
        ' AND p.' . $this->_fieldPrefix . 'status = 1';

        // Sku & title search
        $isSearch = false;
        if (!empty($filters['title'])) {
            $title = VSString::implode(' ', $filters['title']);
            unset($filters['title']);
        }
        if (!empty($filters['sku'])) {
            $sku = VSString::implode(' ', $filters['sku']);
            unset($filters['sku']);
        }
        if (!empty($title) && $title == $sku) {
            $condition[] = 'MATCH(p.' . $this->_fieldPrefix . 'title,p.' . $this->_fieldPrefix . 'sku) AGAINST(' .
            $this->doQuote($title) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        } elseif (!empty($title) && !empty($filter['sku'])) {
            $condition[] = 'MATCH(p.' . $this->_fieldPrefix . 'title,p.' . $this->_fieldPrefix . 'sku) AGAINST(' .
            $this->doQuote($title . ' ' . $sku) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        } elseif (!empty($title)) {
            $condition[] = 'MATCH(p.' . $this->_fieldPrefix . 'title) AGAINST(' .
            $this->doQuote($title) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        } elseif (!empty($sku)) {
            $condition[] = 'MATCH(p.' . $this->_fieldPrefix . 'sku) AGAINST(' .
            $this->doQuote($sku) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        // Ignore id
        if (!empty($filters['ignore_ids'])) {
            $condition[] = 'AND p.' . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
            unset($filters['ignore_ids']);
        }

        // Add category filters
        if (!empty($filters['categories']) && $categoryIds = $filters['categories']) {
            $categoryIds = VSArray::removeEmpty($categoryIds);
            if (!empty($categoryIds)) {
                $sql .= 'LEFT JOIN ' . $this->_tableCategory . ' co ' .
                'ON co.' . $this->_prefixCategory . 'object_id=p.' . $this->_primaryKey . ' ';
                $condition[] = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', $categoryIds) . ') ';
            }

            unset($filters['categories']);
        }

        // Add attribute group filters
        if (!empty($filters['attribute_groups']) && $groupIds = $filters['attribute_groups']) {
            $sql .= 'LEFT JOIN ' . $this->_tableAttributeGroupObject . ' gr ' .
            'ON gr.' . $this->_attributeGroupObjectPrefix . 'object_id=ao.' . $this->_prefixAttributeObject . 'object_id ';
            $condition[] = 'gr.' . $this->_attributeGroupObjectPrefix . 'group_id IN (' . VSString::implode(',', $groupIds) . ') ';
            unset($filters['attribute_groups']);
        }

        // Visibility filters
        if (!empty($filters['visibility'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'visibility IN(' . VSString::implode(',', $filters['visibility']) . ')';
            unset($filters['visibility']);
        }

        // Has special price
        if (!empty($filters['special_price'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'special_price > 0 ' .
            'AND p.' . $this->_fieldPrefix . 'special_from < NOW() ' .
            'AND (p.' . $this->_fieldPrefix . 'special_to = ' . $this->doQuote('00-00-0000 00:00:00') .
            'OR p.' . $this->_fieldPrefix . 'special_to > NOW())';
            unset($filters['special_price']);
        }
        // Discount range
        if (!empty($filters['discount_range'])) {
            $condition[] = '(100-p.' . $this->_fieldPrefix . 'special_price/p.' . $this->_fieldPrefix . 'price*100)>=' . $filters['discount_range'][0] .
            ' AND (100-p.' . $this->_fieldPrefix . 'special_price/p.' . $this->_fieldPrefix . 'price*100)<=' . $filters['discount_range'][1];
            unset($filters['discount_range']);
        }

        // No special price
        if (!empty($filters['no_special_price'])) {
            $condition[] = 'p.' . $this->_fieldPrefix . 'special_price = 0 ' .
            'OR p.' . $this->_fieldPrefix . 'special_from > NOW() ' .
            'OR (p.' . $this->_fieldPrefix . 'special_to != ' . $this->doQuote('00-00-0000 00:00:00') .
            'AND p.' . $this->_fieldPrefix . 'special_to < NOW())';
            unset($filters['no_special_price']);
        }

        // Price range filter
        if (!empty($filters['price_range'])) {
            $range      = $filters['price_range'];
            $priceSql   = '((p.' . $this->_fieldPrefix . 'price >= ' . $range[0];
            $specialSql = 'OR (p.' . $this->_fieldPrefix . 'special_from <= NOW() ' .
            'AND (p.' . $this->_fieldPrefix . 'special_to >= NOW() ' .
            'OR p.' . $this->_fieldPrefix . 'special_to = ' . $this->doQuote('0000-00-00 00:00:00') . ') ' .
            'AND p.' . $this->_fieldPrefix . 'special_price > ' . $range[0];

            if (!empty($range[1])) {
                $priceSql .= ' AND p.' . $this->_fieldPrefix . 'price <= ' . $range[1];
                $specialSql .= ' AND p.' . $this->_fieldPrefix . 'special_price <= ' . $range[1];
            }

            $priceSql .= ') ';
            $specialSql .= '))';
            $condition[] = $priceSql . $specialSql;

            unset($filters['price_range']);
        }
        // Virtual filter
        if ($this->_entity->hasField('virtual')) {
            if (!empty(VSRequest::vs(0)) && empty($filters['virtual'])) {
                $condition[] = 'p.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote(VSRequest::vs(0));
            } elseif (!empty($filters['virtual'])) {
                $condition[] = 'p.' . $this->_fieldPrefix . 'virtual IN (' . VSString::implode(',', $filters['virtual'], '\'%s\'') . ')';
            }
        }

        // Assign sort
        $sort = array();
        if (!empty($filters['sort'])) {
            $sort = $filters['sort'];
            unset($filters['sort']);
        }

        // Assign limit
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        } else {
            $limit = VSSetting::s(VSRequest::vs(0) . '_public_pagesize', 12);
        }

        if (!empty($filters['areas'])) {
            $areas         = VSArray::removeNull($filters['areas']);
            $modelLocation = VSModel::load('Location');
            $locationQuery = $modelLocation->getObjectIdsByAreaIdQuery('course', VSArray::last($areas), $this->_primaryKey);
            $condition[]   = $this->_primaryKey . ' IN (' . $locationQuery . ')';
            unset($filters['areas']);
        }

        // Attribute filters
        $subSql       = array();
        $subSqlString = '';
        if (!empty($filters)) {
            $modelAttribute = VSModel::load('Attribute');
            $subSqlString   = 'SELECT ao1.' . $this->_prefixAttributeObject . 'object_id AS ' . $this->_primaryKey . ' FROM ';
            $count          = 1;
            foreach ($filters as $attr => $filter) {
                // Remove null values
                $filter = VSArray::removeNull($filter);
                // If filter value is null, ignore filter
                if (empty($filter)) {
                    continue;
                }
                // Declare negative statement
                $not = '';
                if (VSString::has($attr, 'not_')) {
                    $not  = 'NOT ';
                    $attr = VSString::removeFirst($attr, '_');
                }

                // Get attribute id
                $attributeId = VSString::removeFirst($attr, '_');
                if (!is_int($attributeId)) {
                    // Using key
                    if ($attribute = $modelAttribute->getByKey($attr)) {
                        $attributeId = $attribute->getId();
                    }
                }
                // Attribute does not exists, ignore filter
                if (empty($attributeId)) {
                    continue;
                }

                $subSql[$count] = '(SELECT ' . $this->_prefixAttributeObject . 'object_id FROM ' . $this->_tableAttributeObject .
                ' WHERE ' . $this->_prefixAttributeObject . 'attribute_id=' . intval($attributeId) .
                ' AND ' . $this->_prefixAttributeObject . 'value ' . $not . 'IN (' . VSString::implode(', ', $filter, '\'%s\'') . ')' .
                ' AND ' . $this->_prefixAttributeObject . 'object_type=' . $this->doQuote('course') . ') ao' . $count;
                if ($count > 1) {
                    $subSql[$count] .= ' ON ao1.' . $this->_prefixAttributeObject . 'object_id=ao' . $count . '.' . $this->_prefixAttributeObject . 'object_id';
                }

                $count++;
            }
        }

        if (!empty($subSql)) {
            $subSqlString .= VSString::implode(' INNER JOIN ', $subSql);
            $condition[] = 'p.' . $this->_primaryKey . ' IN (' . $subSqlString . ')';
        }

        if (!empty($condition)) {
            $sql .= 'WHERE ' . VSString::implode(' AND ', $condition);
        }

        // Ordering
        if ($isSearch === false) {
            if (empty($sort)) {
                $sql .= ' ORDER BY p.' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
            } else {
                $sql .= ' ORDER BY ' . $this->_buildSortQuery($sort);
            }
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $course = $this->parseEntities($data);

        return $course;
    }

    /**
     * Get recently updated course.
     * @param  integer $limit
     * @param  integer $ignoreId
     * @return array - List of VScourseEntity
     */
    public function getRecent($limit = 0, $ignoreId = 0)
    {
        $filters = array(
            'sort'       => array('order' => 'DESC', 'updated_at' => 'DESC', 'created_at' => 'DESC'),
            'visibility' => array(VScourseVisibility::CATALOG_SEARCH, VScourseVisibility::CATALOG),
        );

        if (!empty($limit)) {
            $filters['limit'] = $limit;
        }

        if (!empty($ignoreId)) {
            $filters['ignore_ids'] = array($ignoreId);
        }

        $course = $this->getAll($filters);

        return $course;
    }

    /**
     * Load course by list of categories.
     * The passed categories also added course as their children.
     * @param  array  $categories - List of VSCategoryEntity.
     * @return array - List of VScourseEntity.
     */
    public function loadByCategories($categories = array(), $limit = 10)
    {
        if (empty($categories)) {
            return array();
        }

        $sql = array();
        foreach ($categories as $categoryId => $category) {
            $sql[] = 'SELECT p.*,(' . $categoryId . ') as category_id FROM ' . $this->_tableName . ' p
                LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey . '
                WHERE p.' . $this->_fieldPrefix . 'status = 1 AND co.' . $this->_prefixCategory . 'category_id = ' . $categoryId . '
                GROUP BY p.' . $this->_primaryKey . '
                ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_primaryKey . ' DESC
                LIMIT 0,' . intval($limit);
        }

        $courseQL = 'SELECT a.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS a';
        $data       = $this->query($courseQL);

        $course = [];
        foreach ($data as $row) {
            $course = $this->parseEntity($row);
            $categories[$row['category_id']]->addChild($course);

            $course[$course->getId()] = $course;
        }

        return $course;
    }

    /**
     * Get course and partialy them by top level categories.
     * @param array - List of VSCategoryEntity.
     * @return array - List of VScourseEntity stored in top level categories's id.
     */
    public function loadByTopLevelCategories($categories = array(), $limit = 10)
    {
        if (empty($categories)) {
            return array();
        }

        $levels           = array();
        $previousParentId = 0;
        foreach ($categories as $category) {
            if ($category->isRoot()) {
                unset($categories[$category->getId()]);
                continue;
            }

            if ($category->getLevel() == 1) {
                $levels[$category->getId()] = array($category->getId());
                $previousParentId           = $category->getId();
            } else {
                $levels[$previousParentId][] = $category->getId();
            }

        }

        $sql = array();
        foreach ($levels as $categoryId => $categoryIds) {
            $sql[] = 'SELECT p.*,(' . $categoryId . ') as category_id FROM ' . $this->_tableName . ' p ' .
            'LEFT JOIN ' . $this->_tableCategory . ' co ' .
            'ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey .
            ' WHERE p.' . $this->_fieldPrefix . 'status = 1 AND co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', $categoryIds) . ')
            AND p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($this->lang->getLanguage()->getCode()) . '
            GROUP BY p.' . $this->_primaryKey .
            ' ORDER BY ' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_primaryKey . ' DESC ' .
                ' LIMIT 0,' . $limit;
        }
        $courseQL = 'SELECT a.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS a';
        $data       = $this->query($courseQL);

        foreach ($data as $row) {
            $course = $this->parseEntity($row);

            if (isset($categories[$row['category_id']]) && $categories[$row['category_id']] instanceof VSEntity) {
                $categories[$row['category_id']]->addChild($course);
            }

        }

        return $categories;
    }

    /**
     * Get list of course by list of categories' id.
     * @param  array   $ids          list category id
     * @param  integer $limit        limit of number result return
     * @param  integer $ignoreId     course id don't need return
     * @param  boolean $loadCategory load categories in result return or not
     * @return array                 return array of object course entity
     */
    public function getByCategoryIds($ids = array(), $filters = array())
    {
        if (empty($ids)) {
            VSDebug::logError('Get course by category in public error: category id is empty.');
            return array();
        }

        $limit = 12;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        }

        $loadCategory = false;
        if (!empty($filters['load_category'])) {
            $loadCategory = $filters['load_category'];
            unset($filters['load_category']);
        }

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p' .
        ' LEFT JOIN ' . $this->_tableCategory . ' co' .
        ' ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey;

        $condition   = array();
        $condition[] = 'p.' . $this->_fieldPrefix . 'status = 1
            AND p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode()) . '
            AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('course') . '
            AND co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', $ids) . ')' . '
            AND p.' . $this->_fieldPrefix . 'visibility IN (' . VScourseVisibility::CATALOG . ',' . VScourseVisibility::CATALOG_SEARCH . ')';

        if (!empty($filters['ignore_ids'])) {
            $condition[] = 'p.' . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
            unset($filters['ignore_ids']);
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $condition) .
        ' GROUP BY p.' . $this->_primaryKey;
        // Ordering
        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_primaryKey . ' DESC';
        } else {
            $sql .= ' ORDER BY ' . $this->_buildSortQuery($filters['sort']);
        }

        // Paging flag
        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $limit, $paging);
        $course = $this->parseEntities($data);

        // Load categories for course
        if ($loadCategory) {
            $categoryModel       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($categoryModel, 'Object');
            $modelCategoryObject->mapItems($course, $categoryModel->getByModule($this));
        }

        return $course;
    }

    public function searchTitle($keyword = '', $paging = false)
    {
        $filters = array(
            'visibility' => array(VScourseVisibility::SEARCH, VScourseVisibility::CATALOG_SEARCH),
            'status'     => 1,
            'lang'       => VSLanguagePublic::getInstance()->getLanguage()->getCode(),
            'paging'     => $paging,
        );

        return $this->search($keyword, array('title', 'sku'), $filters);
    }

    /**
     * Get list of viewed course.
     * @param  integer $limit - Limit course to get.
     * @return array         - List of VScourseEntity.
     */
    public function getViewedcourse($limit = 0)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('course_viewed_limit', 16);
        }

        $course = $this->getByIds(VSCookie::get(self::VIEWED), array(
            'visibility' => array(VScourseVisibility::CATALOG, VScourseVisibility::CATALOG_SEARCH),
            'pagesize'   => $limit,
        ));

        if (empty($course)) {
            return array();
        }

        return $course;
    }

    /**
     * Set a course to list of viewed course.
     * @param  integer $courseId - course id.
     */
    public function setViewed($courseId = 0)
    {
        $viewedcourse = VSCookie::get(self::VIEWED);

        if (!is_array($viewedcourse)) {
            $viewedcourse = array();
        }

        if (!in_array($courseId, $viewedcourse)) {
            $viewedcourse[] = $courseId;
        }

        $expireTime = 1 * 365 * 24 * 60; // One year
        VSCookie::set(self::VIEWED, $viewedcourse, $expireTime);
    }

    public function getForSiteMap()
    {
        $sql = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE ' . $this->_fieldPrefix . 'status > 0 AND ' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode());
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Get related articles of an course.
     * @param  integer $courseId course id
     * @param  string  $virtual   get by virtual article
     * @return array - List of VSArticleEntity
     */
    public function getRelatedArticles($courseId = 0, $virtuals = null)
    {
        if (empty($virtuals)) {
            $virtuals = array('Article');
        }

        $courseId = intval($courseId);

        $sql = 'SELECT ' . $this->__objectPrefix . 'object_id FROM ' . $this->__tableObject .
        ' WHERE ' . $this->__objectPrefix . 'course_id=?' .
        ' AND ' . $this->__objectPrefix . 'object_type=?';

        $data = $this->query($sql, array($courseId, 'Article'));
        $ids  = array();

        foreach ($data as $v) {
            $ids[] = $v[$this->__objectPrefix . 'object_id'];
        }

        $modelArticle = VSModel::load('Article');

        return $modelArticle->virtualFilters($virtuals)->getByIds($ids);
    }

    use VScourseModelTrait;
}
