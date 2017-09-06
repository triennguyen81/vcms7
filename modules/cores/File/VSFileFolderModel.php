<?php
/**
 * Class VSFileFolderModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

class VSFileFolderModel extends VSBinaryTree {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'file_folders';
     protected $_primaryKey     = 'file_folders_id';
     protected $_fieldPrefix    = 'file_folders_';
     protected $_keyField = 'file_folders_key';
     protected $_useLanguageRoot = false;

     protected $_tableFile = TABLE_PREFIX.'files';
     protected $_prefixFile = 'files_';

     /**
      * Overwrite method of VSModelBackend::add().
      * @param  array   $data
      * @return VSFileFolderEntity
      */
     public function add($data = array()) {
         if(empty($data)) {
             throw new VSException(__METHOD__.' - Data is empty to add new folder');
         }

         if(empty($data['parent_id'])) {
             throw new VSException(__METHOD__.' - No parent id');
         }

         $data['owner_id'] = $this->_getCreatorId();
         return parent::appendChild($data['parent_id'], $data);
     }

     /**
      * Overwrite method of parent.
      * @param  array  $ids - List of folder id.
      * @return array - List of folders.
      * @see VSModel::getByIds()
      */
     public function getByIds($ids = array(), $limit = null) {
         $folders = parent::getByIds($ids);

         $this->countFiles($folders);

         return $folders;
     }

     /**
      * Move file from a folder to another folder.
      * @param  VSFileFolderEntity $source
      * @param  VSFileFolderEntity $destination
      * @throws VSException
      */
     public function moveFile(VSFileFolderEntity $source, VSFileFolderEntity $destination) {
         $sql = 'UPDATE '.$this->_tableFile.' SET '.$this->_prefixFile.'folder_id = ?
            WHERE '.$this->_prefixFile.'folder_id = ?';
         $result = $this->query($sql, array($destination->getId(),$source->getId()));

         if(false === $result) {
             throw new VSException(
                 'Chuyển file từ thư mục <b>%s</b> đến folder <b>%s</b> thất bại',
                 $source->getTitle(), $destination->getTitle()
             );
         }

         return true;
     }

     /**
      * Suggest folders.
      * @param  string  $keyword
      * @param  integer $limit
      * @return array - VSFileFolderEntity
      */
     public function suggest($keyword, $limit = 15) {
         $sql = 'SELECT * FROM '.$this->_tableName.'
             WHERE '.$this->_fieldPrefix.'title LIKE '.$this->doQuote('%'.$keyword.'%').'
             LIMIT 0,'.intval($limit);
         $data = $this->query($sql);

         $folders = $this->parseEntities($data);

         return $folders;
     }

     /**
      * Overwrite method of parent.
      * @param  integer  $folderId
      * @param  boolean $reload
      * @return VSFileFolderEntity
      */
     public function getItem($folderId = null, $reload = false) {
         $folder = parent::getNode($folderId);
         if(false === $folder) {
             throw new VSException('Không tìm thấy thư mục với ID được cung cấp','file_folder_not_found');
         }

         $this->countFiles(array($folder->getId() => $folder));

         return $folder;
     }

     /**
      * Overwite method of parent. Add counting files process.
      * @param  integer $folderId - Id of folder want to get its children.
      * @return array            - List of VSFileFolderEntity
      */
     public function getChildren($folderId = null) {
         $folders = parent::getChildren($folderId);
         $this->countFiles($folders);

         return $folders;
     }

     /**
      * Count number of files of a folders.
      * @param  array  $folders
      * @return array - List of folder after counted.
      */
     public function countFiles($folders = array()) {
         if(empty($folders)) return array();

         $sql = 'SELECT COUNT(*) AS file_quantity, '.$this->_prefixFile.'folder_id AS folder_id
            FROM '.$this->_tableFile.'
            WHERE '.$this->_prefixFile.'folder_id IN('.VSString::implode(',', VSArray::keys($folders)).')
            GROUP BY '.$this->_prefixFile.'folder_id';
         $data = $this->query($sql);

         foreach($data as $row) {
             $folders[$row['folder_id']]->setNumberOfFiles($row['file_quantity']);
         }

         return $folders;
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
