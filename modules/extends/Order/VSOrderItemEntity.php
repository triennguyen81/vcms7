<?php
/**
 * Class VSOrderItemEntity
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once VS_EXTEND_PATH."Product".DS."Type".DS."VSProduct".PHP_EXT;
class VSOrderItemEntity extends VSEntity
{
    private $__product = null;
    private $__items = array();

    public function weight() {
        if($this->hasItems()) {
            $weight = 0;
            foreach($this->__items as $item) {
                $weight += $item->weight();
            }

            return $weight;
        }

        // Just for ikonus, can be modify later for other projects
        return intval(VSSetting::s('order_item_default_weight',350)*$this->getQuantity());
    }

    public function isConfigurable() {
        return $this->getType() == VSProductType::CONFIGURABLE;
    }

    public function hasItems() {
        return !empty($this->__items);
    }

    public function items() {
        return $this->__items;
    }

    public function addItem(VSEntity $item) {
        $this->__items[] = $item;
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
