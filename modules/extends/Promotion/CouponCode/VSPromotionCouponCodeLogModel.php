<?php
/**
 * Class VSPromotionCouponCodeLogModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeLogModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'promotion_coupon_code_logs';
    protected $_primaryKey     = 'promotion_coupon_code_logs_id';
    protected $_fieldPrefix    = 'promotion_coupon_code_logs_';
    //protected $_multipleCategory = true;

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($active = false)
    {
    }

    public function hasUsedByUser(VSPromotionCouponCodeEntity $couponCode, VSUserEntity $user)
    {
        $result = $this->count(
            $this->_fieldPrefix . 'code_id=' . $couponCode->getId() . " AND " .
            $this->_fieldPrefix . 'user_id=' . $user->getId()
        );

        if ($result < 1) {
            return false;
        }

        return true;
    }

    public function getCodeByOrder($orderId = 0)
    {
        if (empty($orderId)) {
            return array();
        }

        $data = $this->get(
            array($this->_fieldPrefix . 'code_id'),
            array($this->_fieldPrefix . 'order_id' => $order->getId()),
            'LIMIT 0,1'
        );

        if (isset($data[0][$this->_fieldPrefix . 'code_id']) && !empty($data[0][$this->_fieldPrefix . 'code_id'])) {
            return VSModel::getInstance()->load($this, 'CouponCode')->getItem($data[0][$this->_fieldPrefix . 'code_id']);
        }

        return array();
    }
}
