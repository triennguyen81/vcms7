<?php
/**
 * Class VSVirtual
 */

class VSVirtual extends VSModelBackend
{
    private static $__instance = null;

    protected $_tableName   = TABLE_PREFIX . "virtuals";
    protected $_primaryKey  = "virtuals_id";
    protected $_fieldPrefix = "virtuals_";
    public $lang;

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

    public function hasModule($moduleName = "") {
        $moduleName = strtolower($moduleName);
        $result = $this->count($this->_fieldPrefix.'class='.$this->doQuote($moduleName));
        if($result > 0) return true;
        return false;
    }
}
