<?php
/**
 * Class VSProductTrackingModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Article 1.3
 */

class VSProductTrackingModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_tracking';
     protected $_primaryKey     = 'product_tracking_id';
     protected $_fieldPrefix    = 'product_tracking_';
     //protected $_multipleCategory = true;

     public function increaseBought(?VSProductEntity $product, $quantity = 0) {
         if(null === $product) return;
         $tracking = $this->getTodayByProduct($product);
         $tracking->setBought($tracking->getBought()+VSNumber::parseInt($quantity));
         $this->edit($tracking->getId(), ['bought' => $tracking->getBought()]);

         $product->setTracking($tracking);

         return $tracking;
     }

     public function getTodayByProduct(VSProductEntity $product) {
         // Get today tracking
         $today = VSDateTime::create()->format('Y-m-d');
         $data = $this->get([],array(
             $this->_fieldPrefix.'product_id' => $product->getId(),
             $this->_fieldPrefix.'date' => $today
         ));

         if(empty($data)) {
             $trackingData = array(
                 'product_id' => $product->getId(),
                 'date' => $today
             );

             $trackingId = $this->add($trackingData);
             return $this->getItem($trackingId);
         }

         return $this->parseEntity(VSArray::first($data));
     }
     /**
      * Increase view for an article.
      * @param  VSArticleEntity $product
      * @return VSArticleViewEntity
      */
     public function increaseView(VSProductEntity $product) {
         // Update product total views
         $modelProduct = VSModel::load('Product', '', true);
         $productViews = intval($product->getViews())+1;
         $modelProduct->updateField($product->getId(), 'views', $productViews);

         $tracking = $this->getTodayByProduct($product);
         $tracking->setViews($tracking->getViews()+1);
         $this->edit($tracking->getId(), ['views' => $tracking->getViews()]);

         $product->setTracking($tracking);

         return $tracking;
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
        //  $elements = [];
        //  $where    = [$this->_fieldPrefix . '' => ];
        //  if ($active) {
        //      $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPagingData($elements);
        //  $items = [];
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
         //
        //  $this->_items = array_merge($items, $this->_items);
         //
        //  return $items;
     }
}
