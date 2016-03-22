<?php
/**
 * Class VSHelperModel
 */

class VSVirtualModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . "virtuals";
    protected $_primaryKey  = "virtuals_id";
    protected $_fieldPrefix = "virtuals_";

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

    public function getModule($className = "") {
        $data = $this->get(array(),array($this->_fieldPrefix.'class' => $className));

        $virtual = $this->getEntity(current($data));

        $moduleModel = VSModel::getInstance()->load('Module');

        return $moduleModel->getModuleByClass($virtual->getParentClass());
    }

    public function hasModule($moduleName = "") {
        $moduleName = strtolower($moduleName);
        $result = $this->count($this->_fieldPrefix.'class='.$this->doQuote($moduleName));
        if($result > 0) return true;
        return false;
    }

    public function getAll($getActive = false)
    {
        $elms = array();
        if ($getActive) {
            $elms['where'] = array($this->_fieldPrefix.'status' => 1);
        }
        $elms['order'] = $this->_fieldPrefix.'class';

        $data = $this->getPaging($elms);
        $items = array();
        foreach ($data as $k => $v) {
            $item = clone $this->_entity->init($v);
            $items[$item->getId()] = $item;
        }

        $this->_items = array_merge($items,$this->_items);

        return $items;
    }
}
