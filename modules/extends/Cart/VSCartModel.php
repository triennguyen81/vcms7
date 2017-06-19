<?php
/**
 * Class VSCartModel
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once __DIR__ . DS . "VSCartEntity" . PHP_EXT;

class VSCartModel
{
    private static $__instance = null;
    private $__entity          = null;

    const CART = 'vscart';

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        $this->__entity = new VSCartEntity();
        $this->load();
    }

    /**
     * Update cart items' quantity.
     * @param  array(cartItemId => quantity )  $data - Quantity data.
     * @return VSCartEntity - Cart after updated.
     */
    public function update($data = array()) {
        foreach($data as $id => $itemData) {
            $item = $this->__entity->item($id);
            if($item===false) continue;

            if(is_array($itemData)) {
                foreach($itemData as $id => $quantity) {
                    $subItem = $item->getItem($id);
                    if($subItem === false) continue;

                    $subItem->setQuantity($quantity);
                }

                continue;
            }

            $item->setQuantity($itemData);
        }

        $this->save();
        return $this->__entity;
    }

    /**
     * Remove an item in cart.
     * @param  integer $id - Cart item id.
     * @return VSCartItemEntity - Removed cart item.
     */
    public function remove($id = 0, $subId = 0) {
        $item = $this->__entity->removeItem($id, $subId);
        $this->save();

        return $item;
    }

    /**
     * Loading cart from stored session.
     * @return VSCartEntity
     */
    public function load()
    {
        if(VSSetting::s('cart_store_by','session') == 'cookie') {
            $data = VSCookie::get(self::CART);
        }
        else {
            $data = VSSession::get(self::CART);
        }

        $this->__entity->init($data);
        $cart = $this->__entity;
        
        // Pull coupon codes and apply to cart
        $couponCodeData = $cart->couponCodeData();
        if (!empty($couponCodeData)) {
            $modelPromotion           = VSModel::getInstance()->load("Promotion");
            $modelPromotionCouponCode = VSModel::getInstance()->load($modelPromotion, "CouponCode/");
            // Load coupon code
            $couponCodes = $modelPromotionCouponCode->getByIds(VSArray::keys($couponCodeData));
            $modelPromotion->loadForCouponCodes($couponCodes);

            foreach ($couponCodeData as $couponCodeId => $objectData) {
                if(!$couponCodes[$couponCodeId] instanceof VSPromotionCouponCodeEntity) continue;

                $couponCodes[$couponCodeId]->addObjectData($objectData);
                $cart->applyCouponCode($couponCodes[$couponCodeId]);
            }
        }

        return $this->__entity;
    }

    /**
     * Add a product to cart.
     * @param  integer $productId - Product Id.
     * @param  integer $amount    - Amount.
     * @param array $productItems - Selected children of bought product.
     * @return VSCartItemEntity - Added cart item.
     */
    public function add(VSProductEntity $product, $quantity = 1, $productItems = array())
    {
        if (empty($quantity)) {
            return false;
        }

        $item = $this->__entity->add($product, $quantity, $productItems);
        $this->save();

        return $item;
    }

    /**
     * Get VSCartEntity.
     * @return VSCartEntity
     */
    public function get()
    {
        return $this->__entity;
    }

    /**
     * Save cart to session.
     * @return VSCartEntity
     */
    public function save()
    {
        $data = $this->__entity->getMappingData();
        if(VSSetting::s('cart_store_by','session') == 'cookie') {
            $mins = intval(VSSetting::s('cart_store_expired',30*1440)); // 30 days
            VSCookie::set(self::CART, $data, $mins);
        }
        else {
            VSSession::set(self::CART, $data);
        }

        return $this->__entity;
    }

    /**
     * Clear the cart in session.
     */
    public function clear()
    {
        $this->__entity->reset();

        if(VSSetting::s('cart_store_by','session') == 'cookie') {
            VSCookie::destroy(self::CART);
        }
        else {
            if (VSSession::get(self::CART)) {
                return VSSession::forget(self::CART);
            }
        }
    }
}
