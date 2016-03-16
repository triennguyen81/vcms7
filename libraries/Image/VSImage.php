<?php
/**
 * Class VSImage
 */
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Image' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Zebra_Image' . DS . 'Zebra_Image' . PHP_EXT;
require_once VS_VENDOR_PATH . 'ImageCache' . DS . 'ImageCache' . PHP_EXT;

class VSImage
{
    private $__objImg;
    private $__objCache;
    private static $__instance = null;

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
        if (!($this->__objCache instanceof ImageCache)) {
            $this->__objCache = new ImageCache();
        }

        if (!($this->__objImg instanceof Zebra_Image)) {
            $this->__objImg = new Zebra_Image();
        }
    }

    public static function getSizeFromUrl($url = '')
    {
        $url = trim($url);

        if (!preg_match('/^http/i', $url)) {
            return false;
        }

    }

    public static function getSize($imagePath)
    {
        list($width, $height) = getimagesize($imagePath);

        $post = array('width' => $width, 'height' => $height);

        return $post;

    }

    public static function show($imagePath)
    {
        $imageData = file_get_contents($imagePath);

        $image = imagecreatefromstring($imageData);

        header("Content-type: image/jpg");

        imagejpeg($image);
    }

    public static function cropCenter($imagePath, $imageWidth = 100, $imageHeight = 100, $savePath = '')
    {
        $gis  = getimagesize($imagePath);
        $type = $gis[2];
        switch ($type) {
            case "1":
                $image = imagecreatefromgif($imagePath);
                break;
            case "2":
                $image = imagecreatefromjpeg($imagePath);
                break;
            case "3":
                $image = imagecreatefrompng($imagePath);
                break;
            default:
                $image = imagecreatefromjpeg($imagePath);
        }
        // $thumb_width = 200;
        // $thumb_height = 150;

        if ($savePath == '') {
            $savePath = $imagePath;
        }

        $width  = imagesx($image);
        $height = imagesy($image);

        $original_aspect = $width / $height;
        $thumb_aspect    = $imageWidth / $imageHeight;

        $new_height = 0;

        $new_width = 0;

        if ($original_aspect >= $thumb_aspect) {
            // If image is wider than thumbnail (in aspect ratio sense)
            $new_height = $imageHeight;
            $new_width  = $width / ($height / $imageHeight);
        } else {
            // If the thumbnail is wider than the image
            $new_width  = $imageWidth;
            $new_height = $height / ($width / $imageWidth);
        }

        $thumb = imagecreatetruecolor($imageWidth, $imageHeight);

// Resize and crop
        imagecopyresampled($thumb,
            $image,
            0 - ($new_width - $imageWidth) / 2, // Center the image horizontally
            0 - ($new_height - $imageHeight) / 2, // Center the image vertically
            0, 0,
            $new_width, $new_height,
            $width, $height);
        imagejpeg($thumb, $savePath, 100);
    }

    public static function reSize($imagePath, $imageWidth = 100, $imageHeight = 'auto', $savePath = '')
    {
        $imagePath = trim($imagePath);

        $imorig = '';

        $gis  = getimagesize($imagePath);
        $type = $gis[2];
        switch ($type) {
            case "1":
                $imorig = imagecreatefromgif($imagePath);
                break;
            case "2":
                $imorig = imagecreatefromjpeg($imagePath);
                break;
            case "3":
                $imorig = imagecreatefrompng($imagePath);
                break;
            default:
                $imorig = imagecreatefromjpeg($imagePath);
        }

        if ($savePath == '') {
            $savePath = $imagePath;
        }
        $x = imagesx($imorig);
        $y = imagesy($imorig);
        if ($imageHeight == 'auto' && is_numeric($imageWidth)) {
            $imageHeight = ($imageWidth / $x * 100) * ($y / 100);
        }
        if ($imageWidth == 'auto' && is_numeric($imageHeight)) {
            $imageWidth = ($imageHeight / $y * 100) * ($x / 100);
        }
        $im = imagecreatetruecolor($imageWidth, $imageHeight);
        if (imagecopyresampled($im, $imorig, 0, 0, 0, 0, $imageWidth, $imageHeight, $x, $y)) {
            imagejpeg($im, $savePath);
        }
    }

    public function makeThumb($imagePath, $width = 0, $height = 0, $savePath = '')
    {
        if (is_file($imagePath) && file_exists($imagePath)) {
            $this->__objImg->source_path = $imagePath;
            $this->__objImg->target_path = $savePath;

            if ($this->__objImg->resize($width, $height, ZEBRA_IMAGE_BOXED, -1)) {
                return true;
            }

            switch ($this->__objImg->error) {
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
                    VSDebug::logError($imagePath . '" is an unsupported source file format!');
                    break;
                case 5:
                    VSDebug::logError($savePath . '" is an unsupported target file format!');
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
}
