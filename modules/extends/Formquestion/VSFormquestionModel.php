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

class VSFormquestionModel extends VSModelBackend {
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'questions';
    protected $_primaryKey  = 'questions_id';
    protected $_fieldPrefix = 'questions_';

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . $this->_fieldPrefix . 'status > 0 ORDER BY ' . $this->_fieldPrefix . 'order DESC';
        $data     = $this->query($sql);
        $items = $this->parseEntities($data);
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
