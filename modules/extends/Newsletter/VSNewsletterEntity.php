<?php
/**
 * Class VSNewsletterEntity
 */

class VSNewsletterEntity extends VSEntity
{
    private $__title   = array();
    private $__objects = array();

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

    public function addObjects($objects = array())
    {
        $moduleName = VSString::toLower(VSModule::parseName(VSArray::current($objects)));

        if (empty($this->__objects[$moduleName])) {
            $this->__objects[$moduleName] = $objects;
        } elseif (VSArray::valid($this->__objects[$moduleName])) {
            $this->__objects[$moduleName] += $objects;
        }
    }

    public function getObjects($object = null)
    {
        $moduleName = VSString::toLower(VSModule::parseName($object));

        if (isset($this->__objects[$moduleName])) {
            return $this->__objects[$moduleName];
        }

        return [];
    }
}
