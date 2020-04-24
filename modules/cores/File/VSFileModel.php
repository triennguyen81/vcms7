<?php
/**
 * Class VSFileModel
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, File 1.1
 */

class VSFileModel extends VSFile
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'files';
    protected $_primaryKey = 'files_id';
    protected $_fieldPrefix = 'files_';

    protected $_tableType = TABLE_PREFIX . 'file_types';
    protected $_prefixType = 'file_types_';

    protected $_tableUrl = TABLE_PREFIX . 'file_url';
    protected $_prefixUrl = 'file_url_';

    public $modelType = null;
    public $modelData = null;

    /**
     * Increase download time of a file.
     * @param  VSFileEntity $file
     */
    public function increaseDownload(VSFileEntity $file)
    {
        $downloaded = $file->getDownloaded() + 1;

        $this->updateField($file->getId(), 'downloaded', $downloaded);
    }

    public function getByName($name = '')
    {
        $data = $this->first([], [
            $this->_fieldPrefix . 'name' => $name,
        ]);

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity($data);
    }

    /**
     * Check if a file name existed.
     * @param  string  $name
     * @return boolean
     */
    public function hasName($name = '')
    {
        return $this->count($this->_fieldPrefix . 'name = ' . $this->doQuote($name)) > 0;
    }

    public function updateData(VSEntity $file, $objectType, $itemId, $group, $data = [])
    {
        $updateData = [];
        // $object     = VSVirtual::translateModule($objectType);

        foreach ($data as $k => $v) {
            $updateData[$this->_prefixData . $k] = $v;
        }

        $this->update(
            $updateData,
            array(
                $this->_prefixData . 'file_id' => $file->getId(),
                $this->_prefixData . 'object_type' => $objectType,
                $this->_prefixData . 'object_id' => $itemId,
                $this->_prefixData . 'group' => $group,
            ),
            '', $this->_tableData
        );
    }

    /**
     * Remove file data of an object.
     * @param  VSEntity $item
     */
    public function removeData(VSEntity $item)
    {
        $sql = 'DELETE FROM ' . $this->_tableData . '
            WHERE ' . $this->_prefixData . 'object_type = ?
            AND ' . $this->_prefixData . 'object_id = ?';

        $result = $this->query($sql, [$item->getModuleName(), $item->getId()]);
        if (false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình xoá file data',
                'file_data_delete_error'
            );
        }
    }

    public function getFeatured($types = [], $object = '', $objectIds = [])
    {
        $objectIds = VSArray::removeNull($objectIds);
        if (empty($object) || empty($objectIds)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' f
            LEFT JOIN ' . $this->_tableData . ' fd
                ON fd.' . $this->_prefixData . 'file_id = f.' . $this->_primaryKey;

        VSModule::blockVersion('File', VSVersion::create('2.2'), function () use (&$sql) {
            $sql .= ' LEFT JOIN ' . $this->_tableUrl . ' fu
                ON fu.' . $this->_prefixUrl . 'file_id =  f.' . $this->_primaryKey;
        });

        $sql .= ' WHERE fd.' . $this->_prefixData . 'object_type = ' . $this->doQuote($object) . '
            AND fd.' . $this->_prefixData . 'object_id IN (' . VSString::implode(',', VSArray::parseInt($objectIds)) . ')
            AND fd.' . $this->_prefixData . 'featured = 1';
        $data = $this->query($sql);

        $listFileData = [];
        foreach ($data as $row) {
            $file = $this->parseEntity($row);
            if (isset($types[$file->getTypeId()])) {
                $file->setType($types[$file->getTypeId()]);
            }

            $fileData = new VSFileData($file, $row);
            $listFileData[$fileData->group()][$fileData->objectId()] = $fileData;
        }

        return $listFileData;
    }

    public function countNotApproved($object = '', $objectIds = [])
    {
        if (empty($object)) {
            return 0;
        }

        $objectType = VSModule::parseName($object);

        if (empty($objectIds)) {
            $sqlWhere = $this->_prefixData . 'object_type =' . $this->doQuote($objectType) . ' AND ' . $this->_prefixData . 'is_approved = 0';

            if (!empty($objectId)) {
                $sqlWhere .= ' AND ' . $this->_prefixData . 'object_id =' . intval($objectId);
            }

            return $this->count($sqlWhere, $this->_tableData);
        }

        $sql = 'SELECT * FROM ' . $this->_tableData . '
            WHERE ' . $this->_prefixData . 'object_type = ' . $this->doQuote($objectType) . '
            AND ' . $this->_prefixData . 'object_id IN (' . VSString::implode(',', VSArray::parseInt($objectIds)) . ')';
        $list = $this->query($sql);

        $listFileData = [];
        foreach ($list as $row) {
            if (!isset($listFileData[$row[$this->_prefixData . 'group']][$row[$this->_prefixData . 'object_id']])) {
                $listFileData[$row[$this->_prefixData . 'group']][$row[$this->_prefixData . 'object_id']] = 0;
            }

            if (!$row[$this->_prefixData . 'is_approved']) {
                $listFileData[$row[$this->_prefixData . 'group']][$row[$this->_prefixData . 'object_id']] += 1;
            }
        }

        return $listFileData;
    }

    public function getData($types = [], $object = '', $objectIds = [])
    {
        if (empty($object) || empty($objectIds)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' f
            LEFT JOIN ' . $this->_tableData . ' fd
                ON fd.' . $this->_prefixData . 'file_id = f.' . $this->_primaryKey;
        
        VSModule::blockVersion('File', VSVersion::create('2.2'), function () use (&$sql) {
            $sql .= ' LEFT JOIN ' . $this->_tableUrl . ' fu
                ON fu.' . $this->_prefixUrl . 'file_id =  f.' . $this->_primaryKey;
        });

        $sql .= ' WHERE fd.' . $this->_prefixData . 'object_type = ' . $this->doQuote($object) . '
            AND fd.' . $this->_prefixData . 'object_id IN (' . VSString::implode(',', VSArray::parseInt($objectIds)) . ')';

        if (!defined('VS_ADMIN')) {
            $sql .= ' AND fd.' . $this->_prefixData . 'is_approved = 1';
            $sql .= ' AND fd.' . $this->_prefixData . 'visible = 1';
        }

        $sql .= ' ORDER BY fd.' . $this->_prefixData . 'order DESC';
        $data = $this->query($sql);

        $listFileData = [];
        foreach ($data as $row) {
            $file = $this->parseEntity($row);
            if (isset($types[$file->getTypeId()])) {
                $file->setType($types[$file->getTypeId()]);
            }

            $fileData = new VSFileData($file, $row);
            $listFileData[$fileData->group()][$fileData->objectId()][$fileData->id()] = $fileData;
        }

        return $listFileData;
    }

    /**
     * Load all files and its data by file handler.
     * @param  VSFileHandler $fileHandler
     */
    public function loadByHandler(VSFileHandler $fileHandler)
    {
        // Get file types
        $types = $this->modelType->getAll(['paging' => false]);

        // First loading the featured request
        foreach ($fileHandler->getRequestedFeature() as $object => $objectIds) {
            $featuredFiles = $this->getFeatured($types, $object, $objectIds);

            if (empty($featuredFiles)) {
                continue;
            }

            $fileHandler->addFeatureds($object, $featuredFiles);
        }

        // Loading the request
        foreach ($fileHandler->getRequested() as $object => $objectIds) {
            $files = $this->getData($types, $object, $objectIds);
            if (empty($files)) {
                continue;
            }

            $fileHandler->adds($object, $files);
        }

        // Loading the not approved request
        foreach ($fileHandler->getRequestedNotApprove() as $object => $objectIds) {
            $notApprovedFiles = $this->countNotApproved($object, $objectIds);

            if (empty($notApprovedFiles)) {
                continue;
            }

            $fileHandler->addNotApproveds($object, $notApprovedFiles);
        }
    }

    public function removeFeatured($group, $objectType, $objectId)
    {
        $objectType = VSVirtual::translateModule($objectType);
        // Update all to non-featured first
        $sql = 'UPDATE ' . $this->_tableData . ' SET ' . $this->_prefixData . 'featured = ?
            WHERE ' . $this->_prefixData . 'group = ?
            AND ' . $this->_prefixData . 'object_type = ?
            AND ' . $this->_prefixData . 'object_id = ?';

        $result = $this->query($sql, [0, $group, $objectType, $objectId]);
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật dữ liệu file', 'file_update_data_error');
        }
    }

    /**
     * Set as file as featured one.
     *
     * @param integer $fileId
     * @param string $group
     * @param string $objectType
     * @param integer $objectId
     * @return void
     */
    public function setFeatured($fileId, $group, $objectType, $objectId)
    {
        $objectType = VSVirtual::translateModule($objectType);
        // Update all to non-featured first
        $this->removeFeatured($group, $objectType, $objectId);
        // Update selected file to featured
        $sql = 'UPDATE ' . $this->_tableData . ' SET ' . $this->_prefixData . 'featured = ?
            WHERE ' . $this->_prefixData . 'group = ?
            AND ' . $this->_prefixData . 'object_type = ?
            AND ' . $this->_prefixData . 'object_id = ?
            AND ' . $this->_prefixData . 'file_id = ?';

        $result = $this->query($sql, [1, $group, $objectType, $objectId, $fileId]);

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật dữ liệu file', 'file_update_data_error');
        }
    }

    /**
     * Load files as file data by files' id.
     * @param  array $fileIds - List of files' id.
     * @return array          - List of VSFileData.
     */
    public function loadDataByIds($fileIds = [], $initData = [])
    {
        if (empty($fileIds)) {
            return [];
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $fileIds) . ')';
        $data = $this->query($sql);

        $listFileData = [];
        foreach ($data as $row) {
            $file = $this->parseEntity($row);

            $initDataRow = $row;
            foreach ($initData[$file->getId()] as $key => $columnData) {
                $initDataRow[$this->_prefixData . $key] = $columnData;
            }

            $fileData = new VSFileData($file, $initDataRow);
            $listFileData[$file->getId()] = $fileData;
        }

        return $listFileData;
    }

    /**
     * Load file data for item.
     * @param  VSEntity $item
     * @return array - List of files & their data loaded.
     */
    public function loadData($objectType, $objectId, $group = '', $filters = [])
    {
        $types = $this->modelType->getAll(['paging' => false]);

        $conditions = [];
        $conditions[] = 'fd.' . $this->_prefixData . 'object_type = ' . $this->doQuote($objectType) . '
        AND fd.' . $this->_prefixData . 'object_id = ' . intval($objectId);

        if (!empty($group)) {
            $conditions[] = 'fd.' . $this->_prefixData . 'group = ' . $this->doQuote($group);
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' f
            LEFT JOIN ' . $this->_tableData . ' fd
                ON fd.' . $this->_prefixData . 'file_id = f.' . $this->_primaryKey;

        VSModule::blockVersion('File', VSVersion::create('2.2'), function () use (&$sql) {
            $sql .= ' LEFT JOIN ' . $this->_tableUrl . ' fu
                ON fu.' . $this->_prefixUrl . 'file_id =  f.' . $this->_primaryKey;
        });

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) . '
            ORDER BY fd.' . $this->_prefixData . 'order DESC';

        if (isset($filters['limit'])) {
            $sql .= ' LIMIT 0,' . intval($filters['limit']);
        }

        $data = $this->query($sql);

        $listFileData = [];
        foreach ($data as $row) {
            $file = $this->parseEntity($row);
            $fileData = new VSFileData($file, $row);
            $listFileData[$fileData->id()] = $fileData;

            if (isset($types[$file->getTypeId()])) {
                $file->setType($types[$file->getTypeId()]);
            }
        }

        return $listFileData;
    }

    public function addData(VSEntity $item, $dataFiles = [])
    {
        if (empty($dataFiles)) {
            return;
        }

        $user = VSAdmin::getAuthenticated();
        $isApproved = 1;
        if (null !== $user && !$user->hasPermission(VSRequest::vs(0) . '/file/approve')) {
            $isApproved = 0;
        }

        foreach ($dataFiles['object'] as $object => $dataObject) {
            $virtualObject = $object;
            $object = VSVirtual::translateModule($object);
            foreach ($dataObject as $group => $data) {
                // Load existing data to ignore adding
                $listFileData = $this->loadData($object, $item->getId(), $group);
                $existedIds = VSArray::keys($listFileData);
                foreach ($data as $dataFile) {
                    if (empty($dataFile['file_id']) || in_array($dataFile['file_id'], $existedIds)) {
                        continue;
                    }

                    $dataFile['object_type'] = $object;
                    $dataFile['object_id'] = $item->getId();
                    $dataFile['group'] = $group;
                    $dataFile['is_approved'] = $isApproved;

                    try {
                        $file = $this->getItem($dataFile['file_id']);
                    } catch (VSException $e) {
                        VSAlert::setError(VSString::format(
                            $this->lang->t('file_add_data_not_found', 'Không tìm thấy file với ID <b>#%d</b> để thêm vào đối tượng <b>%s</b>'),
                            $dataFile['file_id'], $item->getTitle()
                        ));

                        continue;
                    }

                    try {
                        $this->modelData->add($dataFile);
                    } catch (VSException $e) {
                        VSAlert::setError(VSString::format(
                            $this->lang->t('file_add_data_fail', 'File <b>%s</b> thêm vào đối tượng <b>%s</b> bị lỗi!'),
                            $file->getTitle(), $item->getTitle()
                        ));
                    }
                }

                // Set featured file
                if (!isset($dataFiles['featured'][$virtualObject][$group])
                    || intval($dataFiles['featured'][$virtualObject][$group]) == 0) {
                    continue;
                }

                $this->setFeatured($dataFiles['featured'][$virtualObject][$group], $group, $object, $item->getId());
            }
        }
    }

    /**
     * Overwrite method of VSModel::getItem().
     * @param  integer $fileId
     * @param  boolean $reload
     * @return VSFileEntity
     */
    public function getItem($fileId = 0, $reload = false)
    {
        $file = parent::getItem($fileId, $reload);

        $type = $this->modelType->getItem($file->getTypeId());
        $file->setType($type);

        return $file;
    }

    /**
     * Move list of files to folder by their id.
     * @param  VSFileFolderEntity $folder - Destination folder.
     * @param  array  $fileIds
     * @return boolean
     */
    public function moveToFolder(VSFileFolderEntity $folder, $fileIds = [])
    {
        $sqlUpdate = 'UPDATE ' . $this->_tableName . ' SET ' . $this->_fieldPrefix . 'folder_id = ?
            WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $fileIds) . ')';

        $result = $this->query($sqlUpdate, [$folder->getId()]);
        if (false === $result) {
            throw new VSException(
                'Lỗi xảy ra trong quá trình di chuyển file', 'file_multi_move_error'
            );
        }

        return true;
    }

    /**
     * Delete physical file with file stored on local web server.
     *
     * @param VSFileEntity $file
     * @return void
     */
    private function __deleteLocal(VSFileEntity $file)
    {
        $filePath = $file->getPath();
        if (!empty($filePath)) {
            $result = VSFile::unlink($filePath);
            if (false === $result) {
                throw new VSException('Xoá file <b>%s</b> thất bại', 'file_delete_fail', $fileName);
            }
        }

        // Clean all generated thumbnails
        $fileName = $file->getFileName();
        $folderPath = $file->getFolderPath();
        $thumbPath = $folderPath . DS . IMAGE_THUMBS;

        $thumbDirs = array_slice(scandir($thumbPath), 2);
        foreach ($thumbDirs as $dirName) {
            $imgThumbPath = $thumbPath . DS . $dirName . $fileName;
            if (!VSFile::isValid($imgThumbPath)) {
                continue;
            }

            $result = VSFile::unlink($imgThumbPath);
            if (false === $result) {
                VSAlert::setError(VSString::format(
                    $this->lang->t('file_delete_thumb_fail', 'Xoá file thumbnail <b>%s</b> thất bại'),
                    $dirName . DS . $fileName
                ));
            }
        }
    }

    private function __deleteCloudBucket(VSFileEntity $file)
    {
        $filePath = $file->getPath();
        VSGoogleCloudStorage::deleteFile($filePath);
        // Clean all generated thumbnails
    }

    /**
     * Remove file. Overwrite method of VSModelBackend::remove().
     * @param  integer $fileId
     * @return VSFileEntity - Removed file.
     * @throws VSException
     */
    public function remove($fileId = 0)
    {
        $file = parent::remove($fileId);

        // Delete physical file
        switch ($file->getStorageType()) {
            case VSFileStorageType::GOOGLE_CLOUD_BUCKET:
                $this->__deleteCloudBucket($file);
                break;

            default:
                $this->__deleteLocal($file);
                break;
        }

        return $file;
    }

    public function deleteByUser(VSUserEntity $user, $fileId = 0)
    {
        if (empty($fileId)) {
            throw new VSException(__METHOD__ . ' - No specified id to delete file');
        }

        // Check if file is belong to this current user
        $file = $this->getItem($fileId);
        $modelUserFolder = VSModel::load($this, 'UserFolder');
        if (!$modelUserFolder->isOwner($user, $file->getFolderId())) {
            throw new VSException('Bạn đang xóa file không thuộc quyền sở hữu của mình', 'file_delete_not_owner');
        }

        $this->remove($file->getId());

        return $file;
    }

    /**
     * Overwrite method of VSModelBackend::add().
     * @param  array $data
     * @return VSFileEntity
     */
    public function add($data = [], $options = [])
    {
        if (empty($data['name'])) {
            throw new VSException('Tên file rỗng', 'file_add_empty_name');
        }

        if (empty($data['folder_id'])) {
            throw new VSException('Không xác định được thư mục để upload', 'file_add_empty_folder');
        }

        $data['owner_id'] = $this->_getCreatorId();

        $fileId = parent::add($data);
        if ($data['storage_type'] == VSFileStorageType::EXTERNAL) {
            $modelUrl = VSModel::load($this, 'Url');
            $modelUrl->add([
                'file_id' => $fileId,
                'url' => $data['url'],
            ]);
        }

        return $fileId;
    }

    /**
     * Get file in a folder.
     * @param  VSFileFolderEntity $folder
     * @return array - List of VSFileEntity
     */
    public function getByFolder(VSFileFolderEntity $folder, $filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . ' f
            LEFT JOIN ' . $this->_tableType . ' t
            ON t.' . $this->_prefixType . 'id = f.' . $this->_fieldPrefix . 'type_id';

        $conditions = [];
        $conditions[] = 'f.' . $this->_fieldPrefix . 'folder_id = ' . $folder->getId();

        if (!empty($filters['ignore_ids'])) {
            if (is_array($filters['ignore_ids'])) {
                $stringIgnoreIds = VSString::implode(',', $filters['ignore_ids']);
            } else {
                $stringIgnoreIds = trim($filters['ignore_ids'], ',');
            }

            $conditions[] = 'f.' . $this->_primaryKey . ' NOT IN (' . $stringIgnoreIds . ')';
        }

        // Default start index
        $start = 0;
        if (!empty($filters['start'])) {
            $start = $filters['start'];
        }

        $pageSize = 30;

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions) . ' ORDER BY ' . $this->_primaryKey . ' DESC LIMIT ' . $start . ',30';
        $data = $this->query($sql);

        $files = [];
        foreach ($data as $row) {
            $file = $this->parseEntity($row);
            $type = $this->modelType->parseEntity($row);
            $file->setType($type);

            $files[$file->getId()] = $file;
        }

        return $files;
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
        $this->modelType = VSModel::load($this, 'Type');
        $this->modelData = VSModel::load($this, 'Data');
    }

    /**
     * Get all files with specified filters.
     * This function just temporary for search currently. It maybe upgrade for more filters later.
     * @param  array  $filters
     * @return array - List of VSFileEntity
     */
    public function getAll($filters = [])
    {
        $sql = 'SELECT f.*, t.* FROM ' . $this->_tableName . ' f
            LEFT JOIN ' . $this->_tableType . ' t
            ON t.' . $this->_prefixType . 'id = f.' . $this->_fieldPrefix . 'type_id';

        $conditions = [];
        $isSearch = false;
        if (!empty($filters['search'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['search']);
            $noSpace = str_replace(' ', '', $cleanKeyword);

            if (strlen($noSpace) < 3) {
                VSAlert::setWarning(VSString::format(
                    $this->lang->t('file_search_keyword_length', 'Số ký tự cho từ khoá <b>%s</b> không hợp lệ. Số ký tự tối thiểu là 4 sau khi loại bỏ khoảng trắng và ký tự đặc biệt. Kết quả tìm kiếm không được áp dụng đối với từ khoá mà bạn nhập vào.'),
                    $keyword
                ));
            } else {
                $conditions[] = '(f.' . $this->_fieldPrefix . 'name LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . '
                    OR f.' . $this->_fieldPrefix . 'title LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . '
                    OR f.' . $this->_fieldPrefix . 'description  LIKE ' . $this->doQuote('%' . $cleanKeyword . '%') . ')';
            }

            $isSearch = true;
        }

        if (true === $isSearch && empty($conditions)) {
            return [];
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);

        $data = $this->query($sql);

        $files = [];
        foreach ($data as $row) {
            $file = $this->parseEntity($row);
            $type = $this->modelType->parseEntity($row);
            $file->setType($type);

            $files[$file->getId()] = $file;
        }

        return $files;
    }
}
