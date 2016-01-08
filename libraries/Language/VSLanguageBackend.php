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
        if (null === self::$__instance)) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    protected function __construct()
    {
        // Getting admin language preferences

        // No language code from admin? Getting default config
        if(!$langCode) {
            if(!$langCode = VSConfig::getSetting('LANG_ADMIN'))
            {// Even no language code in config?
                $langCode = $this->__defaultLangCode;
                VSConfig::setSetting("LANG_ADMIN",$langCode,'SITE');
            }
        }
        $this->_setLangCode($langCode);
        $this->_setLangType("admin");
        parent::__construct();
    }
}
