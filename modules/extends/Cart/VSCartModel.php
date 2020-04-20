<?php
/**
 * Class VSCartModel
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'VSCartEntity' . PHP_EXT;
VSEvent::load('Cart');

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
     * @param  [cartItemId => quantity ]  $data - Quantity data.
     * @return VSCartEntity - Cart after updated.
     */
    public function update($data = [])
    {
        foreach ($data as $id => $itemData) {
            $item = $this->__entity->item($id);
            if (false === $item) {
                continue;
            }
            // If item data is array then it's sub item
            if (VSArray::valid($itemData)) {
                $totalQuantity = 0;
                foreach ($itemData as $id => $quantity) {
                    $subItem = $item->getItem($id);
                    if (false === $subItem) {
                        continue;
                    }

                    $subItem->setQuantity($quantity);
                    
                    $totalQuantity += $quantity;
                }
                // Item has sub then it's quantity is total of all sub items's quantity
                $item->setQuantity($totalQuantity);
                continue;
            }

            if (intval(VSSetting::s('cart_quantity_product_limit', 20)) > 0
            && $itemData > VSSetting::s('cart_quantity_product_limit', 20)) {
                VSAlert::setError(VSLanguagePublic::getInstance()->t(
                    'cart_add_quantity_over_limit',
                    'Bạn đã mua quá số lượng cho phép của mỗi sản phẩm trong một đơn hàng. Số lượng được điều chỉnh thành số lượng tối đa cho phép.'
                ));
                $itemData = VSSetting::s('cart_quantity_product_limit', 20);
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
    public function remove($id = 0, $subId = 0)
    {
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
        if (VSSetting::s('cart_store_by', 'session') == 'cookie') {
            $data = VSCookie::get(self::CART);
        } else {
            $data = VSSession::get(self::CART);
        }

        $this->__entity->init($data);

        return $this->__entity;
    }

    /**
     * Add a product to cart.
     * @param  integer $productId - Product Id.
     * @param  integer $amount    - Amount.
     * @param array $productItems - Selected children of bought product.
     * @return VSCartItemEntity - Added cart item.
     */
    public function add(VSProductEntity $product, $quantity = 1, $productItems = [])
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
        if (VSSetting::s('cart_store_by', 'session') == 'cookie') {
            $mins = intval(VSSetting::s('cart_store_expired', 30 * 1440)); // 30 days
            VSCookie::set(self::CART, $data, $mins);
        } else {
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

        if (VSSetting::s('cart_store_by', 'session') == 'cookie') {
            VSCookie::destroy(self::CART);
        } else {
            if (VSSession::get(self::CART)) {
                return VSSession::forget(self::CART);
            }
        }
    }
}
