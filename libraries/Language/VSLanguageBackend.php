<?php
/**
 * Class VSLanguage
 */

class VSLanguageBackend extends VSLanguage
{
    private $__defaultLangCode = "vi";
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
        $this->_setLangCode(VSSettingBackend::s('global_admin_lang', $this->__defaultLangCode));
        $this->_setLangType("admin");

        parent::__construct();

        $this->_init();
    }
}
