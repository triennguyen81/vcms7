<?php
/**
 * Class VSFileUserFolderModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

class VSFileUserFolderModel extends VSModelBackend {
	private static $__instance  = null;
	protected $_tableName       = TABLE_PREFIX . 'user_folders';
	protected $_primaryKey      = 'user_folders_id';
	protected $_fieldPrefix     = 'user_folders_';
	
    protected $_tableFolder = TABLE_PREFIX.'file_folders';
    protected $_prefixFolder = 'file_folders_';

    public $user = null;
    public $modelFile = null;
    public $modelFolder = null;

    public function remove($folderId = 0) {
        if(empty($folderId)) {
            throw new VSException(__METHOD__.' - Folder id is empty');
        }

        $folder = $this->modelFolder->getItem($folderId);
        // Check if user is trying to delete folder of other user
        if(!$this->isOwner($this->user, $folder->getId())) {
            throw new VSException(
                'Folder <b>%s</b> (#%d) không thuộc quyền sở hữu của bạn.',
                'file_folder_not_owner', $folder->getTitle(), $folder->getId()
            );
        }

        if(!$folder->isEmpty()) {
            throw new VSException(
                'Folder <b>%s</b> (#%d) đang chứa file hoặc folder con. Hệ thống chỉ có thể xóa folder rỗng.',
                'file_folder_delete_not_empty', $folder->getTitle(), $folder->getId()
            );
        }

        return $this->modelFolder->deleteNode($folderId);
    }

    public function isOwner(VSUserEntity $user, $folderId = 0) {
        if(empty($folderId)) return false;

        return $this->count(
            $this->_fieldPrefix.'user_id = '.$user->getId().
            ' AND '.$this->_fieldPrefix.'folder_id = '.intval($folderId)
        ) > 0;
    }

    public function getByFolderId($folderId = 0) {
        $sql = 'SELECT fd.* FROM '.$this->_tableFolder.' fd
            RIGHT JOIN '.$this->_tableName.' uf
                ON uf.'.$this->_fieldPrefix.'folder_id = fd.'.$this->_prefixFolder.'id
            WHERE uf.'.$this->_fieldPrefix.'user_id = '.$this->user->getId().'
                AND uf.'.$this->_fieldPrefix.'folder_id = '.intval($folderId).'
            ORDER BY uf.'.$this->_primaryKey.'
            LIMIT 0,1';
        $data = $this->query($sql);
        
        if(empty($data)) return null;

        return $this->modelFolder->parseEntity(VSArray::first($data));
    }

    public function addRoot() {
        // First check if public folder is enabled
        $publicRootFolder = $this->getPublicRoot();

        // Creating root folder of user
        $rootOfUser = $this->modelFolder->add([
            'title' => $this->user->getId(),
            'parent_id' => $publicRootFolder->getId(),
            'description' => 'Root folder of user '.$this->user->name()
        ]);
        
        // Adding relationship
        parent::add([
            'user_id' => $this->user->getId(),
            'folder_id' => $rootOfUser->getId()
        ]);

        return $rootOfUser;
    }

    public function getPublicRoot() {
        $rootFolder = $this->modelFolder->getNode();
        $publicRootFolder = $this->modelFolder->getByName('users', $rootFolder->getId());
        if(false === $publicRootFolder) {
            throw new VSException(
                'Không tìm thấy public folder. Có thể quản trị viên chưa kích hoạt tính năng này. Vui lòng liên hệ với Quản trị website.',
                'file_folder_public_root_not_existed'
            );
        }

        return $publicRootFolder;
    }

    public function add($data = []) {
        // If parent id is empty add folder to root of user
        if(empty($data['parent_id'])) {
            $rootOfUser = $this->getRootOfUser($this->user);
            if(null === $rootOfUser) {
                $rootOfUser = $this->addRoot();
            }

            $data['parent_id'] = $rootOfUser->getId();
        }

        $folder = $this->modelFolder->add($data);
        // Adding relationship
        parent::add([
            'user_id' => $this->user->getId(),
            'folder_id' => $folder->getId()
        ]);

        return $folder;
    }

    public function hasFolder($userId = 0) {

    }
    public function edit($folderId = 0, $data = []) {
        $folder = $this->modelFolder->getItem($folderId);
        // Check if user is trying to delete folder of other user
        if(!$this->isOwner($this->user, $folder->getId())) {
            throw new VSException(
                'Folder <b>%s</b> (#%d) không thuộc quyền sở hữu của bạn.',
                'file_folder_not_owner', $folder->getTitle(), $folder->getId()
            );
        }
        
        return $this->modelFolder->edit($folder->getId(), $data);
    }

	public function getRootOfUser(VSUserEntity $user) {
        $sql = 'SELECT fd.* FROM '.$this->_tableFolder.' fd
            RIGHT JOIN '.$this->_tableName.' uf
                ON uf.'.$this->_fieldPrefix.'folder_id = fd.'.$this->_prefixFolder.'id
            WHERE uf.'.$this->_fieldPrefix.'user_id = '.$user->getId().'
            ORDER BY uf.'.$this->_primaryKey.'
            LIMIT 0,1';
        $data = $this->query($sql);
        
        if(empty($data)) return null;

        return $this->modelFolder->parseEntity(VSArray::first($data));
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
        $this->user = VSUserLoginHandler::getUser();
        $this->modelFile = VSModel::load('File');
        $this->modelFolder = VSModel::load($this->modelFile,'Folder');
    }
}
