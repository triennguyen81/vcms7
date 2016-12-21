<?php

/**
 * Class VSArticleEntity
 */
class VSArticleEntity extends VSEntity
{
    private static $__instance = null;
    protected $_lang;
    protected $_multipleParents = true;
    private $__tagNames         = array();
    private $__data             = array();

    protected $__products = array();

    public function products() {
        return $this->__products;
    }

    public function addProducts($products = array()) {
        if(empty($products)) return;

        $this->__products += $products;
    }

    public function addRelatedProduct(VSProductEntity $product) {
        $this->__products[$product->getId()] = $product;
    }

    public function addData($key, $value)
    {
        $this->__data[$key] = $value;
    }

    public function getData($key)
    {
        if (isset($this->__data[$key])) {
            return $this->__data[$key];
        }

        return '';
    }

    /**
     * Check if this entity is new
     * @return boolean
     */
    public function isNew() {
        $module = VSRequest::vs(0);
        if(empty($module)) $module = 'article';

        $newDuration = VSSetting::s($module."_new_duration",7);
        $duration = time()-$this->unixTime();
        if($duration < $newDuration*86400) {
            return true;
        }

        return false;
    }

    public function unixTime()
    {
        return strtotime($this->getPublishedAt());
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
        if(!empty(VSRequest::vs(0)) && empty(VSSetting::s(VSRequest::vs(0)."_show_category"))) {
            $this->_multipleParents = false;
        }
    }
    public function getFiles(){

       return VSFile::getInstance()->getDataByListIds('article',$this->getId());

    }
    public function getCreatedDate()
    {
        $arr = explode(" ", $this->getCreatedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }

    public function getPublishDate()
    {
        $arr = explode(" ", $this->getPublishedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }

    public function getMetaDescription()
    {
        return $this->getDescription();
    }

    public function getMetaKeyword()
    {
        return $this->getKeyword();
    }
}
