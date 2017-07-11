<?php
/**
 * Class VSAttributeGroupEntity
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAttributeGroupEntity extends VSEntity {
    private $__attributes = array();
    private $__moduleClasses = array();
    private $__groups = array();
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

    public function addGroups($groups = array()) {
        if(empty($groups)) return;

        $this->__groups += $groups;
    }

    public function hasModuleClass($moduleClass = "") {
        if(empty($moduleClass)) return false;

        if(in_array($moduleClass,$this->__moduleClasses)) return true;

        return false;
    }

    public function addModuleClasses($moduleClasses = array()) {
        if(empty($moduleClasses)) return;

        $this->__moduleClasses += $moduleClasses;
    }

    public function hasAttribute($attributeId = 0) {
        if(empty($attributeId)) return false;

        if(isset($this->__attributes[$attributeId])) return true;

        return false;
    }

    public function addAttributes($attributes = array()) {
        if(empty($attributes)) return;

        $this->__attributes += $attributes;
    }

    public function __construct() {
        parent::construct();
    }
}
