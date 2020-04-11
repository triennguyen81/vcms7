<?php
/**
 * Class VSAttributeEntity
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAttributeEntity extends VSEntity
{
    private $__items = [];
    private $__keys = [];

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
        return !empty($this->__items);
    }

    public function addItems($items = []) {
        $this->__items = $items;
    }

    public function getItemByKey($key = '') {
        return $this->__keys[$key];
    }
    
    public function addItemByKey(VSAttributeItemEntity $item) {
        $this->__keys[$item->getKey()] = $item;
        return $this;
    }

    public function addItem(VSAttributeItemEntity $item) {
        $this->__items[$item->getId()] = $item;
    }

    public function __construct()
    {
        parent::__construct();
    }
}
