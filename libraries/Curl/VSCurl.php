<?php
/**
 * Class VSCurl
 */

require_once CURL_LIBS_PATH;
require_once MULTI_CURL_LIBS_PATH;
require_once CI_ARRAY_LIBS_PATH;

class VSCurl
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
}
