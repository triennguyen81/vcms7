<?php
/**
 * Class VSImage
 * @category Library
 * @package Image
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5, Image 1.0
 */

class VSImage
{
    private static $__instance = null;
    private $__tool = null;

    const BOXED             = 0;
    const NOT_BOXED         = 1;
    const CROP_TOPLEFT      = 2;
    const CROP_TOPCENTER    = 3;
    const CROP_TOPRIGHT     = 4;
    const CROP_MIDDLELEFT   = 5;
    const CROP_CENTER       = 6;
    const CROP_MIDDLERIGHT  = 7;
    const CROP_BOTTOMLEFT   = 8;
    const CROP_BOTTOMCENTER = 9;
    const CROP_BOTTOMRIGHT  = 10;
    const CACHE_PATH        = VS_CACHE_PATH . 'imgs' . DS;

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
        // create images cache folders
        VSDir::make(self::CACHE_PATH);
        $this->__tool = new Zebra_Image();
        $this->__tool->jpeg_quality = intval(VSSetting::s('image_resize_jpeg_quality', 80));
        $this->__tool->png_compression = intval(VSSetting::s('image_resize_png_compress', 8));
    }

    public static function getWebpURL($sourcePath) {
        $filePath = VSString::replace(
            VSString::replace(VSString::removeLast($sourcePath, '/'), BASE_URL), '/', DS
        );

        $fileName = VSString::getLast($sourcePath);
        $fileExtension = VSString::getLast($fileName, '.');
        $name = VSString::removeLast($fileName);
        $savePath = $filePath.DS.$name.'.webp';
        $webpURL = BASE_URL.VSString::replace($savePath, DS, '/');

        if(VSFile::exists($savePath)) return $webpURL;

        $resource = null;
        switch(strtolower($fileExtension)) {
            case 'jpg':
            case 'jpeg':
                $resource = imagecreatefromjpeg($sourcePath);
                break;
            case 'png':
                $resource = imagecreatefrompng($sourcePath);
                break;
            case 'gif':
                $resource = imagecreatefromgif($sourcePath);
                break;
        }

        if(null === $resource) return $sourcePath;


        imagewebp($resource, $savePath);
        imagedestroy($resource);

        return $webpURL;
    }

    public static function createThumb($sourcePath, $savePath = '', $width = 0, $height = 0, $method = 0, $backgroundColor = '#fff')
    {
        if (!VSFile::isValid($sourcePath)) {
            return false;
        }

        $width = intval($width);
        $height = intval($height);

        if (empty($width) && empty($height)) {
            return false;
        }

        if(empty($backgroundColor)) $backgroundColor = '#fff';

        $instance = self::getInstance();
        $instance->__tool->source_path = $sourcePath;
        $instance->__tool->target_path = $savePath;

        if ($instance->__tool->resize($width, $height, $method, $backgroundColor)) {
            return true;
        }

        switch ($instance->__tool->error) {
            case 1:
                VSDebug::logError('Source file \'' . $sourcePath . '\' could not be found!');
                break;
            case 2:
                VSDebug::logError('Source file \'' . $sourcePath . '\' is not readable!');
                break;
            case 3:
                VSDebug::logError('Could not write target file \'' . $savePath . '\'!');
                break;
            case 4:
                VSDebug::logError('\'$sourcePath\' is an unsupported source file format!');
                break;
            case 5:
                VSDebug::logError('\'$savePath\' is an unsupported target file format!');
                break;
            case 6:
                VSDebug::logError('GD library version does not support target file format!');
                break;
            case 7:
                VSDebug::logError('GD library is not installed!');
                break;
            case 8:
                VSDebug::logError('\'chmod\' command is disabled via configuration!');
                break;
        }

        return false;
    }
}
