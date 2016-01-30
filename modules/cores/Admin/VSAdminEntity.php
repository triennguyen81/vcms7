<?php
/**
 * Class VSAdminEntity
 */

class VSAdminEntity extends VSEntity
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
        if (VS_ADMIN) {
            $this->__lang = VSLanguageBackend::getInstance();
        } else {
            $this->__lang = VSLanguagePublic::getInstance();
        }
    }
}
