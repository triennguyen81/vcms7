<?php
/**
 * Class VSPromotionStatisticModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once VS_EXTEND_PATH."Order".DS."VSOrderModel".PHP_EXT;
require_once __DIR__.DS.'VSPromotionStatistic.php';

class VSPromotionStatisticModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'promotion_logs';
     protected $_primaryKey     = 'promotion_logs_id';
     protected $_fieldPrefix    = 'promotion_logs_';

     protected $_tableOrder = TABLE_PREFIX.'orders';
     protected $_orderPrefix = 'orders_';
     //protected $_multipleCategory = true;

     public function loadStatistic(VSPromotionEntity $promotion) {
         $stat = new VSPromotionStatistic();
         $stat->setPromotion($promotion);
         // Count total order & sum of order total
         $sqlOrderCount = "SELECT COUNT(".$this->_fieldPrefix."promotion_id) AS total_order, ".
            "SUM(".$this->_fieldPrefix."order_total) AS order_total ".
            "FROM ".$this->_tableName." ".
            "WHERE ".$this->_fieldPrefix.'promotion_id='.$promotion->getId();

         $resultOrder = current($this->query($sqlOrderCount));
         $stat->setTotalOrder($resultOrder['total_order']);
         $stat->setOrderTotal($resultOrder['order_total']);

         // Count in progress order
         $sqlInProgressOrder = "SELECT COUNT(o.".$this->_orderPrefix."id) AS in_progress_order FROM ".$this->_tableOrder." o ".
             "RIGHT JOIN ".$this->_tableName." pl ".
             "ON pl.".$this->_fieldPrefix."order_id=o.".$this->_orderPrefix."id ".
             "WHERE pl.".$this->_fieldPrefix."promotion_id=".$promotion->getId()." ".
             "AND o.".$this->_orderPrefix."status NOT IN (".VSOrderStatus::FINISHED.",".VSOrderStatus::CANCELED.")";

         $resultInProgress = $this->query($sqlInProgressOrder);
         $stat->setTotalInProgressOrder(current($resultInProgress)['in_progress_order']);

         // Count finished order
         $sqlFinishedOrder = "SELECT COUNT(o.".$this->_orderPrefix."id) AS finished_order FROM ".$this->_tableOrder." o ".
             "RIGHT JOIN ".$this->_tableName." pl ".
             "ON pl.".$this->_fieldPrefix."order_id=o.".$this->_orderPrefix."id ".
             "WHERE pl.".$this->_fieldPrefix."promotion_id=".$promotion->getId()." ".
             "AND o.".$this->_orderPrefix."status IN (".VSOrderStatus::FINISHED.")";

         $resultFinishedOrder = $this->query($sqlFinishedOrder);
         $stat->setTotalFinishedOrder(current($resultFinishedOrder)['finished_order']);

         // Count total number of coupon code
         if($promotion->getType() == VSPromotionType::COUPON_CODE) {
             $couponCode = $promotion->typeEntity();
             if($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
                 $modelPromotion = VSModel::getInstance()->load("Promotion");
                 // With private code, number of user is the number of coupon code
                 $totalCouponCode = $modelPromotion->countObject($promotion, "User");
                 $couponCode->setLimit($totalCouponCode);
             } else {
                 $modelLimit = VSModel::getInstance()->load($this,"CouponCode/CouponCodeLimit");
                 // The method below is already set limit for coupon code
                 $modelLimit->getByCouponCode($couponCode);
             }
         }

         // Get order list
         $sqlOrder = "SELECT o.* FROM ".$this->_tableOrder." o ".
            "LEFT JOIN ".$this->_tableName." pl ".
            "ON pl.".$this->_fieldPrefix."order_id=o.".$this->_orderPrefix."id ".
            "WHERE pl.".$this->_fieldPrefix."promotion_id=".$promotion->getId()." ".
            "ORDER BY o.".$this->_orderPrefix."id DESC";
         $orderData = $this->query($sqlOrder);

         $modelOrder = VSModel::getInstance()->load("Order");
         foreach($orderData as $row) {
             $order = $modelOrder->parseEntity($row);
             $stat->addOrder($order);
         }

         return $stat;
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
}
