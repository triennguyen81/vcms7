<?php
/**
 * Class VSCategoryEntity
 * @category Library
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSCategoryEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    private $__children = array();
    private $__featuredImage = null;

    public function featureImage() {
        return $this->__featuredImage;
    }

    public function setFeatureImage(VSFileEntity $image) {
        $this->__featuredImage = $image;
    }
    /**
     * Store custom attributes and theirs values
     * @var array( key => value )
     */
    private $__attributes    = array();

    public function addAttributes($attributes = array())
    {
        $this->__attributes = $attributes;
    }

    public function attributes() {
        return $this->__attributes;
    }

    public function attribute($key = "")
    {
        if (empty($key) || !isset($this->__attributes[$key])) {
            return null;
        }

        return $this->__attributes[$key];
    }

    public function addAttribute(VSAttribute $attribute)
    {
        $this->__attributes[$attribute->key()] = $attribute;
    }

    public function addAttributeItem($key = "", $item)
    {
        $this->__attributes[$key][$item->getId()] = $item;
    }

    public function attributeGroup() {
        return $this->__attributeGroup;
    }

    public function setAttributeGroup(VSAttributeGroupEntity $group) {
        $this->__attributeGroup = $group;
    }

    public function children() {
        return $this->__children;
    }

    public function addChild(VSEntity $child) {
        $this->__children[$child->getId()] = $child;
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
        // Initialize as root item
        parent::__construct();

    }

    /**
     * Get public real path of entity. Overwrite method of parent.
     * @return string - The public real path of entity.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getRealPath()
    {
        // Identify module name
        $path         = VSCategory::getInstance()->getPath($this->getId());
        $rootCategory = VSArray::first($path);
        if(empty($rootCategory)) ddd($path, $this);
        $realPath     = $rootCategory->getKey() . '/category/' . $this->getId();

        return $realPath;
    }

    public function getPath()
    {
        try {
            return $this->getItemSlug();
        } catch (VSException $e) {
            return '';
        }
    }

    public function setUrl($url = "#")
    {
        if (!$url) {
            $url = "#";
        }
        $this->__url = $url;
    }

    public function getCategoryTitle($shiftLevel = 0, $levelShiftChar = "---")
    {
        if (empty($this->getTitle()) || $this->isRoot()) {
            return 'Root';
        }

        $level = $this->getLevel() - $shiftLevel;
        if ($level < 0) {
            $level = 0;
        }

        return str_repeat($levelShiftChar, $level) . ' ' . $this->getTitle();
    }

    /**
     * Get date time created use format in setting
     * @return string Date time created in formatted
     * @author asmking <nguyen.nd@vietsol.net>
     */
    public function getDateTimeCreated()
    {
        $langCode = '';
        if (defined('VS_ADMIN')) {
            $langCode = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        } else {
            $langCode = VSLanguageBackend::getInstance()->getLanguage()->getCode();
        }

        return date(VSSetting::s('global_date_time_format_' . $langCode, 'd/m/Y H:i:s'), strtotime($this->getCreatedAt()));
    }
}
