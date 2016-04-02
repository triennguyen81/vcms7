<?php
/**
 * Class VSTagModel
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */
class VSTagModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'tags';
     protected $_primaryKey     = 'tags_id';
     protected $_fieldPrefix    = 'tags_';

     /**
      * Overwrite edit method of parent.
      * @param  integer $tagId - Tag id to edit.
      * @param  array   $data  - Tag data to edit.
      * @return boolean         - True if success.
      * @author BabyWolf (Tony Nguyen)
      */
     public function edit($tagId=0,$data=array()) {
         $tagId = intval($tagId);
         if(empty($tagId) || empty($data)) {
             throw new VSException(
                 "Không thể xác định đường dẫn hoặc dữ liệu cần update rỗng",
                 'tag_update_null'
             );
         }

         // First checking if tag is duplicated
         if($this->isTagExisted($data[$this->_fieldPrefix.'name'],$tagId)) {
             throw new VSException("Tag này đã tồn tại",'tag_add_existed');
         }

         // Parsing slug in case user input slug directly
         $data[$this->_fieldPrefix.'slug'] = VSString::slugify($data[$this->_fieldPrefix.'slug']);
         if($this->isSlugExisted($data[$this->_fieldPrefix.'slug'],$tagId)) {
             throw new VSException("Slug bị trùng lặp",'tag_slug_duplicated');
         }

         parent::edit($tagId, $data);
     }

     /**
      * Check if tag is existed.
      * @param  string  $name     - Name to check. Tag name must be unique.
      * @param  integer $ignoreId - Id to ignore checking. Usually used for edit item.
      * @return boolean
      * @author BabyWolf (Tony Nguyen)
      */
     public function isTagExisted($name="",$ignoreId=0) {
         if(empty($name)) return false;

         $result = $this->count(
                        $this->_fieldPrefix.'name='.$this->doQuote($name).
                        (empty($ignoreId)?"":' AND '.$this->_primaryKey.'='.intval($ignoreId))
                    );

        if($result > 0) return true;

        return false;
     }

     /**
      * Check if slug is existed.
      * @param  string  $slug     - Slug to check. Slug must be unique.
      * @param  integer $ignoreId - Id to ignore checking. Usually used for edit item.
      * @return boolean
      * @author BabyWolf (Tony Nguyen)
      */
     public function isSlugExisted($slug="",$ignoreId=0) {
         if(empty($slug)) return false;

         $result = $this->count(
                        $this->_fieldPrefix.'slug='.$this->doQuote($slug).
                        (empty($ignoreId)?"":' AND '.$this->_primaryKey.'='.intval($ignoreId))
                    );

        if($result > 0) return true;

        return false;
     }
     /**
      * Overwrite method of parent.
      * @param  array $data [description]
      * @author BabyWolf (Tony Nguyen)
      */
     public function add($data=array()) {
        // First checking if tag is duplicated
        if($this->isTagExisted($data[$this->_fieldPrefix.'name'])) {
            throw new VSException("Tag này đã tồn tại",'tag_add_existed');
        }

        // Parsing slug in case user input slug directly
        $data[$this->_fieldPrefix.'slug'] = VSString::slugify($data[$this->_fieldPrefix.'slug']);
        if($this->isSlugExisted($data[$this->_fieldPrefix.'slug'])) {
            throw new VSException("Slug bị trùng lặp",'tag_slug_duplicated');
        }


        return parent::add($data);
     }

     /**
      * Just an overwrite method of parent to prevent parent auto add path.
      * @author BabyWolf (Tony Nguyen)
      */
     protected function _editPath($oldItem) {
        // Do nothing, just make sure parent won't add tag slug to path
     }

     /**
      * Just an overwrite method of parent to prevent parent auto add path.
      * @author BabyWolf (Tony Nguyen)
      */
     protected function _addPath() {
        // Do nothing, just make sure parent won't add tag slug to path
     }

     /**
      * This function for quick update slug in the list.
      * @param  integer $itemId - Item id to edit.
      * @param  string  $value  - new slug to edit.
      * @return string          - New slug after edit.
      * @author BabyWolf (Tony Nguyen)
      */
     public function editSlug($itemId = 0, $value = '')
     {
         $data = array($this->_fieldPrefix.'slug' => $value);
         $this->edit($itemId,$data);

         return $value;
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

     public function getAll()
     {
         $elms['order'] = $this->_fieldPrefix."name";

         $data     = $this->getPaging($elms);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
