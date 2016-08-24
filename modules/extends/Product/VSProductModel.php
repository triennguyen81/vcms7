<?php
/**
 * Class VSProductModel
 */

class VSProductModel extends VSModelBackend
{
    private static $__instance     = null;
    protected $_tableName          = TABLE_PREFIX . 'products';
    protected $_primaryKey         = 'products_id';
    protected $_fieldPrefix        = 'products_';
    protected $_entityHasParents   = true;
    private $__cateObjTable        = TABLE_PREFIX . 'categories_objects';
    private $__cateObjFieldPrefix  = "categories_objects_";
    private $__labelObjTable       = TABLE_PREFIX . 'labels_objects';
    private $__labelObjFieldPrefix = 'labels_objects_';
    private $__objectsTableName    = TABLE_PREFIX . 'products_objects';
    private $__objectsFieldPrefix  = 'products_objects_';
    private $__data                = array();
    private $__labelModel;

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
        $this->_entity      = VSEntity::getInstance()->load($this);
        $this->__labelModel = VSModel::getInstance()->load('Label');
    }

    private function __addLabels($itemId, $labelIds)
    {
        try {
            $this->__labelModel->setNoCommit();
            $this->__labelModel->addLabels($this, $itemId, $labelIds);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }
    }

    private function __getJoinOnObjects()
    {
        return $this->_tableName . '.' . $this->_primaryKey . '=' . $this->__objectsTableName . '.' . $this->__objectsFieldPrefix . $this->_primaryKey;
    }

    public function add($data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        $data[$this->_fieldPrefix . 'lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

        $itemId = parent::add($data);

        $labelIds = $data[$this->_fieldPrefix . 'labels'];
        if (!empty($labelIds)) {
            $this->__addLabels($itemId, $labelIds);
        }
        $this->end();

        return $itemId;
    }

    public function edit($id = 0, $data = array())
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        parent::edit($id, $data);

        $labelIds = $data[$this->_fieldPrefix . 'labels'];
        $this->__addLabels($id, $labelIds);

        $this->end();

        return true;
    }

    public function deleteObject($object, $itemId, $listProductIds = array())
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Remove product object error: object or itemId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);

        // Beginning transaction
        $this->start();

        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->__objectsTableName . '` WHERE ' .
        $this->__objectsFieldPrefix . "object_type = '$moduleName' " .
        'AND ' . $this->__objectsFieldPrefix . "item_id = $itemId " .
            (empty($listProductIds) ? '' : 'AND ' . $this->__objectsFieldPrefix . $this->_primaryKey . ' IN(' . implode(',', $listProductIds) . ')');

        $result = $this->query($deleteSql, array($moduleName, $itemId));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Remove product object error: SQL: ' . $deleteSql);
            return $result;
        }

        // End transaction
        $this->end();

        return true;
    }

    public function addObjects($object, $itemId, $listProductIds = array())
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Add product object error: object or itemId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);

        // Beginning transaction
        $this->start();

        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->__objectsTableName . '` WHERE ' .
        $this->__objectsFieldPrefix . 'object_type = ? AND ' . $this->__objectsFieldPrefix . 'item_id= ?';

        $result = $this->query($deleteSql, array($moduleName, $itemId));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add product object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($listProductIds)) {
            // Start building mass insert query
            $data = array(
                $this->__objectsFieldPrefix . 'object_type' => $moduleName,
                $this->__objectsFieldPrefix . 'item_id'     => $itemId,
            );
            $arrValues = $arrBind = array();
            foreach ($listProductIds as $productId) {
                $data[$this->__objectsFieldPrefix . 'products_id'] = intval($productId);

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?)';
            }

            $insertSql = 'INSERT INTO `' . $this->__objectsTableName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($listProductIds, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }

    public function getAllOld()
    {
        $selectQuery = 'SELECT * FROM `vnr_products`'
            . ' LEFT JOIN `vnr_product_langs` ON `vnr_products`.id = `vnr_product_langs`.product_id';

        return $this->query($selectQuery);
    }

    public function getByObject($object, $itemId)
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Get product by object error: object or itemId is empty.');
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->__objectsTableName . ' ON ' . $this->__getJoinOnObjects() . ' ' .
        'WHERE ' . $this->__objectsFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->__objectsFieldPrefix . 'item_id = ? ' .
        'ORDER BY ' . $this->_fieldPrefix . 'order DESC';

        $list = $this->query($joinSql, array($moduleName, $itemId));
        $data = array();

        foreach ($list as $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
    }

    public function countByCategory($categoryId = 0)
    {
        if (empty($categoryId)) {
            VSDebug::logError('Count product by cateogry error: category id is empty.');
            return array();
        }

        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");

        $sql = 'SELECT count(p.' . $this->_primaryKey . ') FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->__cateObjTable . ' co ' .
        'ON co.' . $this->__cateObjFieldPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->__cateObjFieldPrefix . 'object_type=' . $this->doQuote('Product') . ' ' .
        'WHERE co.' . $this->__cateObjFieldPrefix . 'categories_id=' . intval($categoryId);

        $result = $this->query($sql);

        return $result[0][$this->_primaryKey];
    }

    public function getByCategory($categoryId = 0, $pageSize = '')
    {
        if (empty($categoryId)) {
            VSDebug::logError('Get product by cateogry error: category id is empty.');
            return array();
        }

        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ' .
        'LEFT JOIN ' . $this->__cateObjTable . ' co ' .
        'ON co.' . $this->__cateObjFieldPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
        'AND co.' . $this->__cateObjFieldPrefix . 'object_type=' . $this->doQuote('Product') . ' ' .
        'WHERE co.' . $this->__cateObjFieldPrefix . 'categories_id=' . intval($categoryId);

        if ($pageSize === '') {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        }

        $list = $this->getPagingByCustomSQL($sql, $pageSize);
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()]         = $item;
        }

        $categoryObjectModel->addCategoriesToItems($data, $categoryModel->getModuleCategories(VSRequest::vs(0)));

        return $data;
    }

    public function getItem($id = 0, $reload = false)
    {
        $item   = parent::getItem($id, $reload);
        $labels = $this->__labelModel->getItemLabels($this, $item->getId());

        $item->addLabels($labels);

        return $item;
    }

    public function getAll($dataFilter = array())
    {
        if (isset($dataFilter['category'])) {
            if (is_numeric($dataFilter['category'])) {
                return $this->getByCategory($dataFilter['category']);
            }
        }

        $elements = array();
        // Get categories
        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");

        /**
         * Determine condition
         */
        $requestModule = VSRequest::vs(0);
        $where         = array($this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $where[$this->_fieldPrefix . 'virtual'] = $requestModule;

        }
        $elements['where'] = $where;

        /**
         * For sorting
         */
        $orderBy = $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        $sc      = '';
        if (!empty($dataFilter['sort'])) {
            if ($this->_entity->hasField($dataFilter['sort'])) {
                $orderBy = $this->_fieldPrefix . $dataFilter['sort'];
            }

            $order = strtoupper(empty($dataFilter['order']) ? " DESC" : $dataFilter['order']);
            if ($order == 'DESC') {
                $sc = ' DESC';
            } else {
                $sc = ' ASC';
            }
        }

        $elements['order']    = $orderBy . $sc;
        $elements['pagesize'] = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);

        $list = $this->getPaging($elements);
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $item;
            $data[$item->getId()]         = $item;
        }

        $categoryObjectModel->addCategoriesToItems($data, $categoryModel->getModuleCategories($requestModule));

        return $data;
    }

    public function getIdProduct($categoryId = '', $limit = '')
    {
        $orderlimit = "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,' . $limit;
        if (empty($limit)) {
            $orderlimit = "ORDER BY " . $this->_fieldPrefix . 'created_at DESC';
        }
        $productIds    = array();
        $listProductId = $this->get(array($this->_fieldPrefix . 'id'), array(), $orderlimit);
        foreach ($listProductId as $k => $v) {
            $item         = clone $this->_entity->init($v);
            $productIds[] = $item->getId();
        }
        return $productIds;
    }

    public function getRecent($categoryId = 0, $limit = 15)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('article_recent_limit', 15);
        }

        $limit = intval($limit);

        $where = array(
            $this->_fieldPrefix . 'lang'   => VSLanguageBackend::getInstance()->getLanguage()->getCode(),
            $this->_fieldPrefix . 'status' => 1,
        );

        // $categoryId = intval($categoryId);
        // if(!empty($categoryId)) {
        //     $where[$this->_fieldPrefix.'categories_id'] = $categoryId;
        // }

        $data     = $this->get(array(), $where, "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,' . $limit);
        $products = array();
        foreach ($data as $k => $v) {
            $item                     = clone $this->_entity->init($v);
            $products[$item->getId()] = $item;
        }

        $this->_items = array_merge($products, $this->_items);

        return $products;
    }

    public function searchAdvanced($title, $cate, $property, $noLimit = false)
    {
        if (strlen($title) < 3 && empty($cate) && empty($property)) {
            throw new VSException(
                'Từ khoá tìm kiếm phải có ít nhất 3 ký tự',
                'product_search_keyword_length_error'
            );
        }

        // Get categories
        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, 'Object');
        $langCode            = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $totalRow            = 0;
        $requestModule       = VSRequest::vs(0);
        $arrayBind           = array();

        if (empty($cate) && empty($property)) {
            $arrayBind[] = $langCode;
            $arrayBind[] = "%{$title}%";
            $arrayBind[] = "%{$title}%";
            $arrayBind[] = "%{$title}%";
            $arrayBind[] = "%{$title}%";
            $selectSql   = 'SELECT * FROM ';
            $countSql    = 'SELECT COUNT(' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = '`' . $this->_tableName . '` ' .
            'WHERE ' . $this->_fieldPrefix . 'lang = ? ' .
            'AND (MATCH (' . $this->_fieldPrefix . 'title) ' .
            'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
            'OR ' . $this->_fieldPrefix . 'title LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'intro LIKE ? ' .
            'OR ' . $this->_fieldPrefix . 'code LIKE ?) ';

            if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
                $arrayBind[] = $requestModule;
                $searchSql .= 'AND ' . $this->_fieldPrefix . 'virtual = ? ';
            }

            $searchSql .= 'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC';
        } elseif (empty($property)) {
            $arrayBind[] = 'Product';
            $arrayBind[] = $langCode;
            $selectSql   = 'SELECT p.* FROM ';
            $countSql    = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = $this->_tableName . ' p ' .
            'LEFT JOIN ' . $this->__cateObjTable . ' co ' .
            'ON co.' . $this->__cateObjFieldPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
            'AND co.' . $this->__cateObjFieldPrefix . 'object_type = ? ' .
            'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (empty($title)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->__cateObjFieldPrefix . 'categories_id = ? ';
            } else {
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title,p.' . $this->_fieldPrefix . 'code) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'code LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ' .
                'AND co.' . $this->__cateObjFieldPrefix . 'categories_id = ? ';
            }

            if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
                $arrayBind[] = $requestModule;
                $searchSql .= 'AND p.' . $this->_fieldPrefix . 'virtual = ? ';
            }

            $searchSql .= 'ORDER BY p.' . $this->_fieldPrefix . 'order DESC,p.' . $this->_primaryKey . ' DESC';
        } else {
            $arrayBind[] = 'Product';
            $selectSql   = 'SELECT p.* FROM ';
            $countSql    = 'SELECT COUNT(p.' . $this->_primaryKey . ') as total FROM ';
            $searchSql   = $this->_tableName . ' p ' .
            'LEFT JOIN ' . $this->__labelObjTable . ' lo ' .
            'ON lo.' . $this->__labelObjFieldPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
            'AND lo.' . $this->__labelObjFieldPrefix . 'object_type = ? ';

            if (!empty($cate)) {
                $arrayBind[] = 'Product';
                $searchSql .= 'LEFT JOIN ' . $this->__cateObjTable . ' co ' .
                'ON co.' . $this->__cateObjFieldPrefix . 'item_id = p.' . $this->_primaryKey . ' ' .
                'AND co.' . $this->__cateObjFieldPrefix . 'object_type = ? ';
            }

            $arrayBind[] = $langCode;
            $searchSql .= 'WHERE p.' . $this->_fieldPrefix . 'lang = ? ';

            if (!empty($title)) {
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $arrayBind[] = "%{$title}%";
                $searchSql .= 'AND (MATCH (p.' . $this->_fieldPrefix . 'title) ' .
                'AGAINST(? IN NATURAL LANGUAGE MODE) ' .
                'OR p.' . $this->_fieldPrefix . 'title LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'code LIKE ? ' .
                'OR p.' . $this->_fieldPrefix . 'intro LIKE ?) ';
            }

            $arrayBind[] = intval($property);
            $searchSql .= 'AND lo.' . $this->__labelObjFieldPrefix . 'labels_id = ? ';

            if (!empty($cate)) {
                $arrayBind[] = intval($cate);
                $searchSql .= 'AND co.' . $this->__cateObjFieldPrefix . 'categories_id = ? ';
            }

            if ($this->_entity->hasField('virtual') && !empty($requestModule)) {
                $arrayBind[] = $requestModule;
                $searchSql .= 'AND p.' . $this->_fieldPrefix . 'virtual = ? ';
            }

            $searchSql .= 'ORDER BY p.' . $this->_fieldPrefix . 'order DESC,p.' . $this->_primaryKey . ' DESC';
        }

        if (!$noLimit) {
            // Identify start row
            if ($pageSize = VSSetting::s(VSRequest::vs(0) . '_default_pagesize', 15)) {
                $currentPage = intval(VSRequest::get('page'));
                if ($currentPage < 1) {
                    $currentPage = 1;
                }

                $startRow = ($currentPage - 1) * $pageSize;
                // Counting results
                $countResult = $this->query($countSql . $searchSql, $arrayBind);
                $totalRow    = $countResult[0]['total'];
                // Reset naughty start row
                if ($startRow > $totalRow) {
                    $startRow = $totalRow - $pageSize;
                }

                if ($startRow < 0) {
                    $startRow = 0;
                }
                // Setting start row and limit record set
                $searchSql .= " LIMIT {$startRow},{$pageSize}";
                // Build paging
                $paging                = VSPaging::getInstance();
                $this->_pagingElements = $paging->build($totalRow, $pageSize);
            }
        }

        $results = $this->query($selectSql . $searchSql, $arrayBind);
        $data    = array(
            'list'  => array(),
            'total' => $totalRow,
        );

        foreach ($results as $k => $v) {
            $data['list'][$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        $categoryObjectModel->addCategoriesToItems($data['list'], $categoryModel->getModuleCategories($requestModule));

        return $data;
    }
}
