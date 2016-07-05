<?php
/**
 * Class VSAdminFailedLoginEntity
 */

class VSAdminFailedLoginEntity extends VSEntity
{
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
}
