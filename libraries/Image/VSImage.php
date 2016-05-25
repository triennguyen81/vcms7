<?php
/**
 * Class VSImage
 */
require_once VS_VENDOR_PATH . 'JBZoo-Utils' . DS . 'src' . DS . 'Image' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Zebra_Image' . DS . 'Zebra_Image' . PHP_EXT;
require_once VS_VENDOR_PATH . 'ImageCache' . DS . 'ImageCache' . PHP_EXT;
require_once VS_VENDOR_PATH . 'class.upload' . DS . 'src' . DS . 'class.upload' . PHP_EXT;

class VSImage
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

    public function makeThumb($imagePath, $savePath = '', $width = 0, $height = 0, $method = 0, $bgColor = '#fff')
    {
        if (is_file($imagePath) && file_exists($imagePath)) {
            $this->__objImg->source_path = $imagePath;
            $this->__objImg->target_path = $savePath;

            if ($this->__objImg->resize($width, $height, $method, $bgColor)) {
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

    public static function upload($input = '', $path = VS_UPLOAD_PATH)
    {
        $handle = new upload($_FILES[$input]);
        if ($handle->uploaded) {
            $path_parts                 = pathinfo($handle->file_src_name);
            $handle->file_new_name_body = VSString::slugify($path_parts['filename']);
            $handle->dir_auto_create    = true;
            $handle->file_auto_rename   = true;
            /*$handle->image_resize       = true;
            $handle->image_x            = 100;
            $handle->image_ratio_y      = true;*/
            $handle->process($path);
            if ($handle->processed) {
                $handle->clean();
                $image               = new Zebra_Image();
                $image->source_path  = $path . $handle->file_dst_name;
                $newFileName         = VSSetting::s('global_width_image', '100') . 'x' . VSSetting::s('global_width_height', '100') . '_' . $handle->file_dst_name;
                $image->target_path  = $path . $newFileName;
                $fileDestinationName = VSString::removeLeft($path, VS_ROOT_PATH) . $handle->file_dst_name;
                //s($fileDestinationName);exit;
                $image->jpeg_quality           = 100;
                $image->preserve_aspect_ratio  = true;
                $image->enlarge_smaller_images = true;
                $image->preserve_time          = true;
                if (!$image->resize(VSSetting::s('global_width_image', '100'), VSSetting::s('global_width_height', '100'), ZEBRA_IMAGE_BOXED)) {
                    switch ($image->error) {
                        case 1:
                            throw new VSException("Source file could not be found!");
                            break;
                        case 2:
                            throw new VSException("Source file is not readable!");
                            break;
                        case 3:
                            throw new VSException("Could not write target file!");
                            break;
                        case 4:
                            throw new VSException("Unsupported source file format!");
                            break;
                        case 5:
                            throw new VSException("Unsupported target file format!");
                            break;
                        case 6:
                            throw new VSException("GD library version does not support target file format!");
                            break;
                        case 7:
                            throw new VSException("GD library is not installed!");
                            break;
                    }
                } else {
                    return $fileDestinationName;
                }
            } else {
                throw new VSException($handle->error);
            }
        }

        return null;
    }
}
