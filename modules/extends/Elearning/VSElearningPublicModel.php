<?php
/**
 * Class VSElearningPublicModel
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSElearningPublicModel extends VSModelPublic {
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'lessons';
    protected $_primaryKey     = 'lessons_id';
    protected $_fieldPrefix    = 'lessons_';
    protected $_useCategory    = true;

    protected $_categoryObjectTable  = TABLE_PREFIX . 'categories_objects';
    protected $_categoryObjectPrefix = 'categories_objects_';

    protected $_tableClassLesson  = TABLE_PREFIX . 'classes_lessons';
    protected $_prefixClassLesson = 'classes_lessons_';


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
         // $elements = array();
         // $where    = array($this->_fieldPrefix . '' => );
         // if ($active) {
         //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         // }
         // $elements['where'] = $where;
         // $elements['pagesize'] = ;
         //
         // $data     = $this->getPaging($elements);
         // $items = array();
         // foreach ($data as $k => $v) {
         //     $item                     = clone $this->_entity->init($v);
         //     $items[$item->getId()] = $item;
         // }
         //
         // $this->_items = array_merge($items, $this->_items);

         // return $items;
     }
}
