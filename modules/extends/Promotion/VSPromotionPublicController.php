<?php
/**
 * Class VSPromotionPublicController
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionPublicController extends VSControllerBackend
{
    private static $__instance = null;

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
        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);
        $this->modelCouponCode = VSModel::getInstance()->load($this->model,'CouponCode');

        $this->modelProduct = VSModel::getInstance()->load('Product');
        $this->modelFile     = VSFile::getInstance();
    }

    /**
     * List all products that have promotion.
     */
    public function products() {
        
    }
}
