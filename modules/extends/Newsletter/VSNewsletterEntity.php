<?php
/**
 * Class VSNewsletterEntity
 */

class VSNewsletterEntity extends VSEntity
{
    private $__title = array();

    /**
     * GetInstance
     * @return $__instance
     */

    public function __construct()
    {

    }

    public function getTitleLang($langCode = null)
    {
        if (!empty($langCode) && !empty($this->__title[$langCode])) {
            return $this->__title[$langCode];
        }
    }

    public function setTitleLang($title = null, $langCode = null)
    {
        if (!empty($langCode) && !empty($title)) {
            $this->__title[$langCode] = $title;
        }
    }

}
