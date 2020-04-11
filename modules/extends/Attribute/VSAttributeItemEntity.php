<?php
/**
 * Class VSAttributeItemEntity
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAttributeItemEntity extends VSEntity {
    private $__key = '';

    public function getKey() {
        return $this->__key;
    }

    public function init($data = [], $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);
        
        $this->__key = VSString::slugify($this->getTitle());

        return $this;
    }
}
