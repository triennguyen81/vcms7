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
            $admin = $this->model->login($email, $password);
            if($admin instanceof VSAdminEntity) {
                // Set the admin language
                VSSession::set('admin_language_id',$admin->getLanguagesId());
            }
            // Redirect to url that session time out
            $currentURL = VSSessionFlash::get('current_url');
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

    /**
     * Forgot password form.
     */
    public function forgotPassword()
    {
        $captcha = VSCaptcha::create();
        $this->view->render('Admin/password.forgot',array(
            'captcha' => $captcha->imageURL()
        ));
    }

    /**
     * Remote checking for existing email.
     */
    public function postExisted()
    {
        $message = "true";
        $email  = $this->request->post('email');
        $result = $this->model->existEmail($email);

        if($result === false) $message = $this->lang->t('admin_email_not_existed',"Tài khoản với email mà bạn nhập không tồn tại");
        VSJson::response($message);
    }

    /**
     * Process forgot password.
     */
    public function postForgotPassword()
    {
        $data = $this->validate->run($this->request->post(), array(
            'email' => 'required|valid_email',
        ));

        $errors = array();
        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if(!VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('global_wrong_captcha',"Mã bảo mật bạn nhập vào không đúng");
        }

        if(empty($errors)) {
            try {
                // Generate token
                $data['token'] = VSString::random(64);

                $modelPasswordReset = VSModel::getInstance()->load($this->model, 'VSPasswordResetModel');
                $modelPasswordReset->add($data);

                // Email template
                $message = $this->view->render('Admin/password.forgot.email', array(
                    'data' => $data
                ), false);

                // Send email
                $mail = VSMail::getInstance();
                $mail->setTo($data['email'])
                    ->setSubject($this->lang->t('admin_forgotpass_email_subject', 'Phục hồi mật khẩu'))
                    ->setMessage($message);
                $mail->send();

                $msg = $this->lang->t('admin_forgotpass_email_send_success', 'Bạn vui lòng kiểm tra email để phục hồi mật khẩu!');
                $this->setMessage($msg);

                VSRedirect::to('admin/login');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $this->setErrors($errors);
            VSRedirect::to('admin/forgotpassword');
        }
    }

    /**
     * Reset password form.
     */
    public function resetPassword()
    {
        $email  = $this->request->vs(3);
        $token  = $this->request->vs(2);

        try {
            $modelPasswordReset = VSModel::getInstance()->load($this->model, 'VSPasswordResetModel');
            $reset = $modelPasswordReset->getByEmail($email);
            if($reset->getToken() != $token) {
                throw new VSException("Mã phục hồi mật khẩu không hợp lệ",'admin_forgot_password_invalid_token');
            }

            $captcha = VSCaptcha::create();

            $this->view->render('Admin/password.reset', array(
                'email' => $email,
                'token' => $token,
                'captcha' => $captcha->imageURL()
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to("admin/forgotpassword");
        }
    }

    /**
     * Process change password.
     */
    public function postChangePassword()
    {
        $errors = array();
        $data = $this->validate->run($this->request->post(), array(
            'password'         => 'required|min_len,6',
            'confirm_password' => 'equalsfield|password',
        ));

        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if(!VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('global_wrong_captcha',"Mã bảo mật bạn nhập vào không đúng");
        }

        if(empty($errors)) {
            try {
                $this->model->changePassword($data);

                $msg = $this->lang->t('admin_change_password_success', 'Mật khẩu khôi phục thành công!');
                $this->setMessage($msg);
                VSRedirect::to('admin/login');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $this->setErrors($errors);
            VSRedirect::to("admin/resetpassword/".$data['token']."/".$data['email']);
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

    /**
     * Save admin data process.
     */
    public function postSave()
    {
        $admin = $this->_checkEditId();
        $data = $this->request->post();

        $valid = array(
            'email'            => 'required|valid_email',
            'first_name'       => 'required',
        );
        // Admin is not VSAdminEntity, mean create new admin form
        if(!$admin instanceof VSAdminEntity) {
            $valid['password'] = 'required|min_len,6';
            $valid['confirm_password'] = 'equalsfield|password';
        }
        elseif(!empty($data['password'])) {
            $valid['password'] = 'min_len,6';
            $valid['confirm_password'] = 'equalsfield|password';
        }
        elseif(empty($data['password'])) {
            // For edit and not input password
            unset($data['password']);
        }

        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                $data['group_ids'] = $this->request->post('group_ids');
                $data['role_ids']  = $this->request->post('role_ids');

                if($admin instanceof VSAdminEntity) {
                    $this->model->edit($admin->getId(),$data);
                    $msg = sprintf($this->lang->t('admin_edit_success', "Admin %s (#%d) được cập nhật thành công"),
                        $admin->getEmail(), $admin->getId());
                        $loggedInAdmin = VSAdmin::getInstance()->getAuthenticatedAdmin();
                        if($admin->getId() == $loggedInAdmin->getId()) {
                            VSSession::set('admin_language_id',$data['languages_id']);
                        }
                }
                else {
                    $this->model->add($data);
                    $msg = $this->lang->t('admin_add_success', "Thêm Admin mới thành công!");
                }

                $this->setMessage($msg);
                VSRedirect::to('admin');
            } catch (VSException $e) {
                $errors = $e->message();
            }
        }

        if(!empty($errors)) {
            $list   = $this->model->getAll();
            $groups = $this->__getGroups();
            $roles  = $this->__getRoles();

            $this->setErrors($errors);
            $this->view->render('admin/index', array(
                'data'   => $this->model->parseEntity($this->request->post()),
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
