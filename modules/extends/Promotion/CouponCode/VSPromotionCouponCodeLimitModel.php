<?php
/**
 * Class VSPromotionCouponCodeLimitModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeLimitModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'promotion_coupon_code_limit';
    protected $_fieldPrefix    = 'promotion_coupon_code_limit_';

    /**
     * Get limit data of a public coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     * @return integer
     */
    public function getByCouponCode(VSPromotionCouponCodeEntity $couponCode)
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'code_id' => $couponCode->getId(),
        ));

        if (empty($data)) {
            return false;
        }

        $limit = current($data)[$this->_fieldPrefix . 'limit'];
        $couponCode->setLimit($limit);

        return $limit;
    }

    /**
     * Increase used quantity of a coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     * @param  integer                     $usedQuantity - Used number to increase.
     * @return boolean - True if success.
     * @throws VSException - Error occur while updating record.
     */
    public function increaseUsedQuantity(VSPromotionCouponCodeEntity $couponCode, $usedQuantity = 1)
    {
        $sql = "UPDATE " . $this->_tableName .
        " SET " . $this->_fieldPrefix . "used_quantity=" . $this->_fieldPrefix . "used_quantity+?" .
        " WHERE " . $this->_fieldPrefix . "code_id=?";

        $result = $this->query($sql, array($usedQuantity, $couponCode->getId()));
        if ($result === false) {
            throw new VSException(__METHOD__ . " - There was an error while updating limit for coupon code");
        }

        return true;
    }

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

    /**
     * Update limit for coupon code.
     * @param  integer $codeId - Id of coupon code.
     * @param  array   $limit  - Update new limit
     */
    public function updateLimit($codeId = 0, $limit = '')
    {
        $codeId = intval($codeId);
        $limit  = $limit < 1 ? 1 : intval($limit);

        if (empty($codeId)) {
            throw new VSException(__METHOD__ . " - Promotion coupon code id is empty");
        }

        $ccLimit = $this->get(array(), array($this->_fieldPrefix . 'code_id' => $codeId));

        if ($ccLimit) {
            $this->update(
                array($this->_fieldPrefix . 'limit' => $limit),
                array($this->_fieldPrefix . 'code_id' => $codeId)
            );
        } else {
            $this->insert(array(
                $this->_fieldPrefix . 'code_id' => $codeId,
                $this->_fieldPrefix . 'limit'   => $limit,
            ));
        }
    }
}
