<?php
/**
 * Class VSFileController
 */

class VSFileBackendController extends VSControllerBackend
{
    private static $__instance = null;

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

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelTypes    = VSModel::getInstance()->load($this, 'VSFileTypeModel');
        $this->modelData     = VSModel::getInstance()->load($this, 'VSFileDataModel');
        $this->modelCategory = VSModel::getInstance()->load('VSCategoryModel');

        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', "Quản lý file"), 'file');
    }

    public function types()
    {
        $id        = intval(VSRequest::vs(2));
        $listTypes = $this->modelTypes->getAll();
        $fileType  = $id ? $this->modelTypes->getItem($id) : array();

        $this->view->make(array(
            'listTypes' => $listTypes,
            'fileType'  => $fileType,
        ));
    }

    public function postTypes()
    {
        $id       = intval(VSRequest::vs(2));
        $fileType = $id ? $this->modelTypes->getItem($id) : array();
        $this->validate->filterRules(array(
            'file_types_mime_type' => 'sanitize_string',
            'file_types_order'     => 'intval',
            'file_types_status'    => 'intval',
        ));
        $postData = $this->validate->run($this->request->post(),
            array(
                'file_types_name'      => 'required',
                'file_types_extension' => 'required|alpha_numeric',
                'file_types_mime_type' => 'required',
                'file_types_icon'      => 'required',
            )
        );

        if ($postData === false) {
            $this->setErrors($this->validate->getErrors($this));

            $this->view->make(array(
                'listTypes' => $this->modelTypes->getAll(),
                'fileType'  => $this->modelTypes->getEntity($this->request->post()),
            ));

            return;
        }

        // Add new
        if (empty($fileType)) {
            try {
                $this->modelTypes->add($postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->make(array(
                    'listTypes' => $this->modelTypes->getAll(),
                    'fileType'  => $this->modelTypes->getEntity($this->request->post()),
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_types_add_success', 'Thêm loại file thành công.');
        } else {
            // Edit
            try {
                $this->modelTypes->edit($fileType->getId(), $postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->make(array(
                    'listTypes' => $this->modelTypes->getAll(),
                    'fileType'  => $fileType,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_types_edit_success', 'Sửa loại file thành công.');
        }

        $this->setMessage($msg);

        VSRedirect::to(VSRequest::vs(0) . SLASH . VSRequest::vs(1));
    }

    public function postUpdateMultiTypes()
    {
        $this->model = $this->modelTypes;

        $this->postMultiUpdate('/types');
    }

    public function deleteTypes()
    {
        $id = $this->request->vs(3);

        try {
            $item = $this->modelTypes->getItem($itemId);

            $this->modelTypes->remove($itemId);

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_types_delete_success', 'Xóa loại file thành công.'));
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to(VSRequest::vs(0) . SLASH . VSRequest::vs(1));
    }

    public function index()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', "Thư mục gốc"));

        $rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
        $isRoot     = 0;

        if (VSRequest::vs(2) == 'folder') {
            $indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(3)));
        } else {
            $indexFolder = $rootFolder;
        }

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0));
        }

        if ($indexFolder->getId() == $rootFolder->getId()) {
            $isRoot = 1;
        }

        $listFolder = $this->modelCategory->getCategoryChildren($indexFolder->getId());

        $this->view->make(array(
            'items'       => $this->model->getAll($indexFolder->getId()),
            'listFolder'  => $listFolder,
            'indexFolder' => $indexFolder,
            'isRoot'      => $isRoot,
        ));
    }

    public function postUpload()
    {
        $indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(2)));

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0));
        }

        $inputFiles = $this->request->files('files');
        // ddd($inputFiles);

        if (is_array($inputFiles) && !empty($inputFiles)) {
            foreach ($inputFiles['error'] as $k => $error) {
                if ($error == UPLOAD_ERR_OK) {
                    $fileNameSafe = VSFile::filterFileName($inputFiles['name'][$k]);
                    $fileExt      = VSFile::getExtension($fileNameSafe);
                    $dataFiles    = array(
                        'files_name'          => VSFile::getName($fileNameSafe),
                        'files_extension'     => $fileExt,
                        'files_types_id'      => $this->modelTypes->getIdByExt($fileExt),
                        'files_size'          => intval($inputFiles['size'][$k]),
                        'files_real_folder'   => date('Y-m-d'),
                        'files_categories_id' => $indexFolder->getId(),
                    );
                    $filesDir = VS_UPLOAD_FILES_PATH . str_replace('-', DS, $dataFiles['files_real_folder']) . DS;

                    // If file type not exists
                    if (!$dataFiles['files_types_id']) {
                        $this->setErrors(sprintf($this->lang->t(VSRequest::vs(0) . '_type_not_exist', 'Loại file %s không tồn tại'), $fileExt));
                        continue;
                    }

                    $notError = 1;

                    // if file folders not exists then create it
                    if (!is_dir($filesDir) || !file_exists($filesDir)) {
                        mkdir($filesDir, 0777, true); // create files folders
                    }

                    $filesPath = $filesDir . $fileNameSafe;

                    // if file name has exists then rename file name with timestamp suffix
                    /*if (is_file($filesPath) && file_exists($filesPath)) {
                    $dataFiles['files_name'] .= '-' . time();
                    $fileNameSafe = $dataFiles['files_name'] . '.' . $dataFiles['files_extension'];
                    $filesPath    = $filesDir . $fileNameSafe;
                    }*/

                    if (move_uploaded_file($inputFiles['tmp_name'][$k], $filesPath)) {
                        if ($this->model->add($dataFiles)) {

                        } else {
                            @unlink($filesPath);
                            $this->setErrors(sprintf($this->lang->t(VSRequest::vs(0) . '_move_uploaded_file', 'Lỗi thêm dữ liệu file %s'), $inputFiles['name'][$k]));
                        }
                    } else {
                        $this->setErrors(sprintf($this->lang->t(VSRequest::vs(0) . '_move_uploaded_file', 'Lỗi di chuyển file %s'), $inputFiles['name'][$k]));
                    }
                } // end if upload file not error
            } // end foreach
        } // end if uploaded file

        if ($notError) {
            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_upload_success', 'Tải file lên thành công.'));
        } else {
            $this->setErrors($this->lang->t(VSRequest::vs(0) . '_upload_fail', 'Tải file lên thất bại'));
        }

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $indexFolder->getId());
    }

    private function __deleteFile($fileId, $folderId, $callFromAjax = false)
    {
        $folder = $this->modelCategory->getItem($folderId);

        if (!$folder->getId()) {
            if ($callFromAjax) {
                VSDebug::logError('Không tìm thấy thư mục chứa file tải lên');
            } else {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
                VSRedirect::to(VSRequest::vs(0));
            }
        }

        $file = $this->model->getItem($fileId);

        if (!$file->getId()) {
            if ($callFromAjax) {
                VSDebug::logError(sprintf('File cần xóa "%s" không tồn tại', $file->getFileName()));
            } else {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_delete_file_not_exists', 'File cần xóa không tồn tại'));
                VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $folder->getId());
            }
        }

        if ($this->model->remove($file->getId())) {
            $fileName   = $file->getFileName();
            $folderPath = str_replace('-', DS, $file->getRealFolder());
            $imgPath    = VS_UPLOAD_FILES_PATH . $folderPath . DS . $fileName;
            $thumbPath  = VS_UPLOAD_FILES_PATH . $folderPath . DS . IMAGE_THUMBS . DS;

            if (is_file($imgPath) && file_exists($imgPath)) {
                if (!unlink($imgPath)) {
                    VSDebug::logError(sprintf('Xóa file "%s" không thành công', $fileName));
                }

                $listThumbFiles = array_slice(scandir($thumbPath), 2);

                foreach ($listThumbFiles as $v) {
                    $pattern = '/^' . $file->getName() . '-[0-9]+x[0-9]+\.' . $file->getExtension() . '$/';
                    if (preg_match($pattern, $v)) {
                        if (!unlink($thumbPath . $v)) {
                            VSDebug::logError(sprintf('Xóa file image thumb "%s" không thành công', $v));
                        }
                    }
                }
            }

            $this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_success', 'Xóa file "%s" thành công'), $fileName));
        }
    }

    public function delete()
    {
        $id       = intval(VSRequest::vs(2));
        $folderId = intval(VSRequest::vs(4));

        $this->__deleteFile($id, $folderId);

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $folderId);
    }

    public function folder()
    {
        $this->view->make(array(
            'cateParentId' => VSRequest::vs(2),
        ));
    }

    public function postFolder()
    {
        $id         = intval($this->request->post('id'));
        $cateParent = $this->modelCategory->getItem($id);

        if ($cateParent->getId()) {
            $folderName = $this->request->post('name');

            if (empty($folderName)) {
                echo $this->lang->t(VSRequest::vs(0) . '_folder_name_required', 'Tên thư mục không được để trống');
            } else {
                $data = array(
                    'categories_title'     => $folderName,
                    'categories_slug'      => VSPath::getInstance()->doSlug($folderName),
                    'categories_parent_id' => $cateParent->getId(),
                );

                if ($this->modelCategory->add($data)) {
                    echo $this->lang->t(VSRequest::vs(0) . '_add_folder_success', 'Thêm thư mục thành công');
                }
            }
        } else {
            echo $this->lang->t(VSRequest::vs(0) . '_parent_folder_not_found', 'Không tìm thấy thư mục cha.');
        }
    }

    public function deleteFolder()
    {
        $id             = intval(VSRequest::vs(2));
        $folder         = $this->modelCategory->getItem($id);
        $folderChildren = $this->modelCategory->getCategoryChildren($folder->getId());
        $listFiles      = $this->model->getAll($folder->getId());

        if (empty($folderChildren) && empty($listFiles)) {
            if ($this->modelCategory->remove($folder->getId())) {
                $this->setMessage($this->lang->t(VSRequest::vs(0) . '_delete_folder_success', 'Xóa thư mục thành công'));
            }
        } else {
            $this->setErrors($this->lang->t(VSRequest::vs(0) . '_delete_folder_error', 'Chỉ cho phép xóa thư mục rỗng'));
        }

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $folder->getParentId());
    }

    private function __isModuleInstalled($moduleName = "")
    {
        // Check if module is installed
        $moduleModel = VSModel::getInstance()->load('VSModuleModel');
        $check       = $moduleModel->checkInstall($moduleName);
        if ($check === false) {
            $this->setErrors(sprintf(
                $this->lang->t(VSRequest::vs(0) . '_module_not_install', "Module %s chưa được cài đặt để quản lý danh mục"),
                ucfirst($moduleName)));
        }

        return $check;
    }

    public function module()
    {
        $module = VSRequest::vs(2);
    }

    public function popup()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', "Thư mục gốc"));

        $indexFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->view->render('File/ajax', array(
            'items'       => $this->model->getAll($indexFolder->getId()),
            'indexFolder' => $indexCategory,
            'popup'       => 1,
        ));
    }

    public function type()
    {
        $type       = VSRequest::vs(2);
        $module     = VSRequest::vs(4);
        $model      = VSRequest::vs(6);
        $itemId     = intval(VSRequest::vs(7));
        $folderId   = intval(VSRequest::vs(9));
        $rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
        $isRoot     = 0;

        if (VSRequest::vs(8) == 'folder') {
            $indexFolder = $this->modelCategory->getItem($folderId);
        } else {
            $indexFolder = $rootFolder;
        }

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs());
        }

        if ($indexFolder->getId() == $rootFolder->getId()) {
            $isRoot = 1;
        }

        $listFolder = $this->modelCategory->getCategoryChildren($indexFolder->getId());

        switch ($type) {
            case 'image':
                $listFiles = $this->model->getByExt($indexFolder->getId(), explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png')));
                break;
        }

        $this->view->clearNav();
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', "Thư mục gốc"), VSRequest::vs());
        $this->view->render('File/index', array(
            'items'       => $listFiles,
            'listFolder'  => $listFolder,
            'indexFolder' => $indexFolder,
            'isRoot'      => $isRoot,
            'isAjax'      => 1,
        ));
    }
}
