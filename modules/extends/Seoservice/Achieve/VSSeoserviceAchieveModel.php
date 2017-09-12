<?php
/**
 * Class VSSeoserviceAchieveModel
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Seoservice 1.0.1
 */

class VSSeoserviceAchieveModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'seoservice_achieves';
     protected $_primaryKey     = 'seoservice_achieves_id';
     protected $_fieldPrefix    = 'seoservice_achieves_';
     //protected $_multipleCategory = true;

     public $modelKeyword = null;
     /**
      * Add list of keywords to category.
      */
     public function addToCategory(VSLabelEntity $category, $data = array()) {
         if(empty($data['name'])) return;

         foreach($data['name'] as $key => $name) {
             $name = trim($name);
             if(empty($name)) continue;

             $keyword = $this->modelKeyword->getByName($name);
             $dataKeyword = array(
                 'keyword_id' => $keyword->getId(),
                 'position' => $data['position'][$key]
             );

             $this->add($dataKeyword);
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
