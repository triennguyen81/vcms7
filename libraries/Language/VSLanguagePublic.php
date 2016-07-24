<?php
/**
 * Class VSLanguagePublic
 * @category Library
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

        $vs          = explode(SLASH, trim(VSRequest::get('vs'), SLASH));
        $defaultLang = VSSetting::s('global_public_lang', self::DEFAULT_LANGUAGE);

        if (!empty($vs)) {
            if ($lang = $this->getLanguageByCode($vs[0])) {
                $defaultLang = $lang->getCode();
            }
        }

        $this->_setLangCode($defaultLang);
        $this->_setLangType("public");
        $this->_init();
    }
}
