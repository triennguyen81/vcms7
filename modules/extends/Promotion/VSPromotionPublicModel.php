<?php
/**
 * Class VSPromotionPublicModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS."Type".DS."VSLoader.php";

class VSPromotionPublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'promotions';
     protected $_primaryKey     = 'promotions_id';
     protected $_fieldPrefix    = 'promotions_';

     protected $_tableCouponCode = TABLE_PREFIX . 'promotion_coupon_codes';
     protected $_couponCodePrefix    = 'promotion_coupon_codes_';

     public function getActiveCoinPromotionsByTime($timestamp = "") {
         $sql = "SELECT * FROM ".$this->_tableName.
             " WHERE ".$this->_fieldPrefix."start <= ".$this->doQuote($timestamp).
             " AND ".$this->_fieldPrefix."end >= ".$this->doQuote($timestamp).
             " AND ".$this->_fieldPrefix."type = ".VSPromotionType::USE_COIN.
             " ORDER BY ".$this->_fieldPrefix."value DESC";
         $data = $this->query($sql);

         return $this->parseEntities($data);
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
        if (isset($this->_items[$id])) {
            $item = $this->_items[$id];
            if (empty($item->getParents())) {
                $this->__addCategories($item);
            }

            return $this->_items[$id];
        }

        $item = parent::getItem($id, $reload);

        if (time() < $item->unixTime()) {
            throw new VSException('Nội dung này không tồn tại', 'article_not_found');
        }

        if($item->getStatus() == 0)
            throw new VSException('Nội dung này không tồn tại', 'article_not_found');

        // $this->__addCategories($item);

        return $item;
    }
}
