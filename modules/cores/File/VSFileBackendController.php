<?php
/**
 * Class VSFileBackendController
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS.'Type'.DS.'VSFileTypeUpload'.PHP_EXT;

class VSFileBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__paramUrl        = '';

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function folder()
    {
        $this->view->make(array(
            'parentFolderId' => VSRequest::vs(2),
        ));
    }

    /**
     * Post file type form process.
     */
    public function postTypes()
    {
        $type = $this->_checkRequestId($this->modelType);

        $this->validate->filterRules(array(
            'mime_type' => 'sanitize_string',
            'status'    => 'intval',
        ));

        $postData = $this->validate->run($this->request->post(),
            array(
                'name'      => 'required',
                'extension' => 'required|alpha_numeric',
                'mime_type' => 'required',
                'icon'      => 'required',
            )
        );

        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                if(false === $type) {
                    $this->modelType->add($postData);
                    $msg = $this->lang->t('file_type_add_success', 'Thêm loại file thành công!');
                }
                else {
                    $this->modelType->edit($type->getId(), $postData);
                    $msg = $this->lang->t('file_type_edit_success', 'Sửa loại file thành công!');
                }

                VSAlert::setSuccess($msg);
                VSRedirect::to('file/type');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            VSAlert::setError($errors);
            $types = $this->modelType->getAll();

            $this->view->render('File/types', array(
                'types' => $types,
                'type'  => $type,
            ));
        }
    }

    /**
     * File type page.
     */
    public function type()
    {
        $type = $this->_checkRequestId($this->modelType);
        $types = $this->modelType->getAll();

        $this->view->render('File/types', array(
            'types' => $types,
            'type'  => $type
        ));
    }

    private function __importFile($folderId = 0, VSFileObject $object) {
        $dataFile    = array(
            'name'          => VSString::removeLast($object->name(),'.'),
            'extension'     => $object->extension(),
            'types_id'      => $this->modelType->getIdByExt($object->extension()),
            'size'          => filesize($object->path()),
            'real_folder'   => date('Y-m-d'),
            'categories_id' => $folderId,
        );

        $dirPath = VS_UPLOAD_FILES_PATH . str_replace('-', DS, $dataFile['real_folder']) . DS;

        // If file type not exists
        if (!$dataFile['types_id']) {
            VSAlert::setError(sprintf($this->lang->t(VSRequest::vs(0) . '_type_not_exist', 'Loại file %s không tồn tại'), $object->extension()));
            return;
        }

        // Creating folder
        VSDir::make($dirPath);
        $filePath = $dirPath . $dataFile['name'] . '.' . $dataFile['extension'];

        // If file name has exists then rename file name with timestamp suffix
        if (VSFile::exists($filePath)) {
            $dataFile['name'] .= '-' . time();
            $fileNameSafe = $dataFile['name'] . '.' . $dataFile['extension'];
            $filePath    = $dirPath . $fileNameSafe;
        }

        if (VSFile::move($object->path(), $filePath)) {
            if ($this->model->add($dataFile,true)) {
                $notError = 1;
            } else {
                VSFile::remove($filePath);
                VSDebug::logError(sprintf('Lỗi thêm dữ liệu file [%s] vào database.'), $inputFiles['name'][$k]);
            }
        } else {
            VSDebug::logError(sprintf('Lỗi di chuyển file [%s] từ thư mục tạm đến thư mục upload.'), $inputFiles['name'][$k]);
        }
    }

    public function __importDirectory($folderId = 0, VSDirectoryObject $object) {
        $parentCategory = $this->modelCategory->getItem($folderId);
        if (empty($object->name()))
            throw new VSException(__METHOD__.' - Directory name is empty');

        $data = array(
            'title'     => $object->name(),
            'slug'      => VSPath::getInstance()->doSlug($object->name()),
            'parent_id' => $parentCategory->getId(),
        );

        $categoryId = $this->modelCategory->add($data, false);
        $category = $this->modelCategory->getItem($categoryId);

        return $category;
    }

    private function __importProcess($folderId = 0, $objects = array(), $depth = 0) {
        foreach($objects as $object) {
            if($object instanceof VSDirectoryObject) {
                $folder = $this->__importDirectory($folderId, $object);
                // if($depth > 0) ddd($object);
                if(!$object->hasChildren()) continue;

                $this->__importProcess($folder->getId(), $object->children(), $depth+1);
                continue;
            }

            $this->__importFile($folderId, $object);
        }
    }

    public function postImport() {
        $result = array('status' => true, 'message' => '');
        $path = $this->request->post('directory');
        $folderId = VSSession::get('file_folder_id');
        $createSameStructure = empty($this->request->post('create_sub_directory'))?false:true;

        try {
            $objects = VSDir::all($path, true);
            $this->__importProcess($folderId, $objects);

            VSAlert::setSuccess($this->lang->t('file_import_success', 'Đồng bộ thư mục thành công'));
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function import() {
        $uploadPath = VSString::rightTrim(VS_UPLOAD_PATH,'/');
        $directories = VSDir::allDir($uploadPath);
        foreach($directories as $key => $directory) {
            if($directory->name() == 'files') unset($directories[$key]);
        }

        $this->view->make(array(
            'directories' => $directories
        ));
    }

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelType    = VSModel::getInstance()->load($this->model, 'Type');
        $this->modelFolder = VSModel::getInstance()->load($this->model, 'Folder');

        $link     = VSRequest::vs(0);
        $this->view->addNav($this->lang->t('file_nav', 'File'), $link);

        // $callFrom = VSRequest::get('call-from');
        // if (!empty($callFrom)) {
        //     $this->__paramUrl .= '&call-from=' . $callFrom;
        //     $link = '';
        // }
        //
        //
        //
        // if (VSRequest::get('type')) {
        //     $type = VSRequest::get('type');
        //     $this->__paramUrl .= '&type=' . $type;
        //     $this->view->addGlobal('FILE_TYPE', $type);
        // }
        //
        // if (VSRequest::get('limit')) {
        //     $limit = intval(VSRequest::get('limit'));
        //     $this->__paramUrl .= '&limit=' . $limit;
        //     $this->view->addGlobal('FILE_DATA_LIMIT', $limit);
        // }
        //
        // if (VSRequest::get('object')) {
        //     $object = VSRequest::get('object');
        //     $this->__paramUrl .= '&object=' . $object;
        //     $this->view->addGlobal('FILE_DATA_OBJECT', $object);
        // }
        //
        // if (VSRequest::get('item')) {
        //     $item = intval(VSRequest::get('item'));
        //     $this->__paramUrl .= '&item=' . $item;
        //     $this->view->addGlobal('FILE_DATA_ITEM', $item);
        // }
        //
        // if (VSRequest::get('setting')) {
        //     $setting = VSRequest::get('setting');
        //     $this->__paramUrl .= '&setting=' . $setting;
        //     $this->view->addGlobal('FILE_DATA_SETTING', $setting);
        // }
        //
        // if (VSRequest::get('responsive')) {
        //     $responsive = VSRequest::get('responsive');
        //     $this->__paramUrl .= '&responsive=' . $responsive;
        //     $this->view->addGlobal('FILE_DATA_RESPONSIVE', $responsive);
        // }
        //
        // $this->view->addGlobal('CALL_FROM', VSRequest::get('call-from'));
        // $this->view->addGlobal('PARAM_URL', $this->__paramUrl);
    }

    public function postUpdateMultiTypes()
    {
        $this->model = $this->modelType;

        $this->postMultiUpdate('/types');
    }

    public function deleteTypes()
    {
        $id = $this->request->vs(3);

        try {
            $item = $this->modelType->getItem($itemId);

            $this->modelType->remove($itemId);

            VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_types_delete_success', 'Xóa loại file thành công.'));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::vs(0) . '/' . VSRequest::vs(1));
    }

    public function index() {
        $this->view->make(array(
            // 'items'         => $listFiles,
            // 'listFolder'    => $listFolder,
            // 'indexFolder'   => $indexFolder,
            // 'isRoot'        => $isRoot,
            // 'listFileTypes' => VSFileType::getInstance()->getAllIcon(),
        ));
    }

    public function oldindex()
    {

        $rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
        $isRoot     = 0;

        $indexFolder = $rootFolder;
        try {
            if (VSRequest::vs(2) == 'folder') {
                $folderId = intval($this->request->vs(3));
                $indexFolder = $this->modelCategory->getItem($folderId);
                // Save folder position for later pop up
                VSSession::set('file_folder_id',$folderId);
            } elseif($folderId = VSSession::get('file_folder_id')) {
                $indexFolder = $this->modelCategory->getItem($folderId);
            }
        }
        catch(VSException $e) {
            $indexFolder = $rootFolder;
        }

        if ($indexFolder->getId() == $rootFolder->getId()) {
            $isRoot = 1;
        }

        $listFolder     = $this->modelCategory->getChildren($indexFolder->getId());
        $listFolderPath = $this->modelCategory->getPath($indexFolder->getId());

        foreach ($listFolderPath as $k => $path) {
            if ($path->getId() == $rootFolder->getId()) {
                $title = $this->lang->t(VSRequest::vs(0) . '_nav_index', 'Thư mục gốc');
                $url   = $isRoot ? '' : VSRequest::vs(0) . $this->__paramUrl;
            } else {
                $title = $path->getTitle();
                $url   = $path->getId() == $indexFolder->getId() ? '' : VSRequest::vs(0) . '/index/folder/' . $path->getId() . $this->__paramUrl;
            }

            $this->view->addNav($title, $url);
        }

        switch ($fileType = VSRequest::get('type')) {
            case 'image':
                $listFiles = $this->model->getByExt($indexFolder->getId(), explode(',', VSSetting::s('file_image_extension_allow', 'jpeg,jpg,gif,png')));
                break;
            case '':
                $listFiles = $this->model->getAll($indexFolder->getId());
                break;
            default:
                $listFiles = $this->model->getByExt($indexFolder->getId(), explode(',', VSSetting::s('file_{$fileType}_extension_allow', '')));
        }
        $this->view->make(array(
            'items'         => $listFiles,
            'listFolder'    => $listFolder,
            'indexFolder'   => $indexFolder,
            'isRoot'        => $isRoot,
            'listFileTypes' => VSFileType::getInstance()->getAllIcon(),
        ));

    }

    private function __processUpload($folderId)
    {
        $inputFiles = $this->request->files('files');
        $notError   = 0;
        // ddd($inputFiles);

        if (is_array($inputFiles) && !empty($inputFiles)) {
            foreach ($inputFiles['error'] as $k => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $fileNameSafe = VSFile::filterFileName($inputFiles['name'][$k]);
                    $fileExt      = VSFile::getExtension($fileNameSafe);
                    $dataFiles    = array(
                        'name'          => VSFile::getName($fileNameSafe),
                        'extension'     => $fileExt,
                        'types_id'      => $this->modelType->getIdByExt($fileExt),
                        'size'          => intval($inputFiles['size'][$k]),
                        'real_folder'   => date('Y-m-d'),
                        'categories_id' => $folderId,
                    );
                    $filesDir = VS_UPLOAD_FILES_PATH . str_replace('-', DS, $dataFiles['real_folder']) . DS;

                    // If file type not exists
                    if (!$dataFiles['types_id']) {
                        VSAlert::setError(sprintf($this->lang->t(VSRequest::vs(0) . '_type_not_exist', 'Loại file %s không tồn tại'), $fileExt));
                        continue;
                    }

                    // if file folders not exists then create it
                    if (!is_dir($filesDir) || !file_exists($filesDir)) {
                        mkdir($filesDir, 0777, true); // create files folders
                    }

                    $filesPath = $filesDir . $dataFiles['name'] . '.' . $dataFiles['extension'];

                    // if file name has exists then rename file name with timestamp suffix
                    if (is_file($filesPath) && file_exists($filesPath)) {
                        $dataFiles['name'] .= '-' . time();
                        $fileNameSafe = $dataFiles['name'] . '.' . $dataFiles['extension'];
                        $filesPath    = $filesDir . $fileNameSafe;
                    }

                    if (move_uploaded_file($inputFiles['tmp_name'][$k], $filesPath)) {
                        if ($this->model->add($dataFiles,true)) {
                            $notError = 1;
                        } else {
                            @unlink($filesPath);
                            VSDebug::logError(sprintf('Lỗi thêm dữ liệu file [%s] vào database.'), $inputFiles['name'][$k]);
                        }
                    } else {
                        VSDebug::logError(sprintf('Lỗi di chuyển file [%s] từ thư mục tạm đến thư mục upload.'), $inputFiles['name'][$k]);
                    }
                } else {
                    switch ($error) {
                        case UPLOAD_ERR_INI_SIZE:
                            VSDebug::logError(sprintf('Upload file [%s] error: The uploaded file exceeds the upload_max_filesize directive in php.ini', $inputFiles['name'][$k]));
                            break;
                        case UPLOAD_ERR_FORM_SIZE:
                            VSDebug::logError(sprintf('Upload file [%s] error: The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form', $inputFiles['name'][$k]));
                            break;
                        case UPLOAD_ERR_PARTIAL:
                            VSDebug::logError(sprintf('Upload file [%s] error: The uploaded file was only partially uploaded', $inputFiles['name'][$k]));
                            break;
                        case UPLOAD_ERR_NO_FILE:
                            VSDebug::logError(sprintf('Upload file [%s] error: No file was uploaded', $inputFiles['name'][$k]));
                            break;
                        case UPLOAD_ERR_NO_TMP_DIR:
                            VSDebug::logError(sprintf('Upload file [%s] error: Missing a temporary folder', $inputFiles['name'][$k]));
                            break;
                        case UPLOAD_ERR_CANT_WRITE:
                            VSDebug::logError(sprintf('Upload file [%s] error: Failed to write file to disk', $inputFiles['name'][$k]));
                            break;
                        case UPLOAD_ERR_EXTENSION:
                            VSDebug::logError(sprintf('Upload file [%s] error: File upload stopped by extension', $inputFiles['name'][$k]));
                            break;

                        default:
                            VSDebug::logError(sprintf('Upload file [%s] error: Unknown upload error', $inputFiles['name'][$k]));
                            break;
                    }
                }
            } // end foreach
        } // end if uploaded file

        if ($notError) {
            VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_upload_success', 'Tải file lên thành công.'));
        } else {
            VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_upload_fail', 'Tải file lên thất bại'));
        }
    }

    public function postSearch()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', 'Thư mục gốc'), VSRequest::vs(0) . $this->__paramUrl);

        $kw        = VSRequest::post('kw');
        $listFiles = array();

        if (empty($kw)) {
            VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_search_keyword_required', 'Từ khóa tìm kiếm không được rỗng'));
        } else {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_search_title', 'Tìm file'));
            $this->view->addNav($kw);

            try {
                if (VSRequest::get('call-from') == 'rte') {
                    $listFiles = $this->model->searchByExt($kw, explode(',', VSSetting::s('file_image_extension_allow', 'jpeg,jpg,gif,png')));
                } else {
                    $listFiles = $this->model->searchByAll($kw);
                }

                if (empty($listFiles)) {
                    VSAlert::setSuccess($this->lang->t('global_search_empty', 'Không có kết quả tìm kiếm phù hợp'));
                } else {
                    VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_search_success', 'Tìm kiếm file thành công'));
                }
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }

        $this->view->render('File/index', array(
            'items'       => $listFiles,
            'indexFolder' => $this->modelCategory->getModuleRootCategory(VSRequest::vs(0)),
            'searching'   => 1,
        ));
    }

    /**
     * File upload processing.
     */
    public function postUpload()
    {
        $indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(2)));

        if (!$indexFolder->getId()) {
            VSAlert::setError('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $this->__processUpload($indexFolder->getId());

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $indexFolder->getId() . $this->__paramUrl);
    }

    private function __deleteFile($fileId, $folderId, $callFromMultiDelete = false)
    {
        $folder = $this->modelCategory->getItem($folderId);

        if (!$folder->getId()) {
            VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $file = $this->model->getItem($fileId);

        if (!$file->getId()) {
            if ($callFromMultiDelete) {
                VSDebug::logError(sprintf('File cần xóa '%s' không tồn tại', $file->getFileName()));
            } else {
                VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_delete_file_not_exists', 'File cần xóa không tồn tại'));
            }

            return;
        }

        if ($this->model->remove($file->getId())) {
            $fileName   = $file->getFileName();
            $folderPath = str_replace('-', DS, $file->getRealFolder());
            $imgPath    = VS_UPLOAD_PATH . $folderPath . DS . $fileName;
            $thumbPath  = VS_UPLOAD_PATH . $folderPath . DS . IMAGE_THUMBS . DS;

            if (is_file($imgPath) && file_exists($imgPath)) {
                if (!unlink($imgPath)) {
                    VSDebug::logError(sprintf('Xóa file '%s' không thành công', $fileName));
                }

                $listThumbFiles = array_slice(scandir($thumbPath), 2);

                foreach ($listThumbFiles as $v) {
                    // [0-9]+ : width (required)
                    // [0-9]+ : height (required)
                    // [-0-9]* : mode (optional)
                    // [-a-zA-Z0-9]* : background color -fff (optional, - replaced for # because test link image with # not active)
                    $pattern = '/^' . $file->getName() . '-[0-9]+x[0-9]+[-0-9]*[-a-zA-Z0-9]*\.' . $file->getExtension() . '$/';
                    if (preg_match($pattern, $v)) {
                        if (!unlink($thumbPath . $v)) {
                            VSDebug::logError(sprintf('Xóa file image thumb '%s' không thành công', $v));
                        }
                    }
                }
            }

            VSAlert::setSuccess(sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_success', 'Xóa file '%s' thành công'), $fileName));
        } else {
            $msgDeleteFail = sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_fail', 'Xóa file '%s' không thành công.'), $file->getFileName());

            if ($callFromMultiDelete) {
                VSDebug::logError($msgDeleteFail);
            } else {
                VSAlert::setError($msgDeleteFail);
            }
        }
    }

    public function delete()
    {
        $id       = intval(VSRequest::vs(2));
        $folderId = intval(VSRequest::vs(4));

        $this->__deleteFile($id, $folderId);

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $folderId . $this->__paramUrl);
    }

    public function postMultiUpdateFile()
    {
        $folderId = intval(VSRequest::vs(3));
        $postData = $this->request->post();

        if (isset($postData['action_multi_change_order'])) {
            if (isset($postData['hdId']) && !empty($postData['hdId'])) {
                foreach ($postData['hdId'] as $k => $v) {
                    $model->updateOrder(intval($v), intval($postData['chkOrder'][$k]));
                }

                VSAlert::setSuccess($this->lang->t('global_multi_change_order_success', 'Cập nhập thứ tự thành công.'));
            } else {
                VSAlert::setError($this->lang->t('global_multi_change_order_empty', 'Không có đối tượng nào được chọn để cập nhật thứ tự.'));
            }
        }

        if (isset($postData['action_multi_delete'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {

                foreach ($postData['chkId'] as $k => $v) {
                    $this->__deleteFile($v, $folderId);
                }

                VSAlert::setSuccess($this->lang->t('global_multi_delete_success', 'Xóa các đối tượng đã chọn thành công.'));
            } else {
                VSAlert::setError($this->lang->t('global_multi_delete_empty', 'Không có đối tượng nào được chọn để xóa.'));
            }
        }

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $folderId . $this->__paramUrl);
    }

    public function postUpdateData()
    {
        $id         = $this->request->post('id');
        $objectType = $this->request->post('objectType');
        $itemId     = $this->request->post('itemId');
        $key        = $this->request->post('key');
        $value      = $this->request->post('value');
        $data       = array();

        if ($key == 'title') {
            $data['title'] = $value;
        }

        if ($key == 'desc') {
            $data['description'] = $value;
        }

        if ($key == 'alt') {
            $data['alt'] = $value;
        }

        if ($key == 'url') {
            $data['url'] = $value;
        }

        if ($key == 'order') {
            $data['order'] = $value;
        }

        try {
            $this->model->updateData($id, $objectType, $itemId, $data);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }

    }

    public function postDeleteData()
    {
        $id         = $this->request->post('id');
        $objectType = $this->request->post('objectType');
        $itemId     = $this->request->post('itemId');
        $result     = array(
            'error_msg'   => '',
            'success_msg' => '',
        );

        try {
            $this->model->deleteData($id, $objectType, $itemId);
        } catch (VSException $e) {
            $result['error_msg'] = $e->message();
        }

        $result['success_msg'] = $this->lang->t('file_data_delete_sucess', 'Xóa file thành công');

        VSJson::response($result);
    }

    public function saveFolder()
    {
        $id         = intval($this->request->get('id'));
        $cateParent = $this->modelCategory->getItem($id);
        if ($cateParent->getId()) {
            $folderName = $this->request->get('name');

            if (empty($folderName)) {
                echo $this->lang->t(VSRequest::vs(0) . '_folder_name_required', 'Tên thư mục không được để trống');
            } else {
                $data = array(
                    'title'     => $folderName,
                    'slug'      => VSPath::getInstance()->doSlug($folderName),
                    'parent_id' => $cateParent->getId(),
                );

                if ($this->modelCategory->add($data, false)) {
                    echo $this->lang->t(VSRequest::vs(0) . '_add_folder_success', 'Thêm thư mục thành công');
                }
            }
        } else {
            echo $this->lang->t(VSRequest::vs(0) . '_parent_folder_not_found', 'Không tìm thấy thư mục cha.');
        }
    }

    public function editFolder()
    {
        $folder = $this->modelCategory->getItem(intval(VSRequest::vs(2)));

        if (!$indexFolder->getId()) {
            VSAlert::setError('Không tìm thấy thư mục đã chọn', VSRequest::vs(0) . '_folder_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $this->view->render('File/folder', array(
            'folder' => $folder,
        ));
    }

    private function __removeFolder($id, $urlBack)
    {
        $folder         = $this->modelCategory->getItem($id);
        $folderChildren = $this->modelCategory->getChildren($folder->getId());
        $listFiles      = $this->model->getAll($folder->getId());

        if (empty($folderChildren) && empty($listFiles)) {
            if ($this->modelCategory->remove($folder->getId())) {
                VSAlert::setSuccess($this->lang->t(VSRequest::vs(0) . '_delete_folder_success', 'Xóa thư mục thành công'));
            }
        } else {
            VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_delete_folder_error', 'Chỉ cho phép xóa thư mục rỗng'));
        }

        VSRedirect::to($urlBack . '/folder/' . $folder->getParentId() . $this->__paramUrl);
    }

    public function deleteFolder()
    {
        $this->__removeFolder(intval(VSRequest::vs(2)), VSRequest::vs(0) . '/index');
    }

    public function getList()
    {
        $listFileIds        = $this->request->get('listFileIds');
        $objectType         = $this->request->get('objectType');
        $itemId             = $this->request->get('itemId');
        $settingGroup       = $this->request->get('settingGroup');
        $fileType           = $this->request->get('fileType');
        $showFileResponsive = $this->request->get('showFileResponsive');
        $listFids           = $this->model->getFileIdByData($objectType, $itemId);
        $settingFileLimit   = VSSetting::s('{$settingGroup}_file_{$fileType}_limit', 1);
        $result             = array(
            'error_msg'   => '',
            'success_msg' => '',
            'data_return' => '',
        );

        if (empty($objectType)) {
            echo $this->lang->t('file_data_object_type_empty', 'Loại đối tượng cần thêm file không được rỗng');
            return;
        }

        if (empty($listFids)) {
            $listDataFile = array();
        } else {
            $listDataFile = $this->model->getDataByListIds($objectType, $itemId, $listFids);
        }

        foreach ($listFileIds as $k => $v) {
            if (array_key_exists($v, $listDataFile)) {
                unset($listFileIds[$k]);
            }
        }

        if ($settingFileLimit > count($listDataFile)) {
            $listFileGetNew = $this->model->getByListIds($listFileIds);

            if ($settingFileLimit < (count($listDataFile)) + count($listFileGetNew)) {
                $result['error_msg'] = $this->lang->t('file_data_over_limit', 'Số file chọn đã vượt quá giới hạn cho phép');
                echo json_encode($result);
                return;
            }

            if (!empty($itemId)) {
                try {
                    if ($settingFileLimit == 1 && count($listFileIds) == 1) {

                        $this->model->insertOneDataInfo($listFileIds[0], $objectType, $itemId);
                    } else {
                        $this->model->addData($listFileIds, $objectType, $itemId);
                    }
                } catch (VSException $e) {
                    $result['error_msg'] = sprintf($this->lang->t('file_data_add_new', 'Tự động thêm file vào đối tượng '%s#%d' không thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                }

                if (empty($result['error_msg'])) {
                    $result['success_msg'] = sprintf($this->lang->t('file_data_add_new_sucess', 'Tự động thêm file vào đối tượng [%s#%d] thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                    $listFileGetNew        = $this->model->getDataByListIds($objectType, $itemId, $listFileIds);
                }
            }

            foreach ($listFileGetNew as $k => $v) {
                $listDataFile[$k] = $v;
            }
        }

        $tmpl = 'File/list';
        if(strtolower($objectType) == 'banner') $tmpl = 'Banner/images';

        $result['data_return'] = $this->view->render($tmpl,
            array(
                'listFiles'          => $listDataFile,
                'fileObjectType'     => $objectType,
                'fileItemId'         => $itemId,
                'fileSettingGroup'   => $settingGroup,
                'fileType'           => $fileType,
                'listFileTypes'      => VSFileType::getInstance()->getAllIcon(),
                'showFileResponsive' => $showFileResponsive,
            ), false
        );

        echo json_encode($result);
    }

    public function postRemoveRepresentative()
    {
        $dataId     = $this->request->post('dataId');
        $objectType = $this->request->post('objectType');
        $itemId     = $this->request->post('itemId');
        $result     = array(
            'error_msg'   => '',
            'success_msg' => '',
        );

        try {
            $this->model->removeRepresentative($dataId, $objectType, $itemId);
        } catch (VSException $e) {
            $result['error_msg'] = $e->message();
        }

        $result['success_msg'] = $this->lang->t('file_data_change_representative_success', 'Thay đổi file đại diện thành công');

        echo json_encode($result);
    }

    public function postChangeRepresentative()
    {
        $dataId     = $this->request->post('dataId');
        $objectType = $this->request->post('objectType');
        $itemId     = $this->request->post('itemId');
        $result     = array(
            'error_msg'   => '',
            'success_msg' => '',
        );

        try {
            $this->model->setRepresentative($dataId, $objectType, $itemId);
        } catch (VSException $e) {
            $result['error_msg'] = $e->message();
        }

        $result['success_msg'] = $this->lang->t('file_data_change_representative_success', 'Thay đổi file đại diện thành công');

        echo json_encode($result);
    }
}
