<?php
/**
 * Class VSFileHandler
 * This class handle all requested file on system.
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 */

class VSFileHandler
{
    private static $__instance = null;

    /**
     * Contain all featured file of each objects.
     * @var array
     */
    private $__featuredFiles = [];

    /**
     * Contain objects and their list of files.
     * @var array
     */
    private $__files = [];

    /**
     * Contain all not approved file of each objects.
     * @var array
     */
    private $__notApprovedFiles = [];

    /**
     * Contain requested featured file of each object.
     * @var array
     */
    private $__requestedFeaturedFiles = [];

    /**
     * Contain requested file of each objects.
     * @var array
     */
    private $__requestedFiles = [];

    /**
     * Contain requested not approved file of each objects.
     * @var array
     */
    private $__requestedNotApprovedFiles = [];

    private static function __getUploadErrorMessage($fileName, $error)
    {
        $message = '';
        $lang = VSLanguage::currentApp();
        switch ($error) {
            case UPLOAD_ERR_INI_SIZE:
                // The uploaded file exceeds the upload_max_filesize directive in php.ini
                $message = $lang->t('file_upload_error_ini_size', 'Dung lượng vượt quá giới hạn cho phép.');
                break;
            case UPLOAD_ERR_FORM_SIZE:
                // The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form
                $message = $lang->t('file_upload_error_form_size', 'Dung lượng vượt quá giới hạn cho phép của form này');
                break;
            case UPLOAD_ERR_PARTIAL:
                // The uploaded file was only partially uploaded
                $message = $lang->t('file_upload_error_partial', 'Quá trình tải bị ngắt quãng');
                break;
            case UPLOAD_ERR_NO_FILE:
                // No file was uploaded
                $message = $lang->t('file_upload_error_no_file', ' Quá trình tải file thất bại');
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                // Missing a temporary folder
                $message = $lang->t('file_upload_error_no_tmp_dir', 'Folder tạm không tồn tại');
                break;
            case UPLOAD_ERR_CANT_WRITE:
                // Failed to write file to disk
                $message = $lang->t('file_upload_error_cant_write', 'Quá trình ghi file bị lỗi');
                break;
            case UPLOAD_ERR_EXTENSION:
                // File upload stopped by extension
                $message = $lang->t('file_upload_error_extendsion', 'Không thể upload được đuôi file này');
                break;

            default:
                // Unknown error
                $message = $lang->t('file_upload_error_unkown', 'Lỗi không xác định');
                break;
        }

        return $message;
    }

    private static function __localUpload($time = null, $tmpPath = '', $data = [])
    {
        if (empty($time)) {
            throw new VSException(__METHOD__ . 'Time is empty');
        }

        if (empty($tmpPath)) {
            throw new VSException(__METHOD__ . 'Temporary path is empty');
        }

        if (empty($data)) {
            throw new VSException(__METHOD__ . ' - File data is empty');
        }

        $directory = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;

        // If file folders not exists then create it
        if (!is_dir($directory) || !file_exists($directory)) {
            mkdir($directory, 0777, true); // create files folders
        }

        $filePath = $directory . $data['name'] . '.' . $data['extension'];

        // If file name has exists then rename file name with timestamp suffix
        if (is_file($filePath) && file_exists($filePath)) {
            $data['name'] .= '-' . time();
            $safeFileName = $data['name'] . '.' . $data['extension'];
            $filePath = $directory . $safeFileName;
        }

        if (!move_uploaded_file($tmpPath, $filePath)) {
            $lang = VSLanguage::currentApp();
            throw new VSException(
                $fileName . ': ' . $lang->t('file_upload_move_error', 'Chuyển file từ thư mục tạm thất bại')
            );

            return false;
        }

        return $data;
    }

    private static function __googleBucketUpload($time = null, $tmpPath = '', $data = [])
    {
        if (empty($time)) {
            throw new VSException(__METHOD__ . 'Time is empty');
        }

        if (empty($tmpPath)) {
            throw new VSException(__METHOD__ . 'Temporary path is empty');
        }

        if (empty($data)) {
            throw new VSException(__METHOD__ . ' - File data is empty');
        }

        $directory = VSString::replace($time->format('Y-m-d'), '-', '/') . '/';
        $modelFile = VSModel::load('File');
        $filePath = $directory . $data['name'] . '.' . $data['extension'];
        // Check if name already exist, change name
        if ($modelFile->hasName($data['name'])) {
            $data['name'] .= '-' . time();
            $safeFileName = $data['name'] . '.' . $data['extension'];
            $filePath = $directory . $safeFileName;
        }

        VSGoogleCloudStorage::upload($tmpPath, $filePath);

        return $data;
    }

