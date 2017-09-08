<?php
/**
 * Class VSFileBackendController
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, File 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSFileTypeUpload' . PHP_EXT;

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

    private function __deleteFileData() {
        VSJson::process(function() {
            $fileId = $this->request->post('file_id');
            $objectType = $this->request->post('object_type');
            $objectId     = $this->request->post('object_id');

            $this->model->deleteData($fileId, $objectType, $objectId);
        });
    }

    private function __setFeaturedFile() {
        VSJson::process(function() {
            $fileId = $this->request->post('file_id');
            $objectType = $this->request->post('object_type');
            $objectId     = $this->request->post('object_id');

            $this->model->start();
            $this->model->setfeatured($fileId, $objectType, $objectId);
            $this->model->end();
        });
    }

    public function postData()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'delete':$this->__deleteFileData();
                break;
            case 'setfeatured': $this->__setFeaturedFile();
                break;
        }
    }

    private function __saveFolder()
    {
        VSJson::process(function () {
            $folderId = $this->request->post('id');
            $parentId   = $this->request->post('parent_id');
            $folderName = $this->request->post('name');

            if (empty($folderName)) {
                throw new VSException('Tên thư mục không được để trống', 'file_folder_name_required');
            }

            $this->model->start();
            if(!empty($folderId)) {
                $folder = $this->modelFolder->getNode($folderId);
                $this->modelFolder->edit($folderId, array(
                    'title' => $folderName
                ));

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_edit_success', 'Thư mục <b>%s</b> (#%d) đã được chỉnh sửa thành công'),
                    $folder->getTitle(), $folder->getId()
                ));

                $this->model->end();

                return;
            }


            $parentFolder = $this->modelFolder->getNode($parentId);
            $folder       = $this->modelFolder->add(array(
                'title'     => $folderName,
                'parent_id' => $parentFolder->getId(),
            ));

            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_folder_add_success', 'Thêm thư mục <b>%s (#%d)</b> đã được thêm vào <b>%s</b> thành công'),
                $folder->getTitle(), $folder->getId(), $parentFolder->getTitle()
            ));
        });
    }

    private function __postConfirmDeleteFolder() {
        $folderId = $this->request->post('folder_id');
        $destinationId = $this->request->post('destination');

        $currentFolder = $this->__getCurrentFolder();

        try {
            $folder = $this->modelFolder->getItem($folderId);
            $this->__checkDeleteFolder($folder);

            $destinationFolder = $this->modelFolder->getItem($destinationId);
            if($folder->getLeft() < $destinationFolder->getLeft()
            && $folder->getRight() > $destinationFolder->getRight()) {
                throw new VSException(
                    'Bạn không được phép chuyển folder đến folder con để xoá thư mục',
                    'file_folder_delete_move_to_child'
                );
            }

            $this->model->start();
            // First moving file
            $this->modelFolder->moveFile($folder, $destinationFolder);
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_folder_move_file','Chuyển toàn bộ file từ thư mục <b>%s</b> đến thư mục <b>%s</b> thành công'),
                $folder->isRoot()?$this->lang->t('file_folder_root','Thư mục gốc'):$folder->getTitle(),
                $destinationFolder->getTitle()
            ));
            // Moving children
            $children = $this->modelFolder->getChildren($folder->getId());
            $index = 0;
            foreach ($children as $childId => $child) {
                $this->modelFolder->moveNodeAtIndex($child, $destinationFolder, $index);

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_move_folder','Thư mục <b>%s</b> được chuyển đến thư mục <b>%s</b> thành công'),
                    $child->getTitle(),
                    $destinationFolder->isRoot()?$this->lang->t('file_folder_root','Thư mục gốc'):$destinationFolder->getTitle()
                ));
                $index++;
            }

            // Delete the folder if all successfully
            $this->modelFolder->deleteNode($folder->getId());
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_delete_folder_success', 'Xoá thư mục <b>%s (#%d)</b> thành công!'),
                $folder->getTitle(), $folder->getId()
            ));

            $this->model->end();
            // If all successfully, redirect to destination folder
            VSRedirect::to('file/index/'.$currentFolder->getId());
        }
        catch(VSException $e) {
            $this->model->back();
            VSAlert::reset(); // Flush all set success message
            VSAlert::setError($e->message());

            if(false === $folder) {
                VSRedirect::to('file/index/'.$currentFolder->getId());
            }

            VSRedirect::to('file/folder/confirmdelete/'.$folder->getId());
        }
    }

    /**
     * Check if folder can delete or not. If cannot delete, throw exception.
     * This function created now for later check with another conditions.
     * @param  VSFileFolderEntity $folder - Folder to check.
     */
    private function __checkDeleteFolder(VSFileFolderEntity $folder) {
        if($folder->getParentId() == 0) {
            // Not allow to delete root folder
            throw new VSException('Bạn không thể xoá thư mục gốc', 'file_delete_root_folder');
        }
    }

    public function postMultiDelete() {
        $folderIds = $this->request->post('chk_folder_ids');
        // First deleting folders
        $folders = $this->modelFolder->getByIds($folderIds);
        foreach ($folders as $folderId => $folder) {
            try {
                $this->__checkDeleteFolder($folder);
                if(!$folder->isEmpty()) {
                    throw new VSException(
                        'Thư mục <b>%s</b> có chứa file và thư mục con. Để xoá thư mục này bạn cần phải thao tác xoá tương ứng với từng thư mục.',
                        'file_folder_multi_delete_not_empty', $folder->getTitle()
                    );
                }

                $this->modelFolder->deleteNode($folder->getId());
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_multi_delete_success','Thư mục <b>%s</b> đã được xoá thành công!'),
                    $folder->getTitle()
                ));
            }
            catch(VSException $e) {
                VSAlert::setError($e->message());
            }
        }

        // Then deleting files
        $fileIds = $this->request->post('chk_file_ids');
        foreach($fileIds as $fileId) {
            try {
                $this->model->start();
                $file = $this->model->remove($fileId);
                $this->model->end();

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_multi_delete_success','File <b>%s</b> đã được xoá thành công!'),
                    $file->getTitle()
                ));
            }
            catch(VSException $e) {
                $this->model->back();
                VSAlert::setError($e->message());
            }
        }

        $currentFolder = $this->__getCurrentFolder();
        VSRedirect::to('file/index/'.$currentFolder->getId());
    }

    public function postFolder()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'save':$this->__saveFolder();
                break;
            case 'confirmdelete':$this->__postConfirmDeleteFolder();
                break;
        }
    }

    private function __createFolder()
    {
        $parentFolder   = $this->__getCurrentFolder();

        $this->view->render('File/Folder/form', array(
            'parentFolder' => $parentFolder,
        ));
    }

    /**
     * Delete a folder process.
     * Check if folder is not empty, redirect to confirm moving file and sub-folder.
     * Otherwise, just simply delete it.
     */
    private function __deleteFolder()
    {
        $folderId        = $this->request->vs(3);
        $currentFolder = $this->__getCurrentFolder();

        try {
            $this->model->start();
            $folder = $this->modelFolder->getItem($folderId);
            $this->__checkDeleteFolder($folder);

            if(!$folder->isEmpty()) {
                VSRedirect::to('file/folder/confirmdelete/'.$folder->getId().'/'.$currentFolder->getId());
            }

            $folder = $this->modelFolder->deleteNode($folderId);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_delete_folder_success', 'Xoá thư mục %s (#%d) thành công!'),
                $folder->getTitle(), $folder->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('file/index/' . $currentFolder->getId());
    }

    private function __editFolder() {
        $folderId = $this->request->vs(3);

        try {
            $folder = $this->modelFolder->getNode($folderId);
            $this->view->render('File/Folder/form', array(
                'folder' => $folder,
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }
    }

    private function __confirmDeleteFolder() {
        $folderId = $this->request->vs(3);
        $currentFolder = $this->__getCurrentFolder();

        try {
            $folder = $this->modelFolder->getItem($folderId);
            $this->__checkDeleteFolder($folder);

            $this->view->render('File/Folder/delete.confirm', array(
                'folder' => $folder
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('file/index/'.$currentFolder->getId());
        }
    }

    /**
     * Ajax suggest folders.
     */
    private function __suggestFolder() {
        $keyword = $this->request->get('keyword');
        $page = $this->request->get('page');

        if(strlen($keyword) < 3) return VSJson::response(array());

        $rootFolder = $this->modelFolder->getNode();
        $folders = $this->modelFolder->suggest($keyword);

        $result = array();

        foreach($folders as $folder) {
            $a['id'] = $folder->getId();
            $a['text'] = $folder->getTitle();
            if($folder->getParentId() != $rootFolder->getId()) {
                $paths = $this->modelFolder->getPath($folder->getId());
                $path = '';
                $count = 1;
                foreach($paths as $item) {
                    if($item->getId() == $folder->getId()
                    || $item->getId() == $rootFolder->getId()) continue;

                    if($count == 3) {
                        $path = '../'.$path;
                        break;
                    }

                    $path .= $item->getTitle().'/';
                    $count++;
                }

                $a['text'] = $path.$a['text'];
            }
            $result[] = $a;
        }

        $result[] = array(
            'id' => $rootFolder->getId(),
            'text' => $this->lang->t('file_folder_root', 'Thư mục gốc')
        );

        VSJson::response($result);
    }

    public function folder()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'create':$this->__createFolder();
                break;
            case 'edit':$this->__editFolder();
                break;
            case 'delete':$this->__deleteFolder();
                break;
            case 'confirmdelete':$this->__confirmDeleteFolder();
                break;
            case 'suggest':$this->__suggestFolder();
                break;
        }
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

        if (empty($errors)) {
            try {
                if (false === $type) {
                    $this->modelType->add($postData);
                    $msg = $this->lang->t('file_type_add_success', 'Thêm loại file thành công!');
                } else {
                    $this->modelType->edit($type->getId(), $postData);
                    $msg = $this->lang->t('file_type_edit_success', 'Sửa loại file thành công!');
                }

                VSAlert::setSuccess($msg);
                VSRedirect::to('file/type');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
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
        $type  = $this->_checkRequestId($this->modelType);
        $types = $this->modelType->getAll();

        $this->view->render('File/types', array(
            'types' => $types,
            'type'  => $type,
        ));
    }

    private function __importFile($folderId = 0, VSFileObject $object)
    {
        $dataFile = array(
            'name'          => VSString::removeLast($object->name(), '.'),
            'extension'     => $object->extension(),
            'types_id'      => $this->modelType->getIdByExt($object->extension()),
            'size'          => filesize($object->path()),
            'real_folder'   => date('Y-m-d'),
            'categories_id' => $folderId,
        );

        $dirPath = VS_UPLOAD_FILE_PATH . str_replace('-', DS, $dataFile['real_folder']) . DS;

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
            $safeFileName = $dataFile['name'] . '.' . $dataFile['extension'];
            $filePath     = $dirPath . $safeFileName;
        }

        if (VSFile::move($object->path(), $filePath)) {
            if ($this->model->add($dataFile, true)) {
                $notError = 1;
            } else {
                VSFile::remove($filePath);
                VSDebug::logError(sprintf('Lỗi thêm dữ liệu file [%s] vào database.'), $inputFiles['name'][$k]);
            }
        } else {
            VSDebug::logError(sprintf('Lỗi di chuyển file [%s] từ thư mục tạm đến thư mục upload.'), $inputFiles['name'][$k]);
        }
    }

    public function __importDirectory($folderId = 0, VSDirectoryObject $object)
    {
        $parentCategory = $this->modelCategory->getItem($folderId);
        if (empty($object->name())) {
            throw new VSException(__METHOD__ . ' - Directory name is empty');
        }

        $data = array(
            'title'     => $object->name(),
            'slug'      => VSPath::getInstance()->doSlug($object->name()),
            'parent_id' => $parentCategory->getId(),
        );

        $categoryId = $this->modelCategory->add($data, false);
        $category   = $this->modelCategory->getItem($categoryId);

        return $category;
    }

    private function __importProcess($folderId = 0, $objects = array(), $depth = 0)
    {
        foreach ($objects as $object) {
            if ($object instanceof VSDirectoryObject) {
                $folder = $this->__importDirectory($folderId, $object);
                // if($depth > 0) ddd($object);
                if (!$object->hasChildren()) {
                    continue;
                }

                $this->__importProcess($folder->getId(), $object->children(), $depth + 1);
                continue;
            }

            $this->__importFile($folderId, $object);
        }
    }

    public function postImport()
    {
        $result              = array('status' => true, 'message' => '');
        $path                = $this->request->post('directory');
        $folderId            = VSSession::get('file_folder_id');
        $createSameStructure = empty($this->request->post('create_sub_directory')) ? false : true;

        try {
            $objects = VSDir::all($path, true);
            $this->__importProcess($folderId, $objects);

            VSAlert::setSuccess($this->lang->t('file_import_success', 'Đồng bộ thư mục thành công'));
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function import()
    {
        $uploadPath  = VSString::rightTrim(VS_UPLOAD_PATH, '/');
        $directories = VSDir::allDir($uploadPath);
        foreach ($directories as $key => $directory) {
            if ($directory->name() == 'files') {
                unset($directories[$key]);
            }

        }

        $this->view->make(array(
            'directories' => $directories,
        ));
    }

    /**
     * Internal redirect.
     */
    public function redirect($path = 'index') {
        VSRedirect::to('file/'.$path);
    }

    public function __construct()
    {
        parent::__construct();

        $this->model       = VSModel::getInstance()->load($this);
        $this->modelType   = VSModel::getInstance()->load($this->model, 'Type');
        $this->modelFolder = VSModel::getInstance()->load($this->model, 'Folder');

        $link = VSRequest::vs(0);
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

    /**
     * Get current folder, the current folder is last time acess folder.
     * @return VSFileFolderEntity
     */
    private function __getCurrentFolder() {
        $currentFolderId = VSSession::get('file_folder_id');
        $currentFolder   = $this->modelFolder->getNode($currentFolderId);

        if(false === $currentFolder) {
            $currentFolder = $this->modelFolder->getNode();
            VSSession::set('file_folder_id', $currentFolder->getId());
        }

        return $currentFolder;
    }

    private function __getFolderData() {
        $requestFolderId = $this->request->vs(2);
        // Identify folder for index
        if (!empty($requestFolderId)) {
            // Request folder id is not empty
            // Save folder position for later pop up
            VSSession::set('file_folder_id', $requestFolderId);
        }

        $currentFolder = $this->__getCurrentFolder();
        // Get root folder for breadcrumb
        if(!$currentFolder->isRoot()) $rootFolder = $this->modelFolder->getNode();
        else $rootFolder = $currentFolder;
        // Get path of current folder for breadcrumb
        $path = $this->modelFolder->getPath($currentFolder->getId());
        VSArray::unshift($path, $rootFolder);

        $folders         = $this->modelFolder->getChildren($currentFolder->getId());

        $filters = VSArray::removeKeys($this->request->get(),array('vs','page'));
        $files           = $this->model->getByFolder($currentFolder, $filters);

        return array(
            'path' => $path,
            'currentFolder' => $currentFolder,
            'folders'       => $folders,
            'files'         => $files,
        );
    }

    public function postBrowser() {
        VSJson::process(function() {
            $fileIds = $this->request->post('chk_file_ids');
            $files = $this->model->getByIds($fileIds);

            $listFileData = array();
            foreach($files as $file) {
                $fileData = new VSFileData($file);
                $listFileData[$fileData->id()] = $fileData;
            }

            $options = array(
                'object' => $this->request->get('object'),
                'group' => $this->request->get('group'),
                'responsive' => $this->request->has('reponsive')?$this->request->get('responsive'):true
            );

            $browserSetting = new VSFileBrowserSetting($options);

            $result['html'] = $this->view->render('File/Browser/return.list',array(
                'browserSetting' => $browserSetting,
                'listFileData' => $listFileData
            ),false);

            return $result;
        });
    }

    public function browser() {
        $return = $this->request->get('return');

        $options = array(
            'object' => $this->request->get('object'),
            'group' => $this->request->get('group')
        );
        if($return == 'url') $options['limit'] = 1;

        $browserSetting = new VSFileBrowserSetting($options);

        $data = $this->__getFolderData();
        $data['browserSetting'] = $browserSetting;
        $data['action'] = 'browser';
        $data['callback'] = $this->request->get('callback');
        $data['return'] = $return;

        $this->view->render('File/Browser/index', $data);
    }

    /**
     * File index process. List folders and file, upload and other functions.
     */
    public function index()
    {
        $data = $this->__getFolderData();
        $data['action'] = 'index';

        $this->view->make($data);
    }

    public function oldindex()
    {

        $rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
        $isRoot     = 0;

        $indexFolder = $rootFolder;
        try {
            if (VSRequest::vs(2) == 'folder') {
                $folderId    = intval($this->request->vs(3));
                $indexFolder = $this->modelCategory->getItem($folderId);
                // Save folder position for later pop up
                VSSession::set('file_folder_id', $folderId);
            } elseif ($folderId = VSSession::get('file_folder_id')) {
                $indexFolder = $this->modelCategory->getItem($folderId);
            }
        } catch (VSException $e) {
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

    private function __getUploadErrorMessage($fileName, $error)
    {
        $message = '';
        switch ($error) {
            case UPLOAD_ERR_INI_SIZE:
                // The uploaded file exceeds the upload_max_filesize directive in php.ini
                $message = $this->lang->t('file_upload_error_ini_size', 'Dung lượng vượt quá giới hạn cho phép.');
                break;
            case UPLOAD_ERR_FORM_SIZE:
                // The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form
                $message = $this->lang->t('file_upload_error_form_size', 'Dung lượng vượt quá giới hạn cho phép của form này');
                break;
            case UPLOAD_ERR_PARTIAL:
                // The uploaded file was only partially uploaded
                $message = $this->lang->t('file_upload_error_partial', 'Quá trình tải bị ngắt quãng');
                break;
            case UPLOAD_ERR_NO_FILE:
                // No file was uploaded
                $message = $this->lang->t('file_upload_error_no_file', ' Quá trình tải file thất bại');
                break;
            case UPLOAD_ERR_NO_TMP_DIR:
                // Missing a temporary folder
                $message = $this->lang->t('file_upload_error_no_tmp_dir', 'Folder tạm không tồn tại');
                break;
            case UPLOAD_ERR_CANT_WRITE:
                // Failed to write file to disk
                $message = $this->lang->t('file_upload_error_cant_write', 'Quá trình ghi file bị lỗi');
                break;
            case UPLOAD_ERR_EXTENSION:
                // File upload stopped by extension
                $message = $this->lang->t('file_upload_error_extendsion', 'Không thể upload được đuôi file này');
                break;

            default:
                // Unknown error
                $message = $this->lang->t('file_upload_error_unkown', 'Lỗi không xác định');
                break;
        }

        return $message;
    }

    private function __processUpload($folderId)
    {
        if(empty($folderId)) {
            throw new VSException('Không xác định được thư mục để upload', 'file_add_empty_folder');
        }

        $inputFiles = $this->request->files('files');
        if (!is_array($inputFiles) || empty($inputFiles)) {
            throw new VSException('Không có file nào được chọn để tải lên', 'file_upload_empty');
        }

        $fileNames = $this->request->post('name');
        $hasError   = false;
        foreach ($inputFiles['error'] as $k => $error) {
            $fileName = $inputFiles['name'][$k];
            // If file upload error, get message
            if ($error != UPLOAD_ERR_OK) {
                $message = $this->__getUploadErrorMessage($error);
                VSAlert::setError($fileName . ': ' . $message);

                $hasError = true;
                continue;
            }

            $safeFileName  = VSFile::filterName($fileName);
            $fileExtension = VSFile::getExtension($safeFileName);
            $fileType      = $this->modelType->getByExtension($fileExtension);
            if (false === $fileType) {
                VSAlert::setError(
                    $fileName . ': ' . $this->lang->t('file_upload_error_type', 'Loại file không được phép upload. Vui lòng kiểm tra trong mục quản lý loại file.')
                );

                $hasError = true;
                continue;
            }

            $time     = VSDateTime::create();
            $dataFile = array(
                'name'        => VSFile::getName($safeFileName),
                'extension'   => $fileExtension,
                'title'       => $fileNames[$k],
                'type_id'     => $fileType->getId(),
                'size'        => intval($inputFiles['size'][$k]),
                'created_at'  => $time->format(VSDateTime::DB_DATETIME),
                'folder_id'   => $folderId,
            );

            $directory = VS_UPLOAD_FILE_PATH . $time->format('Y' . DS . 'm' . DS . 'd') . DS;

            // If file folders not exists then create it
            if (!is_dir($directory) || !file_exists($directory)) {
                mkdir($directory, 0777, true); // create files folders
            }

            $filePath = $directory . $dataFile['name'] . '.' . $dataFile['extension'];

            // If file name has exists then rename file name with timestamp suffix
            if (is_file($filePath) && file_exists($filePath)) {
                $dataFile['name'] .= '-' . time();
                $safeFileName = $dataFile['name'] . '.' . $dataFile['extension'];
                $filePath     = $directory . $safeFileName;
            }

            if (!move_uploaded_file($inputFiles['tmp_name'][$k], $filePath)) {
                VSAlert::setError(
                    $fileName . ': ' . $this->lang->t('file_upload_move_error', 'Chuyển file từ thư mục tạm thất bại')
                );
                $hasError = true;
                continue;
            }

            try {
                $this->model->add($dataFile);
            } catch (VSException $e) {
                VSAlert::setError($fileName . ': ' . $e->message());
                $hasError = true;
            }
        } // end foreach

        if ($hasError) {
            // Set error title
            VSAlert::setError(null, $this->lang->t('file_upload_fail', 'Tải file thất bại'));
            return false;
        }

        VSAlert::setSuccess($this->lang->t('file_upload_success', 'Tải file lên thành công.'));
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
        try {
            $currentFolder = $this->__getCurrentFolder();
            $this->__processUpload($currentFolder->getId());
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $return = empty($this->request->vs(2))?'index':$this->request->vs(2);
        VSRedirect::to('file/'.$return.'/' . $currentFolder->getId());
    }

    private function __deleteFile($fileId, $folderId, $callFromMultiDelete = false)
    {
        $folder = $this->modelFolder->getItem($folderId);

        if (!$folder->getId()) {
            VSAlert::setError($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $file = $this->model->getItem($fileId);

        if (!$file->getId()) {
            if ($callFromMultiDelete) {
                VSDebug::logError(sprintf('File cần xóa <b>%s</b> không tồn tại', $file->getFileName()));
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
                    VSDebug::logError(sprintf('Xóa file <b>%s</b> không thành công', $fileName));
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
                            VSDebug::logError(sprintf('Xóa file image thumb <b>%s</b> không thành công', $v));
                        }
                    }
                }
            }

            VSAlert::setSuccess(sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_success', 'Xóa file <b>%s</b> thành công'), $fileName));
        } else {
            $msgDeleteFail = sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_fail', 'Xóa file <b>%s</b> không thành công.'), $file->getFileName());

            if ($callFromMultiDelete) {
                VSDebug::logError($msgDeleteFail);
            } else {
                VSAlert::setError($msgDeleteFail);
            }
        }
    }

    /**
     * Delete a sigle file.
     */
    public function delete()
    {
        $fileId = $this->request->vs(2);

        try {
            $this->model->start();
            $file = $this->model->remove($fileId);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_delete_success', 'File <b>%s</b> đã được xoá thành công'),
                $file->getTitle()
            ));
        }
        catch(VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        $currentFolder = $this->__getCurrentFolder();
        VSRedirect::to('file/index/'.$currentFolder->getId());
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
                    $result['error_msg'] = sprintf($this->lang->t('file_data_add_new', 'Tự động thêm file vào đối tượng <b>%s (#%d)</b> không thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                }

                if (empty($result['error_msg'])) {
                    $result['success_msg'] = sprintf($this->lang->t('file_data_add_new_sucess', 'Tự động thêm file vào đối tượng [%s #%d] thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                    $listFileGetNew        = $this->model->getDataByListIds($objectType, $itemId, $listFileIds);
                }
            }

            foreach ($listFileGetNew as $k => $v) {
                $listDataFile[$k] = $v;
            }
        }

        $tmpl = 'File/list';
        if (strtolower($objectType) == 'banner') {
            $tmpl = 'Banner/images';
        }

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
