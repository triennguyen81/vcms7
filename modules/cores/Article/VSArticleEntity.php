<<<<<<< HEAD
<?php
/**
 * Class VSArticleEntity
 */

class VSArticleEntity extends VSEntity
{
    private static $__instance = null;
    protected $_lang;
    private $__tagNames = array();

    public function unixTime() {
        return strtotime($this->getPublishedAt());
    }

    public function publicPublishedTime() {
        return date(VSSetting::s('article_public_published_time',"d/m/Y"),strtotime($this->getPublishedAt()));
    }

    public function publishedTime() {
        return date("d/m/Y H:i",strtotime($this->getPublishedAt()));
    }

    public function getLang() {
        if(defined('VS_ADMIN')) $lang = VSLanguageBackend::getInstance()->getContentLanguage();
        else $lang = VSLanguagePublic::getInstance()->getLanguage();

        $this->_lang = $lang->getCode();
    }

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
    }

    public function getDate()
    {
        $arr = explode(" ", $this->getCreatedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }
}
=======
<?php
/**
 * Class VSArticleEntity
 */

class VSArticleEntity extends VSEntity
{
    private static $__instance = null;
    protected $_lang;
    private $__tagNames = array();

    public function unixTime()
    {
        return strtotime($this->getPublishedAt());
    }

    public function publicPublishedTime()
    {
        return date(VSSetting::s('article_public_published_time', "d/m/Y"), strtotime($this->getPublishedAt()));
    }

    public function publishedTime()
    {
        return date("d/m/Y H:i", strtotime($this->getPublishedAt()));
    }

    public function getLang()
    {
        if (defined('VS_ADMIN')) {
            $lang = VSLanguageBackend::getInstance()->getContentLanguage();
        } else {
            $lang = VSLanguagePublic::getInstance()->getLanguage();
        }

        $this->_lang = $lang->getCode();
    }

    public function getTagsString()
    {
        return implode(", ", $this->__tagNames);
    }

    public function addTagNames($tagNames = array())
    {
        if (!is_array($tagNames)) {
            return;
        }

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
    }

    public function getDate()
    {
        $arr = explode(" ", $this->getCreatedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }

    public function getPublishDate()
    {
        $arr = explode(" ", $this->getPublishedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f
