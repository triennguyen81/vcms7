<?php
/**
 * Class VSNoteListModel
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSNoteListModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'note_lists';
     protected $_primaryKey     = 'note_lists_id';
     protected $_fieldPrefix    = 'note_lists_';

     public $admin = null;

     public function getDefault($adminId = 0) {
         $adminId = intval($adminId);
         if($adminId < 0) {
             throw new VSException("Không thể xác định được người dùng để lấy danh mục mặc định",'note_get_default_admin_id_empty');
         }

         $data = $this->first(array(), array(
             $this->_fieldPrefix.'admin_id' => $adminId,
             $this->_fieldPrefix.'is_default' => 1
         ));

         if(empty($data)) return false;
         
         $list = $this->parseEntity($data);

         return $list;
     }

     public function totalOfAdmin($adminId = 0) {
         return $this->count($this->_fieldPrefix."admin_id=".intval($adminId));
     }

     public function add($data = array()) {
         if(empty($this->admin->getId())) {
             throw new VSException("Không thể xác định được người dùng để thêm danh mục ghi chú",'note_add_list_admin_id_empty');
         }

         $total = $this->totalOfAdmin($this->admin->getId());

         $data['is_default'] = empty($total)?1:0;
         $data['order'] = $total+1;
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

         $lists = $this->parseEntities($data);

         return $lists;
     }
}
