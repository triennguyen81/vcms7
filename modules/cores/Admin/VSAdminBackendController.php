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
        $this->model = VSModel::getInstance()->load($this, 'VSAdminModelBackend');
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
            $this->view->make(array('errors' => $this->validate->getErrors()));
        }
        if (VSAuth::checkRootAuth($this->request->post('email'), $this->request->post('password'))) {
            VSSession::adminLoggedIn();
            VSRedirect::to('admin');
        } else {
            VSRedirect::to('admin' . SLASH . 'login');
        }
    }

    public static function logout()
    {
        VSSession::adminLoggedOut();
        VSRedirect::to('admin' . SLASH . 'login');
    }

    public function index()
    {
        $list = $this->model->getAll();

        $msg    = $this->session_flash->get('success');
        $errors = $this->session_flash->get('errors');
        $data   = $this->session_flash->get('data');
        $this->view->make(array(
            'list'    => $list,
            'success' => $msg,
            'errors'  => $errors,
            'data'    => $data)
        );
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'admin_email'      => 'required|valid_email',
            'admin_first_name' => 'required',
        ));

        $list = $this->model->getAll();

        if ($data === false) {
            $this->session_flash->set('errors', $this->validate->getErrors('admin_', 'admin_'));
            $this->session_flash->set('data', $data);
            VSRedirect::to('admin');
        }

        if (!$this->model->insertAdmin($data)) {
            $error = $this->lang->get('admin_insert_error', "Có lỗi xảy ra trong quá trình thêm dữ liệu Admin!");
            $this->session_flash->set('errors', array($error));
            $this->session_flash->set('data', $data);
            VSRedirect::to('admin');
        }

        $msg = $this->lang->get('admin_add_success', "Thêm Admin mới thành công!");
        $this->session_flash->set('success', $msg);
        VSRedirect::to('admin');
    }

    public function edit()
    {
        $id   = $this->request->vs(2);
        $list = $this->model->getAll();
        $item = $this->model->getById($id);

        if (!$item) {
            $error = $this->lang->get('admin_insert_error', "Admin mà bạn thao tác không tồn tại!");
            $this->session_flash->set('errors', array($error));
            $this->session_flash->set('data', $data);
            VSRedirect::to('admin');
        }

        $data = $this->session_flash->get('data');
        if (empty($data)) {
            $data = $item->getMappingData();
        }
        $data['admin_id'] = $item->getId();
        $msg              = $this->session_flash->get('success');
        $errors           = $this->session_flash->get('errors');
        $this->view->render('admin/index', array(
            'list'    => $list,
            'success' => $msg,
            'errors'  => $errors,
            'data'    => $data,
        ));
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
        $item = $this->model->getById($id);

        if (!$item) {
            $error = $this->lang->get('admin_insert_error', "Admin mà bạn thao tác không tồn tại!");
            $this->session_flash->set('errors', array($error));
            $this->session_flash->set('data', $data);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        $data = $this->validate->run($this->request->post(), array(
            'admin_email'      => 'required|valid_email',
            'admin_first_name' => 'required',
        ));
        if ($data === false) {
            $this->session_flash->set('errors', $this->validate->getErrors('admin_', 'admin_'));
            $this->session_flash->set('data', $data);
            $this->session_flash->set('edit', true);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        if (!$this->model->updateAdmin($item->getId(), $data)) {
            $error = $this->lang->get('admin_update_error', "Có lỗi xảy ra trong quá trình cập nhật dữ liệu Admin!");
            $this->session_flash->set('errors', array($error));
            $this->session_flash->set('data', $data);
            $this->session_flash->set('edit', true);
            VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
        }

        $msg = sprintf($this->lang->get('admin_edit_success', "Admin %s (#%d) được cập nhật thành công"),
            $item->getEmail(), $item->getId());
        $this->session_flash->set('success', $msg);
        $this->model->reset();
        VSRedirect::to('admin' . SLASH . 'edit' . SLASH . $id);
    }

    public function delete()
    {
        $id       = $this->request->vs(2);
        $item     = $this->model->getById($id);
        $list     = $this->model->getAll();
        $errorMsg = "";
        if (!$item) {
            $errorMsg = $this->lang->get('admin_not_exist', "Admin mà bạn muốn thao tác không tồn tại!");
            $this->view->render('admin/index', array('errors' => array($errorMsg), 'list' => $list));
            return;
        }

        $adminEmail = $item->getEmail();
        if (!$this->model->deleteAdmin($id)) {
            $errorMsg = sprintf($this->lang->get('admin_delete_error', "Có lỗi xảy ra trong quá trình xoá Admin %s (#%d)!"),
                $adminEmail, $item->getId());
            $this->view->render('admin/index', array('errors' => array($errorMsg), 'list' => $list));
            return;
        }

        $msg = sprintf($this->lang->get('admin_delete_success', "Admin %s (#%d) đã được xoá thành công!"),
            $adminEmail, $item->getId());
        $this->view->render('admin/index', array('success' => $msg, 'list' => $list));
    }

}
