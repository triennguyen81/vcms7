<?php
/**
 * Class VSLocation
 * Location object, like Entity.
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4, Location 1.0
 */
class VSLocation {
    private $__id = 0;
    private $__title = '';

    public function __toString() {
        return $this->__title;
    }

    public function getTitle() {
        return $this->__title;
    }

    public function setTitle($title = '') {
        $this->__title = $title;
    }

    public function getId() {
        return $this->__id;
    }

    public function setId($id = 0) {
        $this->__id = intval($id);
    }

    public function __construct($id = 0, $title = '') {
        $this->setId($id);
        $this->setTitle($title);
    }
}
