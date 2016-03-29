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

    public function getModuleByClass($className="") {
        if(empty($className)) {
            throw new VSException(__METHOD__." - Class name cannot be empty");
        }
        $data = $this->get(array(),array($this->_fieldPrefix.'class' => $className));
        if(empty($data)) {
            throw new VSException("Không tìm thấy đối tượng với class được truyền vào",'virtual_get_class_error');
        }
        $item = $this->_entity->init(current($data));
        $this->_items[$item->getId()] = $item;

        return $item;
    }

    public function hasModule($moduleName = "") {
        $moduleName = strtolower($moduleName);
        $result = $this->count($this->_fieldPrefix.'class='.$this->doQuote($moduleName));
        if($result > 0) return true;
        return false;
    }
}
