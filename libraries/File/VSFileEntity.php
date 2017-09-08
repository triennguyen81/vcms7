<?php
/**
 * Class VSFileEntity
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, File 1.0
 */

class VSFileEntity extends VSEntity
{
    // private $__lang;
    private static $__instance  = null;
    private $__imageExts        = array();
    private $__data             = array();
    private $__createdAt = null;
    private $__type = null;
    private $__folderPath = null;
    private $__folderURL = null;

    public function createdAt() {
        return $this->__createdAt;
    }

    public function getFileName() {
        return $this->getName().'.'.$this->getExtension();
    }

    public function getURL() {
        return $this->getFolderURL().'/'.$this->getFileName();
    }

    /**
     * Get file physical path.
     * @return string - Path to file.
     */
    public function getPath()
    {
        $filePath = $this->getFolderPath().DS.$this->getFileName();

        if (VSFile::isValid($filePath)) return $filePath;

        return '';
    }

    /**
     * Get URL of physical folder.
     * @return string
     */
    public function getFolderURL() {
        if(null === $this->__folderURL) {
            $this->__folderPath  = VS_UPLOAD_FILE_PATH.$this->__createdAt->format(VSFile::FOLDER_PATH_FORMAT);
            $this->__folderURL = VS_UPLOAD_FILE_URL.$this->__createdAt->format(VSFile::FOLDER_URL_FORMAT);
        }

        return $this->__folderURL;
    }

    /**
     * Get physical folder path.
     * @return string
     */
    public function getFolderPath() {
        if(null === $this->__folderPath) {
            $this->__folderPath  = VS_UPLOAD_FILE_PATH.$this->__createdAt->format(VSFile::FOLDER_PATH_FORMAT);
            $this->__folderURL = VS_UPLOAD_FILE_URL.$this->__createdAt->format(VSFile::FOLDER_URL_FORMAT);
        }

        return $this->__folderPath;
    }

    public function type() {
        return $this->__type;
    }

    public function setType(VSFileTypeEntity $type) {
        $this->__type = $type;

        return $this;
    }

    /**
     * Get file thumbnail
     * @param  integer $width   - Width of file to resize.
     * @param  integer $height  - Height of file to resize.
     * @param  integer $cropMethod    - Crop method. @see /vendors/Zebra_Image::resize()
     * @param  string  $backgroundColor - Background color of resized image.
     * @return string          - URL of thumbnail.
     */
    public function getThumbURL($width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        if(null === $this->__type) {
            return VSSetting::s('file_default_thumbnail_url', VS_UPLOAD_FILE_URL.'no-image-available.gif');
        }

        $fileClass = $this->__type->class();
        $thumbURL =  $fileClass->getThumbURL($this, $width, $height, $cropMethod, $backgroundColor);
ddd($thumbURL);
        if(empty($thumbURL)) {
            $thumbURL = VSSetting::s('file_default_thumbnail_url', VS_UPLOAD_FILE_URL.'no-image-available.gif');
        }

        return $thumbURL;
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

    public function __construct()
    {
        parent::__construct();
    }

    public function init($data = array(), $fieldPrefix = "", $dataFieldPrefix = "")
    {
        parent::init($data, $fieldPrefix);
        $this->__isNoImage = false;

        $this->__data = array();

        if (!empty($dataFieldPrefix)) {
            foreach ($data as $k => $v) {
                $key = str_replace($dataFieldPrefix, '', $k);
                if (!$this->hasField($key)) {
                    $this->setData($key, $v);
                }
            }
        }

        $this->__createdAt = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getCreatedAt());

        return $this;
    }

    public function setData($key, $value)
    {
        $this->__data[$key] = $value;
    }

    public function getData($key)
    {
        if (array_key_exists($key, $this->__data)) {
            return $this->__data[$key];
        }

        return null;
    }

    public function getSizeFormatBytes($precision = 2)
    {
        return VSFile::formatSize($this->getSize(), $precision);
    }

    public function getImageUrl($absolute = 0)
    {
        $ext = $this->getExtension();

        if (in_array(strtolower($ext), $this->__imageExts)) {
            $fileName   = $this->getFileName();
            $folderPath = VSString::replace($this->getRealFolder(),"-",DS);
            $folderUrl  = VSString::replace($this->getRealFolder(),"-","/");
            $imgPath    = VS_UPLOAD_FILE_PATH . $folderPath . DS . $fileName;
            $imgUrl     = VS_UPLOAD_FILE_URL . $folderUrl . "/" . $fileName;

            if (is_file($imgPath) && file_exists($imgPath)) {
                if ($absolute) {
                    return $imgUrl;
                }

                return str_replace(BASE_URL, './', $imgUrl);
            }
        }

        return '';
    }
}
