<?php

class VSDataFilterEntity {
    private $__id = 0;
    private $__title = "";

    public function getTitle() {
        return $this->__title;
    }

    public function getId() {
        return $this->__id;
    }

    public function setTitle($title = "") {
        $this->__title = $title;
    }

    public function setId($id = 0) {
        $this->__id = $id;
    }
}
