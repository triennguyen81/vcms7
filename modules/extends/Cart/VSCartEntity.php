<?php
/**
 * Class VSCartEntity
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once __DIR__ . DS . "VSCartItemEntity" . PHP_EXT;

class VSCartEntity {
    private $__items = array();

    public function addItem(VSCartItemEntity $item) {
        $this->__items[$item->getId()] = $item;
    }

    /**
     * Set products to items.
     * @param  array $products - List of VSProductEntity.
     */
    public function addProducts($products = array()) {
        if(empty($products)) return false;

        foreach($products as $product) {
            if(!isset($this->__items[$product->getId()])) continue;

            $this->__items[$product->getId()]->setProduct($product);
        }

        return $this;
    }

    /**
     * Get product ids.
     * @return array - List of product id.
     */
    public function productIds() {
        return VSArray::keys($this->__items);
    }

    /**
     * Get all cart items.
     * @return array - VSCartItemEntity.
     */
    public function items() {
        return $this->__items;
    }

    /**
     * Get an item in cart by its id.
     * @param  integer $itemId - Item id.
     * @return VSCartItemEntity
     */
    public function item($itemId = 0) {
        if(empty($itemId) || !isset($this->__items[$itemId])) return false;

        return $this->__items[$itemId];
    }

    /**
     * Add a product to cart.
     * @param  VSProductEntity $product  - Product.
     * @param  integer         $quantity - Quantity.
     */
    public function add(VSProductEntity $product, $quantity = 0) {
        if(empty($quantity)) return false;

        if($item = $this->item($product->getId())) {
            $item->addQuantity($quantity);
        }
        else {
            $item = new VSCartItemEntity($product->getId(), $quantity);
            $this->__items[$item->id()] = $item;
        }

        if(empty($item->product())) $item->setProduct($product);

        return $item;
    }

    public function init($data = array()) {
        foreach($data as $itemId => $itemData) {
            $item = new VSCartItemEntity($itemId, $itemData['quantity']);
            $this->__items[$item->id()] = $item;
        }

        return $this;
    }

    /**
     * Get cart mapping data as array(id => amount)
     * @return array - Cart mapping data.
     */
    public function getMappingData() {
        $data = array();
        foreach($this->__items as $item) {
            $data[$item->id()]['quantity'] = $item->quantity();
        }

        return $data;
    }
}
