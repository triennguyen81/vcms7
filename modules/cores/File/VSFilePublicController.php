<?php
/**
 * Class VSFilePublicController
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSFilePublicController extends VSControllerPublic
{
    private static $__instance = null;
    private $__paramUrl = '';

    const SKEY_FOLDER_ID = 'public_current_folder_id';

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
        $this->modelFolder = VSModel::load($this->model, 'Folder');
    }

    public function postFeaturedCheck() {
        VSJson::process(function() {
            $user = VSUserLoginHandler::check('', true);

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

    public function postDeleteData() {
        VSJson::process(function() {
            $user = VSUserLoginHandler::check('', true);

            $dataId = $this->request->post('id');
            $modelFileData = VSModel::load($this->model, 'Data');
            $fileData = $modelFileData->getItem($dataId);
            $file = $this->model->getItem($fileData->getFileId());
            $modelUserFolder = VSModel::load($this->model, 'UserFolder');
            if(!$modelUserFolder->isOwner($user, $file->getFolderId())) {
                throw new VSException(
                    'Bạn đang xóa file không thuộc sở hữu của mình',
                    'file_data_delete_not_owned'
                );
            }

            $modelFileData->remove($dataId);
        });
    }

    /**
     * Get current folder, the current folder is last time acess folder.
     * @return VSFileFolderEntity
     */
    private function __getCurrentFolder()
    {
        $user = VSUserLoginHandler::check();
        // Get saved current folder id
        $currentFolderId = VSSession::get(self::SKEY_FOLDER_ID);
        // Check if public folder exist, if not create it
        $modelUserFolder = VSModel::load($this->model, 'UserFolder');
        if (empty($currentFolderId)) {
            $currentFolder = $modelUserFolder->getUserRoot($user);
            // Root folder of user may not been created
            if(null === $currentFolder) {
                $modelUserFolder->start();
                $currentFolder = $modelUserFolder->addUserRoot();
                $modelUserFolder->end();
            }

            VSSession::set(self::SKEY_FOLDER_ID, $currentFolder->getId());
        } else {
            $currentFolder = $modelUserFolder->getByFolderId($currentFolderId);
        }

        if (null === $currentFolder) {
            VSSession::forget(self::SKEY_FOLDER_ID);
            throw new VSException(
                'Folder mà bạn truy xuất không tồn tại',
                'file_access_folder_not_exist'
            );
        }
        
        return $currentFolder;
    }

    private function __getFolderData() {
        $requestFolderId = $this->request->vs(2);
        if($requestFolderId == 'root') {
            $requestFolderId = null;
            VSSession::forget(self::SKEY_FOLDER_ID);
        }

        // Identify folder for index
        if (!empty($requestFolderId)) {
            // Request folder id is not empty
            // Save folder position for later pop up
            VSSession::set(self::SKEY_FOLDER_ID, $requestFolderId);
        }

        $currentFolder = $this->__getCurrentFolder();
        // Get root folder for breadcrumb
        if (!$currentFolder->isRoot()) {
            $modelUserFolder = VSModel::load($this->model,'UserFolder');
            $rootFolder = $modelUserFolder->getUserRoot();
        } else {
            $rootFolder = $currentFolder;
        }

        // Get path of current folder for breadcrumb
        $path = $this->modelFolder->getPath($currentFolder->getId());
        // Remove the first one, its public root
        VSArray::shift($path);
        VSArray::unshift($path, $rootFolder);

        $folders = $this->modelFolder->getChildren($currentFolder->getId());

        $filters = VSArray::removeKeys($this->request->get(), ['vs', 'page']);
        $files = $this->model->getByFolder($currentFolder, $filters);

        return [
            'path' => $path,
            'currentFolder' => $currentFolder,
            'folders' => $folders,
            'files' => $files,
        ];
    }

    public function browser() {
        try {
            $data = $this->__getFolderData();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('File/Browser/index', $data);
    }

    /**
     * View file detail page.
     *
     * @return void
     */
    public function detail() {
        try {
            $user = VSUserLoginHandler::check();
            $fileId = $this->request->vs(2);
            $file = $this->model->getItem($fileId);
            
            $modelUserFolder = VSModel::load($this->model, 'UserFolder');
            if(!$modelUserFolder->isOwner($user, $file->getFolderId())) {
                throw new VSException(
                    'Bạn đang xem file không thuộc quyền sở hữu của mình',
                    'file_view_not_owner'
                );
            }

            // Getting folders
            $modelFolder = VSModel::load($this->model, 'Folder');
            $currentFolder = $modelFolder->getItem($file->getFolderId());
            $path = $modelFolder->getPath($currentFolder->getId());
            VSArray::shift($path);

            $folders = $modelFolder->getChildren($currentFolder->getId());

            $filters = VSArray::removeKeys($this->request->get(), ['vs', 'page']);
            $files = $this->model->getByFolder($currentFolder, $filters);
            $this->view->render('File/detail', [
                'currentFolder' => $currentFolder,
                'path' => $path,
                'folders' => $folders,
                'files' => $files,
                'currentFile' => $file
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to($this->request->referrer());
        }
    }

    public function postSaveFolder()
    {
        // Check if user have logged in
        $user = VSUserLoginHandler::check();

        $data = $this->request->post();

        try {
            if (empty($data['title'])) {
                throw new VSException('Tên thư mục không được để trống', 'file_folder_name_required');
            }

            $modelUserFolder = VSModel::load($this->model, 'UserFolder');
            $modelUserFolder->start();
            if (!empty($data['id'])) {
                $folder = $modelUserFolder->edit($data['id'], [
                    'title' => $data['title'],
                    'description' => $data['description']
                ]);

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('file_folder_edit_success', 'Thư mục <b>%s</b> (#%d) đã được chỉnh sửa thành công'),
                    $folder->getTitle(), $folder->getId()
                ));

                $modelUserFolder->end();

                VSRedirect::to('file/mine/' . $folder->getParentId());
            }

            $folder = $modelUserFolder->add($data);
            $modelUserFolder->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_folder_add_success', 'Thêm thư mục <b>%s (#%d)</b> đã được thêm thành công'),
                $folder->getTitle(), $folder->getId()
            ));

            VSRedirect::to('file/mine/' . $folder->getParentId());
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('File/folder.form', [
            'folder' => $modelUserFolder->parseInput($data),
        ]);
    }

    public function mine()
    {
        try {
            $data = $this->__getFolderData();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $data = [];
        }

        $this->view->make($data);
    }

    public function download()
    {
        $fileId = $this->request->vs(2);

        try {
            $file = $this->model->getItem($fileId);

            if (empty($file->getPath())) {
                throw new VSException('File cần download đã bị xoá trên server', 'file_download_physical_not_found');
            }
            // Increasing download time
            $this->model->increaseDownload($file);
            VSFile::download($file->getPath());
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            $this->error404($this->lang->t('file_download_not_found', 'Không tìm thấy file bạn cần download. Vui lòng liên hệ với Ban quản trị website.'));
        }
    }

    public function deleteFolder() {
        try {
            $user = VSUserLoginHandler::check();
            $folderId = $this->request->vs(2);
            
            $modelUserFolder = VSModel::load($this->model, 'UserFolder');
            $modelUserFolder->start();
            $folder = $modelUserFolder->remove($folderId);
            $modelUserFolder->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_folder_delete_success', 'Folder <b>%s</b> (#%d) đã được xóa thành công!'),
                $folder->getTitle(), $folder->getId()
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        if(!empty($returnURL = $this->request->get('back'))) {
            VSRedirect::to($returnURL);
        }

        VSRedirect::to($this->request->referrer());
    }

    public function postMassDelete() {
        try {
            $user = VSUserLoginHandler::check();

            // First delete selected folders
            $modelUserFolder = VSModel::load($this->model, 'UserFolder');
            $folderSuccessMessage = $this->lang->t('file_folder_mass_delete_success', 'Folder xóa thành công: ');
            $hasSuccessFolder = false;
            foreach($this->request->post('folder_ids') as $folderId) {
                try {
                    $folder = $modelUserFolder->remove($folderId);
                    $folderSuccessMessage .= $folder->getTitle().', ';
                    $hasSuccessFolder = true;
                }
                catch(VSException $e) {
                    VSAlert::setError($e->message());
                }
            }

            if($hasSuccessFolder) {
                VSAlert::setSuccess(trim($folderSuccessMessage, ', '));
            }

            // Delete files
            $fileSuccessMessage = $this->lang->t('file_mass_delete_success', 'File xóa thành công: ');
            $hasSuccessFile = false;
            foreach($this->request->post('file_ids') as $fileId) {
                try {
                    $file = $this->model->deleteByUser($user, $fileId);
                    $fileSuccessMessage .= $file->getFileName().', ';
                    $hasSuccessFile = true;
                }
                catch(VSException $e) {
                    VSAlert::setError($e->message());
                }
            }

            if($hasSuccessFile) {
                VSAlert::setSuccess(trim($fileSuccessMessage, ', '));
            }
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::referrer());
    }

    public function delete() {
        try {
            $user = VSUserLoginHandler::check();

            $fileId = $this->request->vs(2);
            $this->model->start();
            $file = $this->model->deleteByUser($user, $fileId);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('file_delete_success', 'File <b>%s</b> (#%d) đã được xóa thành công!'),
                $file->getFileName(), $file->getId()
            ));

            VSRedirect::to('file/mine/'.$file->getFolderId());
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('file/detail/'.$fileId);
        }
    }

    public function postDelete() {
        VSJson::process(function(){
            $user = VSUserLoginHandler::check();

            $fileId = $this->request->post('fileId');
            $this->model->start();
            $this->model->deleteByUser($user, $fileId);
            $this->model->end();
        });
    }

    public function postUpload()
    {
        $uploadFolderId = $this->request->vs(2);

        // Check if current request is from ajax
        $isAjax = !empty($this->request->post('ajax')) || !empty($this->request->get('ajax')) ? true : false;
        // Set ajax default status is success
        if ($isAjax) {
            $result = ['status' => true, 'message' => ''];
        }

        // Check user login
        $user = VSUserLoginHandler::check('', true);
        $modelUserFolder = VSModel::load($this->model, 'UserFolder');

        try {
            $uploadFolderName = $this->request->get('folder');
            if (empty($uploadFolderId)) {
                // If there is folder name specified
                if(!empty($uploadFolderName)) {
                    $userRootFolder = $modelUserFolder->getUserRoot();
                    if(null === $userRootFolder) {
                        $userRootFolder = $modelUserFolder->addUserRoot();
                    }
                    
                    // If specified folder name does not exist in user root folder
                    if(!$this->modelFolder->hasName($uploadFolderName, $userRootFolder->getId())) {
                        // Create it
                        $modelUserFolder->start();
                        $indexFolder = $modelUserFolder->add([
                            'title' => $uploadFolderName,
                            'description' => 'Files uploaded by '.$uploadFolderName
                        ]);
                        $modelUserFolder->end();
                    }
                    else {
                        $indexFolder = $this->modelFolder->getByName($uploadFolderName, $userRootFolder->getId());
                    }
                }
                else {
                    throw new VSException('Không xác định được thư mục để upload file', 'file_upload_unidentify_folder');
                }
            }
            else {
                $indexFolder = $modelUserFolder->getByFolderId($uploadFolderId);
            }
            
            if (null === $indexFolder) {
                throw new VSException('Không tìm thấy thư mục chứa file tải lên.', 'file_upload_folder_not_found');
            }

            // Just temporariy use cloud bucket for marketplace project, later need options that administrator can switch
            $uploadResults = VSFileHandler::processUpload($indexFolder->getId(), VSFileStorageType::GOOGLE_CLOUD_BUCKET);

            if($uploadResults['has_error']) {
               throw new VSException($this->lang->t('file_upload_fail', 'Tải file thất bại'));
            }

            $result['message'] = $this->lang->t('file_upload_success', 'Tải file thành công');
            $result['fileIds'] = $uploadResults['file_ids'];
            if ($isAjax) {
                VSJson::response($result);
            }
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            if ($isAjax) {
                $result['status'] = false;
                $result['message'] = $e->message();
                
                if(!empty($uploadResults['errorMessages'])) $result['uploadMessages'] = $uploadResults['errorMessages'];

                VSJson::response($result);
            }
        }
    }
}
