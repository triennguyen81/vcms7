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
        $moduleItem->setIsAdmin($data['modules_is_admin']);
        $moduleItem->setIsPublic($data['modules_is_public']);
        $moduleItem->setStatus($data['modules_status']);
        $moduleItem->setCreatedAt($data['modules_created_at']);
        $moduleItem->setUpdatedAt($data['modules_updated_at']);

        return $moduleItem;
    }
}
