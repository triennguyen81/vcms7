<?php
/**
 * Class VSCartItemEntity
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

if(VSModule::checkInstall("Promotion")) {
    require_once VS_EXTEND_PATH."Promotion".DS."VSPromotionHandler".PHP_EXT;
}

class VSCartItemEntity {
    private $__id = 0;
    private $__product = null;
    private $__quantity = 0;
    private $__description = "";
    private $__attribute = array();

    /**
     * Store sub-items.
     * @var array
     */
    private $__items = array();

    /**
     * Check if this has sub item.
     * @return boolean
     */
    public function hasItems() {
        return count($this->__items) > 0;
    }

    /**
     * Remove a sub item.
     * @param  integer $itemId
     * @return VSCartItemEntity - Removed item.
     */
    public function removeItem($itemId = 0) {
        if(!isset($this->__items[$itemId])) return false;

        $item = $this->__items[$itemId];
        unset($this->__items[$itemId]);

        return $item;
    }

    public function getItem($itemId = 0) {
        if(!isset($this->__items[$itemId])) return false;

        return $this->__items[$itemId];
    }

    /**
     * Get list of sub items.
     * @return array
     */
    public function subItems() {
        return $this->__items;
    }

    public function addItem(VSCartItemEntity $item) {
        $this->__items[$item->id()] = $item;
    }

    /**
     * Add sub items.
     * @param  array $items - List of VSCartItemEntity
     */
    public function addItems($items = array()) {
        $this->__items += $items;
    }

    /**
     * Get total of cart item.
     * @param float $discount - External discount amount. E.g coupon code.
     * @return float
     */
    public function total() {
        $count = 0;
        $total = 0;
        foreach($this->subItems() as $subItem) {
            $total += $subItem->total($promotions);
            $count++;
        }

        if($count > 0) return $total;

        if(!$this->__product instanceof VSProductEntity) return 0;


        $promotionHandler = VSPromotionHandler::getInstance();
        $discount = $promotionHandler->discount($this->__product, $this->__quantity);

        $productSellPrice = $this->__product->sellPrice($this->__quantity);
        $total = $productSellPrice*$this->__quantity-$discount;
        if($total < 0) return 0;

        return $total;
    }

    public function id() {
        return $this->__id;
    }

    /**
     * Set quantity of cart item.
     * @param  integer $quantity
     */
    public function setQuantity($quantity = 0) {
        $this->__quantity = intval($quantity);
    }

    /**
     * Add quantity to cart item.
     * @param  integer $quantity - Quantity.
     */
    public function addQuantity($quantity = 0) {
        $this->__quantity += intval($quantity);
    }

    public function quantity() {
        return $this->__quantity;
    }

    public function product() {
        return $this->__product;
    }

    public function setProduct(VSProductEntity $product) {
        $this->__product = $product;
    }

    public function __construct($productId = 0, $quantity = 0) {
        $this->__id = intval($productId);
        $this->__quantity = intval($quantity);
    }
}
