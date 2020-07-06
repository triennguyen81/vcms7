<?php
/**
 * Class VSProductPublicModel
 * @category Module
 * @package Product
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Group
 */
require_once 'Trait'.DS.'VSModel'.PHP_EXT;
require_once __DIR__ . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSProductPublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'products';
    protected $_primaryKey     = 'products_id';
    protected $_fieldPrefix    = 'products_';
    
    protected $_tableCategory  = TABLE_PREFIX . 'categories_objects';
    protected $_prefixCategory = 'categories_objects_';

    private $_tableObject  = TABLE_PREFIX . 'products_objects';
    private $_prefixObject = 'products_objects_';

    protected $_tableAttributeObject       = TABLE_PREFIX . 'attributes_objects';
    protected $_prefixAttributeObject      = 'attributes_objects_';
    protected $_tableAttributeGroupObject  = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_prefixAttributeGroupObject = 'attribute_groups_objects_';

    protected $_tableUserGroupPrice  = TABLE_PREFIX . 'product_user_group_price';
    protected $_prefixUserGroupPrice = 'product_user_group_price_';

    protected $_tableReview  = TABLE_PREFIX . 'reviews';
    protected $_prefixReview = 'reviews_';

    const VIEWED = 'viewed_products';

    protected $_useCategory    = true;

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
     * Get products that have most buying, usually use for most popular product.
     *
     * @param array $filters
     * @return array
     */
    public function getByBought($filters = []):array {
        $tableTracking = TABLE_PREFIX.'product_tracking';
        $prefixTracking = 'product_tracking_';

        $sql = 'SELECT p.* FROM '.$this->_tableName.' p LEFT JOIN '.$tableTracking.' pt
            ON pt.'.$prefixTracking.'product_id = p.'.$this->_primaryKey;

        $conditions = [];
        $conditions[] = 'p.'.$this->_fieldPrefix.'lang = '.$this->doQuote($this->lang->getLanguage()->getCode()).'
            AND p.'.$this->_fieldPrefix.'visibility IN ('.VSProductVisibility::CATALOG.','.VSProductVisibility::CATALOG_SEARCH.')';
        if(VSSetting::s('product_moderate', 0)) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'is_approved = '.VSProductModerate::APPROVED;
        }
        // Add category filters
        if (!empty($filters['categories']) && VSArray::valid($filters['categories'])) {
            $sql .= ' LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey;
            $conditions[] = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt(VSArray::keys($filters['categories']))) . ')
                AND co.'.$this->_prefixCategory.'object_type = '.$this->doQuote('Product');

            unset($filters['categories']);
        }

        $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
        // Assign limit
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        } else {
            $limit = VSSetting::s(VSRequest::vs(0) . '_public_pagesize', 12);
        }

        $paging = true;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
            unset($filters['paging']);
        }

        $sql .= ' ORDER BY pt.' . $prefixTracking . 'bought DESC, p.' . $this->_fieldPrefix . 'created_at DESC';

        $data  = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $products = $this->parseEntities($data);

        return $products;
    }

    /**
     * Get products by price range.
     * @param  array  $range - List of range (min,max).
     * @return array        - List of VSProductEntity.
     */
    public function getByPriceRange($range = [], $filters = [])
    {
        if (empty($range)) {
            return [];
        }

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';

        $conditions = [];
        if (!empty($filters['attribute_groups'])) {
            $modelAttribute      = VSModel::load('Attribute');
            $modelAttributeGroup = VSModel::load($modelAttribute, 'Group');
            $attributeGroups     = $modelAttributeGroup->getByKeys($filters['attribute_groups']);

            $sql .= 'LEFT JOIN ' . $this->_tableAttributeGroupObject . ' gr ' .
            'ON gr.' . $this->_prefixAttributeGroupObject . 'object_id=p.' . $this->_primaryKey . ' ';
            $conditions[] = $this->_prefixAttributeGroupObject . 'group_id IN (' . VSString::implode(',', VSArray::parseInt(VSArray::keys($attributeGroups))) . ') ';
            unset($filters['attribute_groups']);
        }

        // User price
        $userPriceSql = '';
        if (VSSetting::s('product_use_user_group_price', 0) == 1) {
            $modelUser = VSModel::load('User');
            $user      = $modelUser->getLoggedIn();
            if (null !== $user) {
                $sql .= 'LEFT JOIN ' . $this->_tableUserGroupPrice . ' up ' .
                'ON up.' . $this->_prefixUserGroupPrice . 'product_id=p.' . $this->_primaryKey . ' ';
                $userPriceSql = '(up.' . $this->_prefixUserGroupPrice . 'price >= ' . $range[0];
                if (!empty($range[1])) {
                    $userPriceSql .= ' AND up.' . $this->_prefixUserGroupPrice . 'price <= ' . $range[1];
                }

                $userPriceSql .= ')';
            }
        }

        $mainSql    = 'WHERE p.' . $this->_fieldPrefix . 'status = 1  AND p.' . $this->_fieldPrefix . 'lang=' . $this->doQuote($this->lang->getLanguage()->getCode());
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
        if(VSSetting::s('product_moderate', 0)) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'is_approved = '.VSProductModerate::APPROVED;
        }
        // Visibility filters
        if (!empty($filters['visibility'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'visibility IN(' . VSString::implode(',', $filters['visibility']) . ')';
        }

        if (!empty($conditions)) {
            $sql .= ' AND ' . VSString::implode(' AND ', $conditions);
        }

        // Ordering
        if (empty($filters['sort'])) {
            $sql .= 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        } else {
            $sql .= $this->_buildSortQuery($filters['sort']);
        }

        $limit = !empty($filters['limit']) ? $filters['limit'] : 12;
        $data  = $this->getPagingByCustomSQL($sql);

        $products = $this->parseEntities($data);

        return $products;
    }

    /**
     * Get products by an attribute value.
     * @param  integer $attributeId    - Attribute id.
     * @param  string  $attributeValue - Value of attribute.
     * @param  array   $filters        - Data filters.
     * @return array                   - List of VSProductEntity.
     */
    public function getByAttributeValue(VSAttributeEntity $attribute, $value = '', $filters = [])
    {
        if (empty($value)) {
            throw new VSException(__METHOD__ . ' - Object, attribute id or item value is empty');
        }

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableAttributeObject . ' ao
                ON p.' . $this->_primaryKey . ' = ao.' . $this->_prefixAttributeObject . 'object_id';

        $conditions = [];
        // Main condition filter
        $conditions[] = 'p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($this->lang->getLanguage()->getCode()) . '
            AND p.' . $this->_fieldPrefix . 'status = 1 AND ao.' . $this->_prefixAttributeObject . 'attribute_id = ' . $attribute->getId() . '
            AND ao.' . $this->_prefixAttributeObject . 'value = ' . $this->doQuote($value) . '
            AND ao.' . $this->_prefixAttributeObject . 'object_type = ' . $this->doQuote('Product');

        // Attribute groups filter
        if (!empty($filters['attribute_groups']) && $groupIds = $filters['attribute_groups']) {
            $sql .= ' RIGHT JOIN ' . $this->_tableAttributeGroupObject . ' gr ' .
            'ON gr.' . $this->_prefixAttributeGroupObject . 'object_id = ao.' . $this->_prefixAttributeObject . 'object_id ';

            $conditions[] = $this->_prefixAttributeGroupObject . 'group_id IN (' . VSString::implode(',', VSArray::parseInt($groupIds)) . ')';
            unset($filters['attribute_groups']);
        }

        // Add category filters
        if (!empty($filters['categories']) && VSArray::valid($filters['categories'])) {
            $sql .= ' RIGHT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey . ' ';
            $conditions[] = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt(VSArray::keys($filters['categories']))) . ') ';

            unset($filters['categories']);
        }
        if(VSSetting::s('product_moderate', 0)) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'is_approved = '.VSProductModerate::APPROVED;
        }
        // Visibility filters
        if (!empty($filters['visibility'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'visibility IN(' . VSString::implode(',', $filters['visibility']) . ')';
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);

        // Ordering
        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        } else {
            $sql .= ' ' . $this->_buildSortQuery($filters['sort']);
        }

        $limit = !empty($filters['limit']) ? $filters['limit'] : 12;
        $data  = $this->getPagingByCustomSQL($sql, $limit);

        $products = $this->parseEntities($data);

        if (!empty($filters['load_category'])) {
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $modelCategoryObject->mapItems($products, $modelCategory->getByModule($this));
        }

        return $products;
    }

    /**
     * Get min price of an attribute item.
     * @param  integer $attributeId      - Attribute id.
     * @param  array   $attributeItemIds - List of attribute items' id.
     * @return array                    - List of min price (object_id => min_price).
     */
    public function getMinPriceOfAttributeItem($attributeId = 0, $attributeItemIds = [])
    {
        if (empty($attributeId) || empty($attributeItemIds)) {
            return [];
        }

        $prefixAttributeObject = 'attributes_objects_';

        $sql = 'SELECT ap.' . $prefixAttributeObject . 'value AS object_id, MIN(ap.products_price) AS min_price
            FROM (SELECT ao.attributes_objects_value,p.products_price FROM ' . $this->_tableName . ' p
                LEFT JOIN ' . TABLE_PREFIX . 'attributes_objects ao
                ON p.' . $this->_primaryKey . ' = ao.' . $prefixAttributeObject . 'object_id
                WHERE p.' . $this->_fieldPrefix . 'status = 1 AND ao.' . $prefixAttributeObject . 'object_type= ' . $this->doQuote('Product') . '
                AND ao.' . $prefixAttributeObject . 'value IN(' . VSString::implode(',', $attributeItemIds) . ')
                AND ao.' . $prefixAttributeObject . 'attribute_id=' . intval($attributeId) . '
            ) ap GROUP BY ap.' . $prefixAttributeObject . 'value';

        $data   = $this->query($sql);
        $result = [];
        foreach ($data as $row) {
            $result[$row['object_id']] = $row['min_price'];
        }

        return $result;
    }

    /**
     * Load related products for objects.
     * @param array $objects
     * @return array - List of objects after loaded related products.
     */
    public function loadRelatedProducts($objects = [])
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseName(current($objects));

        $sql = 'SELECT p.*, o.' . $this->_prefixObject . 'object_id AS id FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableObject . ' o
                ON p.' . $this->_primaryKey . ' = o.' . $this->_prefixObject . 'product_id
            WHERE p.' . $this->_fieldPrefix . 'status > 0 AND o.' . $this->_prefixObject . 'object_type = ' . $this->doQuote($moduleName) .'
                AND o.' . $this->_prefixObject . 'object_id IN (' . VSString::implode(',', VSArray::parseInt(VSArray::keys($objects))) . ')
            ORDER BY ' . $this->_fieldPrefix . 'order DESC, ' . $this->_fieldPrefix . 'updated_at DESC, ' . $this->_primaryKey . ' DESC';

        $data = $this->query($sql);

        $products = [];
        foreach ($data as $row) {
            $product = $this->parseEntity($row);
            $objects[$row['id']]->addRelatedProduct($product);
            $products[$product->getId()] = $product;
        }

        return $products;
    }

    /**
     * Get a product by id.
     * @param  integer $id     - Id of product.
     * @param  boolean  $reload - Reload data from database or cache.
     * @return VSProductEntity
     */
    public function getItem($id = 0, $reload = false)
    {
        $item = parent::getItem($id, $reload);
        if ($item->getStatus() == 0) {
            throw new VSException('Không tìm thấy sản phẩm mà bạn yêu cầu', 'product_not_exist');
        }

        if ($item->getType() == VSProductType::BUNDLE) {
            // Loading bundle models
            $bundleOptionModel = VSModel::load($this, 'Bundle/BundleOption');
            $item->addBundleOptions($bundleOptionModel->getByProductId($item->getId()));
        }

        $this->loadConfigurableData($item);

        // Get related products
        if (VSSetting::s('product_has_related_product', 0)) {
            $this->loadRelatedProducts([$item->getId() => $item]);
        }

        // Get related articles
        if (!empty(VSRequest::vs(0)) && VSSetting::s(VSRequest::vs(0) . '_has_related_article', 0)) {
            $modelArticle = VSModel::load('Article');
            $modelArticle->loadRelatedArticles([$item->getId() => $item]);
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

    public function getByIds($productIds = [], $filters = [])
    {
        $productIds = VSArray::parseInt($productIds);

        if (empty($productIds)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'status > 0
            AND ' . $this->_fieldPrefix . 'lang=' . $this->doQuote($this->lang->getLanguage()->getCode()) . '
            AND ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $productIds) . ') ';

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

        $products = $this->parseEntities($data);
        if (VSSetting::s('product_has_related_product', 0)) {
            foreach ($products as $key => $value) {
                $this->loadRelatedProducts([$value->getId() => $value]);
            }
        }

        if (!empty($filters['load_category'])) {
            $categories = [];
            // Get categories
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');

            $categories = $modelCategory->getByModule('Product');
            $modelCategoryObject->mapItems($products, $categories);
        }

        return $products;
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';

        /**
         * Build condition
         */
        $conditions   = [];
        $conditions[] = 'p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($this->lang->getLanguage()->getCode());

        $status = 'p.' . $this->_fieldPrefix . 'status > 0';
        if (!empty($filters['status'])) {
            $status = 'p.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
        }
        $conditions[] = $status;

        if(VSSetting::s('product_moderate', 0)) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'is_approved = '.VSProductModerate::APPROVED;
        }

        // Sku & title search
        $isSearch = false;
        if (!empty($filters['title'])) {
            $title = $filters['title'];
            unset($filters['title']);
        }

        if (!empty($filters['sku'])) {
            $sku = $filters['sku'];
            unset($filters['sku']);
        }

        if (!empty($title) && $title == $sku) {
            $conditions[] = 'MATCH(p.' . $this->_fieldPrefix . 'title, p.' . $this->_fieldPrefix . 'sku) AGAINST(' .
            $this->doQuote($title) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        } elseif (!empty($title) && !empty($filter['sku'])) {
            $conditions[] = 'MATCH(p.' . $this->_fieldPrefix . 'title, p.' . $this->_fieldPrefix . 'sku) AGAINST(' .
            $this->doQuote($title . ' ' . $sku) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        } elseif (!empty($title)) {
            $conditions[] = 'MATCH(p.' . $this->_fieldPrefix . 'title) AGAINST(' .
            $this->doQuote($title) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        } elseif (!empty($sku)) {
            $conditions[] = 'MATCH(p.' . $this->_fieldPrefix . 'sku) AGAINST(' .
            $this->doQuote($sku) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        // Ignore id
        if (!empty($filters['ignore_ids'])) {
            $conditions[] = 'AND p.' . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
            unset($filters['ignore_ids']);
        }

        // Add category filters
        if (!empty($filters['categories']) && $categoryIds = $filters['categories']) {
            $categoryIds = VSArray::removeEmpty($categoryIds);
            if (!empty($categoryIds)) {
                $sql .= 'LEFT JOIN ' . $this->_tableCategory . ' co ' .
                'ON co.' . $this->_prefixCategory . 'object_id=p.' . $this->_primaryKey . ' ';
                $conditions[] = 'co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt($categoryIds)) . ') ';
            }

            unset($filters['categories']);
        }
        if (!empty($filters['review'])) {
            $sql .= 'LEFT JOIN ' . $this->_tableReview . ' r ON p. ' . $this->_primaryKey . ' = r.' . $this->_prefixReview . 'object_id ';
            $conditions[] = 'r.' . $this->_prefixReview . 'object_type = ' . $this->doQuote('product') . ' AND r.' . $this->_prefixReview . 'rate >= ' . $filters['review'][0];
        }
        // Add attribute group filters
        if (!empty($filters['attribute_groups']) && $groupIds = $filters['attribute_groups']) {
            $sql .= 'LEFT JOIN ' . $this->_tableAttributeGroupObject . ' gr ' .
            'ON gr.' . $this->_prefixAttributeGroupObject . 'object_id=ao.' . $this->_prefixAttributeObject . 'object_id ';
            $conditions[] = 'gr.' . $this->_prefixAttributeGroupObject . 'group_id IN (' . VSString::implode(',', VSArray::parseInt($groupIds)) . ') ';
            unset($filters['attribute_groups']);
        }

        // Visibility filters
        if (!empty($filters['visibility'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'visibility IN(' . VSString::implode(',', $filters['visibility']) . ')';
            unset($filters['visibility']);
        }

        // Has special price
        if (!empty($filters['special_price'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'special_price > 0 ' .
            'AND p.' . $this->_fieldPrefix . 'special_from < NOW() ' .
            'AND (p.' . $this->_fieldPrefix . 'special_to = ' . $this->doQuote('00-00-0000 00:00:00') .
            'OR p.' . $this->_fieldPrefix . 'special_to > NOW())';
            unset($filters['special_price']);
        }
        // Discount range
        if (!empty($filters['discount_range'])) {
            $conditions[] = '(100-p.' . $this->_fieldPrefix . 'special_price/p.' . $this->_fieldPrefix . 'price*100)>=' . $filters['discount_range'][0] .
            ' AND (100-p.' . $this->_fieldPrefix . 'special_price/p.' . $this->_fieldPrefix . 'price*100)<=' . $filters['discount_range'][1];
            unset($filters['discount_range']);
        }

        // No special price
        if (!empty($filters['no_special_price'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'special_price = 0 ' .
            'OR p.' . $this->_fieldPrefix . 'special_from > NOW() ' .
            'OR (p.' . $this->_fieldPrefix . 'special_to != ' . $this->doQuote('00-00-0000 00:00:00') .
            'AND p.' . $this->_fieldPrefix . 'special_to < NOW())';
            unset($filters['no_special_price']);
        }

        // Price range filter
        if (!empty($filters['price_range'])) {
            $priceFrom = floatval(@$filters['price_range'][0]);
            $priceTo   = floatval(@$filters['price_range'][1]);

            if (!empty($priceFrom) || !empty($priceTo)) {
                $priceSql   = '((p.' . $this->_fieldPrefix . 'price >= ' . $priceFrom;
                /*$specialSql = 'OR (p.' . $this->_fieldPrefix . 'special_from <= NOW() ' .
                'AND (p.' . $this->_fieldPrefix . 'special_to >= NOW() ' .
                'OR p.' . $this->_fieldPrefix . 'special_to  IS NULL ) ' .
                'AND p.' . $this->_fieldPrefix . 'special_price > ' . $priceFrom;*/

                if (!empty($priceTo)) {
                    $priceSql .= ' AND p.' . $this->_fieldPrefix . 'price <= ' . $priceTo;
                    //$specialSql .= ' AND p.' . $this->_fieldPrefix . 'special_price <= ' . $priceTo;
                }

                $priceSql .= ')) ';
                $specialSql .= '))';
                $conditions[] = $priceSql;// . $specialSql;
            }

            unset($filters['price_range']);
        }
        // Virtual filter
        if ($this->_entity->hasField('virtual')) {
            if (!empty(VSRequest::vs(0)) && empty($filters['virtual'])) {
                $conditions[] = 'p.' . $this->_fieldPrefix . 'virtual = ' . $this->doQuote(VSRequest::vs(0));
            } elseif (!empty($filters['virtual'])) {
                $conditions[] = 'p.' . $this->_fieldPrefix . 'virtual IN (' . VSString::implode(',', $filters['virtual'], '\'%s\'') . ')';
            }
        }

        // Assign sort
        $sort = [];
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
            $locationQuery = $modelLocation->getObjectIdsByAreaIdQuery('Product', VSArray::last($areas), $this->_primaryKey);
            $conditions[]   = $this->_primaryKey . ' IN (' . $locationQuery . ')';
            unset($filters['areas']);
        }

        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
            unset($filters['paging']);
        }
        // Attribute filters
        $subSql       = [];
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
                    $attribute = $modelAttribute->getByKey($attr);
                    if (null === $attribute) {
                        continue;
                    }

                    $attributeId = $attribute->getId();
                }
                // Attribute does not exists, ignore filter
                if (empty($attributeId)) {
                    continue;
                }

                $subSql[$count] = '(SELECT ' . $this->_prefixAttributeObject . 'object_id FROM ' . $this->_tableAttributeObject .'
                    WHERE ' . $this->_prefixAttributeObject . 'attribute_id=' . intval($attributeId) .'
                    AND ' . $this->_prefixAttributeObject . 'value ' . $not . 'IN (' . VSString::implode(', ', $filter, '\'%s\'') . ')
                    AND ' . $this->_prefixAttributeObject . 'object_type=' . $this->doQuote('Product') . ') ao' . $count;
                
                if ($count > 1) {
                    $subSql[$count] .= ' ON ao1.' . $this->_prefixAttributeObject . 'object_id=ao' . $count . '.' . $this->_prefixAttributeObject . 'object_id';
                }

                $count++;
            }
        }

        if (!empty($subSql)) {
            $subSqlString .= VSString::implode(' INNER JOIN ', $subSql);
            $conditions[] = 'p.' . $this->_primaryKey . ' IN (' . $subSqlString . ')';
        }

        if (!empty($conditions)) {
            $sql .= 'WHERE ' . VSString::implode(' AND ', $conditions);
        }

        // Ordering
        if (false === $isSearch) {
            if (empty($sort)) {
                $sql .= ' ORDER BY p.' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'updated_at DESC';
            } else {
                $sql .= ' ' . $this->_buildSortQuery($sort);
            }
        }
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $products = $this->parseEntities($data);
        return $products;
    }

    /**
     * Get recently updated products.
     * @param integer $limit
     * @param array   $ignoreId
     * @param bool    $loadCategory
     * @return array - List of VSProductEntity
     */
    public function getRecent($limit = 0, $ignoreIds = [], $loadCategory = false)
    {
        $filters = array(
            'sort'       => ['order' => 'DESC', 'updated_at' => 'DESC', 'created_at' => 'DESC'],
            'visibility' => [VSProductVisibility::CATALOG_SEARCH, VSProductVisibility::CATALOG],
        );

        if (!empty($limit)) {
            $filters['limit'] = $limit;
        }

        if (!empty($ignoreId)) {
            $filters['ignore_ids'] = $ignoreIds;
        }

        $products = $this->getAll($filters);

        if ($loadCategory) {
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $modelCategoryObject->mapItems($products, $modelCategory->getByModule($this));
        }

        return $products;
    }

    /**
     * Load products by list of categories.
     * The passed categories also added products as their children.
     * @param  array  $categories - List of VSCategoryEntity.
     * @return array - List of VSProductEntity.
     */
    public function loadByCategories($categories = [], $filters = [])
    {
        if (empty($categories)) {
            return [];
        }

        if (empty($filters['limit'])) {
            $limit = 10;
        } else {
            $limit = intval($filters['limit']);
        }

        $conditions = [];
        if (isset($filters['status'])) {
            $status = intval($filters['status']);
            if ($status < 1) {
                $status = 1;
            }

        } else {
            $status = 1;
        }

        $conditions[] = $this->_fieldPrefix . 'status = ' . $status;
        // Visibility filters
        if (!empty($filters['visibility'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'visibility IN(' . VSString::implode(',', $filters['visibility']) . ')';
            unset($filters['visibility']);
        }
        if(VSSetting::s('product_moderate', 0)) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'is_approved = '.VSProductModerate::APPROVED;
        }
        $sqlCondition = ' WHERE ' . VSString::implode(' AND ', $conditions);

        $sql = [];
        foreach ($categories as $categoryId => $category) {
            $sql[] = 'SELECT p.*,(' . $categoryId . ') as category_id FROM ' . $this->_tableName . ' p
                LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey .
            $sqlCondition . ' AND co.' . $this->_prefixCategory . 'category_id = ' . $categoryId . '
                GROUP BY p.' . $this->_primaryKey . '
                ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_primaryKey . ' DESC
                LIMIT 0,' . intval($limit);
        }

        $productSQL = 'SELECT a.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS a';
        $data       = $this->query($productSQL);

        $products = [];
        foreach ($data as $row) {
            $product = $this->parseEntity($row);
            $categories[$row['category_id']]->addChild($product);

            $products[$product->getId()] = $product;
        }

        return $products;
    }

    /**
     * Get products and partialy them by top level categories.
     * @param array - List of VSCategoryEntity.
     * @return array - List of VSProductEntity stored in top level categories's id.
     */
    public function loadByTopLevelCategories($categories = [], $limit = 10)
    {
        if (empty($categories)) {
            return [];
        }

        $levels           = [];
        $previousParentId = 0;
        foreach ($categories as $category) {
            if ($category->isRoot()) {
                unset($categories[$category->getId()]);
                continue;
            }

            if ($category->getLevel() == 1) {
                $levels[$category->getId()] = [$category->getId()];
                $previousParentId           = $category->getId();
            } else {
                $levels[$previousParentId][] = $category->getId();
            }

        }

        $sql = [];
        foreach ($levels as $categoryId => $categoryIds) {
            $sql[] = 'SELECT p.*,(' . $categoryId . ') as category_id FROM ' . $this->_tableName . ' p ' .
            'LEFT JOIN ' . $this->_tableCategory . ' co ' .
            'ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey .
            ' WHERE p.' . $this->_fieldPrefix . 'status = 1 AND co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt($categoryIds)) . ')
            AND p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($this->lang->getLanguage()->getCode()) . '
            GROUP BY p.' . $this->_primaryKey .
            ' ORDER BY ' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_primaryKey . ' DESC ' .
                ' LIMIT 0,' . $limit;
        }
        $productSQL = 'SELECT a.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS a';
        $data       = $this->query($productSQL);
        $products   = [];

        foreach ($data as $row) {
            $product                     = $this->parseEntity($row);
            $products[$product->getId()] = $product;

            if (isset($categories[$row['category_id']]) && $categories[$row['category_id']] instanceof VSEntity) {
                $categories[$row['category_id']]->addChild($product);
            }

        }

        return $products;
    }

    /**
     * Override method from parent, @see VSModel::_buildSortyQuery()
     * This will have sort parsing before call parent process.
     *
     * @param array $sorts
     * @return string
     */
    public function _buildSortQuery($sorts = [], $tableAlias = ''):string {
        $sortAliases = [
            'new' => ['created_at' => 'DESC'],
        ];

        $finalSorts = $sorts;
        if(is_string($sorts) && isset($sortAliases[$sorts])) {
            $finalSorts = $sortAliases[$sorts];
        }

        return parent::_buildSortQuery($finalSorts, $tableAlias);
    }

    /**
     * Get list of products by list of categories' id.
     * @param  array   $ids          list category id
     * @param  array   $filters
     * @return array                 return array of object product entity
     */
    public function getByCategoryIds($ids = [], $filters = [])
    {
        if (empty($ids)) {
            VSDebug::logError('Get product by category in public error: category id is empty.');
            return [];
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

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p
            LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = p.' . $this->_primaryKey;

        $conditions   = [];

        if(VSSetting::s('product_moderate', 0)) {
            $conditions[] = 'p.'.$this->_fieldPrefix.'is_approved = '.VSProductModerate::APPROVED;
        }
        
        $conditions[] = 'p.' . $this->_fieldPrefix . 'status > 0
            AND p.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($this->lang->getLanguage()->getCode()) . '
            AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Product') . '
            AND co.' . $this->_prefixCategory . 'category_id IN (' . VSString::implode(',', VSArray::parseInt($ids)) . ')' . '
            AND p.' . $this->_fieldPrefix . 'visibility IN (' . VSProductVisibility::CATALOG . ',' . VSProductVisibility::CATALOG_SEARCH . ')';

        if (!empty($filters['ignore_ids'])) {
            $conditions[] = 'p.' . $this->_primaryKey . ' NOT IN(' . VSString::implode(',', $filters['ignore_ids']) . ')';
            unset($filters['ignore_ids']);
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) .' GROUP BY p.' . $this->_primaryKey;
        // Ordering
        if (empty($filters['sort'])) {
            $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_fieldPrefix . 'updated_at DESC,' . $this->_primaryKey . ' DESC';
        } else {
            $sql .= ' ' . $this->_buildSortQuery($filters['sort']);
        }

        // Paging flag
        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $limit, $paging);
        $products = $this->parseEntities($data);

        // Load categories for products
        if ($loadCategory) {
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $modelCategoryObject->mapItems($products, $modelCategory->getByModule($this));
        }

        return $products;
    }

    public function searchTitle($keyword = '', $paging = false)
    {
        return $this->getAll([
            'title'      => $keyword,
            'sku'        => $keyword,
            'visibility' => [VSProductVisibility::SEARCH, VSProductVisibility::CATALOG_SEARCH],
            'lang'       => $this->lang->getLanguage()->getCode(),
            'paging'     => $paging
        ]);
    }

    /**
     * Get list of viewed products.
     * @param  integer $limit - Limit products to get.
     * @return array         - List of VSProductEntity.
     */
    public function getViewedProducts($limit = 0)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('product_viewed_limit', 16);
        }

        $products = $this->getByIds(VSCookie::get(self::VIEWED), [
            'visibility' => [VSProductVisibility::CATALOG, VSProductVisibility::CATALOG_SEARCH],
            'pagesize'   => $limit,
        ]);

        return $products;
    }

    /**
     * Set a product to list of viewed products.
     * @param  integer $productId - Product id.
     */
    public function setViewed(VSProductEntity $product)
    {
        $viewedProducts = VSCookie::get(self::VIEWED);

        if (!is_array($viewedProducts)) {
            $viewedProducts = [];
        }

        if (!in_array($product->getId(), $viewedProducts)) {
            $viewedProducts[] = $product->getId();
        }

        $expireTime = 1 * 365 * 24 * 60; // One year
        VSCookie::set(self::VIEWED, $viewedProducts, $expireTime);
    }

    public function getForSiteMap()
    {
        $sql = 'SELECT * FROM ' . $this->_tableName .'
            WHERE ' . $this->_fieldPrefix . 'status > 0
                AND ' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($this->lang->getLanguage()->getCode());
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Get related articles of an product.
     * @param  integer $productId product id
     * @param  string  $virtual   get by virtual article
     * @return array - List of VSArticleEntity
     */
    public function getRelatedArticles($productId = 0, $virtuals = null)
    {
        if (empty($virtuals)) {
            $virtuals = ['Article'];
        }

        $productId = intval($productId);

        $sql = 'SELECT ' . $this->_prefixObject . 'object_id FROM ' . $this->_tableObject .
        ' WHERE ' . $this->_prefixObject . 'product_id=?' .
        ' AND ' . $this->_prefixObject . 'object_type=?';

        $data = $this->query($sql, [$productId, 'Article']);
        $ids  = [];

        foreach ($data as $v) {
            $ids[] = $v[$this->_prefixObject . 'object_id'];
        }

        $modelArticle = VSModel::load('Article');

        return $modelArticle->virtualFilters($virtuals)->getByIds($ids);
    }
    public function getCategoryRss(VSCategoryEntity $category, $limit = 0)
    {
        // Make default limit
        $limit = intval($limit);
        if (empty($limit)) {
            $limit = 20;
        }
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $sql = 'SELECT * FROM ' . $this->_tableName . ' a
            LEFT JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . '
            WHERE a.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($langCode) . '
            AND a.' . $this->_fieldPrefix . 'status = 1
            AND a.' . $this->_fieldPrefix . 'updated_at <= ' . $this->doQuote(date('Y-m-d H:i:s')) . '
            AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Product') . '
            AND co.' . $this->_prefixCategory . 'category_id = ' . $category->getId() . '
            AND a.' . $this->_fieldPrefix . 'visibility IN (' . VSProductVisibility::CATALOG_SEARCH .','. VSProductVisibility::CATALOG .')
            ORDER BY a.' . $this->_fieldPrefix . 'updated_at DESC LIMIT 0,' . $limit;
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }
    public function getHotNewArrivals($filters = [])
    {
        
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        if (!empty($filters['limit'])) {
            $limit=$filters['limit'];
        }

        if (!empty($ignoreId)) {
            $filters['ignore_ids'] = $ignoreIds;
        }
        // Paging flag
        $paging = false;
        if (isset($filters['paging'])) {
            $paging = $filters['paging'];
        }
        $sql = 'SELECT DISTINCT a.*  FROM ' . $this->_tableName . ' a
            INNER JOIN ' . $this->_tableCategory . ' co
                ON co.' . $this->_prefixCategory . 'object_id = a.' . $this->_primaryKey . '
            WHERE a.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote($langCode) . '
            AND a.' . $this->_fieldPrefix . 'status = 1
            AND a.' . $this->_fieldPrefix . 'is_approved = 20
            AND a.' . $this->_fieldPrefix . 'new_from <= ' . $this->doQuote(date('Y-m-d')) . '
            AND a.' . $this->_fieldPrefix . 'new_to >= ' . $this->doQuote(date('Y-m-d')) . '
            AND co.' . $this->_prefixCategory . 'object_type = ' . $this->doQuote('Product') . '
            AND a.' . $this->_fieldPrefix . 'visibility IN (' . VSProductVisibility::CATALOG_SEARCH .','. VSProductVisibility::CATALOG .')
            ORDER BY a.' . $this->_fieldPrefix . 'bought DESC';
            $data     = $this->getPagingByCustomSQL($sql, $limit, $paging);
            $products= $this->parseEntities($data);
        if ($loadCategory) {
            $modelCategory       = VSModel::load('Category');
            $modelCategoryObject = VSModel::load($modelCategory, 'Object');
            $modelCategoryObject->mapItems($products, $modelCategory->getByModule($this));
        }

        return $products;
    }
    
    use VSProductModelTrait;
}
