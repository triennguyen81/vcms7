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
        $this->__lang  = VSLanguagePublic::getInstance();
    }

    /**
     * Overwrite method of parent.
     * @param  integer $id [description]
     * @return [type]      [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function getItem($id = 0,$reload=false) {
        $item = parent::getItem($id,$reload);
        $categoryModel = VSModel::getInstance()->load('Category');
        $categoryObjectModel = VSModel::getInstance()->load($categoryModel,"Object");

        $categories = array();
        $requestModule = VSRequest::vs(0);
        if($this->_entity->hasField('virtual') && !empty($requestModule)) {
            $where[$this->_fieldPrefix.'virtual'] = $requestModule;
            $categories = $categoryModel->getModuleCategories($requestModule);
        }

        $categoryObjectModel->addCategoriesToItems(array($item->getId() => $item),$categories);

        return $item;
    }

    public function virtualFilters($values = array()) {
        $vValues = array();
        if(!is_array($values)) $vValues[] = $values;
        else $vValues = $values;

        $this->__virtualFilters = array_unique(array_merge($vValues, $this->__virtualFilters));

        return $this;
    }

    public function getRecent($limit = 15)
    {
        if (empty($limit)) {
            $limit = VSSetting::s('article_recent_limit', 15);
        }
        $where = array();
        $limit = intval($limit);

        $sql = "SELECT * FROM " . $this->_tableName . " WHERE " .
            $this->_fieldPrefix . "lang = " . $this->doQuote($this->__lang->getLanguage()->getCode()) .
            " AND " . $this->_fieldPrefix . 'status = 1';

        if(!empty($this->__virtualFilters)) {
            $sql .= " AND ".$this->_fieldPrefix."virtual IN (" . VSString::implode(",", $this->__virtualFilters,"'%s'") . ")";
            $this->__virtualFilters = array();
        }

        $sql .= " ORDER BY ".$this->_fieldPrefix."created_at DESC";

        $data     = $this->query($sql);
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
