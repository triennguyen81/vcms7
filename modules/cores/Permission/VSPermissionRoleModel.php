<?php
/**
 * Class VSRoleModel
 */

class VSPermissionRoleModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'roles';
    protected $_primaryKey  = 'roles_id';
    protected $_fieldPrefix = 'roles_';
    protected $_roles       = array();
    private $__permissionModel;

    public function __construct()
    {
        parent::__construct();
        $this->_entity      = VSEntity::getInstance()->load($this);
        $this->__groupModel = VSModel::load('Permission', 'Group');
    }

    public function removeRole($roleId = 0)
    {
        // Starting transaction
        $this->start();
        try {
            $this->__cleanGroups();
            $this->remove($roleId);
            $this->end();
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }
    }

    private function __cleanGroups($roleId = 0)
    {
        $roleId = intval($roleId);
        // First deleting all admin & group relationship
        $sqlDelete = 'DELETE FROM ' . TABLE_PREFIX . 'groups_roles WHERE groups_roles_role_id=?';
        $this->query($sqlDelete, array($roleId));
    }

    public function editRole($roleId, $data = array())
    {
        $this->start();
        try {
            $this->edit($roleId, $data);
            $this->__cleanGroups($roleId);
            $this->__addGroups($roleId, $data['group_ids']);
            $this->end();
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }
    }

    public function getRole($roleId, $loadGroup = false)
    {
        $role = $this->getItem($roleId);

        if ($loadGroup) {
            $sql = 'SELECT g.* FROM ' . TABLE_PREFIX . 'groups_roles gr LEFT JOIN ' . TABLE_PREFIX . 'groups g ' .
                'ON g.groups_id=gr.groups_roles_group_id ' .
                'WHERE gr.groups_roles_role_id=' . $roleId;
            $groupData = $this->query($sql);
            foreach ($groupData as $data) {
                $group = $this->__groupModel->parseEntity($data);
                $role->addGroup($group);
            }
        }
        return $role;
    }

    private function __addGroups($roleId = 0, $groupIds = array())
    {
        if (count($groupIds) < 1) {
            return;
        }
        // Do nothing if no group ids

        $sql    = 'INSERT INTO ' . TABLE_PREFIX . 'groups_roles (groups_roles_role_id,groups_roles_group_id) VALUES ';
        $values = array();
        foreach ($groupIds as $v) {
            $sql .= '(?,?),';
            $values[] = $roleId;
            $values[] = $v;
        }

        $sql    = rtrim($sql, ',');
        $result = $this->query($sql, $values);
        if (!$result) {
            $this->back();
            throw new VSException('Có lỗi xảy ra trong quá trình thêm nhóm vào nhóm quyền', 'permission_role_insert_group_error');
        }
    }

    public function addRole($data = array())
    {
        // Starting transaction
        $this->start();
        try {
            $roleId = $this->add($data);
            $this->__addGroups($roleId, $data['group_ids']);
            $this->end();
        } catch (VSException $e) {
            $this->back();
            throw new $e;
        }
    }

    public function getAll($active = false, $loadGroup = false)
    {
        $where = array();
        if ($active) {
            $where[$this->_fieldPrefix . 'status'] = 1;
        }

        $roleData = $this->get(array(), $where, 'ORDER BY roles_title');
        $roleIds  = array();
        foreach ($roleData as $k => $v) {
            $role                         = clone $this->_entity->init($v);
            $this->_items[$role->getId()] = $role;
            $roleIds[]                    = $role->getId();
        }

        // Loading group
        if (count($roleIds) > 0 && $loadGroup) {
            $sql = 'SELECT g.*,gr.groups_roles_role_id as role_id FROM ' . TABLE_PREFIX . 'groups g RIGHT JOIN ' . TABLE_PREFIX . 'groups_roles gr ' .
            'ON g.groups_id=gr.groups_roles_group_id ' .
            'WHERE gr.groups_roles_role_id IN (' . implode(',', $roleIds) . ')';
            $groupData = $this->query($sql);

            foreach ($groupData as $data) {
                $group = $this->__groupModel->parseEntity($data);
                $this->_items[$data['role_id']]->addGroup($group);
            }

        }
        return $this->_items;
    }
}
