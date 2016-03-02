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
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $languageCode = VSSettingBackend::s('global_public_lang', $this->__defaultLangCode);
        $languageId   = VSSession::get('public_language_id');
        if (!empty($languageId)) {
            $languageCode = $this->getItem($languageId)->getCode();
        }

        $this->_setLangCode($languageCode);
        $this->_setLangType("public");
        $this->_init();
    }
}
