<?php
/**
 * Class VSPermissionGroupModel
 * @category Module
 * @package Permission
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Permission 1.0
 */

class VSPermissionGroupModel extends VSModelBackend
{
   protected $_tableName   = TABLE_PREFIX . 'groups';
   protected $_primaryKey  = 'groups_id';
   protected $_fieldPrefix = 'groups_';
   protected $_groups = array();

   protected $_tableGroupPermission = TABLE_PREFIX.'groups_permissions';
   protected $_groupPermissionPrefix = 'groups_permissions_';

   protected $_tablePermission = TABLE_PREFIX.'permissions';
   protected $_permissionPrefix = 'permissions_';

   public $modelPermission;

   public function __construct()
   {
       parent::__construct();
       $this->_entity = VSEntity::getInstance()->load($this);
       $this->modelPermission = VSModel::getInstance()->load('Permission');
   }

   public function removePermission($groupId, $permissionId) {
       $groupId = intval($groupId);
       $permissionId = intval($permissionId);

       $sql =   'DELETE FROM '.$this->_tableGroupPermission.' '.
                'WHERE '.$this->_groupPermissionPrefix.'group_id = ? AND '.$this->_groupPermissionPrefix.'permission_id=?';
       $result = $this->query($sql,array($groupId,$permissionId));

       if(empty($result)) {
           throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá quyền khỏi nhóm',
                'permission_group_remove_permission_error'
            );
       }

       return true;
   }

   public function addPermission($groupId, $permissionId) {
       $groupId = intval($groupId);
       $permissionId = intval($permissionId);

       $sql =   'INSERT INTO '.$this->_tableGroupPermission.' '.
                '('.$this->_groupPermissionPrefix.'group_id,'.$this->_groupPermissionPrefix.'permission_id) '.
                'VALUES (?,?)';
       $gpId = $this->query($sql,array($groupId,$permissionId));

       if(empty($gpId)) {
           throw new VSException(
                'Có lỗi xảy ra trong quá trình thêm quyền cho nhóm',
                'permission_group_add_permission_error'
            );
       }

       return $gpId;
   }

   public function getGroup($groupId, $loadPermission = false) {
       $group = $this->getItem($groupId);

       if($loadPermission) {
           $sql =   'SELECT p.* FROM '.$this->_tableGroupPermission.' gp LEFT JOIN '.$this->_tablePermission.' p '.
                    'ON gp.'.$this->_groupPermissionPrefix.'permission_id=p.'.$this->_permissionPrefix.'id '.
                    'WHERE gp.'.$this->_groupPermissionPrefix.'group_id='.$groupId;
           $permissionData = $this->query($sql);
           foreach($permissionData as $data) {
               $permission = $this->modelPermission->parseEntity($data);
               $group->addPermission($permission);
           }
    }
    return $group;
   }

   public function getAll($filters = array())
   {
       $conditions = array();
       foreach($filters as $field => $value) {
           $conditions[$this->_fieldPrefix.$field] = $value;
       }

       $data = $this->get(array(), $conditions, 'ORDER BY '.$this->_fieldPrefix.'title');
       return $this->parseEntities($data);
   }
}
