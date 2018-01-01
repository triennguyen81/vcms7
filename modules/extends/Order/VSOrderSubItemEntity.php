<?php
/**
 * Class VSOrderSubItemEntity
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSOrderSubItemEntity extends VSEntity
{
    private $__product = null;

    public function weight() {
        // Just for ikonus, can be modify later for other projects
        return intval(VSSetting::s('order_item_default_weight',100)*$this->getQuantity());
    }

    public function total() {
        return $this->getSellPrice()*$this->getQuantity();
    }

    public function product() {
        return $this->__product;
    }

    public function setProduct(VSProductEntity $product) {
        $this->__product = $product;
    }
}
