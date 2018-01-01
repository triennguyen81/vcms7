<?php
/**
 * Class VSSeoserviceCategoryEntity
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Seoservice 1.0.1
 */

class VSSeoserviceCategoryEntity extends VSEntity {
    private $__items = array();

    public function items() {
        return $this->__items;
    }

    public function addItem(VSEntity $item) {
        $this->__items[$item->getId()] = $item;
        return $this;
    }

    public function __construct() {
        parent::__construct();
    }
}
