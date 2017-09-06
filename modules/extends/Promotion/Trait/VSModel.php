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
    protected $_tableDiscountProduct  = TABLE_PREFIX . 'promotions_discount_products';
    protected $_discountProductPrefix = 'promotions_discount_products_';

    protected $_tableProductQuantities  = TABLE_PREFIX . 'promotions_products_quantities';
    protected $_productQuantitiesPrefix = 'promotions_products_quantities_';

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
     * Load products for a coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     */
    public function loadProducts(VSPromotionEntity $promotion)
    {
        $productPrefix = 'products_';
        $sql           = 'SELECT p.* FROM ' . TABLE_PREFIX . 'products p ' .
        'LEFT JOIN ' . $this->_tableObject . ' cco ' .
        'ON p.' . $productPrefix . 'id=cco.' . $this->_objectPrefix . 'object_id ' .
        'WHERE cco.' . $this->_objectPrefix . 'promotion_id=? ' .
        'AND cco.' . $this->_objectPrefix . 'object_type=?';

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
