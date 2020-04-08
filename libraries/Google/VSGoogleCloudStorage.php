<?php
/*
 * Class VSGoogleCloudStorage
 * Handle Google Cloud Storage API.
 * @category Library
 * @package ~/www/platfoxmarketplace/libraries/Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2019 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.3
 */

use Google\Cloud\Storage\StorageClient;

class VSGoogleCloudStorage
{
    private static $__instance = null;
    private $__keyFile = null;
    private $__projectId = '';
    private $__bucketName = '';
    private $__rootFolderName = '';

    private $__storage = null;
    private $__bucket = null;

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

    public function __construct()
    {
        $this->__initAPI();
    }

    /**
     * Initalize some config or settings for Google Cloud API.
     */
    private function __initAPI()
    {
        try {
            $keyFilePath = VS_CONFIG_PATH . 'site' . DS . 'google.cloud.storage.json';
            $this->__keyFile = VSJson::decodeFile($keyFilePath);
            $this->__projectId = VSSetting::s('google_cloud_project_id', '');
            $this->__bucketName = VSSetting::s('google_cloud_bucket_name', '');
            $this->__rootFolderName = VSSetting::s('google_cloud_root_folder_name', '');

            $this->__storage = new StorageClient([
                'keyFile' => $this->__keyFile,
                'projectId' => $this->__projectId,
            ]);

            $this->__bucket = $this->__storage->bucket($this->__bucketName);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }
    }

    public static function getURL()
    {
        $instance = self::getInstance();

        return 'https://' . $instance->__bucketName . '/' . $instance->__rootFolderName . '/';
    }

    public static function getPath() {
        $instance = self::getInstance();

        return $instance->__rootFolderName . '/';
    }

    /**
     * Delete file on Cloud
     *
     * @return boolean
     */
    public static function deleteFile($filePath = '')
    {
        if (empty($filePath)) {
            throw new VSException(__METHOD__ . ' - Empty file path');
        }

        $instance = self::getInstance();
        $object = $instance->__bucket->object($filePath);
        // Check if object exists
        if (!$object->exists()) {
            throw new VSException(__METHOD__ . ' - Storage object does not exists');
        }

        $object->delete();

        return $instance;
    }

    /**
     * Upload local file (on webserver) to Google Cloud Storage (Bucket).
     *
     * @param string $sourcePath Path to source file to upload.
     * @param string $destinationPath Path on Google cloud.
     * @return string - URL uploaded file on Google Storage.
     */
    public static function upload($sourcePath = '', $destinationPath = '')
    {
        if (empty($sourcePath)) {
            throw new VSException(__METHOD__ . ' - Source path is empty');
        }

        if(empty($destinationPath)) {
            throw new VSException(__METHOD__ . ' - Destination path is empty');
        }

        $instance = self::getInstance();

        $dataFile = file_get_contents($sourcePath);
        $destinationPath = $instance->__rootFolderName . '/' . $destinationPath;
        $object = $instance->__bucket->upload($dataFile, [
            'name' => $destinationPath,
            'predefinedAcl' => 'publicRead',
        ]);

        $url = 'https://' . $instance->__bucketName . '/' . $destinationPath;

        return $url;
    }
}
