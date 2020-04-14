<?php
/**
 * Class VSVersion
 * @category Library
 * @package System
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, System 1.0
 */

class VSVersion {
    private $__major = 0;
    private $__minor = 0;
    private $__maintenance = 0;
    private $__build = 0;

    public function __toString() {
        return $this->string();
    }

    public function build() {
        return $this->__build;
    }

    public function maintenance() {
        return $this->__maintenance;
    }

    public function minor() {
        return $this->__minor;
    }

    public function major() {
        return $this->__major;
    }

    public function isEqual(VSVersion $version) {
        return $this->major() == $version->major()
            && $this->minor() == $version->minor()
            && $this->maintenance() == $version->maintenance()
            && $this->build() == $version->build();
    }

    /**
     * Check is this verion is later than other.
     * @param  VSVersion $version
     * @return boolean
     */
    public function isLater(VSVersion $version) {
        if($this->major() > $version->major()) return true;
        elseif($this->major() < $version->major()) return false;

        if($this->minor() > $version->minor()) return true;
        elseif($this->minor() < $version->minor()) return false;

        if($this->maintenance() > $version->maintenance()) return true;
        elseif($this->maintenance() < $version->maintenance()) return false;

        if($this->build() > $version->build()) return true;

        return false;
    }
    /**
     * Check if this version is earlier than other.
     * @param  VSVersion $version
     * @return boolean
     */
    public function isEarlier(VSVersion $version) {
        if($this->major() < $version->major()) return true;
        elseif($this->major() > $version->major()) return false;

        if($this->minor() < $version->minor()) return true;
        elseif($this->minor() > $version->minor()) return false;

        if($this->maintenance() < $version->maintenance()) return true;
        elseif($this->maintenance() > $version->maintenance()) return false;

        if($this->build() < $version->build()) return true;

        return false;
    }

    public function string() {
        return $this->__major.'.'.$this->__minor.'.'.$this->__maintenance.'.'.$this->__build;
    }

    private function __construct($versionString = '') {
        if(VSSystem::isEmpty($versionString)) return $this;

        $sequences = VSString::explode($versionString, '.');
        $this->__major = VSNumber::parseInt($sequences[0]);
        if (VSArray::hasKey(1, $sequences)) $this->__minor = VSNumber::parseInt($sequences[1]);
        if (VSArray::hasKey(2, $sequences)) $this->__maintenance = VSNumber::parseInt($sequences[2]);
        if (VSArray::hasKey(3, $sequences)) $this->__build = VSNumber::parseInt($sequences[3]);

        return $this;
    }

    /**
     * Create version from a version string.
     * @param  string $versionString
     * @return VSVersion
     */
    public static function create($versionString = '') {
        return new self($versionString);
    }
}
