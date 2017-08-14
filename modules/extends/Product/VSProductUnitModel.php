<?php
/**
 * Class VSProductUnitModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Product 1.4
 */

class VSProductUnitModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_units';
     protected $_primaryKey     = 'product_units_id';
     protected $_fieldPrefix    = 'product_units_';

     /**
      * Get unit entity by title.
      * @param  string $title - Title to get unit.
      * @return VSUnitEntity
      */
     public function getByTitle($title = '') {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'title' => $title
         ));

         if(empty($data)) return false;

         return $this->parseEntity(VSArray::first($data));
     }

     public function suggest($keyword = '', $limit = 30) {
         $condition = $this->_fieldPrefix.'title LIKE ('.$this->doQuote('%'.$keyword.'%').')';
         $sql = 'SELECT * FROM '.$this->_tableName.' WHERE '.$condition.' LIMIT 0,'.$limit;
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
        //  $data     = $this->getPaging($elements);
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
