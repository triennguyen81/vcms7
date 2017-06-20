<?php
/**
 * Class VSPromotionCouponCodeLimitModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeLimitModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'promotion_coupon_code_limit';
     protected $_fieldPrefix    = 'promotion_coupon_code_limit_';

     public function increaseUsedQuantity(VSPromotionCouponCodeEntity $couponCode, $usedQuantity = 1) {
        $sql = "UPDATE ".$this->_tableName.
            " SET ".$this->_fieldPrefix."used_quantity=".$this->_fieldPrefix."used_quantity+?".
            " WHERE ".$this->_fieldPrefix."code_id=?";

        $result = $this->query($sql,array($usedQuantity,$couponCode->getId()));
        if($result === false) {
            throw new VSException(__METHOD__." - There was an error while updating limit for coupon code");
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
}
