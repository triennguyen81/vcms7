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
    }
}
