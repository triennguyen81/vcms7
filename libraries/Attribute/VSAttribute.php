<?php
/**
 * Class VSAttribute
 * @author BabyWolf (Tony Nguyen)
 */

class VSAttribute extends VSModelBackend
{
    const DEFAULT_LANGUAGE = 'vi';

    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . "attribute";
    protected $_primaryKey  = "attribute_id";
    protected $_fieldPrefix = "attribute_";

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
