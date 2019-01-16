<?php
/**
 * Class VSPosTargetPriceModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosTargetPriceModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'pos_target_prices';
     protected $_primaryKey     = 'pos_target_prices_id';
     protected $_fieldPrefix    = 'pos_target_prices_';

     protected $_tableTarget = TABLE_PREFIX.'pos_targets';
     protected $_prefixTarget = 'pos_targets_';

     /**
      * Add price change for a product specified by its id.
      * @param  integer $productId
      * @param  integer $price
      */
     public function addProductPriceChange(VSProductEntity $product, $price = 0) {
         $data = $this->get(array(),array(
             $this->_prefixTarget.'product_id' => $product->getId()
         ),'', $this->_tableTarget);

         if(empty($data)) return;

         foreach($data as $row) {
             $this->insert(array(
                 $this->_fieldPrefix.'target_id' => $row[$this->_prefixTarget.'id'],
                 $this->_fieldPrefix.'price' => $price
             ));
         }
     }

     /**
      * Get price change history by a POS Target.
      * This function also add all prices to specified Target object.
      * @param  VSPosTargetEntity $target
      * @param  VSDateTimeRange   $dateRange
      * @return array
      */
     public function getByTarget(VSPosTargetEntity $target, VSDateTimeRange $dateRange = null) {
         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'target_id = '.$target->getId().'
            AND ('.$this->_fieldprefix.'created_at
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d H:i:s')).'
                AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d H:i:s')).')
            ORDER BY '.$this->_fieldPrefix.'created_at';
         $data = $this->query($sql);

         $targetPrices = array();
         foreach($data as $row) {
             $targetPrice = $this->parseEntity($row);
             $targetPrices[$targetPrice->getId()] = $targetPrice;
             $target->addPrice($targetPrice);
         }

         return $targetPrices;
     }

     /**
      * Load all tracking prices of specified targets.
      * @param  array  $targets - List of targets to get tracking prices.
      * @return array          - Price list.
      */
     public function loadByTargets($targets = array(), VSDateTimeRange $dateRange = null) {
         if(empty($targets)) return array();

         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'target_id IN ('.VSString::implode(',', VSArray::keys($targets)).')
            AND ('.$this->_fieldPrefix.'created_at
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d H:i:s')).'
                AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d H:i:s')).')
            ORDER BY '.$this->_fieldPrefix.'created_at';
         $data = $this->query($sql);

         $targetPrices = array();
         foreach($data as $row) {
             $targetPrice = $this->parseEntity($row);
             $targetPrices[$targetPrice->getId()] = $targetPrice;
             $targets[$row[$this->_fieldPrefix.'target_id']]->addPrice($targetPrice);
         }

         return $targetPrices;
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
        //  $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPagingData($elements);
        //  $items = array();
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
