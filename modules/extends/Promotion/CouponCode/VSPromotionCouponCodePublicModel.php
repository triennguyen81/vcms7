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
    protected $_tableName  = TABLE_PREFIX . 'promotion_coupon_codes';
    protected $_primaryKey = 'promotion_coupon_codes_id';
    protected $_fieldPrefix    = 'promotion_coupon_codes_';

    protected $_tablePromotion = TABLE_PREFIX . 'promotions';
    protected $_promotionPrefix = "promotions_";

    protected $_tableLog = TABLE_PREFIX."promotion_coupon_code_logs";
    protected $_logPrefix = "promotion_coupon_code_logs_";

    protected $_tableLimit = TABLE_PREFIX.'promotion_coupon_code_limit';
    protected $_limitPrefix = 'promotion_coupon_code_limit_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Validate and apply coupon code to cart.
     * @param  string $code
     * @throws VSUnauthenticatedUserException - When user not logged in and using private code.
     * @throws VSInvalidCouponCodeException - when coupon code validate fail.
     * @return VSPromotionCouponCodeEntity
     */
    public function apply($code = "") {
        // Empty coupon code
        if (empty($code)) {
            throw new VSInvalidCouponCodeException("Bạn phải nhập vào mã khuyến mãi",'promotion_coupon_code_empty');
        }

        // Get coupon code
        $couponCode = $this->getByCode($code);
        // Coupon code does not exist
        if ($couponCode === false) {
            throw new VSInvalidCouponCodeException("Mã khuyến mãi bạn nhập vào không đúng",'promotion_coupon_code_wrong');
        }

        if(!empty($couponCode->getLimit())
        && $couponCode->getType() == VSPromotionCouponCodeType::PUBLIC_CODE
        && $couponCode->getLimit() == $couponCode->getUsedQuantity()) {
            throw new VSInvalidCouponCodeException(
                "Mã khuyến mãi mà bạn nhập vào đã vượt quá số lần sử dụng cho phép",
                'promotion_coupon_code_over_limit'
            );
        }

        // User must login to for once coupon code
        $modelUser = VSModel::getInstance()->load("User");
        $user = $modelUser->getLoggedIn();
        if(false === $user) {
            throw new VSUnauthenticatedUserException(
                "Bạn cần phải đăng nhập để sử dụng mã khuyến mãi mà bạn đã nhập",
                'promotion_require_login'
            );
        }

        // Check valid time
        $modelPromotion = VSModel::getInstance()->load("Promotion");
        $promotion = $modelPromotion->getByCouponCode($couponCode);
        if($promotion->getStatus() == 0) {
            throw new VSInvalidCouponCodeException(
                "Mã khuyến mãi mà bạn sử dụng không hoạt động",
                'promotion_coupon_code_disabled'
            );
        }

        // Check if coupon code is for current user
        if($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            if(!$promotion->hasUser($user)) {
                throw new VSInvalidCouponCodeException(
                    "Mã khuyến mãi mà bạn nhập không trùng khớp với mã mà bạn được cấp",
                    'promotion_coupon_code_no_user'
                );
            }
        }

        $isValid = $promotion->isValidNow();
        if($isValid !== true) {
            if($isValid == 1) {
                throw new VSInvalidCouponCodeException(
                    "Chương trình khuyến mãi với mã bạn nhập vào chưa đến. Thời gian áp dụng khuyến mãi bắt đầu từ lúc %s.",
                    'promotion_not_come', $promotion->start()->format('d/m/Y H:i')
                );
            }
            if($isValid == 2) {
                throw new VSInvalidCouponCodeException(
                    "Chương trình khuyến mãi với mã bạn nhập vào đã hết hạn. Thời gian kết thúc chương trình từ lúc %s.",
                    'promotion_expired', $promotion->end()->format('d/m/Y H:i')
                );
            }
        }

        // Check coupon code log
        $modelCouponCodeLog = VSModel::getInstance()->load($this, "CouponCodeLog");
        if($modelCouponCodeLog->hasUsedByUser($couponCode, $user)) {
            throw new VSInvalidCouponCodeException(
                "Bạn đã sử dụng mã khuyến mãi %s với các giao dịch khác. Mỗi mã khuyến mãi chỉ được sử dụng 1 lần duy nhất cho 1 đơn hàng",
                'promotion_coupon_code_used', $couponCode->getCode()
            );
        }

        // Getting cart to validate if cart total meet the minimum value
        $modelCart = VSModel::getInstance()->load("Cart");
        $cart = $modelCart->get();

        // Load products to cart
        $modelProduct = VSModel::getInstance()->load("Product");
        $products = $modelProduct->getByIds($cart->productIds());
        $modelUserGroupPrice = VSModel::getInstance()->load($modelProduct,"UserGroupPrice");
        $modelUserGroupPrice->loadForProducts($products);
        $cart->addProducts($products);

        $language = VSLanguagePublic::getInstance();
        $minValueText = number_format($promotion->getMinValue())." ".$language->t('global_currency','VNĐ');
        if($cart->total() < $promotion->getMinValue()) {
            throw new VSInvalidCouponCodeException(
                "Giá trị đơn hàng chưa đủ điều kiện áp dụng mã khuyến mãi %s. Để áp dụng mã này, đơn hàng của bạn phải có giá trị tối thiểu %s.",
                'promotion_min_value_not_meet', $code, $minValueText
            );
        }

        VSPromotionHandler::getInstance()->addInputCouponCodePromotion($promotion);
        $modelCart->save();

        return $couponCode;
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
     * @param  VSCartEntity  $cart
     * @return boolen - true if success.
     */
    public function log(VSUserEntity $user, VSOrderEntity $order, VSCartEntity $cart) {
        $modelCouponCodeLog = VSModel::getInstance()->load($this,"CouponCodeLog");
        $couponCodeLogPrefix = $modelCouponCodeLog->getFieldPrefix();

        $modelCouponCodeLimit = VSModel::getInstance()->load($this, "CouponCodeLimit");

        $this->start();
        // Get applied coupon code
        $promotionHandler = VSPromotionHandler::getInstance();
        $couponCode = $promotionHandler->getInputCouponCode();
        if(false === $couponCode) {
            return true;
        }
        // Remove input coupon code
        $promotionHandler->removeInputCouponCode();

        $data = array(
            'user_id' => $user->getId(),
            'order_id' => $order->getId()
        );

        $lang = VSLanguagePublic::getInstance();
        $logFormat = $lang->t('promotion_coupon_code_log','%s sử dụng %s (%s) cho giao dịch số #%s');
        // foreach($couponCodes as $couponCode) {
            $data['code_id'] = $couponCode->getId();
            $data['message'] = sprintf($logFormat,
                $user->getName(),
                $lang->t('promotion_coupon_code_type_'.$couponCode->getType(),VSPromotionCouponCodeType::TYPE[$couponCode->getType()]),
                $couponCode->getCode(),
                $order->getId()
            );
            $modelCouponCodeLog->add($data);

            if($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) return true;//continue;

            $modelCouponCodeLimit->increaseUsedQuantity($couponCode);
        // }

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
     * Get coupon code by code.
     * @param  string $code
     * @return VSPromotionCouponCodeEntity
     */
    public function getByCode($code = "") {
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'code' => $code
        ));

        if(empty($data)) return false;

        $couponCode = $this->parseEntity(current($data));
        // Just return if this coupon code is private, no need to load others
        if($couponCode->getType()==VSPromotionCouponCodeType::PRIVATE_CODE) {
            return $couponCode;
        }
        // Get limited quantity
        $data = $this->get(array(),array(
            $this->_limitPrefix.'code_id' => $couponCode->getId()
        ), '', $this->_tableLimit);

        if(empty($data)) return $couponCode;
        $limitData = current($data);
        $couponCode->setLimit($limitData[$this->_limitPrefix.'limit']);
        $couponCode->setUsedQuantity($limitData[$this->_limitPrefix.'used_quantity']);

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
    public function getByPromotion(VSPromotionEntity $promotion) {
        if($promotion->getType() != VSPromotionType::COUPON_CODE) return;

        $data = $this->get(array(),array(
            $this->_fieldPrefix."promotion_id" => $promotion->getId()
        ));

        $couponCode = $this->parseEntity(current($data));
        $promotion->setTypeEntity($couponCode);
        // Just return if this coupon code is private, no need to load others
        if($couponCode->getType()==VSPromotionCouponCodeType::PRIVATE_CODE) {
            return $couponCode;
        }
        // Get limited quantity
        $data = $this->get(array(),array(
            $this->_limitPrefix.'code_id' => $couponCode->getId()
        ), '', $this->_tableLimit);

        if(empty($data)) return $couponCode;
        $limitData = current($data);
        $couponCode->setLimit($limitData[$this->_limitPrefix.'limit']);
        $couponCode->setUsedQuantity($limitData[$this->_limitPrefix.'used_quantity']);

        return $couponCode;
    }
}
