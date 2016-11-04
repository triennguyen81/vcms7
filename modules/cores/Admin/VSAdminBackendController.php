<?php
/**
 * Class VSAdminBackendController
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
        $this->modelPasswordResets = VSModel::getInstance()->load($this->model, 'VSPasswordResetModel');
    }

    /**
     * Switch admin mode function: language, permission,etc.
     */
    public function switchMode()
    {
        $mode = $this->request->get('mode');
        $url  = $this->request->get('url');

        VSAdmin::getInstance()->getAuthenticatedAdmin()->setMode($mode);

        VSRedirect::to($url);
    }

    public function login()
    {
        $currentURL = VSSession::get('current_url');
        $this->view->make(array('current_url' => $currentURL));
    }

    public function postLogin()
    {
        $valid = $this->validate->run($this->request->post(), array(
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6',
        ));
        if ($valid === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin/login');
        }
        $email    = $this->request->post('email');
        $password = $this->request->post('password');

        try {
            // If login successfully
            $this->model->login($email, $password);
            $currentURL = VSSession::get('current_url');
            VSSession::forget('current_url');
            VSRedirect::to($currentURL);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('admin/login');
        }
    }

    public function logout()
    {
        $this->model->logout();
        VSRedirect::to('admin/login');
    }

    public function forgotpass()
    {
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
        $valid = $this->validate->run($this->request->post(), array(
            'email' => 'required|valid_email',
        ));
        if ($valid === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin/forgotpass');
        }

        $email = $this->request->post('email');
        $token = VSString::random(64);

        $result = $this->modelPasswordResets->insertPasswordReset($email, $token);
        if (empty($result)) {
            throw new VSException("Có lỗi xảy ra trong quá trình khôi phục mật khẩu!");
        }

        //Email template
        $emailTemplate = VS_ADMIN_THEME_PATH . 'Admin' . DS . 'forgotpass' . EMAIL_TPL_EXT;
        $emailHtml     = new VSMailTemplateParser($emailTemplate);
        $emailHtml->setVar('baseURL', VSUrl::base() . BASE_ADMIN);
        $emailHtml->setVar('email', $email);
        $emailHtml->setVar('token', $token);

        //Send email
        $mail = new VSMail();
        $mail->setTo($email)
            ->setSubject($this->lang->t('admin_forgotpass_email_subject', 'Phục hồi mật khẩu'))
            ->setMessage($emailHtml->output());
        $mail->send();
        $msg = $this->lang->t('admin_forgotpass_email_send_success', 'Bạn vui lòng kiểm tra email để phục hồi mật khẩu!');
        $this->setMessage($msg);

        VSRedirect::to('admin/login');
    }

    public function resetpass()
    {
        $email  = $this->request->vs(2);
        $token  = $this->request->vs(3);
        $result = $this->modelPasswordResets->existPasswordReset($email, $token);
        if ($result == false) {
            $msg = $this->lang->t('admin_resetpass_not_exist_password_reset', 'Mật khẩu khôi phục không tồn tại, bạn vui lòng khôi phục lại!');
            $this->setMessage($msg);
            VSRedirect::to('admin/login');
        }

        $this->view->make(array(
            'email' => $email,
            'token' => $token,
        ));
    }

    public function postResetpass()
    {
        $valid = $this->validate->run($this->request->post(), array(
            'password'         => 'required|min_len,6',
            'confirm_password' => 'required|min_len,6',
        ));
        if ($valid === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin/resetpass');
        }

        $email    = $this->request->post('email');
        $password = $this->request->post('password');

        $result = $this->model->updatePassword($email, $password);
        if ($result) {
            $this->modelPasswordResets->removePasswordReset($email);
            $msg = $this->lang->t('admin_resetpass_password_success', 'Mật khẩu khôi phục thành công!');
            $this->setMessage($msg);
            VSRedirect::to('admin/login');
        }
    }

    public function index()
    {
        $list = $this->model->getAll();

        $groups    = $this->__getGroups();
        $roles     = $this->__getRoles();
        $languages = $this->__getLanguages();

        $this->view->make(array(
            'list'         => $list,
            'groups'       => $groups,
            'roles'        => $roles,
            'languages'    => $languages
        ));
    }

    private function __getLanguages()
    {
        $languages     = array();
        $languageModel = VSModel::getInstance()->load('VSLanguageModel');
        $languages     = $languageModel->getAll(true);

        return $languages;
    }

    private function __getRoles()
    {
        $roles = array();

        $moduleModel = VSModel::getInstance()->load('VSModuleModel');

        if ($moduleModel->checkInstall('Permission')) {
            $permissionModel = VSModel::getInstance()->load('VSPermissionModel');
            $roleModel       = VSModel::getInstance()->load($permissionModel, 'VSRoleModel');
            $roles           = $roleModel->getAll(true);
        }

        return $roles;
    }

    private function __getGroups()
    {
        $groups = array();

        $moduleModel = VSModel::getInstance()->load('VSModuleModel');

        if ($moduleModel->checkInstall('Permission')) {
            $permissionModel = VSModel::getInstance()->load('VSPermissionModel');
            $groupModel      = VSModel::getInstance()->load($permissionModel, 'VSGroupModel');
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
                'data'   => $this->model->parseEntity($this->request->post()),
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
                'data'   => $this->model->parseEntity($data),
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
            $item      = $this->model->getAdmin($id);
            $groups    = $this->__getGroups();
            $roles     = $this->__getRoles();
            $languages = $this->__getLanguages();

            $this->view->render('admin/index', array(
                'list'      => $list,
                'data'      => $item,
                'edit'      => true,
                'groups'    => $groups,
                'roles'     => $roles,
                'languages' => $languages,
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
                    'data'   => $this->model->parseEntity($this->request->post()),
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
        $id = $this->request->get('item_id');

        try {
            $this->model->setStatus($id, $status);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

}
