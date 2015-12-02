<?php
/**
 * Class VSAdminController
 */

class VSAdminController extends VSController
{
    public $model;

    public function __construct()
    {
        $this->model = new VSAdminModel();
    }

    public function index()
    {
        $arr = $this->model->all();
        foreach ($arr as $key => $value) {
            s($value);
        }

        $arr = $this->model->find(1);
        foreach ($arr as $key => $value) {
            s($value);
        }
        $id = $this->model->delete($this->model->getLastRowId());

        $this->model->admin_email = 'test@vietsol.net';
        $id                       = $this->model->create();

        $this->model->admin_email = 'test123@vietsol.net';
        $this->model->save($id);
    }
}
