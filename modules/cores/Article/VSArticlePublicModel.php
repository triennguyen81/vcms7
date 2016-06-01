<?php
/**
 * Class VSArticlePublicModel
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSArticlePublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'articles';
    protected $_primaryKey     = 'articles_id';
    protected $_fieldPrefix    = 'articles_';

    protected $_coTable  = TABLE_PREFIX . 'categories_objects';
    protected $_coPrefix = "categories_objects_";

    private $__virtualFilters = array();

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

    private function __addCategories($item)
    {
        $categoryModel       = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");

        $moduleName = 'Article';
        if ($this->_entity->hasField('virtual')) {
            $moduleName = $item->getVirtual();
        }
        $categories = $categoryModel->getModuleCategories($moduleName);

        $categoryObjectModel->addCategoriesToItems(array($item->getId() => $item), $categories);
    }
    /**
     * Overwrite method of parent.
     * @param  integer $id - Id of article want to get.
     * @param boolean $reload - Flag to set get from array cache or database.
     * @return VSArticleEntity - Article entity object.
     */
    public function getItem($id = 0, $reload = false)
    {
        if (isset($this->_items[$id])) {
            $item = $this->_items[$id];
            if (empty($item->getCategories())) {
                $this->__addCategories($item);
            }

            return $this->_items[$id];
        }

        try {
            $item = parent::getItem($id, $reload);

            if (time() < $item->unixTime()) {
                throw new VSException(__METHOD__ . " - Article not found");
            }

            $this->__addCategories($item);
        } catch (VSExeption $e) {
            throw new VSException("Nội dung này không tồn tại", 'article_not_found');
        }

        return $item;
    }

    public function virtualFilters($values = array())
    {
        $vValues = array();
        if (!is_array($values)) {
            $vValues[] = $values;
        } else {
            $vValues = $values;
        }

        $this->__virtualFilters = array_unique(array_merge($vValues, $this->__virtualFilters));

        return $this;
    }

    public function getRecent($limit = 15, $categoryId = 0)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('article_recent_limit', 15);
        }
        $where = array();
        $limit = intval($limit);

        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $sql      = "SELECT * FROM " . $this->_tableName . " WHERE " .
        $this->_fieldPrefix . "lang = " . $this->doQuote($langCode) .
        " AND " . $this->_fieldPrefix . 'status = 1' .
        " AND " . $this->_fieldPrefix . 'published_at < ' . $this->doQuote(date('Y-m-d H:i:s'));

        if (!empty($this->__virtualFilters)) {
            $sql .= " AND " . $this->_fieldPrefix . "virtual IN (" . VSString::implode(",", $this->__virtualFilters, "'%s'") . ")";
            $this->__virtualFilters = array();
        }

        $sql .= " ORDER BY " . $this->_fieldPrefix . "created_at DESC LIMIT 0," . $limit;

        $data     = $this->query($sql);
        $articles = array();
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $articles[$item->getId()]     = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $articles;
    }

    public function getSameCategory($id = 0, $loadCategory = false, $limit = 0)
    {
        $item = $this->getItem($id);

        return $this->getByCategory(array_keys($item->getCategories()), $limit, $item->getId(), $loadCategory);
    }

    public function getByCategory($ids = array(), $limit = 0, $ignoreId = 0, $loadCategory = false)
    {
        if (empty($ids)) {
            throw new VSException(__METHOD__ . " - No specified categories to get articles");
        }

        $sql = "SELECT a.* FROM " . $this->_tableName . " a " .
        "LEFT JOIN " . $this->_coTable . " co " .
        "ON co." . $this->_coPrefix . "item_id = a." . $this->_primaryKey . " " .
        "AND co." . $this->_coPrefix . "object_type = " . $this->doQuote('Article') . " " .
        "WHERE co." . $this->_coPrefix . "categories_id IN (" . implode(",", $ids) . ") " .
        'AND ' . $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreId)) {
            $sql .= " AND a." . $this->_primaryKey . " < " . intval($ignoreId);
        }

        $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
        $this->_fieldPrefix . 'published_at DESC,a.' .
        $this->_primaryKey . ' DESC';

        $data     = $this->getPagingByCustomSQL($sql, $limit);
        $articles = array();
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $articles[$item->getId()]     = $item;
            $this->_items[$item->getId()] = $item;
        }

        if (!empty($loadCategory)) {
            $categoryModel = VSModel::getInstance()->load('Category');
            $rootCategory  = current($categoryModel->getPath(array_shift($ids)));
            $categories    = $categoryModel->getModuleCategories($rootCategory->getKey());

            $categoryObjectModel = VSModel::getInstance()->load($categoryModel, "Object");
            $categoryObjectModel->addCategoriesToItems($articles, $categories);
        }

        return $articles;
    }

    public function getFirst($module)
    {
        $module   = VSString::alphaNumeric($module);
        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $arrWhere = array(
            $this->_fieldPrefix . 'status' => 1,
            $this->_fieldPrefix . 'lang'   => $langCode,
        );

        if ($this->_entity->hasField('virtual')) {
            $arrWhere[$this->_fieldPrefix . 'virtual'] = $module;
        }

        $result = $this->get(
            array($this->_primaryKey),
            $arrWhere,
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
            $this->_primaryKey . ' LIMIT 0,1'
        );
        // ddd($arrWhere, $result);
        if (isset($result[0][$this->_primaryKey]) && !empty($result[0][$this->_primaryKey])) {
            return $this->getItem($result[0][$this->_primaryKey]);
        }

        return false;
    }

    public function getByVirtual($requestModule = array(), $limit = 0)
    {
        if (empty($requestModule) || !$this->_entity->hasField('virtual')) {
            return array();
        }

        $langCode = VSLanguagePublic::getInstance()->getLanguage()->getCode();
        $virtual  = array();
        foreach ($requestModule as $request) {
            $virtual[] = "'$request'";
        }

        $sql = "SELECT * FROM {$this->_tableName} " .
        'WHERE ' . $this->_fieldPrefix . 'status=1 ' .
        'AND ' . $this->_fieldPrefix . 'virtual IN (' . implode(',', $virtual) . ') ' .
        'AND ' . $this->_fieldPrefix . "lang='$langCode' " .
        'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' .
        $this->_fieldPrefix . 'published_at DESC,' .
        $this->_primaryKey . ' DESC';

        if (!empty($limit)) {
            $sql .= " LIMIT 0,$limit";
        }

        $list = $this->query($sql);
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }
}
