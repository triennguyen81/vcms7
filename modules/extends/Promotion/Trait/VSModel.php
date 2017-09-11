<?php
/**
 * Class VSPromotionModelTrait
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

trait VSPromotionModelTrait
{

    protected $_tableObject  = TABLE_PREFIX . 'promotions_objects';
    protected $_objectPrefix = 'promotions_objects_';

    protected $_tableCouponCode  = TABLE_PREFIX . 'promotion_coupon_codes';
    protected $_couponCodePrefix = 'promotion_coupon_codes_';

    protected $_tableProduct  = TABLE_PREFIX . 'products';
    protected $_productPrefix = 'products_';

    protected $_tableLog  = TABLE_PREFIX . 'promotion_logs';
    protected $_logPrefix = 'promotion_logs_';

    protected $_tableLimit  = TABLE_PREFIX . 'promotion_coupon_code_limit';
    protected $_limitPrefix = 'promotion_coupon_code_limit_';

    protected $_tableDiscountProduct  = TABLE_PREFIX . 'promotions_discount_products';
    protected $_discountProductPrefix = 'promotions_discount_products_';

    protected $_tableProductQuantities  = TABLE_PREFIX . 'promotions_products_quantities';
    protected $_productQuantitiesPrefix = 'promotions_products_quantities_';

    protected $_promotions = array();

    private $__modelCouponCode = null;
    private $__modelQuantity   = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity           = VSEntity::getInstance()->load($this, 'VSPromotionEntity');
        $this->__modelCouponCode = VSModel::getInstance()->load($this, "CouponCode/");
        $this->__modelQuantity   = VSModel::getInstance()->load($this, "Quantity/");
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    /*public static function getInstance()
    {
    if (null === self::$__instance) {
    self::$__instance = new self();
    }

    return self::$__instance;
    }*/

    /**
     * Get promotion by id.
     * @param  integer $id
     * @param  boolean $reload [description]
     * @return VSPromotionEntity
     */
    public function getItem($id = 0, $reload = false)
    {
        $promotion = parent::getItem($id, $reload);

        $typeEntity = $this->getTypeEntity($promotion);
        if (false !== $typeEntity) {
            $promotion->setTypeEntity($typeEntity);
        }

        if ($promotion->getType() == VSPromotionType::COUPON_CODE
            && $promotion->typeEntity()->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            $this->loadUsers($promotion);
        }

        if ($promotion->getType() == VSPromotionType::PRODUCT_GROUP) {
            $this->loadProductsQuantities($promotion);
        }

        $this->loadProducts($promotion);

        return $promotion;
    }

    public function getTypeEntity(VSPromotionEntity $promotion)
    {
        $typeEntity = null;
        switch ($promotion->getType()) {
            case VSPromotionType::COUPON_CODE:
                $typeEntity = $this->__modelCouponCode->getByPromotion($promotion);
                break;

            case VSPromotionType::PRODUCT_GROUP:
            case VSPromotionType::QUANTITY:
                $typeEntity = $this->__modelQuantity->getByPromotion($promotion);
                break;
        }

        if (!$typeEntity instanceof VSPromotionTypeEntity) {
            return false;
        }

        return $typeEntity;
    }

    /**
     * Get earning coin promotion by logs
     * @param  integer $orderId order id
     * @return array of VSPromtionEntity
     */
    public function getEarnCoinPromotionsByLog($orderId = 0)
    {
        if (empty($orderId)) {
            VSDebug::logError(__CLASS__ . ':' . __METHOD__ . ': order id is empty');
            return array();
        }

        $sql = 'SELECT promo.*  FROM ' . $this->_tableName . ' promo' .
        ' LEFT JOIN ' . $this->_tableLog .
        ' ON promo.' . $this->_fieldPrefix . 'id=' . $this->_logPrefix . 'promotion_id ' .
        ' WHERE promo.' . $this->_fieldPrefix . 'type=' . VSPromotionType::EARN_COIN .
        ' AND ' . $this->_logPrefix . 'order_id=' . intval($orderId);
        $data = $this->query($sql);

        if (empty($data)) {
            return array();
        }

        $promotions = $this->parseEntities($data);
        $promotion  = current($promotions);

        // Load products for earning coin promotion
        $this->loadProducts($promotions[$promotion->getId()]);

        return $promotions;
    }

    /**
     * Load products for a coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     */
    public function loadProducts(VSPromotionEntity $promotion)
    {
        $productPrefix = 'products_';
        $sql           = 'SELECT * FROM ' . $this->_tableProduct .
        ' LEFT JOIN ' . $this->_tableObject .
        ' ON ' . $this->_productPrefix . 'id=' . $this->_objectPrefix . 'object_id' .
        ' WHERE ' . $this->_objectPrefix . 'promotion_id = ?' .
        ' AND ' . $this->_objectPrefix . 'object_type = ?';

        $data = $this->query($sql, array($promotion->getId(), 'Product'));

        $modelProduct = VSModel::getInstance()->load('Product');
        foreach ($data as $row) {
            $product = $modelProduct->parseEntity($row);
            $promotion->addProduct($product);
        }
    }

    /**
     * Load products quantities for a promotion.
     * @param  VSPromotionEntity $promotion
     */
    public function loadProductsQuantities(VSPromotionEntity $promotion)
    {
        $list = array();
        $data = $this->get(
            array(
                $this->_productQuantitiesPrefix . 'product_id',
                $this->_productQuantitiesPrefix . 'quantity',
            ),
            array(
                $this->_productQuantitiesPrefix . 'promotion_id' => $promotion->getId(),
            ),
            '', $this->_tableProductQuantities
        );

        foreach ($data as $v) {
            $list[$v[$this->_productQuantitiesPrefix . 'product_id']] = $v[$this->_productQuantitiesPrefix . 'quantity'];
        }

        $promotion->addProductsQuantities($list);
    }

    /**
     * Load products for a promotion
     * @param  VSPromotionCouponCodeEntity $couponCode
     */
    public function loadUsers(VSPromotionEntity $promotion)
    {
        $userPrefix = 'users_';
        $sql        = 'SELECT u.* FROM ' . TABLE_PREFIX . 'users u ' .
        'LEFT JOIN ' . $this->_tableObject . ' cco ' .
        'ON u.' . $userPrefix . 'id=cco.' . $this->_objectPrefix . 'object_id ' .
        'WHERE cco.' . $this->_objectPrefix . 'promotion_id=? ' .
        'AND cco.' . $this->_objectPrefix . 'object_type=? ' .
            'ORDER BY u.' . $userPrefix . 'first_name,u.' . $userPrefix . 'last_name';

        $data = $this->query($sql, array($promotion->getId(), 'User'));

        $modelUser = VSModel::getInstance()->load("User");
        foreach ($data as $row) {
            $user = $modelUser->parseEntity($row);
            $promotion->addUser($user);
        }
    }

    /**
     * Get discount product of promotion
     * @param  integer $promotionId promotion id
     * @return ProductEntity|Boolean
     */
    public function getDiscountProduct($promotionId = 0)
    {
        $promotion = $this->getItem($promotionId);

        if ($promotion) {
            $data = $this->get(
                array(),
                array($this->_discountProductPrefix . 'promotion_id' => $promotion->getId()),
                '', $this->_tableDiscountProduct
            );

            if (empty($data)) {
                return false;
            }

            $productModel = VSModel::getInstance()->load('Product');
            $data         = current($data);

            return $productModel->getItem($data[$this->_discountProductPrefix . 'product_id']);
        }

        return false;
    }
}
