<?php

class VSEnvironmentObjectStatistic {
    private $__factor = null;
    private $__total = 0;
    private $__warning = 0;

    public function getTotal() {
        return $this->__total;
    }

    public function getWarning() {
        return $this->__warning;
    }

    public function getId() {
        return $this->__factor->getId();
    }

    public function getObject() {
        return $this->__factor;
    }

    public function __construct($data = []) {
        $this->__factor = $data['factor'];
        $this->__total = $data['total'];
        $this->__warning = $data['warning'];
    }
}
