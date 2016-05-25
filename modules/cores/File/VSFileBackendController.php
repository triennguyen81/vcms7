<<<<<<< HEAD
<?php
/**
 * Class VSFileController
 */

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

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSFile::getInstance();
        $this->modelTypes    = VSFileType::getInstance();
        $this->modelCategory = VSModel::getInstance()->load('VSCategoryModel');

        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', "Quản lý file"), 'file');

        if (VSRequest::get('call-from')) {
            $this->__paramUrl .= '&call-from=' . VSRequest::get('call-from');
        }

        if (VSRequest::get('type')) {
            $type = VSRequest::get('type');
            $this->__paramUrl .= '&type=' . $type;
            $this->view->addGlobal('FILE_TYPE', $type);
        }

        if (VSRequest::get('limit')) {
            $limit = intval(VSRequest::get('limit'));
            $this->__paramUrl .= '&limit=' . $limit;
            $this->view->addGlobal('FILE_DATA_LIMIT', $limit);
        }

        if (VSRequest::get('object')) {
            $object = VSRequest::get('object');
            $this->__paramUrl .= '&object=' . $object;
            $this->view->addGlobal('FILE_DATA_OBJECT', $object);
        }

        if (VSRequest::get('item')) {
            $item = intval(VSRequest::get('item'));
            $this->__paramUrl .= '&item=' . $item;
            $this->view->addGlobal('FILE_DATA_ITEM', $item);
        }

        if (VSRequest::get('setting')) {
            $setting = VSRequest::get('setting');
            $this->__paramUrl .= '&setting=' . $setting;
            $this->view->addGlobal('FILE_DATA_SETTING', $setting);
        }

        $this->view->addGlobal('CALL_FROM', VSRequest::get('call-from'));
        $this->view->addGlobal('PARAM_URL', $this->__paramUrl);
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
        $rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
        $isRoot     = 0;

        if (VSRequest::vs(2) == 'folder') {
            $indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(3)));
        } else {
            $indexFolder = $rootFolder;
        }

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        if ($indexFolder->getId() == $rootFolder->getId()) {
            $isRoot = 1;
        }

        $listFolder     = $this->modelCategory->getCategoryChildren($indexFolder->getId());
        $listFolderPath = $this->modelCategory->getPath($indexFolder->getId());

        foreach ($listFolderPath as $k => $path) {
            if ($path->getId() == $rootFolder->getId()) {
                $title = $this->lang->t(VSRequest::vs(0) . '_nav_index', "Thư mục gốc");
                $url   = $isRoot ? '' : VSRequest::vs(0) . $this->__paramUrl;
            } else {
                $title = $path->getTitle();
                $url   = $path->getId() == $indexFolder->getId() ? '' : VSRequest::vs(0) . '/index/folder/' . $path->getId() . $this->__paramUrl;
            }

            $this->view->addNav($title, $url);
        }

        switch (VSRequest::get('type')) {
            case 'image':
                $listFiles = $this->model->getByExt($indexFolder->getId(), explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png')));
                break;
            default:
                $listFiles = $this->model->getAll($indexFolder->getId());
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
                        'files_categories_id' => $folderId,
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

                    $filesPath = $filesDir . $dataFiles['files_name'] . '.' . $dataFiles['files_extension'];

                    // if file name has exists then rename file name with timestamp suffix
                    if (is_file($filesPath) && file_exists($filesPath)) {
                        $dataFiles['files_name'] .= '-' . time();
                        $fileNameSafe = $dataFiles['files_name'] . '.' . $dataFiles['files_extension'];
                        $filesPath    = $filesDir . $fileNameSafe;
                    }

                    if (move_uploaded_file($inputFiles['tmp_name'][$k], $filesPath)) {
                        if (!$this->model->add($dataFiles)) {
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
    }

    public function postSearch()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', 'Thư mục gốc'), VSRequest::vs(0) . $this->__paramUrl);

        $kw        = VSRequest::post('kw');
        $listFiles = array();

        if (empty($kw)) {
            $this->setErrors($this->lang->t(VSRequest::vs(0) . '_search_keyword_required', 'Từ khóa tìm kiếm không được rỗng'));
        } else {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_search_title', 'Tìm file'));
            $this->view->addNav($kw);

            try {
                if (VSRequest::get('call-from') == 'rte') {
                    $listFiles = $this->model->searchByExt($kw, explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png')));
                } else {
                    $listFiles = $this->model->searchByAll($kw);
                }

                $this->setMessage($this->lang->t(VSRequest::vs(0) . '_search_success', 'Tìm kiếm file thành công'));
            } catch (VSException $e) {
                $this->setErrors($e);
            }
        }

        $this->view->render('File/index', array(
            'items' => $listFiles,
        ));
    }

    public function postUpload()
    {
        $indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(2)));

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $this->__processUpload($indexFolder->getId());

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $indexFolder->getId() . $this->__paramUrl);
    }

    private function __deleteFile($fileId, $folderId, $callFromMultiDelete = false)
    {
        $folder = $this->modelCategory->getItem($folderId);

        if (!$folder->getId()) {
            $this->setErrors($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $file = $this->model->getItem($fileId);

        if (!$file->getId()) {
            if ($callFromMultiDelete) {
                VSDebug::logError(sprintf('File cần xóa "%s" không tồn tại', $file->getFileName()));
            } else {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_delete_file_not_exists', 'File cần xóa không tồn tại'));
            }

            return;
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
                    // [0-9]+ : width (required)
                    // [0-9]+ : height (required)
                    // [-0-9]* : mode (optional)
                    // [-a-zA-Z0-9]* : background color -fff (optional, - replaced for # because test link image with # not active)
                    $pattern = '/^' . $file->getName() . '-[0-9]+x[0-9]+[-0-9]*[-a-zA-Z0-9]*\.' . $file->getExtension() . '$/';
                    if (preg_match($pattern, $v)) {
                        if (!unlink($thumbPath . $v)) {
                            VSDebug::logError(sprintf('Xóa file image thumb "%s" không thành công', $v));
                        }
                    }
                }
            }

            $this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_success', 'Xóa file "%s" thành công'), $fileName));
        } else {
            $msgDeleteFail = sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_fail', 'Xóa file "%s" không thành công.'), $file->getFileName());

            if ($callFromMultiDelete) {
                VSDebug::logError($msgDeleteFail);
            } else {
                $this->setErrors($msgDeleteFail);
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

                $this->setMessage($this->lang->t('global_multi_change_order_success', "Cập nhập thứ tự thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_change_order_empty', "Không có đối tượng nào được chọn để cập nhật thứ tự."));
            }
        }

        if (isset($postData['action_multi_delete'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {

                foreach ($postData['chkId'] as $k => $v) {
                    $this->__deleteFile($v, $folderId);
                }

                $this->setMessage($this->lang->t('global_multi_delete_success', "Xóa các đối tượng đã chọn thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_delete_empty', "Không có đối tượng nào được chọn để xóa."));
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

        try {
            $this->model->deleteData($id, $objectType, $itemId);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function folder()
    {
        $this->view->make(array(
            'cateParentId' => VSRequest::vs(2),
        ));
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

    public function editFolder()
    {
        $folder = $this->modelCategory->getItem(intval(VSRequest::vs(2)));

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục đã chọn', VSRequest::vs(0) . '_folder_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $this->view->render('File/folder', array(
            'folder' => $folder,
        ));
    }

    private function __removeFolder($id, $urlBack)
    {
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

        VSRedirect::to($urlBack . '/folder/' . $folder->getParentId() . $this->__paramUrl);
    }

    public function deleteFolder()
    {
        $this->__removeFolder(intval(VSRequest::vs(2)), VSRequest::vs(0) . '/index');
    }

    public function getList()
    {
        $listFileIds      = $this->request->get('listFileIds');
        $objectType       = $this->request->get('objectType');
        $itemId           = $this->request->get('itemId');
        $settingGroup     = $this->request->get('settingGroup');
        $fileType         = $this->request->get('fileType');
        $listFids         = $this->model->getFileIdByData($objectType, $itemId);
        $settingFileLimit = VSSetting::s("{$settingGroup}_file_{$fileType}_limit", 1);
        $result           = array(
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
                    $result['error_msg'] = sprintf($this->lang->t('file_data_add_new', 'Tự động thêm file vào đối tượng "%s#%d" không thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                }

                if (empty($result['error_msg'])) {
                    $result['success_msg'] = sprintf($this->lang->t('file_data_add_new_sucess', 'Tự động thêm file vào đối tượng "%s#%d" thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                    $listFileGetNew        = $this->model->getDataByListIds($objectType, $itemId, $listFileIds);
                }
            }

            foreach ($listFileGetNew as $k => $v) {
                $listDataFile[$k] = $v;
            }
        }

        $result['data_return'] = $this->view->render('File/list',
            array(
                'listFiles'        => $listDataFile,
                'fileObjectType'   => $objectType,
                'fileItemId'       => $itemId,
                'fileSettingGroup' => $settingGroup,
                'fileType'         => $fileType,
                'listFileTypes'    => VSFileType::getInstance()->getAllIcon(),
            ), false
        );

        echo json_encode($result);
    }

    public function postChangeRepresentative()
    {
        $dataId     = $this->request->post('dataId');
        $objectType = $this->request->post('objectType');
        $itemId     = $this->request->post('itemId');

        try {
            $this->model->setRepresentative($dataId, $objectType, $itemId);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    /*public function info()
{
$this->view->make(array(
'fileId' => intval(VSRequest::vs(2)),
));
}

public function postInfo()
{
$id    = intval($this->request->post('id')); // file data id
$title = $this->request->post('title');
$desc  = $this->request->post('desc');
$alt   = $this->request->post('alt');
$url   = $this->request->post('url');

$this->lang->set(VSRequest::vs(0) . "_info_title_$id", $title);
$this->lang->set(VSRequest::vs(0) . "_info_desc_$id", $desc);
$this->lang->set(VSRequest::vs(0) . "_info_alt_$id", $alt);
$this->lang->set(VSRequest::vs(0) . "_info_url_$id", $url);

echo $this->lang->t(VSRequest::vs(0) . '_info_update_success', 'Cập nhật thông tin file thành công');
}

public function popUp($callFromSearch = false)
{
$type       = VSRequest::vs(2);
$model      = VSRequest::vs(3);
$itemId     = intval(VSRequest::vs(4));
$url        = VSRequest::r() . VSRequest::vs(0) . '/' . VSRequest::vs(1) . "/$type/$model/$itemId";
$dataUrl    = "$type/$model/$itemId";
$rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
$isRoot     = 0;

if (VSRequest::vs(5) == 'folder') {
$indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(6)));
} else {
$indexFolder = $rootFolder;
}

if (!$indexFolder->getId()) {
$this->setErrors($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
VSRedirect::to(VSRequest::vs());
}

if ($indexFolder->getId() == $rootFolder->getId()) {
$isRoot = 1;
}

$listFolder = $this->modelCategory->getCategoryChildren($indexFolder->getId());
$arrModel   = explode('-', $model);

if (count($arrModel) > 1) {
$mainModel = VSModel::getInstance()->load(VSModel::parse(ucfirst($arrModel[0])));
$itemModel = VSModel::getInstance()->load($mainModel, VSModel::parse(ucfirst($arrModel[1])));
} else {
try {
$itemModel = VSModel::getInstance()->load(VSModel::parse(ucfirst($arrModel[0])));
} catch (VSException $e) {
$modelName = VS . $arrModel[0];
$itemModel = $modelName::getInstance();
}
}

$objItem = $itemModel->getItem($itemId);

$this->view->clearNav();
$this->view->addNav($objItem->getTitle() . $objItem->getName());
$this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', "Thư mục gốc"), VSRequest::vs(), 'folder');

switch ($type) {
case 'image':
$listFileData = $this->modelData->getFileData($model, $itemId);
$listFiles    = $this->model->getByExt($indexFolder->getId(), explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png')));
break;
}

if ($callFromSearch) {
$this->__searchFile();
}

if (isset($listFileData) && isset($listFiles) && !empty($listFileData) && !empty($listFiles)) {
foreach ($listFileData as $k => $v) {
if (array_key_exists($v['file']->getId(), $listFiles)) {
unset($listFiles[$v['file']->getId()]);
}
}
}

$this->view->render('File/popup', array(
'objItem'       => $objItem,
'items'         => $listFiles,
'itemData'      => $listFileData,
'listFolder'    => $listFolder,
'indexFolder'   => $indexFolder,
'isRoot'        => $isRoot,
'url'           => $url,
'dataUrl'       => $dataUrl,
'listFileTitle' => sprintf($this->lang->t(VSRequest::vs(0) . '_data_list_title', 'Danh sách file của đối tượng #%d'), $itemId),
));
}

public function postPopUp()
{
$indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(6)));

if ($indexFolder->getId()) {
$this->__processUpload($indexFolder->getId());
} else {
$this->setErrors($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
}

VSRedirect::to(VSRequest::vs());
}

public function postPopUpSearch()
{
$this->popup(true);
}

public function popUpDelete()
{
$type     = VSRequest::vs(5);
$model    = VSRequest::vs(6);
$itemId   = intval(VSRequest::vs(7));
$id       = intval(VSRequest::vs(2));
$folderId = intval(VSRequest::vs(4));

$this->__deleteFile($id, $folderId);

VSRedirect::to(VSRequest::vs(0) . "/popup/$type/$model/$itemId/folder/$folderId");
}

public function postPopUpMultiUpdate()
{
$postData = $this->request->post();
$type     = VSRequest::vs(2);
$model    = preg_replace("/[^a-zA-Z0-9]+/", '', VSRequest::vs(3));
$itemId   = intval(VSRequest::vs(4));
$folderId = intval(VSRequest::vs(6));

if (isset($postData['action_multi_select_file'])) {
foreach ($postData['chkId'] as $v) {
$this->modelData->addFileData(intval($v), $model, $itemId);
}

$this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_data_add_sucess', 'Thêm file vào #%d thành công'), $itemId));
} elseif (isset($postData['action_multi_delete_data'])) {
foreach ($postData['chkId'] as $v) {
$this->modelData->deleteFileData(intval($v), $model, $itemId);
}

$this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_data_delete_sucess', 'Xóa file của đối tượng #%d thành công'), $itemId));
}

VSRedirect::to(VSRequest::vs(0) . "/popup/$type/$model/$itemId/folder/$folderId");
}

public function postPopUpMultiUpdateData()
{
$type     = VSRequest::vs(2);
$model    = preg_replace("/[^a-zA-Z0-9]+/", '', VSRequest::vs(3));
$itemId   = intval(VSRequest::vs(4));
$folderId = intval(VSRequest::vs(6));

$this->postMultiUpdate("/popup/$type/$model/$itemId/folder/$folderId", $this->modelData);
}

public function popUpDeleteData()
{
$type     = VSRequest::vs(5);
$model    = preg_replace("/[^a-zA-Z0-9]+/", '', VSRequest::vs(6));
$itemId   = intval(VSRequest::vs(7));
$fileId   = intval(VSRequest::vs(2));
$folderId = intval(VSRequest::vs(4));

$this->modelData->deleteFileData($fileId, $model, $itemId);

$this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_data_delete_sucess', 'Xóa file của đối tượng #%d thành công'), $itemId));

VSRedirect::to(VSRequest::vs(0) . "/popup/$type/$model/$itemId/folder/$folderId");
}

 */
}
=======
<?php
/**
 * Class VSFileController
 */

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

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSFile::getInstance();
        $this->modelTypes    = VSFileType::getInstance();
        $this->modelCategory = VSModel::getInstance()->load('VSCategoryModel');

        $link     = '';
        $callFrom = VSRequest::get('call-from');
        if (!empty($callFrom)) {
            $this->__paramUrl .= '&call-from=' . $callFrom;
            $link = VSRequest::vs(0);
        }

        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', "Quản lý file"), $link);

        if (VSRequest::get('type')) {
            $type = VSRequest::get('type');
            $this->__paramUrl .= '&type=' . $type;
            $this->view->addGlobal('FILE_TYPE', $type);
        }

        if (VSRequest::get('limit')) {
            $limit = intval(VSRequest::get('limit'));
            $this->__paramUrl .= '&limit=' . $limit;
            $this->view->addGlobal('FILE_DATA_LIMIT', $limit);
        }

        if (VSRequest::get('object')) {
            $object = VSRequest::get('object');
            $this->__paramUrl .= '&object=' . $object;
            $this->view->addGlobal('FILE_DATA_OBJECT', $object);
        }

        if (VSRequest::get('item')) {
            $item = intval(VSRequest::get('item'));
            $this->__paramUrl .= '&item=' . $item;
            $this->view->addGlobal('FILE_DATA_ITEM', $item);
        }

        if (VSRequest::get('setting')) {
            $setting = VSRequest::get('setting');
            $this->__paramUrl .= '&setting=' . $setting;
            $this->view->addGlobal('FILE_DATA_SETTING', $setting);
        }

        $this->view->addGlobal('CALL_FROM', VSRequest::get('call-from'));
        $this->view->addGlobal('PARAM_URL', $this->__paramUrl);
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
        $rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
        $isRoot     = 0;

        if (VSRequest::vs(2) == 'folder') {
            $indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(3)));
        } else {
            $indexFolder = $rootFolder;
        }

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        if ($indexFolder->getId() == $rootFolder->getId()) {
            $isRoot = 1;
        }

        $listFolder     = $this->modelCategory->getCategoryChildren($indexFolder->getId());
        $listFolderPath = $this->modelCategory->getPath($indexFolder->getId());

        foreach ($listFolderPath as $k => $path) {
            if ($path->getId() == $rootFolder->getId()) {
                $title = $this->lang->t(VSRequest::vs(0) . '_nav_index', "Thư mục gốc");
                $url   = $isRoot ? '' : VSRequest::vs(0) . $this->__paramUrl;
            } else {
                $title = $path->getTitle();
                $url   = $path->getId() == $indexFolder->getId() ? '' : VSRequest::vs(0) . '/index/folder/' . $path->getId() . $this->__paramUrl;
            }

            $this->view->addNav($title, $url);
        }

        switch (VSRequest::get('type')) {
            case 'image':
                $listFiles = $this->model->getByExt($indexFolder->getId(), explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png')));
                break;
            default:
                $listFiles = $this->model->getAll($indexFolder->getId());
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
                        'files_categories_id' => $folderId,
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

                    $filesPath = $filesDir . $dataFiles['files_name'] . '.' . $dataFiles['files_extension'];

                    // if file name has exists then rename file name with timestamp suffix
                    if (is_file($filesPath) && file_exists($filesPath)) {
                        $dataFiles['files_name'] .= '-' . time();
                        $fileNameSafe = $dataFiles['files_name'] . '.' . $dataFiles['files_extension'];
                        $filesPath    = $filesDir . $fileNameSafe;
                    }

                    if (move_uploaded_file($inputFiles['tmp_name'][$k], $filesPath)) {
                        if (!$this->model->add($dataFiles)) {
                            @unlink($filesPath);
                            $notError = 0;
                            $this->setErrors(sprintf($this->lang->t(VSRequest::vs(0) . '_add_file', 'Lỗi thêm dữ liệu file %s'), $inputFiles['name'][$k]));
                        }
                    } else {
                        $notError = 0;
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
    }

    public function postSearch()
    {
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', 'Thư mục gốc'), VSRequest::vs(0) . $this->__paramUrl);

        $kw        = VSRequest::post('kw');
        $listFiles = array();

        if (empty($kw)) {
            $this->setErrors($this->lang->t(VSRequest::vs(0) . '_search_keyword_required', 'Từ khóa tìm kiếm không được rỗng'));
        } else {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_search_title', 'Tìm file'));
            $this->view->addNav($kw);

            try {
                if (VSRequest::get('call-from') == 'rte') {
                    $listFiles = $this->model->searchByExt($kw, explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png')));
                } else {
                    $listFiles = $this->model->searchByAll($kw);
                }

                $this->setMessage($this->lang->t(VSRequest::vs(0) . '_search_success', 'Tìm kiếm file thành công'));
            } catch (VSException $e) {
                $this->setErrors($e);
            }
        }

        $this->view->render('File/index', array(
            'items' => $listFiles,
        ));
    }

    public function postUpload()
    {
        $indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(2)));

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục chứa file tải lên.', VSRequest::vs(0) . '_folder_upload_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $this->__processUpload($indexFolder->getId());

        VSRedirect::to(VSRequest::vs(0) . '/index/folder/' . $indexFolder->getId() . $this->__paramUrl);
    }

    private function __deleteFile($fileId, $folderId, $callFromMultiDelete = false)
    {
        $folder = $this->modelCategory->getItem($folderId);

        if (!$folder->getId()) {
            $this->setErrors($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $file = $this->model->getItem($fileId);

        if (!$file->getId()) {
            if ($callFromMultiDelete) {
                VSDebug::logError(sprintf('File cần xóa "%s" không tồn tại', $file->getFileName()));
            } else {
                $this->setErrors($this->lang->t(VSRequest::vs(0) . '_delete_file_not_exists', 'File cần xóa không tồn tại'));
            }

            return;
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
                    // [0-9]+ : width (required)
                    // [0-9]+ : height (required)
                    // [-0-9]* : mode (optional)
                    // [-a-zA-Z0-9]* : background color -fff (optional, - replaced for # because test link image with # not active)
                    $pattern = '/^' . $file->getName() . '-[0-9]+x[0-9]+[-0-9]*[-a-zA-Z0-9]*\.' . $file->getExtension() . '$/';
                    if (preg_match($pattern, $v)) {
                        if (!unlink($thumbPath . $v)) {
                            VSDebug::logError(sprintf('Xóa file image thumb "%s" không thành công', $v));
                        }
                    }
                }
            }

            $this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_success', 'Xóa file "%s" thành công'), $fileName));
        } else {
            $msgDeleteFail = sprintf($this->lang->t(VSRequest::vs(0) . '_delete_file_fail', 'Xóa file "%s" không thành công.'), $file->getFileName());

            if ($callFromMultiDelete) {
                VSDebug::logError($msgDeleteFail);
            } else {
                $this->setErrors($msgDeleteFail);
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

                $this->setMessage($this->lang->t('global_multi_change_order_success', "Cập nhập thứ tự thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_change_order_empty', "Không có đối tượng nào được chọn để cập nhật thứ tự."));
            }
        }

        if (isset($postData['action_multi_delete'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {

                foreach ($postData['chkId'] as $k => $v) {
                    $this->__deleteFile($v, $folderId);
                }

                $this->setMessage($this->lang->t('global_multi_delete_success', "Xóa các đối tượng đã chọn thành công."));
            } else {
                $this->setErrors($this->lang->t('global_multi_delete_empty', "Không có đối tượng nào được chọn để xóa."));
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

        try {
            $this->model->deleteData($id, $objectType, $itemId);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    public function folder()
    {
        $this->view->make(array(
            'cateParentId' => VSRequest::vs(2),
        ));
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

    public function editFolder()
    {
        $folder = $this->modelCategory->getItem(intval(VSRequest::vs(2)));

        if (!$indexFolder->getId()) {
            $this->setErrors('Không tìm thấy thư mục đã chọn', VSRequest::vs(0) . '_folder_not_found');
            VSRedirect::to(VSRequest::vs(0) . $this->__paramUrl);
        }

        $this->view->render('File/folder', array(
            'folder' => $folder,
        ));
    }

    private function __removeFolder($id, $urlBack)
    {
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

        VSRedirect::to($urlBack . '/folder/' . $folder->getParentId() . $this->__paramUrl);
    }

    public function deleteFolder()
    {
        $this->__removeFolder(intval(VSRequest::vs(2)), VSRequest::vs(0) . '/index');
    }

    public function getList()
    {
        $listFileIds      = $this->request->get('listFileIds');
        $objectType       = $this->request->get('objectType');
        $itemId           = $this->request->get('itemId');
        $settingGroup     = $this->request->get('settingGroup');
        $fileType         = $this->request->get('fileType');
        $listFids         = $this->model->getFileIdByData($objectType, $itemId);
        $settingFileLimit = VSSetting::s("{$settingGroup}_file_{$fileType}_limit", 1);
        $result           = array(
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
                    $result['error_msg'] = sprintf($this->lang->t('file_data_add_new', 'Tự động thêm file vào đối tượng "%s#%d" không thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                }

                if (empty($result['error_msg'])) {
                    $result['success_msg'] = sprintf($this->lang->t('file_data_add_new_sucess', 'Tự động thêm file vào đối tượng "%s#%d" thành công'), VSVirtual::getInstance()->translatePath($objectType), $itemId);
                    $listFileGetNew        = $this->model->getDataByListIds($objectType, $itemId, $listFileIds);
                }
            }

            foreach ($listFileGetNew as $k => $v) {
                $listDataFile[$k] = $v;
            }
        }

        $result['data_return'] = $this->view->render('File/list',
            array(
                'listFiles'        => $listDataFile,
                'fileObjectType'   => $objectType,
                'fileItemId'       => $itemId,
                'fileSettingGroup' => $settingGroup,
                'fileType'         => $fileType,
                'listFileTypes'    => VSFileType::getInstance()->getAllIcon(),
            ), false
        );

        echo json_encode($result);
    }

    public function postChangeRepresentative()
    {
        $dataId     = $this->request->post('dataId');
        $objectType = $this->request->post('objectType');
        $itemId     = $this->request->post('itemId');

        try {
            $this->model->setRepresentative($dataId, $objectType, $itemId);
            echo 'true';
        } catch (VSException $e) {
            echo $e->message();
        }
    }

    /*public function info()
{
$this->view->make(array(
'fileId' => intval(VSRequest::vs(2)),
));
}

public function postInfo()
{
$id    = intval($this->request->post('id')); // file data id
$title = $this->request->post('title');
$desc  = $this->request->post('desc');
$alt   = $this->request->post('alt');
$url   = $this->request->post('url');

$this->lang->set(VSRequest::vs(0) . "_info_title_$id", $title);
$this->lang->set(VSRequest::vs(0) . "_info_desc_$id", $desc);
$this->lang->set(VSRequest::vs(0) . "_info_alt_$id", $alt);
$this->lang->set(VSRequest::vs(0) . "_info_url_$id", $url);

echo $this->lang->t(VSRequest::vs(0) . '_info_update_success', 'Cập nhật thông tin file thành công');
}

public function popUp($callFromSearch = false)
{
$type       = VSRequest::vs(2);
$model      = VSRequest::vs(3);
$itemId     = intval(VSRequest::vs(4));
$url        = VSRequest::r() . VSRequest::vs(0) . '/' . VSRequest::vs(1) . "/$type/$model/$itemId";
$dataUrl    = "$type/$model/$itemId";
$rootFolder = $this->modelCategory->getModuleRootCategory(VSRequest::vs(0));
$isRoot     = 0;

if (VSRequest::vs(5) == 'folder') {
$indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(6)));
} else {
$indexFolder = $rootFolder;
}

if (!$indexFolder->getId()) {
$this->setErrors($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
VSRedirect::to(VSRequest::vs());
}

if ($indexFolder->getId() == $rootFolder->getId()) {
$isRoot = 1;
}

$listFolder = $this->modelCategory->getCategoryChildren($indexFolder->getId());
$arrModel   = explode('-', $model);

if (count($arrModel) > 1) {
$mainModel = VSModel::getInstance()->load(VSModel::parse(ucfirst($arrModel[0])));
$itemModel = VSModel::getInstance()->load($mainModel, VSModel::parse(ucfirst($arrModel[1])));
} else {
try {
$itemModel = VSModel::getInstance()->load(VSModel::parse(ucfirst($arrModel[0])));
} catch (VSException $e) {
$modelName = VS . $arrModel[0];
$itemModel = $modelName::getInstance();
}
}

$objItem = $itemModel->getItem($itemId);

$this->view->clearNav();
$this->view->addNav($objItem->getTitle() . $objItem->getName());
$this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav_index', "Thư mục gốc"), VSRequest::vs(), 'folder');

switch ($type) {
case 'image':
$listFileData = $this->modelData->getFileData($model, $itemId);
$listFiles    = $this->model->getByExt($indexFolder->getId(), explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png')));
break;
}

if ($callFromSearch) {
$this->__searchFile();
}

if (isset($listFileData) && isset($listFiles) && !empty($listFileData) && !empty($listFiles)) {
foreach ($listFileData as $k => $v) {
if (array_key_exists($v['file']->getId(), $listFiles)) {
unset($listFiles[$v['file']->getId()]);
}
}
}

$this->view->render('File/popup', array(
'objItem'       => $objItem,
'items'         => $listFiles,
'itemData'      => $listFileData,
'listFolder'    => $listFolder,
'indexFolder'   => $indexFolder,
'isRoot'        => $isRoot,
'url'           => $url,
'dataUrl'       => $dataUrl,
'listFileTitle' => sprintf($this->lang->t(VSRequest::vs(0) . '_data_list_title', 'Danh sách file của đối tượng #%d'), $itemId),
));
}

public function postPopUp()
{
$indexFolder = $this->modelCategory->getItem(intval(VSRequest::vs(6)));

if ($indexFolder->getId()) {
$this->__processUpload($indexFolder->getId());
} else {
$this->setErrors($this->lang->t(VSRequest::vs(0) . '_folder_upload_not_found', 'Không tìm thấy thư mục chứa file tải lên.'));
}

VSRedirect::to(VSRequest::vs());
}

public function postPopUpSearch()
{
$this->popup(true);
}

public function popUpDelete()
{
$type     = VSRequest::vs(5);
$model    = VSRequest::vs(6);
$itemId   = intval(VSRequest::vs(7));
$id       = intval(VSRequest::vs(2));
$folderId = intval(VSRequest::vs(4));

$this->__deleteFile($id, $folderId);

VSRedirect::to(VSRequest::vs(0) . "/popup/$type/$model/$itemId/folder/$folderId");
}

public function postPopUpMultiUpdate()
{
$postData = $this->request->post();
$type     = VSRequest::vs(2);
$model    = preg_replace("/[^a-zA-Z0-9]+/", '', VSRequest::vs(3));
$itemId   = intval(VSRequest::vs(4));
$folderId = intval(VSRequest::vs(6));

if (isset($postData['action_multi_select_file'])) {
foreach ($postData['chkId'] as $v) {
$this->modelData->addFileData(intval($v), $model, $itemId);
}

$this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_data_add_sucess', 'Thêm file vào #%d thành công'), $itemId));
} elseif (isset($postData['action_multi_delete_data'])) {
foreach ($postData['chkId'] as $v) {
$this->modelData->deleteFileData(intval($v), $model, $itemId);
}

$this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_data_delete_sucess', 'Xóa file của đối tượng #%d thành công'), $itemId));
}

VSRedirect::to(VSRequest::vs(0) . "/popup/$type/$model/$itemId/folder/$folderId");
}

public function postPopUpMultiUpdateData()
{
$type     = VSRequest::vs(2);
$model    = preg_replace("/[^a-zA-Z0-9]+/", '', VSRequest::vs(3));
$itemId   = intval(VSRequest::vs(4));
$folderId = intval(VSRequest::vs(6));

$this->postMultiUpdate("/popup/$type/$model/$itemId/folder/$folderId", $this->modelData);
}

public function popUpDeleteData()
{
$type     = VSRequest::vs(5);
$model    = preg_replace("/[^a-zA-Z0-9]+/", '', VSRequest::vs(6));
$itemId   = intval(VSRequest::vs(7));
$fileId   = intval(VSRequest::vs(2));
$folderId = intval(VSRequest::vs(4));

$this->modelData->deleteFileData($fileId, $model, $itemId);

$this->setMessage(sprintf($this->lang->t(VSRequest::vs(0) . '_data_delete_sucess', 'Xóa file của đối tượng #%d thành công'), $itemId));

VSRedirect::to(VSRequest::vs(0) . "/popup/$type/$model/$itemId/folder/$folderId");
}

 */
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
