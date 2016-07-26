<?php
/**
 * Class VSbannerEntity
 */

class VSBannerEntity extends VSEntity {

    private static $__instance = null;
    private $__lang;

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
        $this->__lang = VSLanguageBackend::getInstance();
    }

    public function getLink()
    {
        return VSUrl::base() . "banner/detail/" . $this->getSlug();
    }

    public function getDate()
    {
        $arr = explode(" ", $this->getCreatedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }
}
