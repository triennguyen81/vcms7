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
        $this->index();
    }
}
