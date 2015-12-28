<?php
/**
 * Class VSBackendAdminController
 */

class VSBackendAdminController extends VSBackendController
{
    public function __construct()
    {
        parent::__construct();

        VSModel::getInstance()->load($this, 'VSAdminModel');

        $this->model = VSModel::getInstance()->load($this, 'VSBackendAdminModel');
    }

    public function index()
    {
        /*global $vsSettingModel;
        $vsSettingModel->set('MAX_UPLOAD_IMG', 10);
        s($vsSettingModel->get('MAX_UPLOAD_IMG'));*/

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
        $valid = $this->validate->run(VSRequest::post(), array(
            'email'    => 'required|valid_email',
            'password' => 'required|max_len,100|min_len,6',
        ));
        if ($valid === false) {
            $this->view->make(array('errors' => $this->validate->getErrors()));
        }
        $data = array(
            'email'  => VSRequest::post('email'),
            'pass'   => VSRequest::post('password'),
            'secure' => sha1(md5(VSRequest::post('password') . 'vs@2014(^!^)')),
        );
        $response = VSRequest::doPost($data, 'http://rest.vietsol.net/user/');
        $result   = json_decode($response->body, true);
        if (!empty($result['pass']) && !empty($result['secure'])) {
            $this->index();
        }
        $this->login();
    }
}
