<?php
/**
 * Class VSAttributeEntity
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAttributeEntity extends VSEntity
{
    private $__items = array();

    public function publicTitle() {
        if(empty($this->getPublicTitle())) return $this->getTitle();

        return $this->getPublicTitle();
    }

    public function getItems() {
        return $this->__items;
    }

    public function getItem($itemId = 0) {
        if(isset($this->__items[$itemId]))
            return $this->__items[$itemId];

        return false;
    }

    public function hasItems() {
        if(empty($this->__items)) return false;

        return true;
    }

    public function addItems($items = array()) {
        $this->__items = $items;
    }
    
    public function addItem(VSAttributeItemEntity $item) {
        $this->__items[$item->getId()] = $item;
    }

    public function __construct()
    {
        parent::__construct();
    }
}
