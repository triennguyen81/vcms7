<?php
/**
 * Class VSPromotionCouponCodePublicModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodePublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'promotion_coupon_codes';
    protected $_primaryKey  = 'promotion_coupon_codes_id';
    protected $_fieldPrefix = 'promotion_coupon_codes_';

    protected $_tablePromotion  = TABLE_PREFIX . 'promotions';
    protected $_promotionPrefix = "promotions_";

    protected $_tableObject  = TABLE_PREFIX . 'promotion_coupon_codes_objects';
    protected $_objectPrefix = 'promotion_coupon_codes_objects_';

    protected $_tableLog  = TABLE_PREFIX . "promotion_coupon_code_logs";
    protected $_logPrefix = "promotion_coupon_code_logs_";

    protected $_tableLimit  = TABLE_PREFIX . 'promotion_coupon_code_limit';
    protected $_limitPrefix = 'promotion_coupon_code_limit_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    // public function getPrivateCodeByUser(VSUserEntity $user, $limit = 25) {
    //     $sql = "SELECT cc.*,p.*,l.".$this->_logPrefix."id FROM ".$this->_tableName." cc ".
    //         "LEFT JOIN ".$this->_tablePromotion." p ".
    //         "ON cc.".$this->_fieldPrefix."promotion_id=p.".$this->_promotionPrefix."id ".
    //         "RIGHT JOIN ".$this->_tableObject." cco ".
    //         "ON cco.".$this->_objectPrefix."code_id=cc.".$this->_primaryKey." ".
    //         "LEFT JOIN ".$this->_tableLog." l ".
    //         "ON l.".$this->_logPrefix."code_id=cc.".$this->_primaryKey." ".
    //         "AND l.".$this->_logPrefix."user_id=".$user->getId()." ".
    //         "WHERE cco.".$this->_objectPrefix."object_type='User' ".
    //         "AND cco.".$this->_objectPrefix."object_id=".$user->getId()." ".
    //         "AND cc.".$this->_fieldPrefix."type=".VSPromotionCouponCodeType::PRIVATE_CODE." ".
    //         "ORDER BY p.".$this->_promotionPrefix."end";
    //     $data = $this->query($sql);
    //
    //     $couponCodes = array();
    //     $modelPromotion = VSModel::getInstance()->load("Promotion");
    //     foreach($data as $row) {
    //         $couponCode = $this->parseEntity($row);
    //         $promotion = $modelPromotion->parseEntity($row);
    //         $couponCode->addParent($promotion);
    //         $couponCodes[$couponCode->getId()] = $couponCode;
    //
    //         if(!empty($row[$this->_logPrefix.'id'])) $couponCode->addUsedUserId($user->getId());
    //     }
    //
    //     return $couponCodes;
    // }

    /**
     * Log user's transaction that using coupon code.
     * @param  VSUserEntity  $user
     * @param  VSOrderEntity $order
     * @return boolen - true if success.
     */
    public function log(VSUserEntity $user, VSOrderEntity $order)
    {
        $modelCouponCodeLog  = VSModel::getInstance()->load($this, 'CouponCodeLog');
        $couponCodeLogPrefix = $modelCouponCodeLog->getFieldPrefix();

        $modelCouponCodeLimit = VSModel::getInstance()->load($this, 'CouponCodeLimit');

        $this->start();
        // Get applied coupon code
        $promotionHandler = VSPromotionHandler::getInstance();
        $promotion        = $promotionHandler->getInputCouponCode();
        if (false === $promotion) {
            return true;
        }

        $couponCode = $promotion->typeEntity();
        if (!$couponCode instanceof VSPromotionCouponCodeEntity) {
            return true;
        }

        $data = array(
            'user_id'  => $user->getId(),
            'order_id' => $order->getId(),
        );

        $lang            = VSLanguagePublic::getInstance();
        $logFormat       = $lang->t('promotion_coupon_code_log', '%s sử dụng %s (%s) cho giao dịch số #%s');
        $data['code_id'] = $couponCode->getId();
        $data['message'] = sprintf($logFormat,
            $user->getName(),
            $lang->t('promotion_coupon_code_type_' . $couponCode->getType(), VSPromotionCouponCodeType::TYPE[$couponCode->getType()]),
            $couponCode->getCode(),
            $order->getId()
        );
        $modelCouponCodeLog->add($data);

        if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            return true;
        }
