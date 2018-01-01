<?php
/**
 * Class VSImage
 * @category Library
 * @package Image
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Image 1.0
 */

class VSImage implements VSInterfaceLibrary
{
    private static $__instance = null;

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

        $this->autoLoader();
    }

    public function autoLoader()
    {
        $vendors = array(
            'Zebra_Image' => VS_VENDOR_PATH . 'Zebra_Image' . DS . 'Zebra_Image' . PHP_EXT,
            'JpegFit'     => VS_VENDOR_PATH . 'jpegfit' . DS . 'class-jpegfit' . PHP_EXT,
        );

        spl_autoload_register(function ($name) use ($vendors) {
            if (isset($vendors[$name])) {
                require_once $vendors[$name];
            }
        });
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

        $zImage              = new Zebra_Image();
        $zImage->source_path = $sourcePath;
        $zImage->target_path = $savePath;

        if ($zImage->resize($width, $height, $method, $backgroundColor)) {
            return true;
        }

        switch ($zImage->error) {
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

    public static function getOptimizeEncode($filePath = '', $size = 500000)
    {
        if (empty($filePath)) {
            return '';
        }

        // Create jpegfit object
        $obj = new JpegFit();

        // Set filename of image - you MUST change this!
        $obj->setImageFilePath($filePath);

        // Set target size in bytes
        $obj->setTargetSize($size);

        // Run function
        $obj->fit();

        $tmpFilePath = self::IMGS_CACHE_PATH . VSString::getLast($filePath, DS);

        // Save image with filename
        $obj->saveImage($tmpFilePath);

        $code = base64_encode(file_get_contents($tmpFilePath));

        @unlink($tmpFilePath);

        return $code;
    }
}
