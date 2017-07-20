<?php
/**
 * Class VSFileEntity
 */

class VSFileEntity extends VSEntity
{
    // private $__lang;
    private static $__instance  = null;
    private $__imageExts        = array();
    private $__data             = array();
    protected $_multipleParents = true;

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

        // $this->__lang      = VSLanguageBackend::getInstance();
        $this->__imageExts = explode(',', VSSetting::s('file_image_extension_allow', 'jpg,gif,png'));
    }

    public function init($data = array(), $fieldPrefix = "", $dataFieldPrefix = "")
    {
        parent::init($data, $fieldPrefix);

        $this->__data = array();

        if (!empty($dataFieldPrefix)) {
            foreach ($data as $k => $v) {
                $key = str_replace($dataFieldPrefix, '', $k);
                if (!$this->hasField($key)) {
                    $this->setData($key, $v);
                }
            }
        }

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

    public function isRepresentative()
    {
        if ($this->getData('representative') == 2) {
            return true;
        }

        return false;
    }

    public function getSizeFormatBytes($precision = 2)
    {
        return VSFile::formatSize($this->getSize(), $precision);
    }

    /**
     * Get file thumbnail
     * @param  integer $width   - Width of file to resize.
     * @param  integer $height  - Height of file to resize.
     * @param  integer $mode    - Crop method. @see /vendors/Zebra_Image::resize()
     * @param  string  $bgColor - Background color of resized image.
     * @return string          - URL of thumbnail.
     */
    public function getImageThumbUrl($width = 0, $height = 0, $mode = 0, $bgColor = '')
    {
        $ext = $this->getExtension();

        if (in_array(strtolower($ext), $this->__imageExts)) {
            $width      = intval($width);
            $height     = intval($height);
            $strMode    = empty($mode) ? '' : "-$mode";
            $strBgColor = empty($bgColor) ? '' : str_replace('#', '-', $bgColor);
            $bgColor    = empty($bgColor) ? '#fff' : $bgColor;
            $fileName   = $this->getFileName();
            $thumbName  = $this->getFileName("-{$width}x{$height}{$strMode}$strBgColor");
            $folderPath = VSString::replace($this->getRealFolder(),"-",DS);
            $folderUrl  = VSString::replace($this->getRealFolder(),"-","/");
            $thumbPath  = VS_UPLOAD_FILES_PATH . $folderPath . DS . IMAGE_THUMBS;

            VSDir::make($thumbPath);

            $imgPath      = VS_UPLOAD_FILES_PATH . $folderPath . DS . $fileName;
            $imgUrl       = VS_UPLOAD_FILES_URL . $folderUrl . "/" . $fileName;
            $imgThumbPath = VS_UPLOAD_FILES_PATH . $folderPath . DS . IMAGE_THUMBS . DS . $thumbName;
            $imgThumbUrl  = VS_UPLOAD_FILES_URL . $folderUrl . "/" . IMAGE_THUMBS . "/" . $thumbName;

            if (is_file($imgThumbPath) && file_exists($imgThumbPath)) {
                return $imgThumbUrl;
            }

            if (VSImage::getInstance()->makeThumb($imgPath, $imgThumbPath, $width, $height, $mode, $bgColor)) {
                return $imgThumbUrl;
            }
        }

        return '';
    }

    public function getImageUrl($absolute = 0)
    {
        $ext = $this->getExtension();

        if (in_array(strtolower($ext), $this->__imageExts)) {
            $fileName   = $this->getFileName();
            $folderPath = VSString::replace($this->getRealFolder(),"-",DS);
            $folderUrl  = VSString::replace($this->getRealFolder(),"-","/");
            $imgPath    = VS_UPLOAD_FILES_PATH . $folderPath . DS . $fileName;
            $imgUrl     = VS_UPLOAD_FILES_URL . $folderUrl . "/" . $fileName;

            if (is_file($imgPath) && file_exists($imgPath)) {
                if ($absolute) {
                    return $imgUrl;
                }

                return str_replace(BASE_URL, './', $imgUrl);
            }
        }

        return '';
    }

    public function getUrl($absolute = 0)
    {
        $fileName   = $this->getFileName();
        $folderPath = VSString::replace($this->getRealFolder(),"-",DS);
        $folderUrl  = VSString::replace($this->getRealFolder(),"-","/");
        $filePath   = VS_UPLOAD_FILES_PATH . $folderPath . DS . $fileName;
        $fileUrl    = VS_UPLOAD_FILES_URL . $folderUrl . "/" . $fileName;

        if (is_file($filePath) && file_exists($filePath)) {
            if ($absolute) {
                return $fileUrl;
            }

            return str_replace(BASE_URL, './', $fileUrl);
        }

        return '';
    }

    public function getPath()
    {
        $fileName   = $this->getFileName();
        $folderPath = str_replace('-', DS, $this->getRealFolder());
        $filePath   = VS_UPLOAD_FILES_PATH . $folderPath . DS . $fileName;

        if (is_file($filePath) && file_exists($filePath)) {
            return $filePath;
        }

        return '';
    }

    public function getFileName($suffix = '', $prefix = '')
    {
        return $prefix . $this->getName() . $suffix . '.' . $this->getExtension();
    }

    /**
     * Get date time created use format in setting
     * @return string Date time created in formatted
     * @author asmking <nguyen.nd@vietsol.net>
     */
    public function getDateTimeCreated()
    {
        return date(VSSetting::s('global_date_time_format_' . VSLanguageBackend::getInstance()->getContentLanguage()->getCode(), 'd/m/Y H:i:s'), strtotime($this->getCreatedAt()));
    }
}
