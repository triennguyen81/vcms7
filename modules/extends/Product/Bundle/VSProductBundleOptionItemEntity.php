<?php
/**
 * Class VSProductBundleOptionItemEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSProductBundleOptionItemEntity extends VSEntity
{
    private static $__instance     = null;
    /**
     * Product of bundle item.
     * @var VSProductEntity
     */
    private $__product = null;

    /**
     * Get product.
     * @return VSProductEntity
     */
    public function getProduct() {
        return $this->__product;
    }

    /**
     * Set the product to option item
     * @param  VSProductEntity $product - Product to set.
     */
    public function setProduct(VSProductEntity $product) {
        if($product->getType() != VSProductType::SIMPLE
        && $product->getType() != VSProductType::VIRTUAL)
        throw new VSExeption("Only simple or virtual product can be product bundle option item");

        $this->__product = $product;
    }
    /**
     * GetInstance
     * @return $__instance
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
    }
}
