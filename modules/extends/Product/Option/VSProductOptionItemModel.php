<?php
/**
 * Class VSProductOptionItemModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductOptionItemModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'product_option_items';
     protected $_primaryKey     = 'product_option_items_id';
     protected $_fieldPrefix    = 'product_option_items_';
     //protected $_multipleCategory = true;

     private function __addValueToItems($items = array(), $type = "text") {
         $propertyClassName = 'VSProductOptionItem'.ucfirst($type).'Entity';

         $sql = "SELECT * FROM ".$this->_tableName."_".$type." ".
            "WHERE ".$this->_fieldPrefix.$type."_item_id IN (".implode(",",array_keys($items)).")";
         $data = $this->query($sql);
         foreach($data as $v) {
             $itemProperty = new $propertyClassName($v);
             $items[$itemProperty->getItemId()]->setProperty($itemProperty);
         }
     }

     /**
      * Retrieve option items and add to list of options.
      * @param  array $options - List of option to get theirs item.
      */
     public function addToOptions($options = array()) {
         if(empty($options)) return;
         
         $sql = "SELECT * FROM ".$this->_tableName." ".
            "WHERE ".$this->_fieldPrefix."option_id IN (".implode(",",array_keys($options)).") ".
            "ORDER BY ".$this->_fieldPrefix.'order';
         $data = $this->query($sql);

         // Add item to option
         $items = array();
         foreach($data as $v) {
             $item = clone $this->_entity->init($v);
             $option = $options[$item->getOptionId()];
             $option->addItem($item);
             $items[$item->getId()] = $item;
         }
         // Retrieve item value
         $this->__addValueToItems($items,'text');
         $this->__addValueToItems($items,'file');
         $this->__addValueToItems($items,'select');
     }

     /**
      * Add an option item.
      * @param  array $data - Option item data.
      */
     public function add($data = array()) {
         $this->start();
         parent::setNoCommit();

         $itemId = parent::add($data);
         $group = $data[$this->_fieldPrefix.'group'];
         $itemData[$this->_fieldPrefix.$group.'_item_id'] = $itemId;
         switch($group) {
            case 'text':
                    $itemData[$this->_fieldPrefix.$group.'_max_characters'] = $data['max_characters'];
                break;
            case 'file':
                    $itemData[$this->_fieldPrefix.$group.'_allowed_extensions'] = $data['allowed_extensions'];
                    $itemData[$this->_fieldPrefix.$group.'_max_width'] = $data['max_width'];
                    $itemData[$this->_fieldPrefix.$group.'_max_height'] = $data['max_height'];
                break;
            case 'select':
                    $itemData[$this->_fieldPrefix.$group.'_title'] = $data['title'];
                break;
         }
         // Insert item value
         $this->insert($itemData,$this->_tableName.'_'.$group);

         // Ignore commit if flag has been set to true
         if ($this->_noCommit === false) {
             $this->end();
         }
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
