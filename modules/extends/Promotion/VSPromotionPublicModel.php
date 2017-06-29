<?php
/**
 * Class VSPromotionPublicModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS."Trait".DS."VSModel.php";
require_once __DIR__.DS."VSPromotionHandler".PHP_EXT;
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

     protected $_tableLimit = TABLE_PREFIX.'promotion_coupon_code_limit';
     protected $_limitPrefix = 'promotion_coupon_code_limit_';

     private $__modelCouponCode = null;
     private $__modelQuantity = null;

     /**
      * Get public coupon codes by list of products' id.
      * @param  array  $productIds - Products' id.
      * @return array(productId => VSCouponCodeEntity)
      */
     public function getActivePublicCodePromotionByProductIds($productIds = array()) {

         $sql = "SELECT cc.*,cl.*,p.*,po.".$this->_objectPrefix."object_id AS product_id FROM ".$this->_tableName." p ".
             "LEFT JOIN ".$this->_tableObject." po ".
             "ON po.".$this->_objectPrefix."promotion_id=p.".$this->_primaryKey." ".
             "LEFT JOIN ".$this->_tableCouponCode." cc ".
             "ON p.".$this->_primaryKey."=cc.".$this->_couponCodePrefix."promotion_id ".
             "LEFT JOIN ".$this->_tableLimit." cl ".
             "ON cl.".$this->_limitPrefix."code_id = cc.".$this->_couponCodePrefix."id ".
             "WHERE po.".$this->_objectPrefix."object_id IN (".VSString::implode(",",$productIds).") ".
             "AND po.".$this->_objectPrefix."object_type='Product' ".
             "AND cc.".$this->_couponCodePrefix."type=".VSPromotionCouponCodeType::PUBLIC_CODE." ".
             "AND p.".$this->_fieldPrefix."start < NOW() ".
             "AND p.".$this->_fieldPrefix."end > NOW() ".
             "AND p.".$this->_fieldPrefix."status=1 ".
             "GROUP BY ".$this->_primaryKey." ".
             "ORDER BY p.".$this->_fieldPrefix."start DESC";

         $data = $this->query($sql);

         $promotions = array();
         foreach($data as $row) {
             // Get the coupon code
             $couponCode = $this->__modelCouponCode->parseEntity($row);
             $couponCode->setLimit($row[$this->_limitPrefix."limit"]);
             $couponCode->setUsedQuantity($row[$this->_limitPrefix."used_quantity"]);
             if(!empty($couponCode->getLimit())
             && $couponCode->getLimit() <= $couponCode->getUsedQuantity()) {
                 continue;
             }
             // Get promotion
             $promotion = $this->parseEntity($row);
             $promotions[$promotion->getId()] = $promotion;
             $promotion->setTypeEntity($couponCode);
         }

         $this->_items += $promotions;

         return $promotions;
     }

     /**
      * Get a promotion by coupon code.
      * @param  VSPromotionCouponCodeEntity $couponCode
      * @return VSPromotionEntity
      */
     public function getByCouponCode(VSPromotionCouponCodeEntity $couponCode) {
         $promotion = parent::getItem($couponCode->getPromotionId());

         $this->loadProducts($promotion);
         if($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
             $this->loadUsers($promotion);
         }

         $promotion->setTypeEntity($couponCode);

         return $promotion;
     }

     /**
      * Get all active coupon code by list of products.
      * @param  array  $products
      * @param  string $timestamp
      * @return array - List of VSPromotionEntity
      */
     public function getActiveByProducts($products = array(), $timestamp = "") {
         if(empty($products) || empty($timestamp)) return false;

         $sql = "SELECT po.*, promo.* FROM ".$this->_tableName." promo ".
            "RIGHT JOIN ".$this->_tableObject." po ".
            "ON ".$this->_objectPrefix."promotion_id=".$this->_primaryKey.
             " WHERE promo.".$this->_fieldPrefix."start <= ".$this->doQuote($timestamp).
             " AND promo.".$this->_fieldPrefix."end >= ".$this->doQuote($timestamp).
             " AND promo.".$this->_fieldPrefix."status > 0".
             " AND po.".$this->_objectPrefix."object_id IN (".VSString::implode(", ", VSArray::keys($products)).")".
             " AND po.".$this->_objectPrefix."object_type = ".$this->doQuote('Product').
             " ORDER BY ".$this->_fieldPrefix."start DESC";
         $data = $this->query($sql);

         if(empty($data)) return false;

         $promotionHandler = VSPromotionHandler::getInstance();
         $promotions = array();
         foreach($data as $row) {
             $promotion = $promotionHandler->getByPromotionId($row[$this->_primaryKey]);
             if(false === $promotion) {
                $promotion = $this->parseEntity($row);
                $promotionHandler->addPromotion($promotion);
             }

             $promotions[$promotion->getId()] = $promotion;
             $promotion->addProduct($products[$row[$this->_objectPrefix.'object_id']]);
         }

         // Load quantity configuration for promotion
         $quantityPromotions = $promotionHandler->getQuantityPromotions();
         if(!empty($quantityPromotions)) {
             $this->__modelQuantity->getForPromotions($quantityPromotions);
         }

         return $promotions;
     }

    //  /**
    //   * Get active coin promotion at specific time.
    //   * @param  string $timestamp
    //   * @return VSPromotionEntity - Coin promotion
    //   */
    //  public function getActiveCoinPromotionsByTime($timestamp = "") {
    //      $sql = "SELECT * FROM ".$this->_tableName.
    //          " WHERE ".$this->_fieldPrefix."start <= ".$this->doQuote($timestamp).
    //          " AND ".$this->_fieldPrefix."end >= ".$this->doQuote($timestamp).
    //          " AND (".$this->_fieldPrefix."type = ".VSPromotionType::USE_COIN.
    //          " OR ".$this->_fieldPrefix."type = ".VSPromotionType::EARN_COIN.")".
    //          " ORDER BY ".$this->_fieldPrefix."value DESC";
    //      $data = $this->query($sql);
     //
    //      if(empty($data)) return array();
    //      $promotions = $this->parseEntities($data);
     //
    //      // Load products for earning coin promotion
    //      $sqlProduct = "SELECT * FROM ".$this->_tableObject.
    //         " WHERE ".$this->_objectPrefix."promotion_id IN(".VSString::implode(",", VSArray::keys($promotions)).")";
    //      $dataProduct = $this->query($sqlProduct);
    //      foreach($dataProduct as $row) {
    //          $promotions[$row[$this->_objectPrefix.'promotion_id']]->addObjectId('Product',$row[$this->_objectPrefix.'object_id']);
    //      }
     //
    //      return $promotions;
    //  }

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
         $this->__modelQuantity = VSModel::getInstance()->load($this,"Quantity/");
     }

    //  public function loadForCouponCodes($couponCodes = array()) {
    //     if(empty($couponCodes)) return;
     //
    //     $sql = "SELECT p.*,cc.".$this->_couponCodePrefix."id AS id FROM ".$this->_tableName." p ".
    //         "RIGHT JOIN ".$this->_tableCouponCode." cc ".
    //         "ON p.".$this->_primaryKey."=".$this->_couponCodePrefix."promotion_id ".
    //         "WHERE cc.".$this->_couponCodePrefix."id IN (".VSString::implode(",",VSArray::keys($couponCodes)).")";
    //     $data = $this->query($sql);
     //
    //     foreach($data as $row) {
    //         $promotion = $this->parseEntity($row);
    //         $couponCodes[$row['id']]->addParent($promotion);
    //     }
    //  }

    //  public function getAll()
    // {
    //     $elements = array();
    //
    //     $elements['order'] = $this->_fieldPrefix . 'created_at DESC';
    //     $elements['where'] = array(
    //         $this->_fieldPrefix."status" => 1
    //     );
    //
    //     $data     = $this->getPaging($elements);
    //
    //     $promotions = array();
    //     foreach ($data as $v) {
    //         $item                         = clone $this->_entity->init($v);
    //         $this->_items[$item->getId()] = $promotions[$item->getId()] = $item;
    //     }
    //     return $promotions;
    // }

    use VSPromotionModelTrait;
}
