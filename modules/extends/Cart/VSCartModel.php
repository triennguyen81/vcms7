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

class VSCartModel {
    private static $__instance = null;
    private $__entity = null;

    const CART                 = 'vscart';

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
     * Loading cart from stored session.
     * @return VSCartEntity
     */
    public function load() {
        $data = VSSession::get(self::CART);
        $this->__entity->init($data);

        return $this->__entity;
    }

    /**
     * Add a product to cart.
     * @param  integer $productId - Product Id.
     * @param  integer $amount    - Amount.
     */
    public function add(VSProductEntity $product, $quantity = 1) {
        if(empty($quantity)) return false;

        $item = $this->__entity->add($product, $quantity);
        $this->save();

        return $item;
    }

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
        VSSession::set(self::CART, $data);

        return $this->__entity;
    }

    public static function clear()
    {
        if (VSSession::get(self::CART)) {
            return VSSession::forget(self::CART);
        }
    }
}
