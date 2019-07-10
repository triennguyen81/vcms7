<?php
class VSHTMLToc {
    private $__headings = [];
    private $__content = '';

    public function getContent() {
        return $this->__content;
    }

    public function setContent($content = '') {
        $this->__content = $content;
    }

    public function getFirstHeading() {
        return VSArray::first($this->__headings);
    }
    
    public function getHeadings() {
        return $this->__headings;
    }

    public function addHeading(VSHTMLTocHeading $heading) {
        $this->__headings[] = $heading;
    }

    public static function create() {
        return new self();
    }

    private function __construct() {
    }
}