//continue;

        $modelCouponCodeLimit->increaseUsedQuantity($couponCode);

        return true;
    }

    // public function getItem($id = 0, $reload=false) {
    //     $couponCode = parent::getItem($id,$reload);
    //     // Get promotion
    //     $modelPromotion = VSModel::getInstance()->load("Promotion");
    //     $promotion = $modelPromotion->getItem($couponCode->getPromotionId());
    //     $couponCode->addParent($promotion);
    //
    //     $data = $this->get(array(),array(
    //         $this->_objectPrefix."code_id"  => $couponCode->getId()
    //     ),"", $this->_tableObject);
    //
    //     foreach($data as $row) {
    //         $couponCode->addObjectId($row[$this->_objectPrefix.'object_type'],$row[$this->_objectPrefix.'object_id']);
    //     }
    //
    //     return $couponCode;
    // }

    /**
     * Load limit configuration for public coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     * @return VSPromotionCouponCodeEntity
     */
    public function loadLimit(VSPromotionCouponCodeEntity $couponCode)
    {
        // Just return if this coupon code is private, no need to load others
        if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            return $couponCode;
        }

        // Get limited quantity
        $data = $this->get(array(), array(
            $this->_limitPrefix . 'code_id' => $couponCode->getId(),
        ), '', $this->_tableLimit);

        if (empty($data)) {
            return $couponCode;
        }

        $limitData = current($data);
        $couponCode->setLimit($limitData[$this->_limitPrefix . 'limit']);
        $couponCode->setUsedQuantity($limitData[$this->_limitPrefix . 'used_quantity']);

        return $couponCode;
    }

    // public function getAll()
    // {
    //     $elements = array();
    //
    //     $elements['order'] = $this->_fieldPrefix . 'id DESC';
    //
    //     $data     = $this->getPaging($elements);
    //
    //     $codes = array();
    //     foreach ($data as $v) {
    //         $item                         = clone $this->_entity->init($v);
    //         $this->_items[$item->getId()] = $codes[$item->getId()] = $item;
    //     }
    //     return $codes;
    // }

    /**
     * Load coupon code for a prommotion.
     * @param  VSPromotionEntity $promotion
     */
    public function getByPromotion(VSPromotionEntity $promotion)
    {
        if ($promotion->getType() != VSPromotionType::COUPON_CODE) {
            return;
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix . "promotion_id" => $promotion->getId(),
        ));

        $couponCode = $this->parseEntity(current($data));
        $promotion->setTypeEntity($couponCode);
        // Just return if this coupon code is private, no need to load others
        if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            return $couponCode;
        }
        // Get limited quantity
        $data = $this->get(array(), array(
            $this->_limitPrefix . 'code_id' => $couponCode->getId(),
        ), '', $this->_tableLimit);

        if (empty($data)) {
            return $couponCode;
        }

        $limitData = current($data);
        $couponCode->setLimit($limitData[$this->_limitPrefix . 'limit']);
        $couponCode->setUsedQuantity($limitData[$this->_limitPrefix . 'used_quantity']);

        return $couponCode;
    }

    public function getObjectIds($codeId = 0, $object = '')
    {
        if (empty($object)) {
            return array();
        }

        if (empty($codeId)) {
            return array();
        }

        $moduleName = VSModule::parseModuleName($object);

        if (is_array($codeId)) {
            $sql = 'SELECT * FROM ' . $this->_tableObject . ' ' .
            'WHERE ' . $this->_objectPrefix . 'code_id IN (' . implode(',', $codeId) . ') ' .
            'AND ' . $this->_objectPrefix . 'object_type =' . $this->doQuote($moduleName);
            $data = $this->query($sql);
        } else {
            $data = $this->get(array(),
                array(
                    $this->_objectPrefix . 'code_id'     => $codeId,
                    $this->_objectPrefix . 'object_type' => $moduleName,
                ),
                '', $this->_tableObject
            );
        }

        $list = array();

        foreach ($data as $v) {
            $list[] = $v[$this->_objectPrefix . 'object_id'];
        }

        return $list;
    }
}
