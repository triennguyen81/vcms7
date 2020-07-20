<?php
/**
 * Class VSNoteModel
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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

     public function add($data = []) {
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
         $this->modelList = VSModel::load($this, 'List');
         $this->_entity = VSEntity::load($this);
         $this->admin = VSAdmin::getAuthenticated();
     }

     public function getAll($filters = [])
     {
        $sql = 'SELECT * FROM '.$this->_tableName;

        $conditions = [];
        $conditions[] = $this->_fieldPrefix.'admin_id = '.$this->admin->getId();
        if(!empty($filters['list'])) {
            $conditions[] = $this->_fieldPrefix.'list_id = '.intval($filters['list']);
        }

        $isSearch = false;

        /**
         * For sorting
         */
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $order = 'ORDER BY ' . $this->_fieldPrefix . 'created_at DESC';
            if (isset($filters['sort'])) {
                $filters['sort'] = VSArray::removeNull($filters['sort']);
            }

            if (!empty($filters['sort'])) {
                $order = $this->_buildSortQuery($filters['sort']);
            }
        }

        $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) . ' ' . $order;
        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $items = $this->parseEntities($data);

        return $items;
     }
}
