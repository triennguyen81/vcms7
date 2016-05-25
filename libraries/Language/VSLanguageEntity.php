<?php
/**
 * Class VSLanguageEntity
 */

class VSLanguageEntity extends VSEntity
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
        parent::__construct();
    }

    public function isActive()
    {
        if ($this->getStatus()) {
            return true;
        }

        return false;
    }

    public function isDefault()
    {
        $defaultLangCode = VSSetting::s('global_admin_lang', 'vi');

        if ($this->getCode() == $defaultLangCode) {
            return true;
        }

        return false;
    }
}
