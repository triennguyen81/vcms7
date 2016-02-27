<?php
/**
 * Class VSImageUpload
 */
require_once VS_VENDOR_PATH . 'class.upload' . DS . 'src' . DS . 'class.upload' . PHP_EXT;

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
                return VSString::removeLeft($path, VS_ROOT_PATH) . $handle->file_dst_name;
            } else {
                throw new VSException($handle->error);
            }
        }

        return null;
    }
}
