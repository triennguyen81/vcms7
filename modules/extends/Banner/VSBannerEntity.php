<?php
/**
 * Class VSBannerEntity
 * @category Module
 * @package Banner
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4, Banner 1.3
 */

class VSBannerEntity extends VSEntity
{
    private static $__instance = null;
    private $__images = array();

    public function hasImage($fileId = 0) {
        if(isset($this->__images[$fileId])) return true;

        return false;
    }

    public function images($fileId = 0) {
        if($fileId === null) return $this->__images;
        if(!isset($this->__images[$fileId])) return null;

        return $this->__images[$fileId];
    }

    public function addImages($images = array()) {
        $this->__images = $images;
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

    }

}
