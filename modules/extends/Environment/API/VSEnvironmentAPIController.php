<?php

class VSEnvironmentAPIController {
    public $view = null;

    public function __construct(VSController $controller = null) {
        $this->lang = $controller->lang;
        $this->view = $controller->view;
        $this->request = $controller->request;
    }
}
