<?php
/**
 * Class VSSeoserviceAchieveModel
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Seoservice 1.0.1
 */

class VSSeoserviceAchieveModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'seo_achieves';
    protected $_primaryKey     = 'seo_achieves_id';
    protected $_fieldPrefix    = 'seo_achieves_';

    protected $_tableCategoryObject  = TABLE_PREFIX . 'seo_categories_objects';
    protected $_prefixCategoryObject = 'seo_categories_objects_';

    protected $_tableKeyword  = TABLE_PREFIX . 'seo_keywords';
    protected $_prefixKeyword = 'seo_keywords_';

    public $modelKeyword  = null;
    public $modelCategory = null;

    public function remove($achieveId = 0) {
        parent::remove($achieveId);
        // $this->modelCategory->
    }
    /**
     * Load SEO achieve by list of categories.
     * @param  array  $categories
     * @return array
     */
    public function loadByCategories($categories = array(), $limit = 10)
    {
        if (empty($categories)) {
            return array();
        }

        $sql = [];
        foreach ($categories as $category) {
            $sql[] = 'SELECT a.*, k.*,co.'.$this->_prefixCategoryObject.'category_id AS category_id FROM ' . $this->_tableCategoryObject . ' co
                LEFT JOIN ' . $this->_tableName . ' a
                    ON a.' . $this->_primaryKey . ' = co.' . $this->_prefixCategoryObject . 'object_id
                LEFT JOIN .' . $this->_tableKeyword . ' k
                    ON k.' . $this->_prefixKeyword . 'id = a.' . $this->_fieldPrefix . 'keyword_id
                WHERE co.' . $this->_prefixCategoryObject . 'category_id = ' . $category->getId() . '
                AND co.' . $this->_prefixCategoryObject . 'object_type = ' . $this->doQuote('Achieve') . '
                ORDER BY k.' . $this->_prefixKeyword . 'keyword';
        }
        $achieveSQL = 'SELECT ac.* FROM (' . VSString::implode(' UNION ALL ', $sql, '(%s)') . ') AS ac';
        $data       = $this->query($achieveSQL);

        $achieves = array();
        foreach ($data as $row) {
            $achieve = $this->parseEntity($row);
            $keyword = $this->modelKeyword->parseEntity($row);
            $achieve->setKeyword($keyword);

            $categories[$row['category_id']]->addItem($achieve);

            $achieves[$achieve->getId()] = $achieve;
        }

        return $achieves;
    }

    public function getByCategory(VSSeoserviceCategoryEntity $category)
    {
        $sql = 'SELECT a.*, k.* FROM ' . $this->_tableCategoryObject . ' co
            LEFT JOIN ' . $this->_tableName . ' a
                ON a.' . $this->_primaryKey . ' = co.' . $this->_prefixCategoryObject . 'object_id
            LEFT JOIN .' . $this->_tableKeyword . ' k
                ON k.' . $this->_prefixKeyword . 'id = a.' . $this->_fieldPrefix . 'keyword_id
            WHERE co.' . $this->_prefixCategoryObject . 'category_id = ' . $category->getId() . '
            AND co.' . $this->_prefixCategoryObject . 'object_type = ' . $this->doQuote('Achieve') . '
            ORDER BY k.' . $this->_prefixKeyword . 'keyword';
        $data = $this->query($sql);

        $achieves = array();
        foreach ($data as $row) {
            $achieve = $this->parseEntity($row);
            $keyword = $this->modelKeyword->parseEntity($row);
            $achieve->setKeyword($keyword);

            $achieves[$achieve->getId()] = $achieve;
        }

        return $achieves;
    }

    /**
     * Add list of keywords to category.
     */
    public function addToCategory(VSSeoserviceCategoryEntity $category, $data = array())
    {
        if (empty($data['name'])) {
            return;
        }

        foreach ($data['name'] as $key => $name) {
            $name = trim($name);
            if (empty($name)) {
                continue;
            }

            $keyword     = $this->modelKeyword->getByName($name);
            $dataKeyword = array(
                'keyword_id' => $keyword->getId(),
                'position'   => $data['position'][$key],
            );

            $achieveId = $this->add($dataKeyword);

            $this->modelCategory->addToItem(array($category->getId()), 'achieve', $achieveId);
        }
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity       = VSEntity::getInstance()->load($this);
        $this->modelCategory = VSModel::load('Seoservice', 'Category');
        $this->modelKeyword = VSModel::load($this, 'Keyword');
    }

    public function getAll($active = false)
    {
        //  $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
        //
        //  $data     = $this->getPagingData($elements);
        //  $items = array();
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
        //
        //  $this->_items = array_merge($items, $this->_items);
        //
        //  return $items;
    }
}
