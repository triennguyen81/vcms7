<?php
/**
 * Class VSModuleModel
 */
require_once VS_CORE_PATH."Module/VSModuleItem.php";

class VSModuleModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'modules';
    protected $_primaryKey = 'modules_id';
    protected $_fieldPrefix = 'modules_';
    protected $_modules = array();

    public function __construct()
    {
        parent::__construct();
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

        $module = $this->_makeModuleItem(current($moduleData));
        $this->_modules[$module->getId()] = $module;

        return $module;
    }

    public function enable($moduleId=0) {
        return $this->_updateModuleStatus('status',1,$moduleId);
    }

    public function disable($moduleId=0) {
        return $this->_updateModuleStatus('status',0,$moduleId);
    }

    public function enablePublic($moduleId=0) {
        return $this->_updateModuleStatus('is_public',1,$moduleId);
    }

    public function disablePublic($moduleId=0) {
        return $this->_updateModuleStatus('is_public',0,$moduleId);
    }

    public function enableAdmin($moduleId=0) {
        return $this->_updateModuleStatus('is_admin',1,$moduleId);
    }

    public function disableAdmin($moduleId=0) {
        return $this->_updateModuleStatus('is_admin',0,$moduleId);
    }

    protected function _updateModuleStatus($field="",$status=false,$moduleId=0) {
        $moduleId = intval($moduleId);
        return $this->update(array($this->_fieldPrefix.$field => $status),array($this->_primaryKey => $moduleId));
    }

    public function getAll() {
        $modulesData = $this->get(array(),array(),"ORDER BY modules_class");
        foreach($modulesData as $k => $v) {
            $moduleItem = $this->_makeModuleItem($v);
            $this->_modules[$moduleItem->getId()] = $moduleItem;
        }

        return $this->_modules;
    }

    /**
     * Making module item as VSModuleItem object by dataset from database.
     * @param $data (array) - array of fields from modules tables.
     * @return VSModuleItem instant.
     */
    protected function _makeModuleItem($data=array()) {
        $moduleItem = new VSModuleItem();
        $moduleItem->setId($data['modules_id']);
        $moduleItem->setClass($data['modules_class']);
        $moduleItem->setParentClass($data['modules_parent_class']);
        $moduleItem->setAdmin($data['modules_is_admin']);
        $moduleItem->setPublic($data['modules_is_public']);
        $moduleItem->setVersion($data['modules_version']);
        $moduleItem->setStatus($data['modules_status']);
        $moduleItem->setCreatedAt($data['modules_created_at']);
        $moduleItem->setUpdatedAt($data['modules_updated_at']);

        return $moduleItem;
    }
}
