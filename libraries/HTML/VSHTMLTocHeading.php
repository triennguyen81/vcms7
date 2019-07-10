<?php

class VSHTMLTocHeading {
    private $__level = 0;
    private $__text = '';
    private $__slug = '';

    public function getSlug() {
        return $this->__slug;
    }
    
    public function getText() {
        return $this->__text;
    }

    public function getLevel() {
        return $this->__level;
    }

    public static function create($data = []) {
        return new self($data);
    }

    private function __construct($data = []) {
        $this->__level = $data['level'];
        $this->__text = $data['text'];
        $this->__slug = $data['slug'];
    }
}
