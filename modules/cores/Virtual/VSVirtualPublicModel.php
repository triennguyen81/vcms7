<?php
/**
 * Class VSVirtualPublicModel
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */
class VSVirtualPublicModel extends VSVirtual
{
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

    public function getModule($className = "") {
        $data = $this->get(array(),array($this->_fieldPrefix.'class' => $className));

        $virtual = $this->getEntity(current($data));

        $moduleModel = VSModel::getInstance()->load('Module');

        return $moduleModel->getModuleByClass($virtual->getParentClass());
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
