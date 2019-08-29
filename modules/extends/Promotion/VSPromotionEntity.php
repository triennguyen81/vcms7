<?php
/**
 * Class VSPromotionEntity
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'VSPromotionTypeEntity' . PHP_EXT;

class VSPromotionEntity extends VSEntity
{
    private $__typeEntity = null;
    private $__start      = null;
    private $__end        = null;

    private $__products           = [];
    private $__productsQuantities = [];
    private $__users              = [];

    public function discount(VSProductEntity $product) {
        if ($this->getValueType() == VSPromotionValueType::FIXED) {
            return $this->getValue();
        }

        return $product->sellPrice() * $this->getValue()/100;
    }
    /**
     * Parse a price with apllied coupon code.
     * @param  integer $price - Price to parse.
     * @return float - Parsed price.
     */
    public function parsePrice($price = 0)
    {
        if ($this->getValueType() == VSPromotionValueType::FIXED) {
            $price = $price - $this->getValue();
            return $price;
        }

        $price = $price * (100 - $this->getValue()) / 100;

        return $price;
    }

    public function hasUser(VSUserEntity $user)
    {
        return isset($this->__users[$user->getId()]);
    }

    public function users()
    {
        return $this->__users;
    }

    public function addUsers($users = [])
    {
        $this->__users += $users;
    }

    public function addUser(VSUserEntity $user)
    {
        $this->__users[$user->getId()] = $user;
    }

    public function hasProduct(VSProductEntity $product)
    {
        // Excluding type
        if ($this->getProductListType()) {
            return !isset($this->__products[$product->getId()]);
        }

        return isset($this->__products[$product->getId()]);
    }

    public function productIds()
    {
        return VSArray::keys($this->__products);
    }

    public function products()
    {
        return $this->__products;
    }

    public function productsQuantities()
    {
        return $this->__productsQuantities;
    }

    public function addProductsQuantities($productsQuantities = [])
    {
        if (VSArray::valid($productsQuantities)) {
            $this->__productsQuantities = $productsQuantities;
        }
    }

    public function addProducts($products = [])
    {
        $this->__products += $products;
    }

    public function addProduct(VSProductEntity $product)
    {
        $this->__products[$product->getId()] = $product;
    }

    public function hasProductId($productId = 0)
    {
        return isset($this->__products[$productId]);
    }

    public function start()
    {
        if (empty($this->__start)) {
            $this->__start = VSDateTime::createFromFormat('Y-m-d H:i:s', $this->getStart());
        }

        return $this->__start;
    }

    public function end()
    {
        if (empty($this->__end)) {
            $this->__end = VSDateTime::createFromFormat('Y-m-d H:i:s', $this->getEnd());
        }

        return $this->__end;
    }

    /**
     * Check if promotion is expired.
     * @return boolean
     */
    public function isValidNow()
    {
        $currentTime = VSDateTime::create();
        // Promotion is not come yet
        if ($currentTime->isEarlier($this->start())) {
            return 1;
        }
        // Promotion is expire
        if ($this->getEnd() != '0000-00-00 00:00:00' && $currentTime->isLater($this->end())) {
            return 2;
        }

        return true;
    }

    public function typeEntity()
    {
        return $this->__typeEntity;
    }

    public function setTypeEntity(VSPromotionTypeEntity $typeEntity)
    {
        $this->__typeEntity = $typeEntity;
    }

    public function __construct()
    {
    }
}
