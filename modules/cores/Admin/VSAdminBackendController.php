<?php
/**
 * Class VSAdminBackendController
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Admin 1.0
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
        $this->model = VSModel::getInstance()->load($this);
    }
//get public bar
    public function publicBar()
    {
        $result   = array('status' => true);
        $path     = $this->request->get('path');
        $langCode = $this->request->get('code');

        $realPath  = "";
        $pathParts = array();
        $seo       = array();
        if (!empty($path)) {
            $realPath  = VSPath::getInstance()->getReal($path);
            $pathParts = VSString::explode($realPath);
        }

        if (count($pathParts) < 2) {
            if (empty($path)) {
                $key = 'home';
            } else {
                $key = $pathParts[0] . '_public';
            }

            $lang = VSLanguagePublic::getInstance($langCode);
            $seo  = array(
                'title'       => $lang->t($key . '_title_tag'),
                'keywords'    => $lang->t($key . '_meta_keyword'),
                'description' => $lang->t($key . '_meta_description'),
            );
        } else {
            if ($pathParts[1] == 'detail') {
                // Item id
                $itemId = $pathParts[2];
                // Make sure revert path to real module path
                $moduleName = ucfirst(VSVirtual::getInstance()->revertPath($pathParts[0]));
                // Get model
                $model = VSModel::getInstance()->load($moduleName);
                // Get item
                $item = $model->getItem($itemId);
                $seo  = array('title' => $item->getTitleTag());
                // Set meta information
                if ($item->hasField('keyword')) {
                    $seo['keywords'] = $item->getKeyword();
                }
                //get meta keyword
                if ($item->hasField('meta_keyword')) {
                    $seo['keywords'] = $item->getMetaKeyword();
                }
                //get meta description
                if ($item->hasField('description')) {
                    $seo['description'] = $item->getDescription();
                }

                if ($item->hasField('meta_description')) {
                    $seo['description'] = $item->getMetaDescription();
                }

            }
        }

        // Get virtual modules
        $modelVirtual   = VSModel::getInstance()->load("Virtual");
        $virtualModules = $modelVirtual->getAll();

        $hasSEO = false;
        if (VSModule::checkInstall("Seo")) {
            $hasSEO = true;
        }

        $result['html'] = $this->view->render('Admin/public.bar.html', array(
            'seo'            => $seo,
            'hasSEO'         => $hasSEO,
            'langCode'       => $langCode,
            'path'           => $path,
            'realPath'       => $realPath,
            'paths'          => $pathParts,
            'virtualModules' => $virtualModules,
            'ADMIN_URL'      => BASE_URL . BASE_ADMIN . "?vs=",
        ), false);

        VSJson::response($result);
    }

    public function postForceChangePassword()
    {
        $errors = array();
        $data   = $this->validate->run($this->request->post(), array(
            'password'         => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        ));

        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (empty($errors)) {
            try {
                $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();

                $data['email'] = $admin->getEmail();

                $this->model->changePassword($data);
                $this->model->updateField($admin->getId(), 'force_change_password', 0);

                $msg = $this->lang->t('admin_change_password_success', "Thay đổi mật khẩu thành công!");
                $this->setMessage($msg);
                VSRedirect::to('/');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            VSRedirect::to("admin/forcechangepassword");
        }
    }

    /**
     * Force an admin to change password page.
     */
    public function forceChangePassword()
    {
        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        // Just allow who forced change password using this function
        if ($admin->getForceChangePassword() == 0) {
            VSRedirect::to('/');
        }

        $this->view->render('Admin/password.forcechange');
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

    /**
     * Admn login action.
     */
    public function login()
    {
        // Get current url
        // If admin is already logged in and authenticated
        $admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
        if($admin instanceof VSAdminEntity) {
            VSRedirect::to('');
        }

        $currentURL = VSSession::get('current_url');
        // Create captcha
        $captcha = VSCaptcha::create();
        $this->view->make(array(
            'current_url' => $currentURL,
            'captcha'     => $captcha->imageURL(),
        ));
    }

    /**
     * Process login after submit login form.
     */
    public function postLogin()
    {
        // Basic validation
        $valid = array(
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6'
        );

        // If system require captcha input
        if(CAPTCHA) {
            $valid['captcha'] = 'required';
        }

        $data = $this->validate->run($this->request->post(), $valid);

        $errors = array();
        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (CAPTCHA && !VSCaptcha::verify($this->request->post('captcha'))) {
            $errors[] = $this->lang->t('global_wrong_captcha', "Mã bảo mật bạn nhập vào không đúng");
        }

        if (empty($errors)) {
            $email    = $data['email'];
            $password = $data['password'];

            try {
                // If login successfully
                $admin = $this->model->login($email, $password);
                if ($admin instanceof VSAdminEntity) {
                    // Set the admin language
                    VSSession::set('admin_language_id', $admin->getLanguagesId());
                }
                // Redirect to url that session time out
                $currentURL = VSSessionFlash::get('current_url');
                VSRedirect::to($currentURL);
            } catch (VSException $e) {
                $errors = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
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
        $this->view->render('Admin/password.forgot', array(
            'captcha' => $captcha->imageURL(),
        ));
    }

    /**
     * Remote checking for existing email.
     */
    public function postExisted()
    {
        $message = "true";
        $email   = $this->request->post('email');
        $result  = $this->model->existEmail($email);

        if ($result === false) {
            $message = $this->lang->t('admin_email_not_existed', "Tài khoản với email mà bạn nhập không tồn tại");
        }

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

        if (!VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('global_wrong_captcha', "Mã bảo mật bạn nhập vào không đúng");
        }

        if (empty($errors)) {
            try {
                // Generate token
                $data['token'] = VSString::random(64);

                $modelPasswordReset = VSModel::getInstance()->load($this->model, 'VSPasswordResetModel');
                $modelPasswordReset->add($data);

                // Email template
                $message = $this->view->render('Admin/password.forgot.email', array(
                    'data' => $data,
                ), false);

                // Send email
                $mail = VSMail::getInstance();
                $mail->setTo($data['email'])
                    ->setSubject($this->lang->t('admin_forgotpass_email_subject', 'Phục hồi mật khẩu'))
                    ->setMessage($message);
                $mail->send();

                $msg = sprintf($this->lang->t('admin_forgotpass_email_send_success',
                    'Chúng tôi đã gửi mail đến địa chỉ %s. Vui lòng kiểm tra email để tiến hành các bước tiếp theo cho việc phục hồi mật khẩu của bạn.')
                    , $data['email']);
                $this->setMessage($msg);

                VSRedirect::to('admin/login');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            VSRedirect::to('admin/forgotpassword');
        }
    }

    /**
     * Reset password form.
     */
    public function resetPassword()
    {
        $email = $this->request->vs(3);
        $token = $this->request->vs(2);

        try {
            $modelPasswordReset = VSModel::getInstance()->load($this->model, 'VSPasswordResetModel');
            $reset              = $modelPasswordReset->getByEmail($email);
            if ($reset->getToken() != $token) {
                throw new VSException("Mã phục hồi mật khẩu không hợp lệ", 'admin_forgot_password_invalid_token');
            }

            $captcha = VSCaptcha::create();

            $this->view->render('Admin/password.reset', array(
                'email'   => $email,
                'token'   => $token,
                'captcha' => $captcha->imageURL(),
            ));
        } catch (VSException $e) {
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
        $data   = $this->validate->run($this->request->post(), array(
            'password'         => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        ));

        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (!VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('global_wrong_captcha', "Mã bảo mật bạn nhập vào không đúng");
        }

        if (empty($errors)) {
            try {
                $this->model->changePassword($data);

                $msg = $this->lang->t('admin_change_password_success', 'Mật khẩu khôi phục thành công!');
                $this->setMessage($msg);
                VSRedirect::to('admin/login');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            VSRedirect::to("admin/resetpassword/" . $data['token'] . "/" . $data['email']);
        }
    }
    public function index()
    {
        /*
        *
        */
        
        if (VSSetting::s('global_admin_dashboard',0)) {
        // Get article on dashboard
        
        // Get info of Disk    
        $pathDisk = getcwd();
        $gettotalDisk = disk_total_space($pathDisk);
        $getfreeDisk = disk_free_space($pathDisk); 
        $size_prefix = array( 'B', 'KB', 'MB', 'GB', 'TB', 'EB', 'ZB', 'YB' );
        $base = 1024;
        $calTotalDisk = min((int)log($gettotalDisk , $base) , count($size_prefix) - 1);
        $calFreeDisk = min((int)log($getfreeDisk , $base) , count($size_prefix) - 1);
        $freeDisk = sprintf('%1.2f' , $getfreeDisk / pow($base,$calFreeDisk)). ' ' . $size_prefix[$calFreeDisk];
        $totalDisk = sprintf('%1.2f' , $gettotalDisk / pow($base,$calTotalDisk)). ' ' . $size_prefix[$calTotalDisk];
        $usedDisk = $totalDisk-$freeDisk. '' . $size_prefix[3];
        $percentFree = floor(($freeDisk/$totalDisk)*100);
        $percentUsed = floor(($usedDisk/$totalDisk)*100);
        // Get cpu info
        function cpuload() {
            $cpuload = sys_getloadavg();
            return $cpuload[0];

        }
        $cpuload = floor(cpuload());
        // Get info admin member
        $admins = $this->model->getAll();
        $groups    = $this->__getGroups();
        $roles     = $this->__getRoles();
        $languages = $this->__getLanguages();
        $members = count($admins);
        // Get news of vietsol.net
        $rss = simplexml_load_file('http://www.vietsol.net/tin-tuc/rss');
        $vsnew = $rss->channel->item;
        
        // End news
        $contactModel = VSModel::getInstance()->load('Contact');
        $this->view->addGlobal('totalContactNew', $contactModel->countByStatus());
        // TOTAL_VISITORS
        $this->view->addGlobal('TOTAL_VISITORS', VSLog::getInstance()->countTotalVisitors());
        $this->view->addGlobal('VISITORS_ONLINE', VSLog::getInstance()->countVisitorsOnline());
        //render fronpage ` template
        $this->view->render('Dashboard/index',array(
            'totalDisk'       => $totalDisk,
            'freeDisk'        => $freeDisk,
            'usedDisk'      => $usedDisk,
            'percentFree'      => $percentFree,
            'percentUsed'      => $percentUsed,
            'admins'      => $admins,
            'groups'    => $groups,
            'roles'     => $roles,
            'languages' => $languages,
            'members' => $members,
            'cpuload' => $cpuload,
            'vsnew' => $vsnew,
        ));
    } else {
        $admins = $this->model->getAll();
        $groups    = $this->__getGroups();
        $roles     = $this->__getRoles();
        $languages = $this->__getLanguages();

        $this->view->make(array(
            'admins'      => $admins,
            'groups'    => $groups,
            'roles'     => $roles,
            'languages' => $languages,
        ));

    }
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
        $admin = $this->_checkRequestId();
        $data  = $this->request->post();

        $valid = array(
            'email'      => 'required|valid_email',
            'first_name' => 'required',
        );
        // Admin is not VSAdminEntity, mean create new admin form
        if (!$admin instanceof VSAdminEntity) {
            $valid['password']         = 'required|min_len,6';
            $valid['confirm_password'] = 'equalsfield,password';
        } elseif (!empty($data['password'])) {
            $valid['password']         = 'min_len,6';
            $valid['confirm_password'] = 'equalsfield,password';
        } elseif (empty($data['password'])) {
            // For edit and not input password
            unset($data['password']);
        }

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $data['group_ids'] = $this->request->post('group_ids');
                $data['role_ids']  = $this->request->post('role_ids');

                if ($admin instanceof VSAdminEntity) {
                    $this->model->edit($admin->getId(), $data);
                    $msg = sprintf($this->lang->t('admin_edit_success', "Admin %s (#%d) được cập nhật thành công"),
                        $admin->getEmail(), $admin->getId());
                    $loggedInAdmin = VSAdmin::getInstance()->getAuthenticatedAdmin();
                    if ($admin->getId() == $loggedInAdmin->getId()) {
                        VSSession::set('admin_language_id', $data['languages_id']);
                    }
                } else {
                    $this->model->add($data);
                    $msg = $this->lang->t('admin_add_success', "Thêm Admin mới thành công!");
                }

                $this->setMessage($msg);
                VSRedirect::to('admin');
            } catch (VSException $e) {
                $errors = $e->message();
            }
        }

        if (!empty($errors)) {
            $admins   = $this->model->getAll();
            $groups = $this->__getGroups();
            $roles  = $this->__getRoles();

            $this->setErrors($errors);
            $this->view->render('admin/index', array(
                'admin'   => $this->model->parseEntity($this->request->post()),
                'list'   => $admins,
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
                'admin'      => $item,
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
}