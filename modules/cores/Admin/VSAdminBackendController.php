<?php
/**
 * Class VSAdminBackendController
 */

class VSAdminBackendController extends VSControllerBackend
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $instance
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
        $this->model              = VSModel::getInstance()->load($this);
        $this->model_failed_login = VSModel::getInstance()->load($this, 'VSAdminFailedLoginModel');
        VSAuth::getInstance()->init($this->model, $this->model_failed_login);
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
            VSSession::adminLoggedIn();
            VSRedirect::to('admin');
        }
        //Admin login
        $statusLogin = VSAuth::getInstance()->checkAdminAuth($email, $password);
        if ($statusLogin === true) {
            VSSession::adminLoggedIn();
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

    public function index()
    {
        $list = $this->model->getAll();

        $this->view->make(array(
            'list' => $list,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'admin_email'            => 'required|valid_email',
            'admin_first_name'       => 'required',
            'admin_password'         => 'required|min_len,6',
            'admin_confirm_password' => 'required|min_len,6',
        ));

        $list = $this->model->getAll();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin');
        }

        if (!empty($this->model->getAdminByEmail($data['admin_email']))) {
            $errorMsg = $this->lang->t('admin_exist_error', "Admin này đã tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        if (!$this->model->insertAdmin($data)) {
            $errorMsg = $this->lang->t('admin_insert_error', "Có lỗi xảy ra trong quá trình thêm dữ liệu Admin!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $msg = $this->lang->t('admin_add_success', "Thêm Admin mới thành công!");
        $this->setMessage($msg);
        VSRedirect::to('admin');
    }

    public function edit()
    {
        $id   = $this->request->vs(2);
        $list = $this->model->getAll();
        $item = $this->model->getAdmin($id);

        if (!$item) {
            $errorMsg = $this->lang->t('admin_insert_error', "Admin mà bạn thao tác không tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $data             = $item->getMappingData();
        $data['admin_id'] = $item->getId();
        $this->view->render('admin/index', array(
            'list' => $list,
            'data' => $data,
            'edit' => true,
        ));
    }

    public function postEdit()
    {
        $id   = $this->request->post('admin_id');
        $list = $this->model->getAll();
        $item = $this->model->getAdmin($id);

        if (!$item) {
            $errorMsg = $this->lang->t('admin_insert_error', "Admin mà bạn thao tác không tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        $data = $this->validate->run($this->request->post(), array(
            'admin_email'      => 'required|valid_email',
            'admin_first_name' => 'required',
        ));
        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        if (!empty($this->model->getOthersAdminByEmail($data['admin_email'], $item->getId()))) {
            $errorMsg = $this->lang->t('admin_exist_error', "Admin này đã tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        if (!$this->model->updateAdmin($item->getId(), $data)) {
            $errorMsg = $this->lang->t('admin_update_error', "Có lỗi xảy ra trong quá trình cập nhật dữ liệu Admin!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        $msg = sprintf($this->lang->t('admin_edit_success', "Admin %s (#%d) được cập nhật thành công"),
            $item->getEmail(), $item->getId());
        $this->setMessage($msg);
        $this->model->reset();
        VSRedirect::to('admin');
    }

    public function delete()
    {
        $id       = $this->request->vs(2);
        $item     = $this->model->getAdmin($id);
        $list     = $this->model->getAll();
        $errorMsg = "";
        if (!$item) {
            $errorMsg = $this->lang->t('admin_not_exist', "Admin mà bạn muốn thao tác không tồn tại!");
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $adminEmail = $item->getEmail();
        if (!$this->model->deleteAdmin($id)) {
            $errorMsg = sprintf($this->lang->t('admin_delete_error', "Có lỗi xảy ra trong quá trình xoá Admin %s (#%d)!"),
                $adminEmail, $item->getId());
            $this->setErrors($errorMsg);
            VSRedirect::to('admin');
        }

        $msg = sprintf($this->lang->t('admin_delete_success', "Admin %s (#%d) đã được xoá thành công!"),
            $adminEmail, $item->getId());
        $this->setMessage($msg);
        VSRedirect::to('admin');
    }

}
