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

}
