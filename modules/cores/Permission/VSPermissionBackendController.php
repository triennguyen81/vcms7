<?php
/**
 * Class VSPermissionBackendController
 */

class VSPermissionBackendController extends VSControllerBackend
{
    private static $__instance = null;
    public $model;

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
        $this->model      = VSModel::getInstance()->load($this);
        $this->groupModel = VSModel::getInstance()->load($this->model, 'Group');
        $this->roleModel  = VSModel::getInstance()->load($this->model, 'Role');
        $this->view->addNav($this->lang->t('permission_nav', "Phân quyền"), 'permission');
    }

    public function add()
    {
        try {
            $URL  = $this->request->get('url');
            $path = $this->request->get('path');
            if (empty($URL)) {
                throw new VSException("Không xác định được URL để thiết lập phân quyền", 'permission_add_empty_url');
            }

            $permissionData = array(
                'permissions_title'  => $URL,
                'permissions_path'   => $path ? $path : $URL,
                'permissions_status' => 'on',
            );

            if ($this->model->checkExist($URL)) {
                throw new VSException("Đường dẫn này đã được thiết lập phân quyền", 'permission_add_exist');
            }

            $this->model->add($permissionData);
            $msg = $this->lang->t('permission_add_success', "Phân quyền mới được thiết lập thành công");
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }
        VSRedirect::to($URL);
    }

    public function denied()
    {
        $this->view->addNav($this->lang->t('permission_nav_denied', "Không có quyền truy cập"));
        $this->view->make();
    }

    public function deleteRole()
    {
        $roleId = $this->request->vs(2);

        try {
            $role      = $this->roleModel->getRole($roleId);
            $roleTitle = $role->getTitle();
            $this->roleModel->removeRole($roleId);
            $msg = sprintf($this->lang->t('permission_role_delete_success', "Nhóm quyền %s (#%d) đã được xoá thành công"),
                $roleTitle, $roleId);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('permission/role');
    }

    public function postEditRole()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('permission/role');
            return;
        }

        $roles  = $this->roleModel->getAll();
        $groups = $this->groupModel->getAll(true);

        $roleData = $this->validate->run($this->request->post(), array(
            'roles_title' => 'required',
        ));
        if ($roleData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('permission/role', array(
                'roledata' => $this->roleModel->parseEntity($this->request->post()),
                'roles'    => $roles,
                'groups'   => $groups,
                'edit'     => true,
            ));
            return;
        }

        try {
            $roleId                = $this->request->post('roles_id');
            $roleData['group_ids'] = $this->request->post('group_ids');
            $role                  = $this->roleModel->getRole($roleId);
            $this->roleModel->editRole($role->getId(), $roleData);

            $msg = sprintf($this->lang->t('permission_role_edit_success', "Nhóm %s (#%d) được cập nhật thành công"),
                $role->getTitle(), $role->getId());
            $this->setMessage($msg);
            VSRedirect::to('permission/role');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('permission/role', array(
                'roledata' => $this->roleModel->parseEntity($roleData),
                'roles'    => $roles,
                'groups'   => $groups,
                'edit'     => true,
            ));
        }
    }

    public function editRole()
    {
        $this->view->addNav($this->lang->t('permission_nav_role', "Chỉnh sửa nhóm quyền"));
        $roleId = $this->request->vs(2);

        try {
            $role   = $this->roleModel->getRole($roleId, true);
            $roles  = $this->roleModel->getAll(false, true);
            $groups = $this->groupModel->getAll(true);
            $this->view->render('permission/role', array(
                'roles'    => $roles,
                'roledata' => $role,
                'groups'   => $groups,
                'edit'     => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('permission/role');
        }
    }

    public function disableRole()
    {
        $this->__setRoleStatus();
    }

    public function enableRole()
    {
        $this->__setRoleStatus(1);
    }

    private function __setRoleStatus($status = 0)
    {
        $roleId = $this->request->get('item_id');

        try {
            $this->roleModel->setStatus($roleId, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function postRole()
    {
        $roleData = $this->validate->run($this->request->post(), array(
            'roles_title' => 'required',
        ));

        $roles  = $this->roleModel->getAll();
        $groups = $this->groupModel->getAll(true);

        if ($roleData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'roledata' => $this->roleModel->parseEntity($this->request->post()),
                'roles'    => $roles,
                'groups'   => $groups,
            ));
            return;
        }

        try {
            $roleData['group_ids'] = $this->request->post('group_ids');
            $this->roleModel->addRole($roleData);
            $msg = $this->lang->t('permission_role_add_success', "Nhóm quyền đã được tạo thành công");
            $this->setMessage($msg);
            VSRedirect::to('permission/role');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'roledata' => $this->roleModel->parseEntity($roleData),
                'roles'    => $roles,
                'groups'   => $groups,
            ));
        }
    }

    public function role()
    {
        $this->view->addNav($this->lang->t('permission_nav_role', "Nhóm quyền"));
        $roles  = $this->roleModel->getAll(false, true);
        $groups = $this->groupModel->getAll(true);
        $this->view->make(array('roles' => $roles, 'groups' => $groups));
    }

    public function postAssignGroup()
    {
        $groupId        = $this->request->post('group_id');
        $permissionData = $this->validate->run($this->request->post(), array(
            'permissions_title' => 'required',
            'permissions_path'  => 'required',
        ));

        if ($permissionData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('permission/assignGroup', array(
                'permissiondata' => $this->model->parseEntity($this->request->post()),
            ));
            return;
        }

        $permissionData['permissions_status'] = 'on';

        try {
            $permissionId = $this->model->add($permissionData);
            $this->groupModel->addPermission($groupId, $permissionId);
            $msg = $this->lang->t('permission_group_assign_add_success', "Quyền đã được thêm cho nhóm");
            $this->setMessage($msg);
            VSRedirect::to('permission/assigngroup/' . $groupId);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('permission/assigngroup', array(
                'permissiondata' => $this->model->parseEntity($permissionData),
            ));
        }
    }

    public function removeFromGroup()
    {
        $groupId      = $this->request->get('group_id');
        $permissionId = $this->request->get('permission_id');
        $result       = array(
            'error_msg' => '',
        );

        try {
            $this->groupModel->removePermission($groupId, $permissionId);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $result['error_msg'] = $this->lang->t('permission_remove_from_group_fail', 'Xóa quyền của nhóm thất bại.');
        }

        VSJson::response($result);
    }

    public function addToGroup()
    {
        $groupId      = $this->request->get('group_id');
        $permissionId = $this->request->get('permission_id');
        $result       = array(
            'error_msg' => '',
        );

        try {
            $this->groupModel->addPermission($groupId, $permissionId);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $result['error_msg'] = $this->lang->t('permission_add_to_group_fail', 'Thêm quyền vào nhóm thất bại.');
        }

        VSJson::response($result);
    }

    public function assignGroup()
    {
        $this->view->addNav($this->lang->t('permission_nav_assigngroup', "Phân quyền vào nhóm"));
        $groupId = $this->request->vs(2);

        try {
            // Getting group
            $group = $this->groupModel->getGroup($groupId, true);
            // Getting active permission
            $permissions = $this->model->getAll(true);
            $this->view->make(array(
                'group'       => $group,
                'permissions' => $permissions,
            ));
        } catch (VSException $e) {
            $this->setErrors($e);
            VSRedirect::to('permission/group');
        }
    }

    public function deleteGroup()
    {
        $groupId = $this->request->vs(2);

        try {
            $group      = $this->groupModel->getItem($groupId);
            $groupTitle = $group->getTitle();
            $this->groupModel->remove($groupId);
            $msg = sprintf($this->lang->t('permission_group_delete_success', "Nhóm %s (#%d) đã được xoá thành công"),
                $groupTitle, $groupId);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('permission/group');
    }

    public function postEditGroup()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('permission/group');
            return;
        }

        $groups    = $this->groupModel->getAll();
        $groupData = $this->validate->run($this->request->post(), array(
            'groups_title' => 'required',
        ));
        if ($groupData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('permission/group', array(
                'groupdata' => $this->groupModel->parseEntity($this->request->post()),
                'groups'    => $groups,
                'edit'      => true,
            ));
            return;
        }

        $groupId = $this->request->post('groups_id');
        try {
            $group = $this->groupModel->getItem($groupId);
            $this->groupModel->edit($group->getId(), $groupData);

            $msg = sprintf($this->lang->t('permission_group_edit_success', "Nhóm %s (#%d) được cập nhật thành công"),
                $group->getTitle(), $group->getId());
            $this->setMessage($msg);
            VSRedirect::to('permission/group');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('permission/group', array(
                'groupdata' => $this->groupModel->parseEntity($groupData),
                'groups'    => $groups,
                'edit'      => true,
            ));
        }
    }

    public function editGroup()
    {
        $this->view->addNav($this->lang->t('permission_nav_group_edit', "Chỉnh sửa nhóm"));
        $groupId = $this->request->vs(2);

        try {
            $group  = $this->groupModel->getItem($groupId);
            $groups = $this->groupModel->getAll();
            $this->view->render('permission/group', array(
                'groups'    => $groups,
                'groupdata' => $group,
                'edit'      => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('permission/group');
        }
    }

    public function postGroup()
    {
        $groupData = $this->validate->run($this->request->post(), array(
            'groups_title' => 'required',
        ));

        $groups = $this->groupModel->getAll();

        if ($groupData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'groupdata' => $this->groupModel->parseEntity($this->request->post()),
                'groups'    => $groups,
            ));
            return;
        }

        try {
            $this->groupModel->add($groupData);
            $msg = $this->lang->t('permission_group_add_success', "Nhóm người dùng đã được tạo thành công");
            $this->setMessage($msg);
            VSRedirect::to('permission/group');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'groupdata' => $this->groupModel->parseEntity($groupData),
                'groups'    => $groups,
            ));
        }
    }

    public function disableGroup()
    {
        $this->__setGroupStatus();
    }

    public function enableGroup()
    {
        $this->__setGroupStatus(1);
    }

    private function __setGroupStatus($status = 0)
    {
        $groupId = $this->request->get('item_id');

        try {
            $this->groupModel->setStatus($groupId, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function group()
    {
        $this->view->addNav($this->lang->t('permission_nav_group', "Danh sách nhóm"));
        $groups = $this->groupModel->getAll();
        $this->view->make(array('groups' => $groups));
    }

    public function delete()
    {
        $permissionId = $this->request->vs(2);

        try {
            $permission      = $this->model->getItem($permissionId);
            $permissionTitle = $permission->getTitle();
            $this->model->remove($permissionId);
            $msg = sprintf($this->lang->t('permission_delete_success', "Quyền %s (#%d) đã được xoá thành công"),
                $permissionTitle, $permissionId);
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('permission');
    }

    public function disable()
    {
        $this->__setStatus();
    }

    public function enable()
    {
        $this->__setStatus(1);
    }

    private function __setStatus($status = 0)
    {
        $permissionId = $this->request->get('item_id');

        try {
            $this->model->setStatus($permissionId, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('permission');
            return;
        }

        $permissions    = $this->model->getAll();
        $permissionData = $this->validate->run($this->request->post(), array(
            'permissions_title' => 'required',
            'permissions_path'  => 'required',
        ));
        if ($permissionData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('permission/index', array(
                'permissiondata' => $this->model->parseEntity($this->request->post()),
                'permissions'    => $permissions,
                'edit'           => true,
            ));
            return;
        }

        $permissionId = $this->request->post('permissions_id');
        try {
            $permissionItem = $this->model->getItem($permissionId);
            $this->model->edit($permissionItem->getId(), $permissionData);

            $msg = sprintf($this->lang->t('permission_edit_success', "Quyền %s (#%d) được cập nhật thành công"),
                $permissionItem->getTitle(), $permissionItem->getId());
            $this->setMessage($msg);
            VSRedirect::to('permission');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('permission/index', array(
                'permissiondata' => $this->model->parseEntity($permissionData),
                'permissions'    => $permissions,
                'edit'           => true,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('permission_nav_index', "Chỉnh sửa quyền"));
        $permissionId = $this->request->vs(2);

        try {
            $permission  = $this->model->getItem($permissionId);
            $permissions = $this->model->getAll();
            $this->view->render('permission/index', array(
                'permissions'    => $permissions,
                'permissiondata' => $permission,
                'edit'           => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('permission');
        }
    }

    public function postIndex()
    {
        $permissionData = $this->validate->run($this->request->post(), array(
            'permissions_title' => 'required',
            'permissions_path'  => 'required',
        ));

        $permissions = $this->model->getAll();

        if ($permissionData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'permissiondata' => $this->model->parseEntity($this->request->post()),
                'permissions'    => $permissions,
            ));
            return;
        }

        try {
            $this->model->add($permissionData);
            $msg = $this->lang->t('permission_add_success', "Phân quyền mới được thiết lập thành công");
            $this->setMessage($msg);
            VSRedirect::to('permission');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'permissiondata' => $this->model->parseEntity($permissionData),
                'permissions'    => $permissions,
            ));
        }
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('permission_nav_index', "Danh sách quyền"));
        $permissions = $this->model->getAll();

        $this->view->make(array('permissions' => $permissions));
    }
}
