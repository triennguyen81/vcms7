<?php
/**
 * Class VSArticlePublicModel
 */

class VSArticlePublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'articles';
    protected $_primaryKey     = 'articles_id';
    protected $_fieldPrefix    = 'articles_';
    private $__lang;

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
        $this->__lang  = VSLanguagePublic::getInstance();
    }

    public function getRecent($categoryId = 0, $limit = 15, $virtualFilters = array())
    {
        if (empty($limit)) {
            $limit = VSSetting::s('article_recent_limit', 15);
        }
        $where = array();
        $limit = intval($limit);

        $sql = "SELECT * FROM " . $this->_tableName . " WHERE " .
        $this->_fieldPrefix . "lang = " . $this->__lang->getLanguage()->getCode() .
        " AND " . $this->_fieldPrefix . 'status = 1';

        $virtualSql = array();
        foreach ($virtualFilters as $value) {
            $virtualSql[] = $this->_fieldPrefix . "virtual = " . $value;
        }
        $sql .= " AND (" . implode(" OR ", $virtualSql) . ")";
        // $categoryId = intval($categoryId);
        // if(!empty($categoryId)) {
        //     $where[$this->_fieldPrefix.'categories_id'] = $categoryId;
        // }

        $data     = $this->get(array(), $where, "ORDER BY " . $this->_fieldPrefix . 'created_at DESC LIMIT 0,' . $limit);
        $articles = array();
        foreach ($data as $k => $v) {
            $item                     = clone $this->_entity->init($v);
            $articles[$item->getId()] = $item;
        }

        $this->_items = array_merge($articles, $this->_items);

        return $articles;
    }

    public function getByCategory($id = 0, $active = false)
    {
        $elements = array();
        $where    = array();
        if ($id) {
            $where = array_merge($where, array($this->_fieldPrefix . 'categories_id' => $id));
        }
        if ($active) {
            $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        }
        $elements['where'] = $where;

        $data         = $this->getPaging($elements);
        $this->__data = array();
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
    }
}
