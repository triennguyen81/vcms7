<?php
/**
 * Class VSLanguagePublic
 */

class VSLanguagePublic extends VSLanguage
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
        /*$languageCode = VSSetting::s('global_public_lang', self::DEFAULT_LANGUAGE);
        $languageId   = VSSession::get('public_language_id');
        if (!empty($languageId)) {
        $languageCode = $this->getItem($languageId)->getCode();
        }*/

        $this->_setLangCode(VSSetting::s('global_public_lang', self::DEFAULT_LANGUAGE));
        $this->_setLangType("public");
        $this->_init();
    }
}
