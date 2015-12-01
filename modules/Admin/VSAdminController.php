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
        $arr = $this->model->get();
        foreach ($arr as $key => $value) {
            s($value);
        }
    }
}
