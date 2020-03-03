<?php
/**
 * Class VSLanguagePublic
 * @category Library
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSLanguagePublic extends VSLanguage
{
    private static $__instance = null;

    public function getAll($isActive = true) {
        return parent::getAll(true);
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance($code = '')
    {
        if (null === self::$__instance) {
            self::$__instance = new self($code);
        }

        return self::$__instance;
    }

    public function __construct($code = '')
    {
        parent::__construct();

        $defaultLang = VSSetting::s('global_language_default_public', self::DEFAULT_LANGUAGE);
        if(empty($code)) {
            $vs          = explode('/', trim(VSRequest::get('vs'), '/'));
            if (!empty($vs)) $code = $vs[0];
        }

        if ($lang = $this->getByCode($code)) {
            $defaultLang = $lang->getCode();
        }

        $this->_setLangCode($defaultLang);
        $this->_setLangType('public');
        $this->_init();
    }
}
