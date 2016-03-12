<?php
/**
 * Class VSArticleModel
 */

class VSArticleModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'articles';
    protected $_primaryKey     = 'articles_id';
    protected $_fieldPrefix    = 'articles_';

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
        $this->__lang  = VSLanguageBackend::getInstance();
    }

    public function getRecent() {
        $where = array(
            $this->_fieldPrefix.'lang' => $this->__lang->getContentLanguage()->getCode(),
            $this->_fieldPrefix.'status' => 1
        );

        $data = $this->get(array(),$where,"ORDER BY ".$this->_fieldPrefix.'created_at DESC LIMIT 0,15');
        $articles = array();
        foreach($data as $k => $v) {
            $item = clone $this->_entity->init($v);
            $articles[$item->getId()] = $item;
        }

        $this->_items = array_merge($articles,$this->_items);

        return $articles;
    }

    public function getAll($active = false)
    {
        $elements = array();
        $where    = array($this->_fieldPrefix . 'lang' => $this->__lang->getContentLanguage()->getCode());
        if ($active) {
            $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        }
        $elements['where'] = $where;
        //$elements['pagesize'] = 1;

        $data         = $this->getPaging($elements);
        $articles = array();
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $articles[$item->getId()] = $item;
        }

        $this->_items = array_merge($articles,$this->_items);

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

    public function searchArticle($keyword)
    {
        $searchSql = "SELECT * FROM `" . $this->_tableName .
        "` WHERE MATCH(`" . $this->_fieldPrefix . "title`) AGAINST('" . $keyword . "' IN NATURAL LANGUAGE MODE)";

        $data         = $this->query($searchSql);
        $this->__data = array();
        foreach ($data as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $this->__data[$item->getId()] = $item;
        }

        return $this->__data;
    }
}
