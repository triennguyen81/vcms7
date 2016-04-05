<?php
/**
 * Class VSArticleEntity
 */

class VSArticleEntity extends VSEntity
{
    private static $__instance = null;
    private $__lang;
    private $__tagNames = array();

    public function getTagsString() {
        return implode(", ",$this->__tagNames);
    }

    public function addTagNames($tagNames = array()) {
        if(!is_array($tagNames)) return;

        $this->__tagNames = array_merge($tagNames, $this->__tagNames);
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
        $this->__lang = VSLanguageBackend::getInstance();
    }

    public function getDate()
    {
        $arr = explode(" ", $this->getCreatedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }
}
