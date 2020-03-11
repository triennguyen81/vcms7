<?php
/**
 * Class VSFileFolderModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

class VSFileFolderModel extends VSBinaryTree {
	private static $__instance  = null;
	protected $_tableName       = TABLE_PREFIX . 'file_folders';
	protected $_primaryKey      = 'file_folders_id';
	protected $_fieldPrefix     = 'file_folders_';
	protected $_keyField        = 'key';
	protected $_useLanguageRoot = false;

	protected $_tableFile  = TABLE_PREFIX . 'files';
	protected $_prefixFile = 'files_';

	/**
     * Check if a folder name existed.
     * @param  string  $name
	 * @param  integer $parentId - Just check in a specified parent id.
     * @return boolean
     */
	public function hasName($name, $parentId = 0) {
		$sqlCheck = $this->_fieldPrefix.'title = '.$this->doQuote($name);
		if(!empty($parentId)) {
			$sqlCheck .= ' AND '.$this->_fieldPrefix.'parent_id = '.intval($parentId);
		}

		return $this->count($sqlCheck) > 0;
	}

	public function getByName($name = '', $parentId = 0) {
		$conditions = [
			$this->_fieldPrefix.'title' => $name
		];

		if(!empty($parentId)) {
			$conditions[$this->_fieldPrefix.'parent_id'] = intval($parentId);
		}
		
		$data = $this->first([], $conditions);

        if(empty($data)) return false;

        return $this->parseEntity($data);
	}

	/**
	 * Overwrite method of VSModelBackend::add().
	 * @param  array   $data
	 * @return VSFileFolderEntity
	 */
	public function add($data = [], $options = []):VSFileFolderEntity {
		if (empty($data)) {
			throw new VSException(__METHOD__ . ' - Data is empty to add new folder');
		}

		if (empty($data['parent_id'])) {
			throw new VSException(__METHOD__ . ' - No parent id');
		}

		$data['owner_id'] = $this->_getCreatorId();

		if(empty($data['real_folder'])) {
			$data['real_folder'] = VSDateTime::create()->format(VSDateTime::DB_DATE);
		}

		return parent::appendChild($data['parent_id'], $data);
	}

	/**
	 * Overwrite method of parent.
	 * @param  array  $ids - List of folder id.
	 * @return array - List of folders.
	 * @see VSModel::getByIds()
	 */
	public function getByIds($ids = [], $limit = null) {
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
		$sql = 'UPDATE ' . $this->_tableFile . ' SET ' . $this->_prefixFile . 'folder_id = ?
            WHERE ' . $this->_prefixFile . 'folder_id = ?';
		$result = $this->query($sql, [$destination->getId(), $source->getId()]);

		if (false === $result) {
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
		$sql = 'SELECT * FROM ' . $this->_tableName . '
             WHERE ' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $keyword . '%') . '
             LIMIT 0,' . intval($limit);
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
		if (false === $folder) {
			throw new VSException('Không tìm thấy thư mục với ID được cung cấp', 'file_folder_not_found');
		}

		$this->countFiles([$folder->getId() => $folder]);

		return $folder;
	}

	/**
	 * Overwite method of parent. Add counting files process.
	 * @param  integer $folderId - Id of folder want to get its children.
	 * @return array            - List of VSFileFolderEntity
	 */
	public function getChildren($folderId = null, $getDisabled = true, $amount = 0) {
		$folders = parent::getChildren($folderId, $getDisabled, $amount);
		$this->countFiles($folders);

		return $folders;
	}

	/**
	 * Count number of files of a folders.
	 * @param  array  $folders
	 * @return array - List of folder after counted.
	 */
	public function countFiles($folders = []) {
		if (empty($folders)) {
			return [];
		}

		$sql = 'SELECT COUNT(*) AS file_quantity, ' . $this->_prefixFile . 'folder_id AS folder_id
            FROM ' . $this->_tableFile . '
            WHERE ' . $this->_prefixFile . 'folder_id IN (' . VSString::implode(',', VSArray::parseInt( VSArray::keys($folders))) . ')
            GROUP BY ' . $this->_prefixFile . 'folder_id';
		$data = $this->query($sql);

		foreach ($data as $row) {
			$folders[$row['folder_id']]->setNumberOfFiles($row['file_quantity']);
		}

		return $folders;
	}

	/**
	 * Get instance of object for Singleton.
	 * @return $__instance - Instance of object.
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	/**
	 * Class constructor. A model need to load an enity.
	 */
	public function __construct() {
		parent::__construct();
		$this->_entity = VSEntity::getInstance()->load($this);
	}

	/**
     * Get all files with specified filters.
     * This function just temporary for search currently. It maybe upgrade for more filters later.
     * @param  array  $filters
     * @return array - List of VSFileEntity
     */
    public function getAll($filters = [])
    {
        $sql = 'SELECT fd.* FROM '.$this->_tableName.' fd ';

        $conditions = [];
        $isSearch = false;
        if(!empty($filters['search'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['search']);
            $noSpace      = str_replace(' ', '', $cleanKeyword);

            if(strlen($noSpace) < 3) {ddd('stop');
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('file_search_keyword_length', 'Số ký tự cho từ khoá <b>%s</b> không hợp lệ. Số ký tự tối thiểu là 4 sau khi loại bỏ khoảng trắng và ký tự đặc biệt. Kết quả tìm kiếm không được áp dụng đối với từ khoá mà bạn nhập vào.'),
                    $keyword
                ));
            }
            else {
                $conditions[] = '(fd.' . $this->_fieldPrefix . 'title LIKE '.$this->doQuote('%'.$cleanKeyword.'%').'
                    OR fd.'.$this->_fieldPrefix.'description  LIKE '.$this->doQuote('%'.$cleanKeyword.'%').')';
            }

            $isSearch = true;
        }

        if(true === $isSearch && empty($conditions)) return [];

        $sql .= 'WHERE '.VSString::implode(' AND ', $conditions);

        $data = $this->query($sql);

        $folders = $this->parseEntities($data);

        return $folders;
    }
}
