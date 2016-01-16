<?php
/**
 * Class VSModuleModel
 */

class VSModuleModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'modules';
    protected $_primaryKey = 'modules_id';
    protected $_fieldPrefix = 'modules_';
    protected $_modules = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSModuleEntity');
    }

    public function getModule($moduleId=0) {
        $moduleId = intval($moduleId);
        if(!$moduleId) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module with specified id: ".__LINE__);
            return;
        }

        $moduleData = $this->get(array(),array($this->_primaryKey => $moduleId));
        if(empty($moduleData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module with specified id: ".__LINE__);
            return;
        }

        $module = $this->_entity->init(current($moduleData));
        $this->_modules[$module->getId()] = $module;

        return $module;
    }

    public function updateStatus($field="",$status=false,$moduleId=0) {
        $moduleId = intval($moduleId);
        $result = $this->update(array($this->_fieldPrefix.$field => $status),array($this->_primaryKey => $moduleId));
        if($result === false) return;

        return true;
    }

    public function getAll() {
        $modulesData = $this->get(array(),array(),"ORDER BY modules_class");
        foreach($modulesData as $k => $v) {
            $moduleItem = clone $this->_entity->init($v);
            $this->_modules[$moduleItem->getId()] = $moduleItem;
        }

        return $this->_modules;
    }
}
