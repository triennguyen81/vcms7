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
    /**
     * Just caching the default state so that we don't need to process for later use.
     * @var boolean
     */
    private $__isDefault = null;

    public function getItemSlug($returnModuleSlug = true) {
        if($this->isDefault()) return '';

        return $this->getCode();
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
        if(null === $this->__isDefault) {
            if(!defined('VS_ADMIN')) {
                $defaultLangCode = VSSetting::s('global_language_default_public', VSLanguage::DEFAULT_LANGUAGE);
            }
            else $defaultLangCode = VSSetting::s('global_language_default_admin', VSLanguage::DEFAULT_LANGUAGE);

            $this->__isDefault = false;
            if ($this->getCode() == $defaultLangCode) {
                $this->__isDefault = true;
            }
        }

        return $this->__isDefault;
    }
}
