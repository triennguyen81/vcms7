<?php
/**
 * Class VSImageUpload
 */
require_once VS_VENDOR_PATH . 'class.upload' . DS . 'src' . DS . 'class.upload' . PHP_EXT;
require_once VS_VENDOR_PATH . 'Zebra_Image' . DS . 'Zebra_Image' . PHP_EXT;

class VSImageUpload
{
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
