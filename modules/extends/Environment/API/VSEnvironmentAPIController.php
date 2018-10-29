<?php

class VSEnvironmentAPIController {
    public $view = null;

    public function __construct(VSController $controller = null) {
        $this->view = $controller->view;
        $this->request = $controller->request;
    }
}
