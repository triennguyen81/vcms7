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
        $this->model = VSModel::getInstance()->load($this, 'VSAdminModel');
    }

    public function index()
    {
        $arr = $this->model->all();
        foreach ($arr as $key => $value) {
            d($value);
        }

        $arr = $this->model->find(1);
        d($arr);
        $arr = $this->model->first();
        s($arr);

        $this->model->delete($this->model->getLastRowId());

        $this->model->admin_email = 'test@vietsol.net';
        $id                       = $this->model->create();

        $this->model->admin_email = 'testabc@vietsol.net';
        $this->model->save($id);
        $this->view->make(array());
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
        if (VSAuth::checkSuperUserAuth($this->request->post('email'), $this->request->post('password'))) {
            VSSession::adminLoggedIn();
            VSRedirect::to('admin' . SLASH . 'index');
        } else {
            VSRedirect::to('admin' . SLASH . 'login');
        }
    }

    public function create()
    {
        $this->view->make(array());
    }
}
