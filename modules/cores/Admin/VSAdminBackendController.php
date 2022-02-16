<?php
/**
 * Class VSAdminBackendController
 * @category Module
 * @package Admin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2.2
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
        $this->model = VSModel::load($this);
        $this->admin = VSAdmin::getAuthenticated();
    }

    public function postChangeSkin() {
        VSJson::process(function(){
            $name = $this->request->post('name');

            $this->model->start();
            $this->model->updateField($this->admin->getId(), 'skin', $name);
            $this->model->end();
        });
    }

    /**
     * Unlock an locked admin because of failed login.
     */
    public function unlock()
    {
        $adminId = $this->request->vs(2);

        try {
            $admin = $this->model->getItem($adminId);

            $modelFailedLogin = VSModel::load($this->model, 'failedLogin');
            $modelFailedLogin->removeByAdminId($adminId);
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('admin_unlock_success', 'Tài khoản <b>%s (#%d)</b> đã được mở khoá thành công!'),
                $admin->getFirstName() . ' ' . $admin->getLastName(), $admin->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('admin/all');
    }

    public function suggest()
    {
        $keyword   = trim($this->request->get('keyword'));
        $page      = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        $admins = $this->model->suggest($keyword, $ignoreIds);

        $result = [];
        foreach ($admins as $admin) {
            $a['id']   = $admin->getId();
            $a['text'] = $admin->getFirstName() . ' ' . $admin->getLastName();
            $result[]  = $a;
        }

        if (empty($result)) {
            if ($this->model->countByKeyword($keyword) > 0) {
                $result[] = ['hasSelected' => true];
            }
        }

        VSJson::response($result);
    }

    /**
     * Save personal profile.
     */
    public function postSaveMine()
    {
        $admin = $this->admin;
        $data  = $this->request->post();

        $valid = array(
            'email'      => 'required|valid_email',
            'first_name' => 'required',
        );
        // Admin is not VSAdminEntity, mean create new admin form
        if (!empty($data['password'])) {
            $valid['password']         = 'min_len,6';
            $valid['confirm_password'] = 'equalsfield,password';
        } elseif (empty($data['password'])) {
            // For edit and not input password
            unset($data['password']);
        }

        $data   = $this->validate->run($data, $valid);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();
                $this->model->edit($admin->getId(), $data);
                $this->model->end();

                $msg = $this->lang->t('admin_profile_edit_success', 'Thông tin của bạn đã được cập nhật!');
                VSSession::set('admin_language_id', $data['language_id']);

                VSAlert::setSuccess($msg);
                VSRedirect::to('admin');
            } catch (VSException $e) {
                $this->model->back();
                $errors = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('admin/index', [
                'admin' => $this->model->parseInput($this->request->post()),
            ]);
        }
    }

    public function create()
    {
        $groups = $this->__getGroups();
        $roles  = $this->__getRoles();

        $languages = $this->__getLanguages();

        $this->view->render('admin/form', [
            'groups'    => $groups,
            'roles'     => $roles,
            'languages' => $languages,
        ]);
    }

    public function publicBar()
    {
        VSJson::process(function() {
            // The requesting path
            $path     = trim($this->request->get('path'), '/');
            // Requesting language
            $langCode = $this->request->get('code');
            // Just initialize to avoid warning
            $realPath  = '';
            $pathParts = [];
            if (!empty($path)) {
                $realPath  = VSPath::getInstance()->getReal($path);
                $pathParts = VSString::explode($realPath);
            }

            /**
             * Getting data for SEO panel
             */
            $seo       = [];
            // Module index, only module in slug
            if (count($pathParts) < 2) {
                // Identify key to generate language key from requested path
                if (empty($path)) {
                    $key = 'home';
                } elseif(VSModule::checkInstall($pathParts[0])
                || VSVirtual::publicCheck($pathParts[0])) {
                    $key = $pathParts[0] . '_public';
                }

                if(!empty($key)) {
                    // Load public language because we are currently in Admin environment
                    $lang = VSLanguagePublic::getInstance($langCode);
                    $seo  = [
                        'title'       => $lang->t($key . '_title_tag'),
                        'keywords'    => $lang->t($key . '_meta_keyword'),
                        'description' => $lang->t($key . '_meta_description'),
                    ];
                }
            } else { // Has action
                if ($pathParts[1] == 'detail') {
                    if ($pathParts[0] == 'tag') {
                        $modelTag     = VSModel::load('Tag');
                        $item         = $modelTag->getBySlug($pathParts[3]);
                        $pathParts[2] = $item->getId();
                    } else {
                        // Item id
                        $itemId = intval($pathParts[2]);
                        // Make sure revert path to real module path
                        $moduleName = ucfirst(VSVirtual::getInstance()->revertPath($pathParts[0]));
                        // Get model
                        $model = VSModel::load($moduleName);
                        // Get item
                        $item = $model->getItem($itemId);
                    }

                    $seo = ['title' => $item->getTitleTag()];
                    // Set meta information
                    if ($item->hasField('keyword')) {
                        $seo['keywords'] = $item->getKeyword();
                    }

                    if ($item->hasField('meta_keyword')) {
                        $seo['keywords'] = $item->getMetaKeyword();
                    }

                    if ($item->hasField('description')) {
                        $seo['description'] = $item->getDescription();
                    }

                    if ($item->hasField('meta_description')) {
                        $seo['description'] = $item->getMetaDescription();
                    }
                }
                elseif ($pathParts[1] == 'category') {
                    $modelCategory = VSModel::load('Category');
                    $category      = $modelCategory->getItem($pathParts[2]);

                    $seo                = [];
                    $seo['title']       = empty($category->getTitleTag()) ? $category->getTitle() : $category->getTitleTag();
                    $seo['keywords']    = $category->getKeyword();
                    $seo['description'] = empty($category->getDescription()) ? VSString::stripTags($category->getIntro()) : $category->getDescription();
                }
                else {
                    // Identify key to generate language key from requested path
                    if (empty($path)) {
                        $key = 'home';
                    } elseif(VSModule::checkInstall($pathParts[0])
                    || VSVirtual::publicCheck($pathParts[0])) {
                        $key = $pathParts[0] . '_'.$pathParts[1].'_public';
                    }

                    if(!empty($key)) {
                        // Load public language because we are currently in Admin environment
                        $lang = VSLanguagePublic::getInstance($langCode);
                        $seo  = [
                            'title'       => $lang->t($key . '_title_tag'),
                            'keywords'    => $lang->t($key . '_meta_keyword'),
                            'description' => $lang->t($key . '_meta_description'),
                        ];
                    }
                }
            }

            // Get virtual modules
            $modelVirtual   = VSModel::load('Virtual');
            $virtualModules = $modelVirtual->getAll();

            $hasSEO = false;
            if (VSModule::checkInstall('Seo')) {
                $hasSEO = true;
            }

            $result['html'] = $this->view->render('Admin/public.bar.html', [
                'seo'            => $seo,
                'hasSEO'         => $hasSEO,
                'langCode'       => $langCode,
                'path'           => $path,
                'realPath'       => $realPath,
                'paths'          => $pathParts,
                'virtualModules' => $virtualModules,
                'ADMIN_URL'      => BASE_URL . BASE_ADMIN . '?vs=',
            ], false);

            return $result;
        });
    }

    public function postForceChangePassword()
    {
        $errors = [];
        $data   = $this->validate->run($this->request->post(), array(
            'password'         => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        ));

        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (empty($errors)) {
            try {
                $admin = VSAdmin::getAuthenticated();

                $data['email'] = $admin->getEmail();
                // Begining transaction
                $this->model->start();

                $this->model->changePassword($data);
                $this->model->updateField($admin->getId(), 'force_change_password', 0);

                $this->model->end();

                $msg = $this->lang->t('admin_change_password_success', 'Thay đổi mật khẩu thành công!');
                VSAlert::setSuccess($msg);
                VSRedirect::to('/');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            VSRedirect::to('admin/forcechangepassword');
        }
    }

    /**
     * Force an admin to change password page.
     */
    public function forceChangePassword()
    {
        $admin = VSAdmin::getAuthenticated();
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

        VSAdmin::getAuthenticated()->setMode($mode);

        VSRedirect::to($url);
    }

    /**
     * Admn login action.
     */
    public function login()
    {
        // Get current url
        // If admin is already logged in and authenticated
        $admin = VSAdmin::getAuthenticated();
        if ($admin instanceof VSAdminEntity) {
            VSRedirect::to('');
        }

        // VSAdmin::clearSession();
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
        $valid = [
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6',
        ];

        // If system require captcha input
        if (CAPTCHA) {
            $valid['captcha'] = 'required';
        }

        $data = $this->validate->run($this->request->post(), $valid);

        $errors = [];
        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (CAPTCHA && !VSCaptcha::verify($this->request->post('captcha'))) {
            $errors[] = $this->lang->t('global_wrong_captcha', 'Mã bảo mật bạn nhập vào không đúng');
        }

        if (empty($errors)) {
            $email    = $data['email'];
            $password = $data['password'];
            $remember = false;
            if (!empty($data['remember'])) {
                $remember = true;
            }

            try {
                // If login successfully
                $this->model->start();
                $admin = $this->model->login($email, $password, $remember);
                $this->model->end();

                if ($admin instanceof VSAdminEntity) {
                    // Set the admin language
                    VSSession::set('admin_language_id', $admin->getLanguagesId());
                }
                // Redirect to url that session time out
                $currentURL = VSSessionFlash::get('current_url');
                VSRedirect::to($currentURL);
            } catch (VSException $e) {
                $this->model->back();
                $errors = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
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
        $message = 'true';
        $email   = $this->request->post('email');
        $result  = $this->model->existEmail($email);

        if ($result === false) {
            $message = $this->lang->t('admin_email_not_existed', 'Tài khoản với email mà bạn nhập không tồn tại');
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

        $errors = [];
        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (!VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('global_wrong_captcha', 'Mã bảo mật bạn nhập vào không đúng');
        }

        if (empty($errors)) {
            try {
                // Generate token
                $data['token'] = VSString::random(64);

                $modelPasswordReset = VSModel::load($this->model, 'VSPasswordResetModel');
                $modelPasswordReset->add($data);

                // Email template
                $message = $this->view->render('Admin/password.forgot.email', array(
                    'data' => $data,
                ), false);

                // Send email
                $mail = VSMail::getInstance();
                $mail->addTo($data['email'])
                    ->setSubject($this->lang->t('admin_forgotpass_email_subject', 'Phục hồi mật khẩu'))
                    ->setMessage($message);
                $mail->send();

                $msg = sprintf($this->lang->t('admin_forgotpass_email_send_success',
                    'Chúng tôi đã gửi mail đến địa chỉ %s. Vui lòng kiểm tra email để tiến hành các bước tiếp theo cho việc phục hồi mật khẩu của bạn.')
                    , $data['email']);
                VSAlert::setSuccess($msg);

                VSRedirect::to('admin/login');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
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
            $modelPasswordReset = VSModel::load($this->model, 'VSPasswordResetModel');
            $reset              = $modelPasswordReset->getByEmail($email);
            if ($reset->getToken() != $token) {
                throw new VSException('Mã phục hồi mật khẩu không hợp lệ', 'admin_forgot_password_invalid_token');
            }

            $captcha = VSCaptcha::create();

            $this->view->render('Admin/password.reset', array(
                'email'   => $email,
                'token'   => $token,
                'captcha' => $captcha->imageURL(),
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('admin/forgotpassword');
        }
    }

    /**
     * Process change password.
     */
    public function postChangePassword()
    {
        $errors = [];
        $data   = $this->validate->run($this->request->post(), array(
            'password'         => 'required|min_len,6',
            'confirm_password' => 'equalsfield,password',
        ));

        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if (!VSCaptcha::verify($data['captcha'])) {
            $errors[] = $this->lang->t('global_wrong_captcha', 'Mã bảo mật bạn nhập vào không đúng');
        }

        if (empty($errors)) {
            try {
                $this->model->changePassword($data);

                $msg = $this->lang->t('admin_change_password_success', 'Mật khẩu khôi phục thành công!');
                VSAlert::setSuccess($msg);
                VSRedirect::to('admin/login');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            VSRedirect::to('admin/resetpassword/' . $data['token'] . '/' . $data['email']);
        }
    }

    public function index()
    {
        // Redirect if this is REST account
        $languages = $this->__getLanguages();
        $this->view->make(array(
            'admin'     => $this->admin,
            'languages' => $languages,
        ));
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), ['vs', 'page']));

        VSRedirect::to(VSRequest::vs(0) . '/all&' . $paramsString);
    }
    /**
     * List of admins.
     */
    public function all()
    {
        $filters = VSArray::removeKeys(VSArray::removeNull($this->request->get()), ['vs', 'page']);
        if (!empty($filters['sort'])) {
            $filters['sort'] = [$this->request->get('sort') => $this->request->get('order')];
        }

        $admins = $this->model->getAll($filters);
        // Load failed login
        $modelFailedLogin = VSModel::load($this->model, 'FailedLogin');
        $modelFailedLogin->loadByAdmins($admins);

        if(VSSetting::s('admin_enable_profile', 0) && VSModule::checkInstall('Profile')) {
            $modelProfile = VSModel::load('Profile');
            $profiles = $modelProfile->loadByAdmins($admins);
            VSFileHandler::requestFeatured('Profile', VSArray::keys($profiles));
        }

        $this->view->render('admin/list', array(
            'admins' => $admins,
        ));
    }

    private function __getLanguages()
    {
        $languages     = [];
        $languageModel = VSModel::load('VSLanguageModel');
        $languages     = $languageModel->getAll(true);

        return $languages;
    }

    private function __getRoles()
    {
        $roles = [];

        $moduleModel = VSModel::load('VSModuleModel');

        if ($moduleModel->checkInstall('Permission')) {
            $modelPermission = VSModel::load('VSPermissionModel');
            $roleModel       = VSModel::load($modelPermission, 'VSRoleModel');
            $roles           = $roleModel->getAll(true);
        }

        return $roles;
    }

    private function __getGroups()
    {
        $groups = [];

        $moduleModel = VSModel::load('VSModuleModel');

        if (VSModule::checkInstall('Permission')) {
            $modelPermission = VSModel::load('Permission');
            $modelGroup      = VSModel::load($modelPermission, 'Group');
            $groups          = $modelGroup->getAll(array(
                'view_in_admin_form' => 1,
                'status'             => 1,
            ));
        }

        return $groups;
    }

    /**
     * For quick create admin account through ajax.
     */
    public function postQuickSave()
    {
        VSJson::process(function () {
            $data = $this->request->post();

            $valid = array(
                'email'            => 'required|valid_email',
                'first_name'       => 'required',
                'password'         => 'required|min_len,6',
                'confirm_password' => 'equalsfield,password',
            );

            $data   = $this->validate->run($this->request->post(), $valid);
            $errors = $this->validate->getErrors($this);

            if (!empty($errors)) {
                throw new VSException(VSString::implode('<br />', $errors));
            }

            $data['id']        = $this->model->add($data);
            $result['admin']   = $data;
            $result['message'] = $this->lang->t('admin_add_success', 'Thêm admin mới thành công!');

            return $result;
        });
    }

    /**
     * Save admin data process.
     */
    public function postSave()
    {
        $admin = $this->_checkRequestId();
        $data  = $this->request->post();

        $valid = [
            'email'      => 'required|valid_email',
            'first_name' => 'required',
        ];
        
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

        $data   = $this->validate->run($data, $valid);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $data['group_ids'] = empty(VSRequest::post('group_ids')) ? [] : VSRequest::post('group_ids');
                $data['role_ids']  = empty(VSRequest::post('role_ids')) ? [] : VSRequest::post('role_ids');

                // Begining transaction
                $this->model->start();

                if ($admin instanceof VSAdminEntity) {
                    $this->model->edit($admin->getId(), $data, [ 'add_file' => false ]);
                    $msg = sprintf($this->lang->t('admin_edit_success', 'Admin %s (#%d) được cập nhật thành công'),
                        $admin->getEmail(), $admin->getId());
                    // Set admin language
                    $loggedInAdmin = VSAdmin::getAuthenticated();
                    if ($admin->getId() == $loggedInAdmin->getId()) {
                        VSSession::set('admin_language_id', $data['language_id']);
                    }
                } else {
                    $adminId = $this->model->add($data, [ 'add_file' => false ]);

                    VSEvent::trigger('admin/create', $adminId, $this->request->post());

                    $msg = $this->lang->t('admin_add_success', 'Thêm Admin mới thành công!');
                }

                $this->model->end();

                VSAlert::setSuccess($msg);
                VSRedirect::to('admin/all');
            } catch (VSException $e) {
                $errors = $e->message();
            }
        }

        if (!empty($errors)) {
            $groups = $this->__getGroups();
            $roles  = $this->__getRoles();

            VSAlert::setError($errors);
            $this->view->render('admin/form', array(
                'admin'  => $this->model->parseInput($this->request->post()),
                'groups' => $groups,
                'roles'  => $roles,
            ));
        }
    }

    public function edit()
    {
        $admin = $this->_checkRequestId();

        try {
            $modelProfile = VSModel::load('Profile');
            $modelProfile->loadByAdmin($admin);
            
            $groups = $this->__getGroups();
            $roles  = $this->__getRoles();

            $languages = $this->__getLanguages();

            $this->view->render('admin/form', array(
                'admin'     => $admin,
                'groups'    => $groups,
                'roles'     => $roles,
                'languages' => $languages,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('admin');
        }
    }

    public function delete()
    {
        $id = $this->request->vs(2);

        try {
            $item       = $this->model->getItem($id);
            $adminEmail = $item->getEmail();
            $this->model->deleteAdmin($id);
            $msg = sprintf($this->lang->t('admin_delete_success', 'Admin %s (#%d) đã được xoá thành công!'),
                $adminEmail, $item->getId());
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('admin/all');
    }
}