    public static function processUpload($folderId, $storageType = null)
    {
        if (empty($folderId)) {
            throw new VSException('Không xác định được thư mục để upload', 'file_add_empty_folder');
        }

        $inputFiles = VSRequest::files('files');
        if (!is_array($inputFiles) || empty($inputFiles)) {
            throw new VSException('Không có file nào được chọn để tải lên', 'file_upload_empty');
        }
        
        // Make single upload to multiple
        $results = ['has_error' => false];
        $lang = VSLanguage::currentApp();
        $fileNames = VSRequest::post('name');
        $modelFile = VSModel::load('File');
        foreach ($inputFiles['error'] as $k => $error) {
            $fileName = $inputFiles['name'][$k];
            // If file upload error, get message
            if ($error != UPLOAD_ERR_OK) {
                $results['has_error'] = true;
                $results['errorMessages'][] = self::__getUploadErrorMessage($fileName, $error);
                continue;
            }

            $safeFileName = VSFile::filterName($fileName);
            $fileExtension = VSFile::getExtension($safeFileName);
            $fileType = VSFileType::getByExtension($fileExtension);
            if (false === $fileType) {
                $results['has_error'] = true;
                $results['errorMessages'][] = $fileName . ': ' . $lang->t('file_upload_error_type', 'Loại file không được phép upload. Vui lòng kiểm tra trong mục quản lý loại file.');
                continue;
            }

            $time = VSDateTime::create();
            if (null === $storageType) {
                $storageType = VSRequest::post('storage_type');
            }

            $dataFile = [
                'name' => VSFile::getName($safeFileName),
                'extension' => $fileExtension,
                'title' => $fileName,
                'type_id' => $fileType->getId(),
                'size' => intval($inputFiles['size'][$k]),
                'created_at' => $time->format(VSDateTime::DB_DATETIME),
                'folder_id' => $folderId,
                'real_folder' => $time->format('Y-m-d'),
                'storage_type' => $storageType,
            ];

            $tmpPath = $inputFiles['tmp_name'][$k];

            try {
                switch ($storageType) {
                    case VSFileStorageType::GOOGLE_CLOUD_BUCKET:
                        $dataFile = self::__googleBucketUpload($time, $tmpPath, $dataFile);
                        break;
                    
                    default:
                        $dataFile = self::__localUpload($time, $tmpPath, $dataFile);
                        break;
                }

                $results['file_ids'][] = $modelFile->add($dataFile);
            } catch (VSException $e) {
                $results['has_error'] = true;
                $results['errorMessages'][] = $e->message();
            }
        } // end foreach

        return $results;
    }

    /**
     * Get thumbnail URL by specified file path.
     * If file does not exist, it will be auto generated from specified file.
     * @see VSFileTypeImage::getThumbURLFromFilePath()
     */
    public static function getThumbURLFromFilePath($filePath = '', $width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        return VSFileTypeImage::getThumbURLFromFilePath($filePath, $width, $height, $cropMethod, $backgroundColor);
    }

    /**
     * Get featured file by specified object.
     * @param  string  $object   - Name of object.
     * @param  integer $objectId - Id of object.
     * @return VSFileData
     */
    public static function getFeaturedImageByObject($object = '', $objectId = 0)
    {
        $fileHandler = self::getInstance();

        $modelFile = VSModel::load('File');
        $types = $modelFile->modelType->getAll(array('paging' => false));

        $dataFiles = $modelFile->getFeatured($types, $object, array($objectId));

        if (empty($dataFiles['image']) || !isset($dataFiles['image'][$objectId])) {
            return false;
        }

        return $dataFiles['image'][$objectId];
    }

    /**
     * Load all requested file.
     * @return VSFileHandler
     */
    public static function load()
    {
        $fileHandler = self::getInstance();

        $modelFile = VSModel::load('File');

        $modelFile->loadByHandler($fileHandler);

        return $fileHandler;
    }

    /**
     * Check if file list of an object is empty.
     * @param  VSEntity  $item
     * @param  integer $itemId
     * @return boolean
     */
    public function isEmpty($item = null, $group = 'image', $itemId = 0)
    {
        if (null == $item) {
            return true;
        }

        if ($item instanceof VSEntity) {
            $objectType = VSString::toLower($item->getModuleName());
            $itemId = $item->getId();
        } else {
            if (empty($itemId)) {
                return true;
            }

            $objectType = VSString::toLower($item);
        }

        return empty($this->__files[$objectType][$group][$itemId]);
    }

