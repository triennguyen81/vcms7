<?php
/**
 * Class VSFilePublicController
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSFilePublicController extends VSControllerBackend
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

        $this->model         = VSModel::load($this);
    }

    public function download() {
        $fileId = $this->request->vs(2);

        try {
            $file = $this->model->getItem($fileId);

            if(empty($file->getPath())) {
                throw new VSException('File cần download đã bị xoá trên server','file_download_physical_not_found');
            }
            // Increasing download time
            $this->model->increaseDownload($file);
            VSFile::download($file->getPath());
        }
        catch(VSException $e) {
            VSDebug::logError($e->message());
            $this->error404($this->lang->t('file_download_not_found', 'Không tìm thấy file bạn cần download. Vui lòng liên hệ với Ban quản trị website.'));
        }
    }

    private function __processUpload($folderId)
    {
        $inputFiles = $this->request->files('files');
        $isError   = true;

        if(!is_array($inputFiles) && empty($inputFiles)) {
            throw new VSException('Bạn chưa chọn file để upload', 'file_upload_empty');
        }

        foreach ($inputFiles['error'] as $k => $error) {
            if ($error == UPLOAD_ERR_OK) {
                $fileNameSafe = VSFile::filterName($inputFiles['name'][$k]);
                $fileExt      = VSFile::getExtension($fileNameSafe);
                $dataFiles    = array(
                    'name'          => VSFile::getName($fileNameSafe),
                    'extension'     => $fileExt,
                    'types_id'      => $this->modelTypes->getIdByExt($fileExt),
                    'size'          => intval($inputFiles['size'][$k]),
                    'real_folder'   => date('Y-m-d'),
                    'categories_id' => $folderId,
                );

                $filesDir = VS_UPLOAD_FILE_PATH . str_replace('-', DS, $dataFiles['real_folder']) . DS;

                // If file type not exists
                if (!$dataFiles['types_id']) {
                    throw new VSException('Loại file %s không tồn tại', 'file_type_not_exist', $fileExt);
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
                        $isError = false;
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

        if (true === $isError) {
            throw new VSException('Tải file thất bại','file_upload_fail');
        }
    }

    public function postUpload()
    {
        $uploadFolerId = VSSetting::s(VSRequest::vs(0) . '_public_upload_folder_id', 0);
        // Check if current request is from ajax
        $isAjax = empty($this->request->post('ajax'))?false:true;
        if ($isAjax) {
            $result = array('status' => true, 'message' => '');
        }

        try {
            if(empty($uploadFolderId)) {
                throw new VSException('Không xác định được thư mục để upload file', 'file_upload_unidentify_folder');
            }

            try {
                $indexFolder = $this->modelCategory->getItem($uploadFolderId);
            }
            catch(VSException $e) {
                throw new VSException('Không tìm thấy thư mục chứa file tải lên.', 'file_upload_folder_not_found');
            }
            $this->__processUpload($indexFolder->getId());

            $result['message'] = $this->lang->t('Tải file thành công', 'file_upload_success');
            if ($isAjax) {
                VSJson::response($result);
            }
        }
        catch(VSException $e) {
            VSDebug::logError($e->message());
            if ($isAjax) {
                $result['status']  = false;
                $result['message'] = $e->message();
                VSJson::response($result);
            }
        }
    }
}
