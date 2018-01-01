<?php
/**
 * Class VSDirectoryObject
 * @category Library
 * @package Dir
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSDirectoryObject {
    private $__name = "";
    private $__path = "";
    private $__children = array();

    public function children() {
        return $this->__children;
    }
    
    public function hasChildren() {
        return !empty($this->__children);
    }

    public function addChildren($children = array()) {
        $this->__children = VSArray::merge($children, $this->__children);
    }

    public function addChild($child = null) {
        if(!$child instanceof VSDirectoryObject || !$child instanceof VSFileObject) {
            throw new VSException(__METHOD__." - Child of directory must be a directory or file");
        }

        $this->__children[] = $child;
    }

    public function path() {
        return $this->__path;
    }

    public function setPath($path = "") {
        $this->__path = $path;
    }

    public function name() {
        return $this->__name;
    }

    public function setName($name = "") {
        $this->__name = $name;
    }

    public function __construct($name = "", $path = "") {
        $this->__name = $name;
        $this->__path = $path;
    }
}
