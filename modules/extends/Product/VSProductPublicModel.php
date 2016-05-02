<?php

/**
 * Class VSProductModel
 */

class VSProductPublicModel extends VSModelBackend
{

    private static $__instance = null;

    protected $_tableName = TABLE_PREFIX . 'products';

    protected $_primaryKey = 'products_id';

    protected $_fieldPrefix = 'products_';

    protected $_multipleCategory = true;

    private $__data = array();

    private $__labelModel;

    protected $_coTable = TABLE_PREFIX . 'categories_objects';

    protected $_coPrefix = "categories_objects_";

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

    public function getProductByLabel($object, $key, $limit = 8)
    {
        $listLabel = $this->__labelModel->getItemLabels($object, $key);

        if (empty($listLabel)) {
            return array();
        }

        $sqlString = "SELECT * FROM " . $this->_tableName . " AS co " .
        "WHERE co." . $this->_fieldPrefix . "id IN (" . implode(",", $listLabel) . ") " .
            "ORDER BY {$this->_fieldPrefix}order,{$this->_primaryKey} DESC " .
            "LIMIT 0, $limit ";
        $results = $this->query($sqlString);

        $products = array();
        foreach ($results as $data) {
            $data                     = clone $this->_entity->init($data);
            $products[$data->getId()] = $data;
        }

        return $products;
    }

    public function add($data = array())
    {

        // Beginning transaction

        $this->start();

        parent::setNoCommit();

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

        $item = parent::getItem($id, $reload);

        $labels = $this->__labelModel->getItemLabels($this, $item->getId());

        $item->addLabels($labels);

        return $item;

    }

    public function getAll($active = false)
    {

        $elements = array();

        $where = array($this->_fieldPrefix . 'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        if ($active) {

            $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));

        }

        $elements['where'] = $where;

        $data = $this->getPaging($elements);

        foreach ($data as $k => $v) {

            $item = clone $this->_entity->init($v);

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

        $productIds = array();

        $listProductId = $this->get(array($this->_fieldPrefix . 'id'), array(), $orderlimit);

        foreach ($listProductId as $k => $v) {

            $item = clone $this->_entity->init($v);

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

        $data = $this->get(array(), $where, "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,' . $limit);

        $products = array();

        foreach ($data as $k => $v) {

            $item = clone $this->_entity->init($v);

            $products[$item->getId()] = $item;

        }

        $this->_items = array_merge($products, $this->_items);

        return $products;

    }

    public function getByCategory($ids = array(), $limit = 0, $ignoreId = 0, $loadCategory = false)
    {
        if (empty($ids)) {
            throw new VSException(__METHOD__ . " - No specified categories to get Product");
        }

        $sql = "SELECT a.* FROM " . $this->_tableName . " a " .
        "LEFT JOIN " . $this->_coTable . " co " .
        "ON co." . $this->_coPrefix . "item_id = a." . $this->_primaryKey . " " .
        "AND co." . $this->_coPrefix . "object_type = " . $this->doQuote('Product') . " " .
        "WHERE co." . $this->_coPrefix . "categories_id IN (" . implode(",", $ids) . ")";

        if (!empty($ignoreId)) {
            $sql .= " AND a." . $this->_primaryKey . " <> " . intval($ignoreId);
        }

        $data    = $this->getPagingByCustomSQL($sql, $limit);
        $product = array();

        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $product[$item->getId()]      = $item;
            $this->_items[$item->getId()] = $item;
        }

        if (!empty($loadCategory)) {
            $categoryModel       = VSModel::getInstance()->load('Category');
            $rootCategory        = current($categoryModel->getPath(array_shift($ids)));
            $categories          = $categoryModel->getModuleCategories($rootCategory->getKey());
            $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");
            $categoryObjectModel->addCategoriesToItems($product, $categories);
        }

        return $product;
    }

}
