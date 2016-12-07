<?php
/**
 * Class VSCartItemEntity
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCartItemEntity {
    private $__id = 0;
    private $__product = null;
    private $__quantity = 0;
    private $__description = "";
    private $__detail = "";
    private $__attribute = array();

    /**
     * Store sub-items.
     * @var array
     */
    private $__items = array();

    /**
     * Get total of cart item.
     * @param float $discount - External discount amount. E.g coupon code.
     * @return float
     */
    public function total($discount = 0) {
        if(!$this->__product instanceof VSProductEntity) return 0;
        
        $total = ($this->__product->sellPrice()-$discount)*$this->__quantity;

        return $total;
    }

    public function addAttribute($name = "",$value = "") {
        if(empty($name)) return false;

        $this->__attribute[] = array('name' => $name, $value => $value);

        return true;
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
