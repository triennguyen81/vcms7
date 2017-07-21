<?php
/**
 * Class VSLanguageBackend
 * @category Library
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSLanguageBackend extends VSLanguage
{
    private static $__instance = null;

    /**
     * Current content language
     * @var [type]
     */
    private $__contentLanguage = null;

    /**
     * Getting choosen content language in admin application.
     * @return VSLanguageEntity
     */
    public function getContentLanguage()
    {
        return $this->__contentLanguage;
    }

    /**
     * Set current content language.
     * @param  VSLanguageEntity $language - Language to set.
     */
    protected function _setContentLanguage($language)
    {
        $this->__contentLanguage = $language;
    }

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
        // Getting specified default language in settings, if there is no value, use package constant
        $languageCode = VSSetting::s('global_language_default_admin', self::DEFAULT_LANGUAGE);
        // Get language stored in session
        $languageId   = VSSession::get('admin_language_id');
        // Reassign language code
        if (!empty($languageId)) {
            $languageCode = $this->getItem($languageId)->getCode();
        }
        // Initialize application language
        $this->_setLangCode($languageCode);
        $this->_setLangType("admin");
        $this->_init();

        // Init content language
        $contentLanguageCode = VSSession::get('content_language_code');
        // No language defined in session? Getting default
        if (empty($contentLanguageCode)) {
            $contentLanguageCode = VSSetting::s('global_language_default_public', self::DEFAULT_LANGUAGE);
        }

        $contentLanguage = $this->getLanguageByCode($contentLanguageCode);
        $this->_setContentLanguage($contentLanguage);
    }
}
