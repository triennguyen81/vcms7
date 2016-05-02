<?php
/**
 * Class VSProductModel
 */

class VSProductModel extends VSModelBackend
{
    private static $__instance   = null;
    protected $_tableName        = TABLE_PREFIX . 'products';
    protected $_primaryKey       = 'products_id';
    protected $_fieldPrefix      = 'products_';
    protected $_multipleCategory = true;
    private $__data              = array();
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

    public function getAllOld()
    {
        $selectQuery = 'SELECT * FROM `vnr_products`'
            . ' LEFT JOIN `vnr_product_langs` ON `vnr_products`.id = `vnr_product_langs`.product_id';

        return $this->query($selectQuery);
    }

    public function getItem($id = 0, $reload = false)
    {
        $item   = parent::getItem($id, $reload);
        $labels = $this->__labelModel->getItemLabels($this, $item->getId());

        $item->addLabels($labels);

        return $item;
    }

    public function getAll($active = false)
    {
        $elements = array();
        $where    = array($this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        if ($active) {
            $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        }
        $elements['where'] = $where;

        $data = $this->getPaging($elements);
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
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

    public function searchByTitle($title)
    {
        if (strlen($title) < 3) {
            throw new VSException(
                'Từ khoá tìm kiếm phải có ít nhất 3 ký tự',
                'product_search_keyword_length_error'
            );
        }

        $totalRow  = 0;
        $arrayBind = array("%{$title}%");
        $selectSql = 'SELECT * FROM ';
        $countSql  = 'SELECT COUNT(' . $this->_primaryKey . ') as total FROM ';
        $searchSql = '`' . $this->_tableName . '` WHERE ' .
        $this->_fieldPrefix . 'title LIKE ? ' .
        'ORDER BY ' . $this->_fieldPrefix . 'order DESC';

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

        $results = $this->query($selectSql . $searchSql, $arrayBind);
        $data    = array(
            'list'  => array(),
            'total' => $totalRow,
        );

        foreach ($results as $k => $v) {
            $data['list'][$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
    }
}
