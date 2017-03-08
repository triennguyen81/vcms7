<?php
class VSRestModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'rests';
     protected $_primaryKey     = 'rests_id';
     protected $_fieldPrefix    = 'rests_';
     //protected $_multipleCategory = true;

     public function add($data = array()) {
         $this->start();
         parent::setNoCommit();
         $itemId = parent::add($data);
         // Adding website to REST
         // First make address clean
         $modelRestWebsite = VSModel::getInstance()->load($this,"Website");
         foreach($data['website'] as $key => $website) {
             $website['address'] = VSString::replace(trim($website['address'],"/"),"http://");
             $website['rest_id'] = $itemId;
             $modelRestWebsite->add($website);
         }

         $this->end();

         return $itemId;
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
         $elements = array();

         $where = array();
         if ($active) {
             $where = $where + array($this->_fieldPrefix . 'status' => 1);
         }

         $elements['where'] = $where;
         $elements['pagesize'] = VSSetting::s('rest_pagesize',30);

         $data     = $this->getPaging($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = $items + $this->_items;

         return $items;
     }
}
