<?php
/**
 * Class VSFileObject
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSFileObject {
    private $__name = "";
    private $__path = "";
    private $__extension = "";

    public function extension() {
        return $this->__extension;
    }

    public function setExtension($extension = "") {
        $this->__extension = $extension;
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
        $this->setName($name);
        $this->setPath($path);
        $this->setExtension(VSString::getLast($path,"."));
    }
}
