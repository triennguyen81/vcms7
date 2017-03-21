<?php
/**
 * Class VSOrderSubItemEntity
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSOrderSubItemEntity extends VSEntity
{
    private $__product = null;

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
