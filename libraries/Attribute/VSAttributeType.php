<?php
/**
 * Class VSAttribute
 * @author BabyWolf (Tony Nguyen)
 */

class VSAttributeType extends VSModelBackend
{
    const DEFAULT_LANGUAGE = 'vi';

    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . "attribute_type";
    protected $_primaryKey  = "attribute_type_id";
    protected $_fieldPrefix = "attribute_type_";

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
