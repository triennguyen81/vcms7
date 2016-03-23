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
        $this->__lang  = VSLanguageBackend::getInstance();
    }

    public function getAll($active = false)
    {
        $elements = array();
        $where    = array($this->_fieldPrefix . 'lang' => $this->__lang->getContentLanguage()->getCode());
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
}
