<?php
/**
 * Class VSImage
 */

class VSImage implements VSInterfaceLibrary
{
    private $__objImg;
    private $__objCache;
    private static $__instance = null;

    const THUMB_BOXED             = 0;
    const THUMB_NOT_BOXED         = 1;
    const THUMB_CROP_TOPLEFT      = 2;
    const THUMB_CROP_TOPCENTER    = 3;
    const THUMB_CROP_TOPRIGHT     = 4;
    const THUMB_CROP_MIDDLELEFT   = 5;
    const THUMB_CROP_CENTER       = 6;
    const THUMB_CROP_MIDDLERIGHT  = 7;
    const THUMB_CROP_BOTTOMLEFT   = 8;
    const THUMB_CROP_BOTTOMCENTER = 9;
    const THUMB_CROP_BOTTOMRIGHT  = 10;
    const IMGS_CACHE_PATH         = VS_CACHE_PATH . 'imgs' . DS;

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
        if (!is_dir(self::IMGS_CACHE_PATH) || !file_exists(self::IMGS_CACHE_PATH)) {
            mkdir(self::IMGS_CACHE_PATH, 0777, true); // create images cache folders
        }

        $this->autoLoader();
    }

    public function autoLoader()
    {
        $vendors = array(
            'Zebra_Image' => require_once VS_VENDOR_PATH . 'Zebra_Image' . DS . 'Zebra_Image' . PHP_EXT,
            'JpegFit'     => require_once VS_VENDOR_PATH . 'jpegfit' . DS . 'class-jpegfit' . PHP_EXT,
        );

        spl_autoload_register(function ($name) use ($vendors) {
            if (isset($vendors[$name])) {
                require_once $vendors[$name];
            }
        });
    }

    public static function makeThumb($imagePath, $savePath = '', $width = 0, $height = 0, $method = 0, $bgColor = '#fff')
    {
        if (is_file($imagePath) && file_exists($imagePath)) {
            $objImg              = new Zebra_Image();
            $objImg->source_path = $imagePath;
            $objImg->target_path = $savePath;

            if ($objImg->resize($width, $height, $method, $bgColor)) {
                return true;
            }

            switch ($objImg->error) {
                case 1:
                    VSDebug::logError('Source file "' . $imagePath . '" could not be found!');
                    break;
                case 2:
                    VSDebug::logError('Source file "' . $imagePath . '" is not readable!');
                    break;
                case 3:
                    VSDebug::logError('Could not write target file "' . $savePath . '"!');
                    break;
                case 4:
                    VSDebug::logError("\"$imagePath\" is an unsupported source file format!");
                    break;
                case 5:
                    VSDebug::logError("\"$savePath\" is an unsupported target file format!");
                    break;
                case 6:
                    VSDebug::logError('GD library version does not support target file format!');
                    break;
                case 7:
                    VSDebug::logError('GD library is not installed!');
                    break;
                case 8:
                    VSDebug::logError('"chmod" command is disabled via configuration!');
                    break;
            }

            return false;
        }
    }

    public static function getOptimizeEncode($filePath = '', $size = 1000000)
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