    /**
     * Get file.
     * @param  VSEntity $item   - String object type or VSEntity.
     * @param  integer  $itemId - Optional. If item is not VSEntity, this one must specified.
     * @param  integer  $fileId - Get file by its id.
     * @return mixed - Array of VSFileData or FileData if $fileId is specified.
     */
    public function get($item = null, $group = 'image', $itemId = 0, $fileId = null)
    {
        if ($item instanceof VSEntity) {
            $objectType = VSString::toLower($item->getModuleName());
            $itemId = $item->getId();
        } else {
            $objectType = VSString::toLower($item);
        }

        if (null === $item
            || !isset($this->__files[$objectType])
            || !isset($this->__files[$objectType][$group])
            || !isset($this->__files[$objectType][$group][$itemId])) {

            // Create no available file
            $file = VSFileEntity::getInstance();
            $fileData = VSFileData::getInstance($file, array(
                'file_data_object_type' => $objectType,
            ));
            $this->add($itemId, $fileData);
        }

        if (null === $fileId && isset($this->__files[$objectType][$group][$itemId])) {
            return $this->__files[$objectType][$group][$itemId];
        }

        if (isset($this->__files[$objectType][$group][$itemId][$fileId])) {
            return $this->__files[$objectType][$group][$itemId][$fileId];
        }

        return null;
    }

    /**
     * Add file to handler.
     * @param  integer $objectId
     * @param  VSFileData  $fileData
     */
    public function add($objectId = 0, VSFileData $fileData = null)
    {
        if (empty($objectId) && empty($fileData)) {
            $this;
        }

        $this->__files[VSString::toLower($fileData->objectType())][$fileData->group()][$objectId][] = $fileData;

        return $this;
    }
    /**
     * Add featured files.
     * @param  string $object
     * @param  array  $featuredFiles
     */
    public function adds($object = '', $files = [])
    {
        $object = VSString::toLower($object);
        if (!isset($this->__files[$object])) {
            $this->__files[$object] = [];
        }

        $this->__files[$object] += $files;
    }

    /**
     * Get all requested featured file.
     * @return array
     */
    public static function getRequested()
    {
        $fileHandler = self::getInstance();

        return $fileHandler->__requestedFiles;
    }

    /**
     * Add request files for each object to handler.
     * @param  string $object
     * @param  array  $objectIds
     * @return VSFileHandler
     */
    public static function request($object = '', $objectIds = []):self
    {
        if (empty($object)) {
            throw new VSException(__METHOD__ . ' - File object is empty');
        }

        $fileHandler = self::getInstance();
        if (empty($objectIds)) {
            return $fileHandler;
        }

        if (!isset($fileHandler->__requestedFiles[$object])) {
            $fileHandler->__requestedFiles[$object] = [];
        }

        if (is_array($objectIds)) {
            $fileHandler->__requestedFiles[$object] = VSArray::merge($fileHandler->__requestedFiles[$object], $objectIds);
        } else {
            $fileHandler->__requestedFiles[$object][] = $objectIds;
        }

        return $fileHandler;
    }

    /**
     * Add not approved files.
     * @param  string $object
     * @param  array  $notApprovedFiles
     */
    public function addNotApproveds($object = '', $notApprovedFiles = [])
    {
        $object = VSString::toLower($object);
        if (!isset($this->__notApprovedFiles[$object])) {
            $this->__notApprovedFiles[$object] = [];
        }

        foreach ($notApprovedFiles as $group => $total) {
            $this->__notApprovedFiles[$object][$group] = $total;
        }
    }

    /**
     * Add featured files.
     * @param  string $object
     * @param  array  $featuredFiles
     */
    public function addFeatureds($object = '', $featuredFiles = [])
    {
        $object = VSString::toLower($object);
        if (!isset($this->__featuredFiles[$object])) {
            $this->__featuredFiles[$object] = [];
        }

        foreach ($featuredFiles as $group => $files) {
            if (isset($this->__featuredFiles[$object][$group])) {
                $this->__featuredFiles[$object][$group] += $files;
            } else {
                $this->__featuredFiles[$object][$group] = $files;
            }
        }
    }

    /**
     * Add a featured file.
     * @param  VSFileData $fileData
     */
    public function addFeatured($objectId = 0, VSFileData $fileData = null)
    {
        if (empty($objectId) && empty($fileData)) {
            $this;
        }

        $this->__featuredFiles[VSString::toLower($fileData->objectType())][$fileData->group()][$objectId] = $fileData;

        return $this;
    }

