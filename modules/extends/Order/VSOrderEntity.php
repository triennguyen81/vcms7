<?php
/**
 * Class VSOrderEntity
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSOrderEntity extends VSEntity
{
    private $__items = array();

    public function originalTotal() {
        $total = 0;
        foreach($this->__items as $item) {
            $total += $item->getPrice();
        }

        return $total;
    }

    public function items() {
        return $this->__items;
    }

    public function addItems($items = array()) {
        if(!is_array($items)) return;

        $this->__items += $items;
    }

    public function addItem(VSEntity $item) {
        $this->__items[$item->getId()] = $item;
    }
}
