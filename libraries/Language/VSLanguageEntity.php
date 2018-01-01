<?php
/**
 * Class VSLanguageEntity
 * @category Library
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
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

    /**
     * Check if language is active
     * @return boolean
     */
    public function isActive()
    {
        if ($this->getStatus()) {
            return true;
        }

        return false;
    }

    /**
     * Check if language is default
     * @return boolean
     */
    public function isDefault()
    {
        if(!defined("VS_ADMIN")) {
            $defaultLangCode = VSSetting::s('global_language_default_public', VSLanguage::DEFAULT_LANGUAGE);
        }
        else $defaultLangCode = VSSetting::s('global_language_default_admin', VSLanguage::DEFAULT_LANGUAGE);

        if ($this->getCode() == $defaultLangCode) {
            return true;
        }

        return false;
    }
}
