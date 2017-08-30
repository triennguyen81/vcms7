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

    protected $_tableCouponCodeObject  = TABLE_PREFIX . 'promotion_coupon_codes_objects';
    protected $_couponCodeObjectPrefix = 'promotion_coupon_codes_objects_';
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

        if (is_array($orderId)) {
            $sql = 'SELECT ' . $this->_fieldPrefix . 'code_id,' . $this->_fieldPrefix . 'order_id ' .
            'FROM ' . $this->_tableName . ' ' .
            'WHERE ' . $this->_fieldPrefix . 'order_id IN (' . implode(',', $orderId) . ')';
            $data  = $this->query($sql);
            $codes = $codeIds = array();

            foreach ($data as $v) {
                $codeIds[]                                   = $v[$this->_fieldPrefix . 'code_id'];
                $codes[$v[$this->_fieldPrefix . 'order_id']] = VSModel::getInstance()->load($this, 'CouponCode')->getItem($v[$this->_fieldPrefix . 'code_id']);
            }

            if (!empty($codes)) {
                // Get objects linked to coupon code
                $sql = 'SELECT * FROM ' . $this->_tableCouponCodeObject . ' ' .
                'WHERE ' . $this->_couponCodeObjectPrefix . 'code_id IN (' . implode(',', $codeIds) . ')';

                $dataObject = $this->query($sql);
                $listObject = array();

                foreach ($dataObject as $v) {
                    $listObject[$v[$this->_couponCodeObjectPrefix . 'code_id']][$v[$this->_couponCodeObjectPrefix . 'object_type']][] = $v[$this->_couponCodeObjectPrefix . 'object_id'];
                }

                // Assign all to array Coupon code entity
                foreach ($codes as $value) {
                    // assign objects to array Coupon code entity
                    if (isset($listObject[$value->getId()]) && is_array($listObject[$value->getId()])) {
                        $value->setObjects($listObject[$value->getId()]);
                    }
                }
            }

            return $codes;
        }

        $data = $this->get(
            array($this->_fieldPrefix . 'code_id'),
            array($this->_fieldPrefix . 'order_id' => $orderId),
            'LIMIT 0,1'
        );

        if (isset($data[0][$this->_fieldPrefix . 'code_id']) && !empty($data[0][$this->_fieldPrefix . 'code_id'])) {
            $modelCouponCode = VSModel::getInstance()->load($this, 'CouponCode');
            $code            = $modelCouponCode->getItem($data[0][$this->_fieldPrefix . 'code_id']);

            $dataObject = $this->get(array(), array(
                $this->_couponCodeObjectPrefix . 'code_id' => $code->getId(),
            ), 'LIMIT 0,1', $this->_tableCouponCodeObject);
            $listObject = array();

            foreach ($dataObject as $v) {
                $listObject[$v[$this->_couponCodeObjectPrefix . 'code_id']][$v[$this->_couponCodeObjectPrefix . 'object_type']][] = $v[$this->_couponCodeObjectPrefix . 'object_id'];
            }
            // assign objects to array Coupon code entity
            if (isset($listObject[$code->getId()]) && is_array($listObject[$code->getId()])) {
                $code->setObjects($listObject[$code->getId()]);
            }

            return $code;
        }

        return array();
    }

    public function countCodeUsedByUser($codeId = 0, $userId = 0)
    {
        if (empty($codeId) || empty($userId)) {
            return 0;
        }

        $sql = 'SELECT count(' . $this->_fieldPrefix . 'code_id) as c FROM ' . $this->_tableName . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'code_id=' . intval($codeId) . ' ' .
        'AND ' . $this->_fieldPrefix . 'user_id=' . intval($userId);
        $data = $this->query($sql);

        if (isset($data[0]['c'])) {
            return $data[0]['c'];
        }

        return 0;
    }
}
