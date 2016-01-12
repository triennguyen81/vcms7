<?php
/**
 * Class VSLanguage
 */

class VSLanguage
{
    private $__langCode = "";
    private $__langType = "";
    private $__langPath = "";
    private static $__configs = array();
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
            throw new Exception(__CLASS__." - Languages code & type must be set to extend this class: ".__LINE__);
        }

        $this->__langPath = VS_LANG_PATH . $this->__langType . DS . strtolower($this->__langCode) . DS;
    }

    public function remove($key) {
        $langGroup = current(explode("_",$key));
        try {
            $this->__loadLanguageFile($langGroup)->remove(null, $key);
        }
        catch(Exception $e) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - ".$e->getMessage().": ".__LINE__);
            return false;
        }

        return true;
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
        // echo "Getting key: ".$key." from ".get_called_class();
        $langGroup = current(explode("_",$key));

        try {
            $value = $this->__loadLanguageFile($langGroup)->getString(null,$key);
        } catch (Exception $e) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - ".$e->getMessage().": ".__LINE__);
            $value = null;
        }

        if(!$value) {
            $this->set($key,$defaultValue);
            $value = $defaultValue;
        }

        return $value;
    }

    /**
     * Set value for a language item.
     * @param $key (string) - item key, must have language group prefix (Ex: global_).
     * @param $value (string) - value need to set for item.
     * @return boolean - TRUE or FALSE
     */
    public function set($key, $value) {
        $langGroup = current(explode("_",$key));

        try {
            $this->__loadLanguageFile($langGroup)->setString(null, $key, $value);
            $this->__loadLanguageFile($langGroup)->save();
        } catch (Exception $e) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - ".$e->getMessage().": ".__LINE__);
            return null;
        }

        return true;
    }

    /**
     * Load language item from file.
     * @param $group (string) - language group.
     * @return ConfigLite object - or null if error.
     */
    private function __loadLanguageFile($group) {
        if(!isset($this->__configs[$group])) {
            try {
                // Check if the languages code folder exist
                if(!VSFile::exists($this->__langPath))
                    VSDir::create($this->__langPath);

                $filePath = $this->__langPath.$group.INI_EXT;
                $this->__configs[$group] = new ConfigLite($filePath);
            } catch (Exception $e) {
                VSDebug::log(__CLASS__."::".__FUNCTION__. " - ".$e->getMessage().": ".__LINE__);
                return null;
            }
        }

        return $this->__configs[$group];
    }
}