    public function has($item = null, $group = 'image', $itemId = 0)
    {
        if ($item instanceof VSEntity) {
            $objectType = VSString::toLower($item->getModuleName());
            $itemId = $item->getId();
        } else {
            $objectType = VSString::toLower($item);
        }

        if (!isset($this->__files[$objectType])) {
            return false;
        }

        if (!isset($this->__files[$objectType][$group])) {
            return false;
        }

        return isset($this->__files[$objectType][$group][$itemId]);
    }
    /**
     * Check if an object has featured file.
     * @param  mixed  $item   - String or instance of Object.
     * @param  integer $itemId
     * @return boolean
     */
    public function hasFeatured($item = null, $group = 'image', $itemId = 0)
    {
        if ($item instanceof VSEntity) {
            $objectType = VSString::toLower($item->getModuleName());
            $itemId = $item->getId();
        } else {
            $objectType = VSString::toLower($item);
        }

        if (!isset($this->__featuredFiles[$objectType])) {
            return false;
        }

        if (!isset($this->__featuredFiles[$objectType][$group])) {
            return false;
        }

        if (!isset($this->__featuredFiles[$objectType][$group][$itemId])) {
            return false;
        }

        return $this->__featuredFiles[$objectType][$group][$itemId]->id() > 0;
    }

    /**
     * Get total of not approved file.
     * @param  mixed $item - String of object type or VSEntity.
     * @return int
     */
    public function getNotApproved($item = null, $group = 'image', $itemId = 0)
    {
        if ($item instanceof VSEntity) {
            $objectType = VSString::toLower($item->getModuleName());
            $itemId = $item->getId();
        } else {
            $objectType = VSString::toLower($item);
        }

        if ((null === $item
            || !isset($this->__notApprovedFiles[$objectType])
            || !isset($this->__notApprovedFiles[$objectType][$group][$itemId]))
            && $group == 'image') {
            return 0;
        }

        if (isset($this->__notApprovedFiles[$objectType][$group][$itemId])) {
            return $this->__notApprovedFiles[$objectType][$group][$itemId];
        }

        return 0;
    }

    /**
     * Get all not approved file.
     * @return array
     */
    public static function getRequestedNotApprove()
    {
        $fileHandler = self::getInstance();

        return $fileHandler->__requestedNotApprovedFiles;
    }

    /**
     * Get featured file.
     * @param  mixed $item - String of object type or VSEntity.
     * @return VSFileData
     */
    public function getFeatured($item = null, $group = 'image', $itemId = 0)
    {
        if ($item instanceof VSEntity) {
            $objectType = VSString::toLower($item->getModuleName());
            $itemId = $item->getId();
        } else {
            $objectType = VSString::toLower($item);
        }

        if ((null === $item
            || !isset($this->__featuredFiles[$objectType])
            || !isset($this->__featuredFiles[$objectType][$group][$itemId]))
            && $group == 'image') {
            // Create no available file
            $file = VSFileEntity::getInstance();
            $fileData = VSFileData::getInstance($file, array(
                'file_data_object_type' => $objectType,
                'file_data_group' => $group,
            ));
            $this->addFeatured($itemId, $fileData);
            // For singleton of No image
            $objectType = $fileData->objectType();
        }

        if (isset($this->__featuredFiles[$objectType][$group][$itemId])) {
            return $this->__featuredFiles[$objectType][$group][$itemId];
        }

        return null;
    }

    /**
     * Get all requested featured file.
     * @return array
     */
    public static function getRequestedFeature()
    {
        $fileHandler = self::getInstance();

        return $fileHandler->__requestedFeaturedFiles;
    }

    /**
     * Add request featured to handler.
     * @param  string $object
     * @param  array  $objectIds
     * @return VSFileHandler
     */
    public static function requestFeatured($object = '', $objectIds = [])
    {
        $fileHandler = self::getInstance();

        if (!isset($fileHandler->__requestedFeaturedFiles[$object])) {
            $fileHandler->__requestedFeaturedFiles[$object] = [];
        }

        if (is_array($objectIds)) {
            $fileHandler->__requestedFeaturedFiles[$object] = VSArray::merge($fileHandler->__requestedFeaturedFiles[$object], $objectIds);
        } else {
            $fileHandler->__requestedFeaturedFiles[$object][] = $objectIds;
        }

        return $fileHandler;
    }

    /**
     * Add request featured to handler.
     * @param  string $object
     * @param  array  $objectIds
     * @return VSFileHandler
     */
    public static function requestNotApproved($object = '', $objectIds = [])
    {
        $fileHandler = self::getInstance();

        if (!isset($fileHandler->__requestedNotApprovedFiles[$object])) {
            $fileHandler->__requestedNotApprovedFiles[$object] = [];
        }

        if (is_array($objectIds)) {
            $fileHandler->__requestedNotApprovedFiles[$object] = VSArray::merge($fileHandler->__requestedNotApprovedFiles[$object], $objectIds);
        } else {
            $fileHandler->__requestedNotApprovedFiles[$object][] = $objectIds;
        }

        return $fileHandler;
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    private function __construct()
    {}
}
