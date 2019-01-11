<?php
/**
 * Class VSSeoserviceCategoryModel
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Seoservice 1.0.1
 */

class VSSeoserviceCategoryModel extends VSBinaryTree {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'seo_categories';
     protected $_primaryKey     = 'seo_categories_id';
     protected $_keyField = 'key';
     protected $_fieldPrefix    = 'seo_categories_';

     protected $_tableObject = TABLE_PREFIX.'seo_categories_objects';
     protected $_prefixObject = 'seo_categories_objects_';

     /**
      * Check if a category has object.
      * @param  integer $categoryId - Id of category to check.
      * @return boolean
      */
     public function hasObject($categoryId = 0) {
         return $this->count(
             $this->_prefixObject.'category_id = '.intval($categoryId),
             $this->_tableObject
             ) > 0;
     }

     /**
      * Remove a category.
      * @param  integer $categoryId
      * @return VSSeoserviceCategoryEntity
      */
     public function remove($categoryId = 0) {
         if($this->hasObject($categoryId)) {
             throw new VSException(
                 'Bạn không thể xoá lĩnh vực có chứa dữ liệu. Vui lòng xoá dữ liệu hiện đang tồn tại trong lĩnh vực trước khi xoá.',
                 'seoservice_category_delete_not_empty'
             );
         }

         $category = parent::remove($categoryId);

         return $category;
     }

     /**
      * Edit a category.
      * @param  integer $categoryId
      * @param  array   $data
      * @return VSSeoserviceCategoryEntity
      */
     public function edit($categoryId = 0, $data = array()) {
         $category = parent::edit($categoryId, $data);

         $modelAchieve = VSModel::load($this,'Achieve');
         $modelAchieve->addToCategory($category, $data['keywords']);

         return $category;
     }
     /**
      * Add a category.
      * @param  array $data.
      * @return VSSeoserviceCategoryEntity
      */
     public function add($data = array()) {
         $rootCategory = $this->getRoot();
         $category = parent::appendChild($rootCategory->getId(), $data);

         $modelAchieve = VSModel::load($this,'Achieve');
         $modelAchieve->addToCategory($category, $data['keywords']);

         return $category;
     }

     /**
      * Add multiple labels to an object.
      * @param $ids (array) - array of labels' id.
      * @param $object (mixed) - object to add labels.
      * @param $objectId (int) - Id of item to add labels.
      * @return boolean.
      */
     public function addToItem($ids = array(), $object = null, $objectId = 0)
     {
         if(empty($ids)) return;

         if(empty($object) || (is_string($object) && empty($objectId))) {
             throw new VSException(__METHOD__.' - Object or object id is empty');
         }

         // Identify class name
         $moduleName = VSModule::parseName($object);

         $objectId = intval($objectId);
         if(!is_string($object)) $objectId = $object->getId();

         // Start building mass insert query
         $data = array(
             $this->_prefixObject . 'object_type' => $moduleName,
             $this->_prefixObject . 'object_id'     => $objectId,
         );

         $stringValues = array();
         $values   = array();

         foreach ($ids as $id) {
             $data[$this->_prefixObject . 'category_id'] = intval($id);
             $values                               = array_merge(array_values($data), $values);
             $stringValues[]                           = '(?,?,?)';
         }

         $sql = 'INSERT INTO ' . $this->_tableObject . ' (' . VSDatabase::getColumnString('', array_keys($data)) . ')';
         $sql .= ' VALUES ' . implode(',', $stringValues);
         $result = $this->query($sql, $values);

         if ($result === false) {
             throw new VSException('Có lỗi xảy ra trong quá trình thêm đối tượng vào lĩnh vực', 'seoservice_category_add_object_error');
         }

         return true;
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
