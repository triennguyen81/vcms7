<?php
/**
 * Class VSContactPublicController
 */

class VSContactPublicController extends VSControllerPublic
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->view->make();
    }
}
