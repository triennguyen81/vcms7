<?php
/**
 * Class VSAdminBackendController
 */

class VSAdminBackendController extends VSControllerBackend
{
    private static $__instance = null;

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
        $this->model               = VSModel::getInstance()->load($this);
        $this->modelFailedLogin    = VSModel::getInstance()->load($this->model, 'VSAdminFailedLoginModel');
        $this->modelPasswordResets = VSModel::getInstance()->load($this->model, 'VSAdminPasswordResetModel');
        VSAuth::getInstance()->init($this->model, $this->modelFailedLogin);
    }

    public function login()
    {
        $this->view->make(array());
    }

    public function postLogin()
    {
        $valid = $this->validate->run($this->request->post(), array(
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6',
        ));
        if ($valid === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin');
        }
        $email    = $this->request->post('email');
        $password = $this->request->post('password');
        //Root login
        if (VSAuth::getInstance()->checkRootAuth($email, $password)) {
            VSRedirect::to('admin');
        }
        //Admin login
        $statusLogin = VSAuth::getInstance()->checkAdminAuth($email, $password);
        if ($statusLogin === true) {
            VSRedirect::to('admin');
        } else {
            $errorMsg = $statusLogin;
        }

        $this->setErrors($errorMsg);
        VSRedirect::to('admin' . SLASH . 'login');
    }

    public static function logout()
    {
        VSSession::adminLoggedOut();
        VSRedirect::to('admin' . SLASH . 'login');
    }

    public function forgotpass()
    {
        $emailTemplate = VS_ADMIN_THEME_PATH . 'forgotpass' . EMAIL_TPL_EXT;
        $emailHtml     = new VSMailTemplateParser($emailTemplate);
        $emailHtml->setVar('email', 'JasonDavis');
        $emailHtml->setVar('token', 'hfgjhfghsh');
        echo $emailHtml->output();exit;

        $this->view->make(array());
    }

    public function postExisted()
    {
        $email  = $this->request->post('email');
        $result = $this->model->existEmail($this->request->post('email'));
        echo $result ? 'true' : 'false';
    }

    public function postForgotpass()
    {
        $email = $this->request->post('email');
        $token = VSString::random(64);

        $result = $this->modelPasswordResets->insertPasswordReset($email, $token);
        if (empty($result)) {
            throw new VSException("Có lỗi xảy ra trong quá trình khôi phục mật khẩu!");
        }

        $mail = new VSMail();
        $mail->setTo($email)
            ->setSubject($this->lang->t('admin_forgotpass_email_subject', 'Phục hồi mật khẩu'))
            ->setMessage("<p>Bạn vui lòng click <a href='" . BASE_URL . BASE_ADMIN . "?vs=admin/resetpass/" . $email . "/" . $token . "' target='_blank'>đường dẫn sau</a> để phục hồi mật khẩu mới!</p>");
        $mail->send();
        $msg = $this->lang->t('admin_forgotpass_email_send_success', 'Bạn vui lòng kiểm tra email để phục hồi mật khẩu!');
        $this->setMessage($msg);

        VSRedirect::to('admin' . SLASH . 'login');
    }

    public function resetpass()
    {
        $email  = $this->request->vs(2);
        $token  = $this->request->vs(3);
        $result = $this->modelPasswordResets->existPasswordReset($email, $token);
        if ($result == false) {
            $msg = $this->lang->t('admin_resetpass_not_exist_password_reset', 'Mật khẩu khôi phục không tồn tại, bạn vui lòng khôi phục lại!');
            $this->setMessage($msg);
            VSRedirect::to('admin' . SLASH . 'login');
        }

        $this->view->make(array(
            'email' => $email,
            'token' => $token,
        ));
    }

    public function postResetpass()
    {
        $email    = $this->request->post('email');
        $password = $this->request->post('password');

        $result = $this->model->updatePassword($email, $password);
        if ($result) {
            $this->modelPasswordResets->removePasswordReset($email);
            $msg = $this->lang->t('admin_resetpass_password_success', 'Mật khẩu khôi phục thành công!');
            $this->setMessage($msg);
            VSRedirect::to('admin' . SLASH . 'login');
        }
    }

    public function index()
    {
        $list = $this->model->getAll();

        $groups = $this->__getGroups();
        $roles  = $this->__getRoles();

        $this->view->make(array(
            'list'   => $list,
            'groups' => $groups,
            'roles'  => $roles,
        ));
    }

    private function __getRoles()
    {
        $roles = array();

        $moduleModel = VSModel::getInstance()->load('VSModuleModel');

        if ($moduleModel->isInstalled('Permission')) {
            $permissionModel = VSModel::getInstance()->load('VSPermissionModel');
            $roleModel       = VSModel::getInstance()->load($permissionModel, 'VSPermissionRoleModel');
            $roles           = $roleModel->getAll(true);
        }

        return $roles;
    }

    private function __getGroups()
    {
        $groups = array();

        $moduleModel = VSModel::getInstance()->load('VSModuleModel');

        if ($moduleModel->isInstalled('Permission')) {
            $permissionModel = VSModel::getInstance()->load('VSPermissionModel');
            $groupModel      = VSModel::getInstance()->load($permissionModel, 'VSPermissionGroupModel');
            $groups          = $groupModel->getAll(true);
        }

        return $groups;
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'admin_email'            => 'required|valid_email',
            'admin_first_name'       => 'required',
            'admin_password'         => 'required|min_len,6',
            'admin_confirm_password' => 'required|min_len,6',
        ));

        $list   = $this->model->getAll();
        $groups = $this->__getGroups();
        $roles  = $this->__getRoles();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->render('admin/index', array(
                'data'   => $this->model->getEntity($this->request->post()),
                'list'   => $list,
                'groups' => $groups,
                'roles'  => $roles,
            ));
            return;
        }

        try {
            $data['group_ids'] = $this->request->post('group_ids');
            $data['role_ids']  = $this->request->post('role_ids');
            $this->model->insertAdmin($data);
            $msg = $this->lang->t('admin_add_success', "Thêm Admin mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('admin');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('admin/index', array(
                'data'   => $this->model->getEntity($data),
                'list'   => $list,
                'groups' => $groups,
                'roles'  => $roles,
            ));
        }
    }

    public function edit()
    {
        $id   = $this->request->vs(2);
        $list = $this->model->getAll();

        try {
            $item   = $this->model->getAdmin($id);
            $groups = $this->__getGroups();
            $roles  = $this->__getRoles();
            $this->view->render('admin/index', array(
                'list'   => $list,
                'data'   => $item,
                'edit'   => true,
                'groups' => $groups,
                'roles'  => $roles,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('admin');
        }
    }

    public function postEdit()
    {
        $id   = $this->request->post('admin_id');
        $list = $this->model->getAll();

        try {
            $item   = $this->model->getAdmin($id);
            $groups = $this->__getGroups();
            $roles  = $this->__getRoles();

            $data = $this->validate->run($this->request->post(), array(
                'admin_email'      => 'required|valid_email',
                'admin_first_name' => 'required',
            ));

            if ($data === false) {
                $this->setErrors($this->validate->getErrors($this));
                $this->render('admin/index', array(
                    'list'   => $list,
                    'data'   => $this->model->getEntity($this->request->post()),
                    'edit'   => true,
                    'groups' => $groups,
                    'roles'  => $roles,
                ));
                return;
            }

            $data['group_ids'] = $this->request->post('group_ids');
            $data['role_ids']  = $this->request->post('role_ids');
            $this->model->updateAdmin($id, $data);
            $msg = sprintf($this->lang->t('admin_edit_success', "Admin %s (#%d) được cập nhật thành công"),
                $item->getEmail(), $item->getId());
            $this->setMessage($msg);
            VSRedirect::to('admin');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('admin/index', array(
                'list'   => $list,
                'data'   => $item,
                'edit'   => true,
                'groups' => $groups,
                'roles'  => $roles,
            ));
        }
    }

    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $item       = $this->model->getAdmin($id);
            $adminEmail = $item->getEmail();
            $this->model->deleteAdmin($id);
            $msg = sprintf($this->lang->t('admin_delete_success', "Admin %s (#%d) đã được xoá thành công!"),
                $adminEmail, $item->getId());
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('admin');
    }

}
