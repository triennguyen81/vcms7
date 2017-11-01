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

require_once __DIR__ . DS . 'Type' . DS . 'VSFileTypeImage' . PHP_EXT;
require_once __DIR__ . DS . 'Type' . DS . 'VSFileTypeObject' . PHP_EXT;

class VSFileEntity extends VSEntity
{
    // private $__lang;
    private static $__instance = null;
    private $__createdAt       = null;
    private $__type            = null;
    private $__folderPath      = null;
    private $__folderURL       = null;

    public function getTitle()
    {
        $title = parent::getTitle();
        if (empty($title)) {
            $title = $this->getName();
        }

        return $title;
    }

    public function createdAt()
    {
        return $this->__createdAt;
    }

    public function getFileName()
    {
        return $this->getName() . '.' . $this->getExtension();
    }

    public function getURL($absolute = 0)
    {
        if (!VSFile::isValid($this->getPath())) {
            return VSSetting::s('file_default_thumbnail_url', VS_NO_IMG_AVAILABLE);
        }

        if ($absolute) {
            return $this->getFolderURL() . '/' . $this->getFileName();
        }

        return str_replace(BASE_URL, './', $this->getFolderURL() . '/' . $this->getFileName());
    }

    /**
     * Get file physical path.
     * @return string - Path to file.
     */
    public function getPath()
    {
        $filePath = $this->getFolderPath() . DS . $this->getFileName();

        if (VSFile::isValid($filePath)) {
            return $filePath;
        }

        return '';
    }

    /**
     * Get URL of physical folder.
     * @return string
     */
    public function getFolderURL()
    {
        if (null === $this->__folderURL) {
            $this->__folderPath = VS_UPLOAD_FILE_PATH . VSString::replace($this->__createdAt->format(VSFile::FOLDER_PATH_FORMAT), '-', DS);
            $this->__folderURL  = VS_UPLOAD_FILE_URL . $this->__createdAt->format(VSFile::FOLDER_URL_FORMAT);
        }

        return $this->__folderURL;
    }

    /**
     * Get physical folder path.
     * @return string
     */
    public function getFolderPath()
    {
        if (null === $this->__folderPath) {
            $this->__folderPath = VS_UPLOAD_FILE_PATH . VSString::replace($this->__createdAt->format(VSFile::FOLDER_PATH_FORMAT), '-', DS);
            $this->__folderURL  = VS_UPLOAD_FILE_URL . $this->__createdAt->format(VSFile::FOLDER_URL_FORMAT);
        }

        return $this->__folderPath;
    }

    public function type()
    {
        return $this->__type;
    }

    public function setType(VSFileTypeEntity $type)
    {
        $this->__type = $type;

        return $this;
    }

    /**
     * Get file thumbnail
     * @param  integer $width           - Width of file to resize.
     * @param  integer $height          - Height of file to resize.
     * @param  integer $cropMethod      - Crop method. @see /vendors/Zebra_Image::resize()
     * @param  string  $backgroundColor - Background color of resized image.
     * @return string                   - URL of thumbnail.
     */
    public function getThumbURL($width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        if (null === $this->__type) {
            return VSFileTypeImage::getNoImageThumbURL($width, $height, $cropMethod, $backgroundColor);
        }

        $fileClass = $this->__type->object();
        $thumbURL  = $fileClass->getThumbURL($this, $width, $height, $cropMethod, $backgroundColor);

        if (empty($thumbURL)) {
            $thumbURL = VSFileTypeImage::getNoImageThumbURL($width, $height, $cropMethod, $backgroundColor);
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
        $this->__createdAt = VSDateTime::create();
    }

    public function init($data = array(), $fieldPrefix = '')
    {
        parent::init($data, $fieldPrefix);
        $this->__createdAt = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getCreatedAt());

        return $this;
    }

    public function getSizeFormatBytes($precision = 2)
    {
        return VSFile::formatSize($this->getSize(), $precision);
    }
}
