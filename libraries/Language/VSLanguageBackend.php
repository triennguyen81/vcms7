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

    protected function __construct()
    {
        $this->_config = VSConfig::getInstance();

        // Getting admin language preferences

        // No language code from admin? Getting default config
        if(!$langCode) {
            if(!$langCode = $this->_config->getSetting('LANG_ADMIN'))
            {// Even no language code in config?
                $langCode = $this->__defaultLangCode;
                $this->_config->setSetting("LANG_ADMIN",$langCode,'SITE');
            }
        }
        $this->_setLangCode($langCode);
        $this->_setLangType("admin");
        parent::__construct();
    }
}
