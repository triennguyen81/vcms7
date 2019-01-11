<?php
class VSRestWebsiteModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'rest_sites';
     protected $_primaryKey     = 'rest_sites_id';
     protected $_fieldPrefix    = 'rest_sites_';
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
         $elements = array();
         if ($active) {
             $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         }
         $elements['where'] = $where;
         $elements['pagesize'] = 15;

         $data     = $this->getPagingData($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
