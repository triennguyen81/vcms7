<?php
/**
 * Class VSLanguagePublic
 */

class VSLanguagePublic extends VSLanguage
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
        $this->_config = VSConfig::getInstance();
        
        // Getting admin language preferences

        // No language code from admin? Getting default config
        if(!$langCode) {
            if(!$langCode = $this->_config->getSetting('LANG_PUBLIC'))
            {// Even no language code in config?
                $langCode = $this->__defaultLangCode;
                $this->_config->setSetting('LANG_PUBLIC',$langCode,'SITE');
            }
        }
        $this->_setLangCode($langCode);
        $this->_setLangType("public");
        parent::__construct();
    }
}
