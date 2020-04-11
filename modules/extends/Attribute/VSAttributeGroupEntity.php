<?php
/**
 * Class VSAttributeGroupEntity
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAttributeGroupEntity extends VSEntity {
    private $__attributes = [];
    private $__moduleClasses = [];
    private $__groups = [];

    private $__keys = [];

    /**
     * Just for identity if group is an instance belong to an object.
     * @var VSEntity
     */
    private $__object = null;

    public function object() {
        return $this->__object;
    }

    public function setObject(VSEntity $object) {
        $this->__object = $object;
    }

    public function children() {
        return $this->__groups;
    }

    public function addGroups($groups = []) {
        if(empty($groups)) return;

        $this->__groups += $groups;
    }

    public function hasModuleClass($moduleClass = "") {
        if(empty($moduleClass)) return false;

        if(in_array($moduleClass,$this->__moduleClasses)) return true;

        return false;
    }

    public function addModuleClasses($moduleClasses = []) {
        if(empty($moduleClasses)) return;

        $this->__moduleClasses += $moduleClasses;
    }

    public function hasAttribute($attributeId = 0) {
        if(empty($attributeId)) return false;

        if(isset($this->__attributes[$attributeId])) return true;

        return false;
    }

    public function getAttributeByKey($key) {
        return $this->__keys[$key];
    }

    public function addAttributeByKey(VSAttributeEntity $attribute) {
        $this->__keys[$attribute->getKey()] = $attribute;
        return $this;
    }

    public function addAttribute(VSAttributeEntity $attribute) {
        $this->__attributes[$attribute->getId()] = $attribute;

        return $this;
    }

    public function addAttributes($attributes = []) {
        if(empty($attributes)) return;

        $this->__attributes += $attributes;
    }

    public function __construct() {
        parent::construct();
    }
}
