<?php
/**
 * Class VSNewsletterContentEntity
 */

class VSNewsletterContentEntity extends VSEntity
{
    private $__title = array();
    private $__link  = array();
    private $__time  = array();

    public function getTitle()
    {
        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();
            $title    = $this->getTitleLang($langCode);

            if (!empty($title)) {
                return $title;
            }
        }

        return '#' . $this->getId();
    }

    public function getLink()
    {
        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();
            $link     = $this->getLinkLang($langCode);

            if (!empty($link)) {
                return $link;
            }
        }

        return '#' . $this->getId();
    }

    public function getTime()
    {
        foreach (VSLanguageBackend::getInstance()->getAll(true) as $lang) {
            $langCode = $lang->getCode();
            $time     = $this->getTimeLang($langCode);

            if (!empty($time)) {
                return $time;
            }
        }

        return '#' . $this->getId();
    }

    public function getTitleLang($langCode = null)
    {
        if (!empty($langCode) && !empty($this->__title[$langCode])) {
            return $this->__title[$langCode];
        }
    }

    public function getLinkLang($langCode = null)
    {
        if (!empty($langCode) && !empty($this->__link[$langCode])) {
            return $this->__link[$langCode];
        }
    }

    public function getTimeLang($langCode = null)
    {
        if (!empty($langCode) && !empty($this->__time[$langCode])) {
            return $this->__time[$langCode];
        }
    }

    public function setTitleLang($title = null, $langCode = null)
    {
        if (!empty($langCode) && !empty($title)) {
            $this->__title[$langCode] = $title;
        }
    }

    public function setLinkLang($link = null, $langCode = null)
    {
        if (!empty($langCode) && !empty($link)) {
            $this->__link[$langCode] = $link;
        }
    }

    public function setTimeLang($time = null, $langCode = null)
    {
        if (!empty($langCode) && !empty($time)) {
            $this->__time[$langCode] = $time;
        }
    }
}
