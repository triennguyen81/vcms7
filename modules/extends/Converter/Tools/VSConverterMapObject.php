<?php
/**
 * Class VSConverterMapObject
 * @category Module
 * @package Converter
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Converter 1.0
 */

class VSConverterMapObject {
    private $__id = 0;
    private $__title = '';

    public function title() {
        return $this->__title;
    }

    public function id() {
        return $this->__id;
    }

    public function __construct($id = 0, $title = '') {
        $this->__id = intval($id);
        $this->__title = $title;
    }
}
