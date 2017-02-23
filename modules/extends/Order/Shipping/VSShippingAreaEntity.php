<?php

class VSShippingAreaEntity {
    private $__id = 0;
    private $__title = "";

    public function getTitle() {
        return $this->__title;
    }

    public function setTitle($title = "") {
        $this->__title = $title;
    }

    public function getId() {
        return $this->__id;
    }

    public function setId($id = 0) {
        $this->__id = intval($id);
    }

    public function __construct($id = 0, $title = "") {
        $this->setId($id);
        $this->setTitle($title);
    }
}
