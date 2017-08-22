<?php
/**
 * Class VSVersion
 * @category Library
 * @package System
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, System 1.0
 */

class VSVersion
{
    private $__major       = 0;
    private $__minor       = 0;
    private $__maintenance = 0;
    private $__build       = 0;

    public function build()
    {
        return $this->__build;
    }

    public function maintenance()
    {
        return $this->__maintenance;
    }

    public function minor()
    {
        return $this->__minor;
    }

    public function major()
    {
        return $this->__major;
    }

    /**
     * Check is this verion is later than other.
     * @param  VSVersion $version
     * @return boolean
     */
    public function isLater(VSVersion $version)
    {
        if ($this->major() < $version->major()) {
            return false;
        }

        if ($this->minor() < $version->minor()) {
            return false;
        }

        if ($this->maintenance() < $version->maintenance()) {
            return false;
        }

        if ($this->build() < $version->build()) {
            return false;
        }

        return true;
    }
    /**
     * Check if this version is earlier than other.
     * @param  VSVersion $version
     * @return boolean
     */
    public function isEarlier(VSVersion $version)
    {
        if ($this->major() > $version->major()) {
            return false;
        }

        if ($this->minor() > $version->minor()) {
            return false;
        }

        if ($this->maintenance() > $version->maintenance()) {
            return false;
        }

        if ($this->build() > $version->build()) {
            return false;
        }

        return true;
    }

    private function __construct($versionString = "")
    {
        if (VSValidate::isEmpty($versionString)) {
            return $this;
        }

        $sequences     = VSString::explode($versionString, ".");
        $this->__major = VSNumber::parseInt($sequences[0]);
        if (VSArray::has(1, $sequences)) {
            $this->__minor = VSNumber::parseInt($sequences[1]);
        }

        if (VSArray::has(2, $sequences)) {
            $this->__maintenance = VSNumber::parseInt($sequences[2]);
        }

        if (VSArray::has(3, $sequences)) {
            $this->__build = VSNumber::parseInt($sequences[3]);
        }

        return $this;
    }

    /**
     * Create version from a version string.
     * @param  string $versionString
     * @return VSVersion
     */
    public static function create($versionString = "")
    {
        return new self($versionString);
    }
}
