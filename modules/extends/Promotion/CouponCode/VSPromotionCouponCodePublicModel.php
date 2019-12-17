<?php
/**
 * Class VSPromotionCouponCodePublicModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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
    protected $_prefixObject = 'promotion_coupon_codes_objects_';

    protected $_tableLog  = TABLE_PREFIX . "promotion_coupon_code_logs";
    protected $_logPrefix = "promotion_coupon_code_logs_";

    protected $_tableLimit  = TABLE_PREFIX . 'promotion_coupon_code_limit';
    protected $_limitPrefix = 'promotion_coupon_code_limit_';

    public function privateTypeValidate(VSPromotionCouponCodeEntity $code)
    {
        // User must login to for once coupon code
        $modelUser = VSModel::load('User');
        $user      = $modelUser->getLoggedIn();
        if (null === $user) {
            throw new VSUnauthenticatedUserException(
                'Bạn cần phải đăng nhập để sử dụng mã khuyến mãi mà bạn đã nhập',
                'promotion_require_login'
            );
        }

        // Check if coupon code is for current user
        if ($code->getType() == VSPromotionCouponCodeType::PRIVATE_CODE
            && !$code->promotion()->hasUser($user)) {
            throw new VSInvalidCouponCodeException(
                'Mã khuyến mãi mà bạn nhập không trùng khớp với mã mà bạn được cấp',
                'promotion_coupon_code_no_user'
            );
        }

        // Check coupon code log
        $modelCouponCodeLog = VSModel::load($this, 'CouponCodeLog');
        if ($modelCouponCodeLog->hasUsedByUser($code, $user)) {
            throw new VSInvalidCouponCodeException(
                'Bạn đã sử dụng mã khuyến mãi <b>%s</b> với các giao dịch khác. Mỗi mã khuyến mãi chỉ được sử dụng 1 lần duy nhất cho 1 đơn hàng',
                'promotion_coupon_code_used', $code->getCode()
            );
        }
    }

    /**
     * Validate coupon code when applying it to cart.
     * @see VSPromotionCouponCodeType for more specs.
     * @param  VSPromotionCouponCodeEntity $code - Coupon code to validate.
     * @throws VSInvalidCouponCodeException
     */
    public function publicTypeValidate(VSPromotionCouponCodeEntity $code)
    {
        // Check limit
        $this->loadLimit($code);
        if (!empty($code->getLimit()) && $code->getLimit() == $code->getUsedQuantity()) {
            throw new VSInvalidCouponCodeException(
                'Mã khuyến mãi mà bạn nhập vào đã vượt quá số lần sử dụng cho phép',
                'promotion_coupon_code_over_limit'
            );
        }

        // $collaboratorIds = $this->modelCouponCode->getObjectIds($couponCode->getId(), 'Collaborator');
        // if (empty($collaboratorIds)) {
        //     throw new VSInvalidCouponCodeException('Mã khuyến mãi %s chưa được kích hoạt sử dụng', 'promotion_multi_code_not_linked_collaborator', $couponCode->getCode());
        // }
        //
        // // Check limit if coupon code is multi code
        // if (!empty($couponCode->getLimit()) && $couponCode->getLimit() == $modelCouponCodeLog->countCodeUsedByUser($couponCode->getId(), $user->getId())) {
        //     throw new VSInvalidCouponCodeException(
        //         'Mã khuyến mãi mà bạn nhập vào đã vượt quá số lần sử dụng cho phép',
        //         'promotion_coupon_code_over_limit'
        //     );
        // }
    }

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
    //         "ON cco.".$this->_prefixObject."code_id=cc.".$this->_primaryKey." ".
    //         "LEFT JOIN ".$this->_tableLog." l ".
    //         "ON l.".$this->_logPrefix."code_id=cc.".$this->_primaryKey." ".
    //         "AND l.".$this->_logPrefix."user_id=".$user->getId()." ".
    //         "WHERE cco.".$this->_prefixObject."object_type='User' ".
    //         "AND cco.".$this->_prefixObject."object_id=".$user->getId()." ".
    //         "AND cc.".$this->_fieldPrefix."type=".VSPromotionCouponCodeType::PRIVATE_CODE." ".
    //         "ORDER BY p.".$this->_promotionPrefix."end";
    //     $data = $this->query($sql);
    //
    //     $couponCodes = [];
    //     $modelPromotion = VSModel::load("Promotion");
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
    public function log(VSUserEntity $user = null, VSOrderEntity $order)
    {
        $modelCouponCodeLog  = VSModel::load($this, 'CouponCodeLog');
        $couponCodeLogPrefix = $modelCouponCodeLog->getFieldPrefix();

        $modelCouponCodeLimit = VSModel::load($this, 'CouponCodeLimit');

        // Get applied coupon code
        $promotionHandler = VSPromotionHandler::getInstance();
        $lang             = VSLanguagePublic::getInstance();
        $logFormat        = $lang->t('promotion_coupon_code_log', '%s sử dụng %s (%s) cho giao dịch số #%s');
        foreach ($promotionHandler->getAllApplyingCouponCodes() as $promotion) {
            $couponCode = $promotion->typeEntity();
            if (!$couponCode instanceof VSPromotionCouponCodeEntity) {
                continue;
            }

            $data = [
                'user_id'  => null === $user?0:$user->getId(),
                'order_id' => $order->getId(),
            ];

            $data['code_id'] = $couponCode->getId();
            $data['message'] = VSString::format($logFormat,
                null === $user?'Unregistered user':$user->getName(),
                $lang->t('promotion_coupon_code_type_' . $couponCode->getType(), VSPromotionCouponCodeType::TYPE[$couponCode->getType()]),
                $couponCode->getCode(),
                $order->getId()
            );

            $modelCouponCodeLog->add($data);

            if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
                continue;
            }

            $modelCouponCodeLimit->increaseUsedQuantity($couponCode);
        }

        return true;
    }

    // public function getItem($id = 0, $reload=false) {
    //     $couponCode = parent::getItem($id,$reload);
    //     // Get promotion
    //     $modelPromotion = VSModel::load("Promotion");
    //     $promotion = $modelPromotion->getItem($couponCode->getPromotionId());
    //     $couponCode->addParent($promotion);
    //
    //     $data = $this->get([],array(
    //         $this->_prefixObject."code_id"  => $couponCode->getId()
    //     ),"", $this->_tableObject);
    //
    //     foreach($data as $row) {
    //         $couponCode->addObjectId($row[$this->_prefixObject.'object_type'],$row[$this->_prefixObject.'object_id']);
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
        $data = $this->get([], array(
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
    //     $elements = [];
    //
    //     $elements['order'] = $this->_fieldPrefix . 'id DESC';
    //
    //     $data     = $this->getPagingData($elements);
    //
    //     $codes = [];
    //     foreach ($data as $v) {
    //         $item                         = clone $this->_entity->init($v);
    //         $this->_items[$item->getId()] = $codes[$item->getId()] = $item;
    //     }
    //     return $codes;
    // }

    public function loadByPromotions($promotions = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'promotion_id IN (' . VSString::implode(',', VSArray::parseInt(VSArray::keys($promotions))) . ')';
        $data = $this->query($sql);

        $couponCodes = [];
        foreach ($data as $row) {
            $couponCode = $this->parseEntity($row);
            $promotions[$couponCode->getPromotionId()]->setTypeEntity($couponCode);

            $couponCodes[$couponCode->getId()] = $couponCode;
        }

        return $couponCodes;
    }
    /**
     * Load coupon code for a prommotion.
     * @param  VSPromotionEntity $promotion
     */
    public function getByPromotion(VSPromotionEntity $promotion)
    {
        if ($promotion->getType() != VSPromotionType::COUPON_CODE) {
            return;
        }

        $data = $this->get([], array(
            $this->_fieldPrefix . "promotion_id" => $promotion->getId(),
        ));

        $couponCode = $this->parseEntity(current($data));
        $promotion->setTypeEntity($couponCode);
        // Just return if this coupon code is private, no need to load others
        if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            return $couponCode;
        }
        // Get limited quantity
        $data = $this->get([], array(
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
            return [];
        }

        if (empty($codeId)) {
            return [];
        }

        $moduleName = VSModule::parseModuleName($object);

        if (is_array($codeId)) {
            $sql = 'SELECT * FROM ' . $this->_tableObject . ' ' .
            'WHERE ' . $this->_prefixObject . 'code_id IN (' . implode(',', VSArray::parseInt($codeId)) . ') ' .
            'AND ' . $this->_prefixObject . 'object_type =' . $this->doQuote($moduleName);
            $data = $this->query($sql);
        } else {
            $data = $this->get([],
                array(
                    $this->_prefixObject . 'code_id'     => $codeId,
                    $this->_prefixObject . 'object_type' => $moduleName,
                ),
                '', $this->_tableObject
            );
        }

        $list = [];

        foreach ($data as $v) {
            $list[] = $v[$this->_prefixObject . 'object_id'];
        }

        return $list;
    }
}
