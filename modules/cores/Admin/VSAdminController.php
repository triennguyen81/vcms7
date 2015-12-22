<?php
/**
 * Class VSAdminController
 */

class VSAdminController extends VSBackendController
{
    public $model;

    public function __construct()
    {
        parent::__construct();

        $this->model = new VSAdminModel();

        $this->index();
    }

    public function index()
    {
        /*$vsSettingModel = new VSSettingModel();
        $vsSettingModel->set('MAX_UPLOAD_IMG', 10);
        s($vsSettingModel->get('MAX_UPLOAD_IMG'));*/

        /*$arr = $this->model->all();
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
        $this->model->save($id);*/
        $this->view->make(array());
    }
}
