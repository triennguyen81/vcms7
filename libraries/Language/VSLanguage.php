<?php
/**
 * Class VSLanguage
 */

class VSLanguage
{
    private $__langCode = "";
    private $__langType = "";
    protected $_config;
    protected $_langItems = array();

    protected function _setLangCode($langCode="") {
        $this->__langCode = strtolower($langCode);
    }

    protected function _setLangType($langType="") {
        if(!$langType) $langType = "admin";
        $this->__langType = $langType;
    }

    protected function __construct()
    {
        if(!$this->__langCode || !$this->__langType) {
            throw new Exception(__CLASS__." - Languages code & type must be set to init this class: ".__LINE__);
        }

        $this->_config = VSConfig::getInstance();
    }

    /**
     * Get a language string, this function will automatically set value if this language string have not been saved.
     * @param $key (string) - item key, must have language group prefix (Ex: global_).
     * @param $defaultValue (string) - if no string stored, just return default value and save it.
     * @return string - language string or default value.
     */
    public function get($key="",$defaultValue="") {
        if(!$key) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - no key specified to get lang item: ".__LINE__);
            return $defaultValue;
        }

        $langGroup = current(explode("_",$key));
        if(!$langValue = $this->_config->getLang($this->__langCode, $this->__langType, $langGroup, $key)) {
            $this->set($key,$defaultValue);
            return $defaultValue;
        }

        return $langValue;
    }

    /**
     * Set value for a language item.
     * @param $key (string) - item key, must have language group prefix (Ex: global_).
     * @param $value (string) - value need to set for item.
     * @return boolean - TRUE or FALSE
     */
    public function set($key, $value) {
        $langGroup = current(explode("_",$key));

        if(!$this->_config->setLang($this->__langCode, $this->__langType, $langGroup, $key, $value)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while setting language item: ".__LINE__);
            return;
        }

        return true;
    }
}
