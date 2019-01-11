<?php
/**
 * Class VSFormbuilderModel
 * @category Module
 * @package Formbuilder
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */

class VSFormbuilderModel extends VSModelBackend {
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'form_builders';
    protected $_primaryKey  = 'form_builders_id';
    protected $_fieldPrefix = 'form_builders_';

    public function getAll()
    {
        $data     = $this->getPagingData($elements);
        $items = array();
        foreach ($data as $k => $v) {
            $item                     = clone $this->_entity->init($v);
            $items[$item->getId()] = $item;
        }

        $this->_items = array_merge($items, $this->_items);

        return $items;
    }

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
}
