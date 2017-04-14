<?php
/**
 * Class VSNoteModel
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSNoteModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'notes';
     protected $_primaryKey     = 'notes_id';
     protected $_fieldPrefix    = 'notes_';

     public $modelList = null;
     public $admin = null;
     //protected $_multipleCategory = true;

     public function add($data = array()) {
         if($this->admin->getId() < 1) {
             throw new VSException("Không thể xác định được người dùng",'note_admin_id_empty');
         }

         if(empty(trim($data['content']))) {
             throw new VSException("Ghi chú rỗng",'note_add_empty');
         }

         if(empty($data['list_id'])) {
            $list = $this->modelList->getDefault($this->admin->getId());
            if(false === $list) {
                throw new VSException("Danh mục mặc định không tồn tại",'note_add_no_default_list');
            }

            $data['list_id'] = $list->getId();
         }
         $data['admin_id'] = $this->admin->getId();

         return parent::add($data);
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
         $this->modelList = VSModel::getInstance()->load($this, "List");
         $this->_entity = VSEntity::getInstance()->load($this);
         $this->admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
     }

     public function getAll()
     {
         $elements = array(
             'where' => array(
                 $this->_fieldPrefix.'admin_id' => $this->admin->getId()
             )
         );

         $data     = $this->getPaging($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
