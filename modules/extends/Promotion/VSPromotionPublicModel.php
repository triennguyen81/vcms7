<?php
/**
 * Class VSPromotionPublicModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS."Type".DS."VSLoader".PHP_EXT;
require_once __DIR__.DS."Exception".DS."VSInvalidCouponCodeException".PHP_EXT;

class VSPromotionPublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'promotions';
     protected $_primaryKey     = 'promotions_id';
     protected $_fieldPrefix    = 'promotions_';

     protected $_tableObject = TABLE_PREFIX.'promotions_objects';
     protected $_objectPrefix = 'promotions_objects_';

     protected $_tableCouponCode = TABLE_PREFIX . 'promotion_coupon_codes';
     protected $_couponCodePrefix    = 'promotion_coupon_codes_';

     private $__modelCouponCode = null;

     public function getActivePromotions($timestamp = "") {
         if(empty($timestamp)) return false;

         $sql = "SELECT * FROM ".$this->_tableName.
             " WHERE ".$this->_fieldPrefix."start <= ".$this->doQuote($timestamp).
             " AND ".$this->_fieldPrefix."end >= ".$this->doQuote($timestamp).
             " ORDER BY ".$this->_fieldPrefix."value DESC";
         $data = $this->query($sql);
ddd($data);
         if(empty($data)) return false;
         $promotion = $this->parseEntity(current($data));

         return $promotion;
     }

     /**
      * Get active coin promotion at specific time.
      * @param  string $timestamp
      * @return VSPromotionEntity - Coin promotion
      */
     public function getActiveCoinPromotionsByTime($timestamp = "") {
         $sql = "SELECT * FROM ".$this->_tableName.
             " WHERE ".$this->_fieldPrefix."start <= ".$this->doQuote($timestamp).
             " AND ".$this->_fieldPrefix."end >= ".$this->doQuote($timestamp).
             " AND (".$this->_fieldPrefix."type = ".VSPromotionType::USE_COIN.
             " OR ".$this->_fieldPrefix."type = ".VSPromotionType::EARN_COIN.")".
             " ORDER BY ".$this->_fieldPrefix."value DESC";
         $data = $this->query($sql);

         if(empty($data)) return array();
         $promotions = $this->parseEntities($data);

         // Load products for earning coin promotion
         $sqlProduct = "SELECT * FROM ".$this->_tableObject.
            " WHERE ".$this->_objectPrefix."promotion_id IN(".VSString::implode(",", VSArray::keys($promotions)).")";
         $dataProduct = $this->query($sqlProduct);
         foreach($dataProduct as $row) {
             $promotions[$row[$this->_objectPrefix.'promotion_id']]->addObjectId('Product',$row[$this->_objectPrefix.'object_id']);
         }

         return $promotions;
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
         $this->__modelCouponCode = VSModel::getInstance()->load($this,"CouponCode/");
     }

     public function loadForCouponCodes($couponCodes = array()) {
        if(empty($couponCodes)) return;

        $sql = "SELECT p.*,cc.".$this->_couponCodePrefix."id AS id FROM ".$this->_tableName." p ".
            "RIGHT JOIN ".$this->_tableCouponCode." cc ".
            "ON p.".$this->_primaryKey."=".$this->_couponCodePrefix."promotion_id ".
            "WHERE cc.".$this->_couponCodePrefix."id IN (".VSString::implode(",",VSArray::keys($couponCodes)).")";
        $data = $this->query($sql);

        foreach($data as $row) {
            $promotion = $this->parseEntity($row);
            $couponCodes[$row['id']]->addParent($promotion);
        }
     }

     public function getAll()
    {
        $elements = array();

        $elements['order'] = $this->_fieldPrefix . 'created_at DESC';
        $elements['where'] = array(
            $this->_fieldPrefix."status" => 1
        );

        $data     = $this->getPaging($elements);

        $promotions = array();
        foreach ($data as $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $promotions[$item->getId()] = $item;
        }
        return $promotions;
    }

    public function getItem($id = 0, $reload = false)
    {
        $promotion = parent::getItem($id,$reload);
        if($promotion->getType()==VSPromotionType::COUPON_CODE) {
            $this->__modelCouponCode->getForPromotion($promotion);
        }

        return $promotion;
    }
}
