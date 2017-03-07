<?php
/**
 * Class VSGroupModel
 */

class VSPermissionGroupModel extends VSModelBackend
{
   protected $_tableName   = TABLE_PREFIX . 'groups';
   protected $_primaryKey  = 'groups_id';
   protected $_fieldPrefix = 'groups_';
   protected $_groups = array();
   private $__permissionModel;

   public function __construct()
   {
       parent::__construct();
       $this->_entity = VSEntity::getInstance()->load($this);
       $this->__permissionModel = VSModel::getInstance()->load($this,'VSPermissionModel');
   }

   public function removePermission($groupId, $permissionId) {
       $groupId = intval($groupId);
       $permissionId = intval($permissionId);

       $sql =   "DELETE FROM ".TABLE_PREFIX."groups_permissions ".
                "WHERE groups_permissions_groups_id = ? AND groups_permissions_permissions_id=?";
       $result = $this->query($sql,array($groupId,$permissionId));

       if(empty($result)) {
           throw new VSException(
                "Có lỗi xảy ra trong quá trình xoá quyền khỏi nhóm",
                'permission_group_remove_permission_error'
            );
       }

       return true;
   }

   public function addPermission($groupId, $permissionId) {
       $groupId = intval($groupId);
       $permissionId = intval($permissionId);

       $sql =   "INSERT INTO ".TABLE_PREFIX."groups_permissions ".
                "(groups_permissions_groups_id,groups_permissions_permissions_id) ".
                "VALUES (?,?)";
       $gpId = $this->query($sql,array($groupId,$permissionId));

       if(empty($gpId)) {
           throw new VSException(
                "Có lỗi xảy ra trong quá trình thêm quyền cho nhóm",
                'permission_group_add_permission_error'
            );
       }

       return $gpId;
   }

   public function getGroup($groupId,$loadPermission = false) {
       $group = $this->getItem($groupId);

       if($loadPermission) {
           $sql =   "SELECT p.* FROM ".TABLE_PREFIX."groups_permissions gp LEFT JOIN ".TABLE_PREFIX."permissions p ".
                    "ON gp.groups_permissions_permissions_id=p.permissions_id ".
                    "WHERE gp.groups_permissions_groups_id=".$groupId;
           $permissionData = $this->query($sql);
           foreach($permissionData as $data) {
               $permission = $this->__permissionModel->parseEntity($data);
               $group->addPermission($permission);
           }
    }
    return $group;
   }

   public function getAll($active = false)
   {
       $where = array();
       if($active) $where[$this->_fieldPrefix.'status'] = 1;

       $groupData = $this->get(array(), $where, "ORDER BY groups_title");
       foreach ($groupData as $k => $v) {
           $group = clone $this->_entity->init($v);
           $this->_items[$group->getId()] = $group;
       }

       return $this->_items;
   }
}
