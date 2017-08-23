<?php
/**
 * Class VSPosTargetModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosTargetModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'pos_targets';
     protected $_primaryKey     = 'pos_targets_id';
     protected $_fieldPrefix    = 'pos_targets_';

     public $modelTargetWeekdays = null;
     public $modelTargetDay = null;
     public $modelProduct = null;

     public function getItem($targetId = 0, $reload = false) {
         $target = parent::getItem($targetId, $reload);

         $product = $this->modelProduct->getItem($target->getProductId());
         $target->setProduct($product);
         $this->modelTargetWeekdays->getByTarget($target);

         return $target;
     }

     public function loadTargetDays($targets = array(), VSDateTimeRange $dateRange = null) {
         if(empty($targets) || null === $dateRange) return array();

         $dayTargets = $this->modelTargetDay->loadByTargets($targets, $dateRange);

         return $dayTargets;
     }

     /**
      * Get target by pos.
      * @param  VSPosEntity $pos
      * @return VSPosTargetEntity
      */
     public function getByPos(VSPosEntity $pos, $loadProduct = false) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'pos_id' => $pos->getId()
         ));

         $targets = array();
         $productIds = array();
         foreach($data as $row) {
             $target = $this->parseEntity($row);
             $targets[$target->getId()] = $target;
             $productIds[] = $target->getProductId();
         }

         if(false !== $loadProduct) {
             $products = $this->modelProduct->getByIds($productIds);
             foreach($targets as $target) {
                 $target->setProduct($products[$target->getProductId()]);
             }
         }

         $this->modelTargetWeekdays->loadByTargets($targets);

         return $targets;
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
         $this->modelTargetWeekdays = VSModel::getInstance()->load($this,'TargetWeekdays');
         $this->modelTargetDay = VSModel::getInstance()->load($this,'TargetDay');
         $this->modelProduct = VSModel::getInstance()->load('Product');
     }
}
