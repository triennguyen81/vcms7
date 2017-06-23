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

    private $__couponCodes = array();
    /**
     * Store coupon code mapped with product
     * @var array
     */
    private $__couponCodeData = array();

    private $__total = null;

    /**
     * Store shipping.
     * @var VSShippingEntity
     */
    private $__shipping = null;

    /**
     * Store shipping data loaded from cookie or session.
     * @var array
     */
    private $__shippingData = array();

    private $__coinUsing = null;

    /**
     * Reset cart.
     */
    public function reset() {
        $this->__items = array();
        $this->__couponCodes = array();
        $this->__couponCodeData = array();
        $this->__total = 0;
        $this->__shipping = null;
        $this->__shippingData = array();
        $this->__coinUsing = null;
    }

    public function coinUsing() {
        return $this->__coinUsing;
    }

    public function addCoinUsing(VSCoinUsingEntity $coinUsing) {
        $this->__coinUsing = $coinUsing;
    }

    /**
     * Get shipping fee.
     * @return float
     */
    public function shippingFee() {
        // Unidentify shipping fee
        if(empty($this->__shipping)) return -1;
        // Free shipping
        if($this->total() >= VSSetting::s('order_free_shipping_amount', 300000)) return 0;

        return $this->__shipping->fee();
    }

    /**
     * Get shipping entity.
     * @return VSShippingEntity
     * @see /modules/extends/Order/Shipping
     */
    public function shipping() {
        return $this->__shipping;
    }

    public function finalTotal() {
        // Get shipping fee
        $shippingFee = $this->shippingFee();
        if($shippingFee < 0) $shippingFee = 0;
        $total = $shippingFee+$this->__total;
        // Apply coin using
        if(!empty($this->__coinUsing)) {
            $total += $this->__coinUsing->getAmount();
        }

        return $total;
    }

    /**
     * Apply shipping to cart.
     * @param  VSShippingEntity $shipping
     */
    public function applyShipping(VSShippingEntityInterface $shipping) {
        $this->__shipping = $shipping;
    }

    /**
     * Calculate cart total and saving it to total property for later use.
     */
    public function calculateTotal() {
        $total = 0;
        foreach($this->__items as $id => $item) {
            $couponCode = $this->getCouponCodeByProductId($id);

            $discount = 0;
            if($couponCode !== false) {
                $discount = $this->couponCodeDiscount($couponCode->getId(),$id);
            }

            $total += $item->total($discount);
        }

        $this->__total = $total;
    }

    /**
     * Get cart total (not include shipping fee).
     * @return float
     */
    public function total() {
        // Calculate total if total is null
        if($this->__total == null) $this->calculateTotal();

        return $this->__total;
    }

    public function multipleCouponCodeParsePrice(VSProductEntity $product) {
        if(empty($this->__couponCode)) return $product->sellPrice();

        $promotion = $this->__couponCode->firstParent();
        if(empty($promotion)) return $product->sellPrice();

        if($promotion->getValueType() == VSPromotionValueType::FIXED) {
            return ($product->sellPrice()-$promotion->getValue());
        }

        return ($product->sellPrice()*(1-$promotion->getValue()/100));
    }

    /**
     * Get discounting value after apply coupon code.
     * @param  integer $couponCodeId - Coupon code id.
     * @param  integer $productId    - Product id.
     * @return float                - Discounted amount by coupon code.
     */
    public function couponCodeDiscount($couponCodeId = 0, $productId = 0) {
        if(empty($couponCodeId) || empty($productId)
        || empty($this->__couponCodes[$couponCodeId])
        || empty($this->__items[$productId])) return 0;

        $product = $this->__items[$productId]->product();
        if(!$product instanceof VSProductEntity) return 0;
        
        $promotion = $this->__couponCodes[$couponCodeId]->firstParent();
        if(empty($promotion)) return 0;

        if($promotion->getValueType() == VSPromotionValueType::FIXED) {
            return $promotion->getValue();
        }

        return $promotion->getValue()*$this->__items[$productId]->product()->sellPrice()/100;
    }

    /**
     * Check if product can apply multiple coupon code.
     * @param  integer $id - Product id.
     * @return boolean
     */
    public function getCouponCodeByProductId($id = 0) {
        if(empty($this->__couponCodes) || empty($id)) return false;

        foreach($this->__couponCodes as $couponCode) {
            if($couponCode->hasObjectId('Product',$id)) return $couponCode;
        }

        return false;
    }

    public function couponCodeData() {
        return $this->__couponCodeData;
    }

    public function couponCodes() {
        return $this->__couponCodes;
    }

    /**
     * Check if an object can apply coupon code.
     * @param  string  $type - Object type.
     * @param  integer $id   - Object id.
     * @return boolean
     */
    public function objectHasCouponCode($type = "", $id = 0) {
        if(empty($this->__couponCode) || empty($type) || empty($id)) return false;

        return $this->__couponCode->hasObjectId($type,$id);
    }

    /**
     * Remove a coupon code from cart.
     * @param  VSPromotionCouponCodeEntity $couponCode
     * @return boolean
     */
    public function removeCouponCode(VSPromotionCouponCodeEntity $couponCode) {
        if(!isset($this->__couponCodes[$couponCode->getId()])) return false;

        unset($this->__couponCodes[$couponCode->getId()]);
        return true;
    }

    /**
     * Apply a coupon code to cart.
     * @param  VSPromotionCouponCodeEntity $couponCode - Coupon code object.
     * @param integer $productId - Product apply coupon code, only for multiple time one.
     */
    public function applyCouponCode(VSPromotionCouponCodeEntity $couponCode, $productId = 0) {
        // Processing for private coupon code
        if(VSSetting::s('promotion_coupon_code_independent_using',1)) {
            // Reset coupon codes. If type is once, only apply it
            $this->__couponCodes = array();
        }

        $applyingCouponCode = null;
        if(isset($this->__couponCodes[$couponCode->getId()])) {
            $applyingCouponCode = $this->__couponCodes[$couponCode->getId()];
        }
        else $applyingCouponCode = $couponCode;

        // If there is different type, reset coupon codes.
        if($applyingCouponCode->getType() != $couponCode->getType()) {
            $this->__couponCodes = array();
        }

        if(!empty($productId)) {
            $applyingCouponCode->addObjectId('Product', $productId);
        }

        $this->__couponCodes[$applyingCouponCode->getId()] = $applyingCouponCode;
    }

    /**
     * Remove an item in cart.
     * @param  integer $id - Cart item id.
     * @return VSCartItemEntity - Removed Item.
     */
    public function removeItem($id = 0, $subId = 0) {
        // Check if main item existed
        if(!isset($this->__items[$id])) return false;

        $item = $this->__items[$id];
        if(!empty($subId)) {
            $subItem = $item->removeItem($subId);
            // If main item still have sub item, just return here
            if(count($item->subItems()) > 0) return $subItem;
        }

        $item = $this->__items[$id];
        unset($this->__items[$id]);

        return $item;
    }

    public function addItem(VSCartItemEntity $item) {
        $this->__items[$item->getId()] = $item;
    }

    /**
     * Get total quantity of items in cart.
     * @return integer
     */
    public function quantity() {
        $quantity = 0;
        foreach($this->__items as $id => $item) {
            if($item->hasItems()) {
                foreach($item->subItems() as $subItem) {
                    $quantity += $subItem->quantity();
                }
                continue;
            }

            $quantity += $item->quantity();
        }

        return $quantity;
    }

    /**
     * Get total number of cart items.
     * @return integer
     */
    public function totalItems() {
        return count($this->__items);
    }

    public function getProducts() {
        $products = array();
        foreach($this->__items as $id => $item) {
            $product = $item->product();
            if($product === null) continue;

            $products[$id] = $item->product();
        }

        return $products;
    }

    /**
     * Set products to items.
     * @param  array $products - List of VSProductEntity.
     */
    public function addProducts($products = array()) {
        if(empty($products)) return false;

        foreach($products as $product) {
            if(!isset($this->__items[$product->getId()])) continue;

            $item = $this->__items[$product->getId()];
            $item->setProduct($product);
            foreach($item->subItems() as $subItem) {
                if(!isset($products[$subItem->id()])) continue;

                $subItem->setProduct($products[$subItem->id()]);
            }
        }

        return $this;
    }

    /**
     * Get product ids.
     * @return array - List of product id.
     */
    public function productIds() {
        $productIds = VSArray::keys($this->__items);
        foreach($this->__items as $item) {
            foreach($item->subItems() as $subItem) {
                $productIds[] = $subItem->id();
            }
        }

        return $productIds;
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
     * @param array $productItems - Selected children of bought product.
     * @return VSCartItemEntity
     */
    public function add(VSProductEntity $product, $quantity = 0, $productItems = array()) {
        if(empty($quantity)) return false;

        // If product is already in cart, just increase quantity
        if($item = $this->item($product->getId())) {
            $item->addQuantity($quantity);
        }
        else { // Add new item to cart and its quantity
            $item = new VSCartItemEntity($product->getId(), $quantity);
            $this->__items[$item->id()] = $item;
        }
        // Set product to cart item
        if(empty($item->product())) $item->setProduct($product);

        $items = array();
        foreach($productItems as $productItem) {
            if($subItem = $item->getItem($productItem->getId())) {
                $subItem->addQuantity($quantity);
            }
            else {
                $subItem = new VSCartItemEntity($productItem->getId(), $quantity);
                $item->addItem($subItem);
            }
        }

        if(!empty($items)) $item->addItems($items);

        return $item;
    }

    public function init($data = array()) {
        if(!empty($data['items'])) {
            foreach($data['items'] as $itemId => $quantity) {
                $item = new VSCartItemEntity($itemId, $quantity);
                $this->__items[$item->id()] = $item;
                if(isset($data['subItems'][$item->id()])) {
                    foreach($data['subItems'][$item->id()] as $subItemId => $quantity) {
                        $subItem = new VSCartItemEntity($subItemId, $quantity);
                        $item->addItem($subItem);
                    }
                }
            }
        }

        if(!empty($data['couponCodes'])) {
            foreach($data['couponCodes'] as $couponCodeId => $objectType) {
                $this->__couponCodeData[$couponCodeId] = $objectType;
            }
        }

        if(!empty($data['shipping'])) $this->__shippingData = $data['shipping'];

        return $this;
    }

    /**
     * Get cart mapping data as array.
     * @return array - Cart mapping data.
     */
    public function getMappingData() {
        $data = array();
        // Cart items (products) array
        foreach($this->__items as $item) {
            $data['items'][$item->id()] = $item->quantity();
            foreach($item->subItems() as $subItem) {
                $data['subItems'][$item->id()][$subItem->id()] = $subItem->quantity();
            }
        }

        // Coupon codes array
        if(!empty($this->__couponCodes)) {
            foreach($this->__couponCodes as $couponCode) {
                $data['couponCodes'][$couponCode->getId()] = $couponCode->objectIds();
            }
        }

        return $data;
    }
}
