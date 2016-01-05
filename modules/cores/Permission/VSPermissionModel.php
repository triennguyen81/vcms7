<?php
/**
 * Class VSPermissionModel
 */
require_once VS_CORE_PATH."Permission/VSPermission.php";

class VSPermissionModel extends VSModel
{
    protected $_tableName = TABLE_PREFIX."permissions";
    protected $_primaryKey = 'permissions_id';
    protected $_fieldPrefix = "permissions_";
    private $__query = "";

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get permission
     * @param $permissionId (int) - id of permission to get.
     * @return VSPermission object, NULL if no permission in database
     */
    public function get($permissionId=0) {
        $permissionId = intval($permissionId);
        $permissionData = $this->get(array(),array($this->_primaryKey => $permissionId));

        if(!empty($permissionData)) {
                VSDebug::log(__CLASS__."::".__FUNCTION__." - No permission with specified id: ".__LINE__);
        }

        $permission = $this->makePermission(current($permissionData));

        return $permission;
    }

    public function makePermission($data=array()) {
        $permission = new VSPermission();
        $permission->setId($data[$this->_primaryKey]);
        $permission->setTitle($data[$this->_fieldPrefix."title"]);
        $permission->setDescription($data[$this->_fieldPrefix."description"]);
        $permission->setPath($data[$this->_fieldPrefix."path"]);
        $permission->setStatus($data[$this->_fieldPrefix."status"]);
        $permission->setCreatedAt($data[$this->_fieldPrefix."created_at"]);
        $permission->setUpdatedAt($data[$this->_fieldPrefix."updated_at"]);

        return $permission;
    }
}
