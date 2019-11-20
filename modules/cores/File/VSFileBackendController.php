<?php
/**
 * Class VSFileBackendController
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, File 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSFileTypeUpload' . PHP_EXT;
require_once __DIR__ . DS . 'Type' . DS . 'VSFileSearch' . PHP_EXT;

class VSFileBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__returnURL = '';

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

    public function __construct()
    {
        parent::__construct();

        $this->model = VSModel::load($this);
        $this->modelData = VSModel::load($this->model, 'Data');
        $this->modelType = VSModel::load($this->model, 'Type');
        $this->modelFolder = VSModel::load($this->model, 'Folder');

        $link = VSRequest::vs(0);
        $this->view->addNav($this->lang->t('file_nav', 'File'), $link);

        if (!empty(VSRequest::get('return'))) {
            $this->__returnURL = '&' . VSURL::serialize(VSArray::removeKeys(VSRequest::get(), ['vs', 'back']));
            $this->view->addGlobal('returnURL', $this->__returnURL);
        }
    }

    /**
     * Redirection within file module.
     * @param  string $url - URL to redirect after file/
     */
    private function __redirect($url = '')
    {
        if (empty($url)) {
            $url = VSRequest::vs(0);
        }

        if (!empty(VSRequest::get('back'))) {
            VSRedirect::to(VSRequest::get('back') . $this->__returnURL);
        }

        VSRedirect::to($url . $this->__returnURL);
    }

    private function __deleteFileData()
    {
        VSJson::process(function () {
            $fileDataId = $this->request->post('file_data_id');
            $this->modelData->remove($fileDataId);
        });
    }

    private function __setFeaturedFile()
    {
        VSJson::process(function () {
            $fileId = $this->request->post('file_id');
            $group = $this->request->post('group');
            $objectType = $this->request->post('object_type');
            $objectId = $this->request->post('object_id');

            $this->model->start();
            $this->model->setFeatured($fileId, $group, $objectType, $objectId);
            $this->model->end();

            $result['model'] = $this->model;
            $result['message'] = $this->lang->t('file_data_change_featured_success', 'Thay đổi file đại diện thành công');

            return $result;
        });
    }

    private function __removeFeaturedFile()
    {
        VSJson::process(function () {
            $group = $this->request->post('group');
            $objectType = $this->request->post('object_type');
            $objectId = $this->request->post('object_id');

            $this->model->start();
            $this->model->removeFeatured($group, $objectType, $objectId);
            $this->model->end();

            $result['model'] = $this->model;
            $result['message'] = $this->lang->t('file_data_remove_featured_success', 'Gỡ bỏ file đại diện thành công');

            return $result;
        });
    }

    private function __visibleFileData()
    {
        VSJson::process(function () {
            $fileDataId = $this->request->post('file_data_id');
            $fileData = $this->modelData->getItem($fileDataId);
            $value = 1;
            if ($fileData->getVisible()) {
                $value = 0;
            }

            $this->modelData->start();
            $this->modelData->updateField($fileDataId, 'visible', $value);
            $this->modelData->end();
        });
    }

    private function __approveFileData()
    {
        VSJson::process(function () {
            $fileDataId = $this->request->post('file_data_id');
            $this->modelData->start();
            $this->modelData->updateField($fileDataId, 'is_approved', 1);
            $this->modelData->end();

            $result['message'] = $this->lang->t('file_data_approve_success', 'File đã được duyệt thành công');

            return $result;
        });
    }

    public function postData()
    {
        $action = VSString::toLower($this->request->vs(2));

        switch ($action) {
            case 'approve':$this->__approveFileData();
                break;
            case 'visible':$this->__visibleFileData();
                break;
            case 'delete':$this->__deleteFileData();
                break;
            case 'setfeatured':$this->__setFeaturedFile();
                break;
            case 'removefeatured':$this->__removeFeaturedFile();
                break;
            case 'update':$this->__updateFileData();
        }
    }

    private function __saveFolder()
    {
        VSJson::process(function () {
            $folderId = $this->request->post('id');
            $parentId = $this->request->post('parent_id');
            $folderName = $this->request->post('name');

            if (empty($folderName)) {
                throw new VSException('Tên thư mục không được để trống', 'file_folder_name_required');
            }

            $this->modelFolder->start();
            if (!empty($folderId)) {
                $folder = $this->modelFolder->getNode($folderId);
                $this->modelFolder->edit($folderId, array(
                    'title' => $folderName,
                ));

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_edit_success', 'Thư mục <b>%s</b> (#%d) đã được chỉnh sửa thành công'),
                    $folder->getTitle(), $folder->getId()
                ));

                $this->modelFolder->end();

                return;
            }

            $parentFolder = $this->modelFolder->getNode($parentId);
            $folder = $this->modelFolder->add(array(
                'title' => $folderName,
                'parent_id' => $parentFolder->getId(),
            ));

            $this->modelFolder->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_folder_add_success', 'Thêm thư mục <b>%s (#%d)</b> đã được thêm vào <b>%s</b> thành công'),
                $folder->getTitle(), $folder->getId(), $parentFolder->getTitle()
            ));

            $result['model'] = $this->model;
        });
    }

    private function __postConfirmDeleteFolder()
    {
        $folderId = $this->request->post('folder_id');
        $destinationId = $this->request->post('destination');

        $currentFolder = $this->__getCurrentFolder();

        try {
            $folder = $this->modelFolder->getItem($folderId);
            $this->__checkDeleteFolder($folder);

            $destinationFolder = $this->modelFolder->getItem($destinationId);
            if ($folder->getLeft() < $destinationFolder->getLeft()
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
                $this->lang->t('file_folder_move_file', 'Chuyển toàn bộ file từ thư mục <b>%s</b> đến thư mục <b>%s</b> thành công'),
                $folder->isRoot() ? $this->lang->t('file_folder_root', 'Thư mục gốc') : $folder->getTitle(),
                $destinationFolder->getTitle()
            ));
            // Moving children
            $children = $this->modelFolder->getChildren($folder->getId());
            $index = 0;
            foreach ($children as $childId => $child) {
                $this->modelFolder->moveNodeAtIndex($child, $destinationFolder, $index);

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_move_folder', 'Thư mục <b>%s</b> được chuyển đến thư mục <b>%s</b> thành công'),
                    $child->getTitle(),
                    $destinationFolder->isRoot() ? $this->lang->t('file_folder_root', 'Thư mục gốc') : $destinationFolder->getTitle()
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
            $this->__redirect('file/index/' . $currentFolder->getId());
        } catch (VSException $e) {
            $this->model->back();
            VSAlert::reset(); // Flush all set success message
            VSAlert::setError($e->message());

            if (false === $folder) {
                $this->__redirect('file/index/' . $currentFolder->getId());
            }

            $this->__redirect('file/folder/confirmdelete/' . $folder->getId());
        }
    }

    /**
     * Check if folder can delete or not. If cannot delete, throw exception.
     * This function created now for later check with another conditions.
     * @param  VSFileFolderEntity $folder - Folder to check.
     */
    private function __checkDeleteFolder(VSFileFolderEntity $folder)
    {
        if ($folder->getParentId() == 0) {
            // Not allow to delete root folder
            throw new VSException('Bạn không thể xoá thư mục gốc', 'file_delete_root_folder');
        }
    }

    /**
     * Move selected files & folders.
     */
    public function postMultiMove()
    {
        $destinationId = $this->request->post('destination');
        $folderIds = $this->request->post('chk_folder_ids');

        try {
            $parentFolder = $this->modelFolder->getNode($destinationId);
        } catch (VSException $e) {
            VSAlert::setError($this->lang->t('file_folder_error_select_dest', 'Bạn chưa chọn thư mục đích cần chuyển đến hoặc thư mục đích không tồn tại'));
            VSDebug::logError($e->message());
        }

        $folders = $this->modelFolder->getByIds($folderIds);
        foreach ($folders as $folderId => $folder) {
            try {
                $this->modelFolder->start();
                $this->modelFolder->moveNodeAtIndex($folder, $parentFolder);
                $this->modelFolder->end();

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_multi_move_success', 'Thư mục <b>%s</b> đã được chuyển đến <b>%s</b> thành công!'),
                    $folder->getTitle(), $parentFolder->getTitle()
                ));
            } catch (VSException $e) {
                $this->modelFolder->back();
                VSAlert::setError($e->message());
            }
        }

        // Then moving files
        $fileIds = $this->request->post('chk_file_ids');
        if (!empty($fileIds)) {
            try {
                $this->model->start();
                $this->model->moveToFolder($parentFolder, $fileIds);
                $this->model->end();

                $files = $this->model->getByIds($fileIds);
                foreach ($files as $file) {
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('file_multi_move_success', 'File <b>%s</b> đã được chuyển đến <b>%s</b> thành công!'),
                        $file->getTitle(), $parentFolder->getTitle()
                    ));
                }
            } catch (VSException $e) {
                $this->model->back();
                VSAlert::setError($e->message());
            }
        }

        $currentFolder = $this->__getCurrentFolder();
        $this->__redirect('file/index/' . $currentFolder->getId());
    }

    /**
     * Multi delete files & folders action.
     */
    public function postMultiDelete()
    {
        $folderIds = $this->request->post('chk_folder_ids');
        // First deleting folders
        $folders = $this->modelFolder->getByIds($folderIds);
        foreach ($folders as $folderId => $folder) {
            try {
                $this->__checkDeleteFolder($folder);
                if (!$folder->isEmpty()) {
                    throw new VSException(
                        'Thư mục <b>%s</b> có chứa file và thư mục con. Để xoá thư mục này bạn cần phải thao tác xoá tương ứng với từng thư mục.',
                        'file_folder_multi_delete_not_empty', $folder->getTitle()
                    );
                }

                $this->modelFolder->deleteNode($folder->getId());
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_multi_delete_success', 'Thư mục <b>%s</b> đã được xoá thành công!'),
                    $folder->getTitle()
                ));
            } catch (VSException $e) {
                VSAlert::setError($e->message());
            }
        }

        // Then deleting files
        $fileIds = $this->request->post('chk_file_ids');
        foreach ($fileIds as $fileId) {
            try {
                $this->model->start();
                $file = $this->model->remove($fileId);
                $this->model->end();

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_multi_delete_success', 'File <b>%s</b> đã được xoá thành công!'),
                    $file->getTitle()
                ));
            } catch (VSException $e) {
                $this->model->back();
                VSAlert::setError($e->message());
            }
        }

        $currentFolder = $this->__getCurrentFolder();
        $this->__redirect('file/index/' . $currentFolder->getId());
    }

    private function __postResetFolderStructure()
    {
        $max = $this->request->post('max');
        $refresh = ceil($max / 50);

        $this->__redirect('file/folder/reset&max=' . $max . '&refresh=' . $refresh);
    }

    public function postFolder()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'save':$this->__saveFolder();
                break;
            case 'confirmdelete':$this->__postConfirmDeleteFolder();
                break;
            case 'reset':$this->__postResetFolderStructure();
                break;
        }
    }

    private function __createFolder()
    {
        $parentFolder = $this->__getCurrentFolder();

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
        $folderId = $this->request->vs(3);
        $currentFolder = $this->__getCurrentFolder();

        try {
            $this->model->start();
            $folder = $this->modelFolder->getItem($folderId);
            $this->__checkDeleteFolder($folder);

            if (!$folder->isEmpty()) {
                $this->__redirect('file/folder/confirmdelete/' . $folder->getId() . '/' . $currentFolder->getId());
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

        $this->__redirect('file/index/' . $currentFolder->getId());
    }

    private function __editFolder()
    {
        $folderId = $this->request->vs(3);

        try {
            $folder = $this->modelFolder->getNode($folderId);
            $this->view->render('File/Folder/form', array(
                'folder' => $folder,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }
    }

    private function __confirmDeleteFolder()
    {
        $folderId = $this->request->vs(3);
        $currentFolder = $this->__getCurrentFolder();

        try {
            $folder = $this->modelFolder->getItem($folderId);
            $this->__checkDeleteFolder($folder);

            $this->view->render('File/Folder/delete.confirm', array(
                'folder' => $folder,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->__redirect('file/index/' . $currentFolder->getId());
        }
    }

    /**
     * Ajax suggest folders.
     */
    private function __suggestFolder()
    {
        $keyword = $this->request->get('keyword');
        $page = $this->request->get('page');

        if (strlen($keyword) < 3) {
            return VSJson::response([]);
        }

        $rootFolder = $this->modelFolder->getNode();
        $folders = $this->modelFolder->suggest($keyword);

        $result = [];

        foreach ($folders as $folder) {
            $a['id'] = $folder->getId();
            $a['text'] = $folder->getTitle();
            if ($folder->getParentId() != $rootFolder->getId()) {
                $paths = $this->modelFolder->getPath($folder->getId());
                $path = '';
                $count = 1;
                foreach ($paths as $item) {
                    if ($item->getId() == $folder->getId()
                        || $item->getId() == $rootFolder->getId()) {
                        continue;
                    }

                    if ($count == 3) {
                        $path = '../' . $path;
                        break;
                    }

                    $path .= $item->getTitle() . '/';
                    $count++;
                }

                $a['text'] = $path . $a['text'];
            }
            $result[] = $a;
        }

        $result[] = array(
            'id' => $rootFolder->getId(),
            'text' => $this->lang->t('file_folder_root', 'Thư mục gốc'),
        );

        VSJson::response($result);
    }

    private function __resetFolderStructure()
    {
        $result = true;
        try {
            $processedCount = $this->modelFolder->resetTree();
            VSAlert::setSuccess(VSString::format(
                $this->lang->t('folder_reset_success', '%d folder được thiết lập lại thành công!'),
                $processedCount
            ));

            if (false === $processedCount) {
                VSRedirect::to('file');
            }

        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $result = false;
        }

        $this->view->render('File/Folder/reset', array(
            'processedCount' => $processedCount,
            'result' => $result,
        ));
    }

    private function __resetFolderStructureForm()
    {
        $this->view->render('File/Folder/reset.form');
    }

    public function folder()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'create':
                $this->__createFolder();
                break;
            case 'edit':
                $this->__editFolder();
                break;
            case 'delete':
                $this->__deleteFolder();
                break;
            case 'confirmdelete':
                $this->__confirmDeleteFolder();
                break;
            case 'suggest':
                $this->__suggestFolder();
                break;
            case 'resetform':
                $this->__resetFolderStructureForm();
                break;
            case 'reset':
                $this->__resetFolderStructure();
                break;
        }
    }

    public function __saveType()
    {
        $typeId = $this->request->vs(3);

        $this->validate->filterRules(array(
            'mime_type' => 'sanitize_string',
            'status' => 'intval',
        ));

        $postData = $this->validate->run($this->request->post(),
            array(
                'name' => 'required',
                'extension' => 'required|alpha_numeric',
                'mime_type' => 'required',
                'icon' => 'required',
            )
        );

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if (empty($typeId)) {
                    $this->modelType->add($postData);
                    $msg = $this->lang->t('file_type_add_success', 'Thêm loại file thành công!');
                } else {
                    $type = $this->modelType->getItem($typeId);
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

            $this->view->render('File/Type/index', array(
                'types' => $types,
                'type' => $this->modelType->parseInput($this->request->post()),
            ));
        }
    }

    /**
     * Post file type form process.
     */
    public function postType()
    {
        $action = VSString::toLower($this->request->vs(2));

        switch ($action) {
            case 'save':
                $this->__saveType();
                break;
        }
    }

    private function __typeIndex()
    {
        $typeId = $this->request->vs(3);

        $types = $this->modelType->getAll();
        $type = null;
        if (!empty($typeId)) {
            $type = $this->modelType->getItem($typeId);
        }

        $this->view->render('File/Type/index', array(
            'types' => $types,
            'type' => $type,
        ));
    }

    private function __deleteType()
    {
        $typeId = $this->request->vs(3);

        try {
            $type = $this->modelType->getItem($typeId);

            $this->modelType->start();
            $this->modelType->remove($typeId);
            $this->modelType->end();

            VSAlert::setSuccess($this->lang->t('file_type_delete_success', 'Xóa loại file thành công.'));
        } catch (VSException $e) {
            $this->modelType->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->get('back'));
    }

    /**
     * File type page.
     */
    public function type()
    {
        $action = VSString::toLower($this->request->vs(2));

        switch ($action) {
            case 'delete':
                $this->__deleteType();
                break;
            default:
                $this->__typeIndex();
                break;
        }
    }

    private function __importFile($folderId = 0, VSFileObject $object)
    {
        $time = VSDateTime::create();
        $fileName = VSString::removeLast($object->name(), '.');
        $dataFile = array(
            'name' => $fileName,
            'extension' => $object->extension(),
            'title' => $fileName,
            'type_id' => $this->modelType->getByExtension($object->extension()),
            'size' => filesize($object->path()),
            'created_at' => $time->format(VSDateTime::DB_DATETIME),
            'folder_id' => $folderId,
        );

        $directory = VS_UPLOAD_FILE_PATH . VSString::replace($time->format('Y-m-d'), '-', DS) . DS;

        // If file type not exists
        if (!$dataFile['type_id']) {
            VSAlert::setError(sprintf($this->lang->t(VSRequest::vs(0) . '_type_not_exist', 'Loại file %s không tồn tại'), $object->extension()));
            return;
        }

        // Creating folder
        VSDir::make($directory);
        $filePath = $directory . $dataFile['name'] . '.' . $dataFile['extension'];

        // If file name has exists then rename file name with timestamp suffix
        if (VSFile::exists($filePath)) {
            $dataFile['name'] .= '-' . time();
            $safeFileName = $dataFile['name'] . '.' . $dataFile['extension'];
            $filePath = $directory . $safeFileName;
        }

        if (VSFile::move($object->path(), $filePath)) {
            if ($this->model->add($dataFile, true)) {
                $notError = 1;
            } else {
                VSFile::remove($filePath);
                VSAlert::setError(VSString::format(
                    'Lỗi thêm dữ liệu file <b>%s</b> vào database.', $fileName
                ));
            }
        } else {
            VSAlert::setError(VSString::format(
                'Lỗi di chuyển file [%s] từ thư mục tạm đến thư mục upload.', $fileName
            ));
        }
    }

    public function __importDirectory($folderId = 0, VSDirectoryObject $object)
    {
        $parentFolder = $this->modelFolder->getItem($folderId);
        if (empty($object->name())) {
            throw new VSException(__METHOD__ . ' - Directory name is empty');
        }

        $folder = $this->modelFolder->add(array(
            'title' => $object->name(),
            'parent_id' => $parentFolder->getId(),
        ));

        return $folder;
    }

    private function __importProcess($folderId = 0, $objects = [], $depth = 0)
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
        $result = ['status' => true, 'message' => ''];
        $path = $this->request->post('directory');
        $folderId = VSSession::get('file_folder_id');
        $createSameStructure = empty($this->request->post('create_sub_directory')) ? false : true;

        try {
            $objects = VSDir::all($path, true);
            $this->__importProcess($folderId, $objects);

            VSAlert::setSuccess($this->lang->t('file_import_success', 'Đồng bộ thư mục thành công'));
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function import()
    {
        $uploadPath = VSString::rightTrim(VS_UPLOAD_PATH, '/');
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
    public function redirect($path = 'index')
    {
        VSRedirect::to('file/' . $path);
    }

    public function postUpdateMultiTypes()
    {
        $this->model = $this->modelType;

        $this->postMultiUpdate('/types');
    }

    /**
     * Get current folder, the current folder is last time acess folder.
     * @return VSFileFolderEntity
     */
    private function __getCurrentFolder()
    {
        $currentFolderId = VSSession::get('file_folder_id');
        $currentFolder = $this->modelFolder->getNode($currentFolderId);

        if (false === $currentFolder) {
            // If false, get root folder
            $currentFolder = $this->modelFolder->getNode();
            VSSession::set('file_folder_id', $currentFolder->getId());
        }

        return $currentFolder;
    }

    public function postSearch()
    {
        $keyword = $this->request->post('keyword');
        $type = $this->request->post('type');
        $container = $this->request->post('container');
        $browser = $this->request->get('browser');
        $return = $this->request->post('return');
        $callback = $this->request->post('callback');

        VSRedirect::to('file/search&keyword=' . $keyword . '&type=' . $type . '&container=' . $container .
            '&' . VSURL::serialize($browser) . '&return=' . $return . '&callback=' . $callback
        );
    }

    public function search()
    {
        $keyword = $this->request->get('keyword');
        $type = $this->request->get('type');
        $container = $this->request->get('container');

        $theme = 'File/index';
        $data = [];
        if ($container == 'browser') {
            $theme = 'File/Browser/index';
            $return = $this->request->get('return');

            $options = array(
                'object' => $this->request->get('object'),
                'group' => $this->request->get('group'),
                'responsive' => $this->request->has('responsive') ? $this->request->get('responsive') : false,
            );
            if ($return == 'url') {
                $options['limit'] = 1;
            }

            $browserSetting = new VSFileBrowserSetting($options);

            $data['browserSetting'] = $browserSetting;
            $data['action'] = 'browser';
            $data['callback'] = $this->request->get('callback');
            $data['return'] = $return;
        }

        // Folder searching
        if ($type == VSFileSearch::FOLDER || $type == VSFileSearch::ALL) {
            $data['folders'] = $this->modelFolder->getAll(array(
                'search' => $keyword,
            ));
        }
        // File searching
        if ($type == VSFileSearch::FILE || $type == VSFileSearch::ALL) {
            $data['files'] = $this->model->getAll(array(
                'search' => $keyword,
            ));
        }

        $data['path'][] = $this->modelFolder->parseInput(array(
            'title' => $this->lang->t('file_folder_search_path', 'Tìm kiếm'),
        ));

        $data['keyword'] = $keyword;
        $data['searchType'] = $type;
        $this->view->render($theme, $data);
    }

    public function postLoadPage()
    {
        VSJson::process(function () {
            $folderId = $this->request->post('folder_id');
            $folder = $this->modelFolder->getItem($folderId);

            $page = $this->request->post('page');
            $start = $page * 30;

            $files = $this->model->getByFolder($folder, array(
                'start' => $start,
            ));

            $selectType = $this->request->post('select_type');
            $template = 'File/index.files';
            if (!empty($selectType)) {
                $template = 'File/Browser/index.files';
            }

            if (empty($selectType)) {
                $selectType = 'radio';
            }

            $result['html'] = $this->view->render($template, array(
                'files' => $files,
                'selectType' => $selectType,
            ), false);

            return $result;
        });
    }

    private function __getFolderData()
    {
        $requestFolderId = $this->request->vs(2);
        // Identify folder for index
        if (!empty($requestFolderId)) {
            // Request folder id is not empty
            // Save folder position for later pop up
            VSSession::set('file_folder_id', $requestFolderId);
        }

        $currentFolder = $this->__getCurrentFolder();
        // Get root folder for breadcrumb
        if (!$currentFolder->isRoot()) {
            $rootFolder = $this->modelFolder->getNode();
        } else {
            $rootFolder = $currentFolder;
        }

        // Get path of current folder for breadcrumb
        $path = $this->modelFolder->getPath($currentFolder->getId());
        VSArray::unshift($path, $rootFolder);

        $folders = $this->modelFolder->getChildren($currentFolder->getId());

        $filters = VSArray::removeKeys($this->request->get(), ['vs', 'page']);
        $files = $this->model->getByFolder($currentFolder, $filters);
        /*foreach ($files as $v) {
        $v->getThumbURL(100, 90);
        }*/

        return array(
            'path' => $path,
            'currentFolder' => $currentFolder,
            'folders' => $folders,
            'files' => $files,
        );
    }

    public function postBrowser()
    {
        VSJson::process(function () {
            $fileIds = $this->request->post('chk_file_ids');
            $files = $this->model->getByIds($fileIds);
            $types = $this->modelType->getAll(['paging' => false]);

            $listFileData = [];
            foreach ($files as $file) {
                $fileData = new VSFileData($file);
                $listFileData[] = $fileData;

                if (isset($types[$file->getTypeId()])) {
                    $file->setType($types[$file->getTypeId()]);
                }
            }

            $options = [
                'object' => $this->request->get('object'),
                'group' => $this->request->get('group'),
                'alternate' => $this->request->get('alternate'),
                'responsive' => $this->request->get('responsive') ? $this->request->get('responsive') : false,
            ];

            $browserSetting = new VSFileBrowserSetting($options);

            $result['html'] = $this->view->render('File/Browser/return.list', array(
                'browserSetting' => $browserSetting,
                'listFileData' => $listFileData,
                'isReload' => true,
            ), false);

            return $result;
        });
    }

    public function browser()
    {
        $return = $this->request->get('return');

        $options = array(
            'object' => $this->request->get('object'),
            'group' => $this->request->get('group'),
            'alternate' => $this->request->get('alternate'),
            'responsive' => $this->request->get('responsive') ? $this->request->get('responsive') : false,
        );
        if ($return == 'url') {
            $options['limit'] = 1;
        }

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

    private function __localUpload($time = null, $tmpPath = '', $data = [])
    {
        if(empty($time)) {
            VSAlert::setError(__METHOD__ . 'Time is empty');
            return false;
        }

        if (empty($tmpPath)) {
            VSAlert::setError(__METHOD__ . 'Temporary path is empty');
            return false;
        }

        if (empty($data)) {
            VSAlert::setError(__METHOD__ . ' - File data is empty');
            return false;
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
            VSAlert::setError(
                $fileName . ': ' . $this->lang->t('file_upload_move_error', 'Chuyển file từ thư mục tạm thất bại')
            );

            return false;
        }

        return $data;
    }

    private function __googleBucketUpload($time = null, $tmpPath = '', $data = [])
    {
        if(empty($time)) {
            VSAlert::setError(__METHOD__ . 'Time is empty');
            return false;
        }

        if (empty($tmpPath)) {
            VSAlert::setError(__METHOD__ . 'Temporary path is empty');
            return false;
        }

        if (empty($data)) {
            VSAlert::setError(__METHOD__ . ' - File data is empty');
            return false;
        }

        $directory = VSString::replace($time->format('Y-m-d'), '-', '/') . '/';
        // Check if name already exist, change name
        if ($this->model->hasName($data['name'])) {
            $data['name'] .= '-' . time();
            $safeFileName = $data['name'] . '.' . $data['extension'];
            $filePath = $directory . $safeFileName;
        }

        VSGoogleCloudStorage::upload($tmpPath, $filePath);

        return $data;
    }

    private function __processUpload($folderId)
    {
        if (empty($folderId)) {
            throw new VSException('Không xác định được thư mục để upload', 'file_add_empty_folder');
        }

        $inputFiles = $this->request->files('files');
        if (!is_array($inputFiles) || empty($inputFiles)) {
            throw new VSException('Không có file nào được chọn để tải lên', 'file_upload_empty');
        }

        $fileNames = $this->request->post('name');
        $hasError = false;
        foreach ($inputFiles['error'] as $k => $error) {
            $fileName = $inputFiles['name'][$k];
            // If file upload error, get message
            if ($error != UPLOAD_ERR_OK) {
                $message = $this->__getUploadErrorMessage($fileName, $error);
                VSAlert::setError($fileName . ': ' . $message);

                $hasError = true;
                continue;
            }

            $safeFileName = VSFile::filterName($fileName);
            $fileExtension = VSFile::getExtension($safeFileName);
            $fileType = $this->modelType->getByExtension($fileExtension);
            if (false === $fileType) {
                VSAlert::setError(
                    $fileName . ': ' . $this->lang->t('file_upload_error_type', 'Loại file không được phép upload. Vui lòng kiểm tra trong mục quản lý loại file.')
                );

                $hasError = true;
                continue;
            }

            $time = VSDateTime::create();
            $storageType = $this->request->post('storage_type');
            $dataFile = [
                'name' => VSFile::getName($safeFileName),
                'extension' => $fileExtension,
                'title' => $fileNames[$k],
                'type_id' => $fileType->getId(),
                'size' => intval($inputFiles['size'][$k]),
                'created_at' => $time->format(VSDateTime::DB_DATETIME),
                'folder_id' => $folderId,
                'real_folder' => $time->format('Y-m-d'),
                'storage_type' => $storageType
            ];

            $tmpPath = $inputFiles['tmp_name'][$k];
            switch ($storageType) {
                case VSFileStorageType::GOOGLE_CLOUD_BUCKET:
                    $dataFile = $this->__googleBucketUpload($time, $tmpPath, $dataFile);
                    break;

                default:
                    $dataFile = $this->__localUpload($time, $tmpPath, $dataFile);
                    break;
            }

            if (false === $dataFile) {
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

        $return = empty($this->request->vs(2)) ? 'index' : $this->request->vs(2);

        $this->__redirect('file/' . $return . '/' . $currentFolder->getId());
    }

    /**
     * Delete a single file.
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
        } catch (VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }

        $currentFolder = $this->__getCurrentFolder();
        $this->__redirect('file/index/' . $currentFolder->getId());
    }

    private function __updateFileData()
    {
        VSJson::process(function () {
            $id = $this->request->post('id');
            $field = $this->request->post('field');
            $value = $this->request->post('value');

            $this->modelData->updateField($id, $field, $value);
        });
    }
}
