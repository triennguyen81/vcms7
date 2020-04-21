<?php
/**
 * Class VSCategoryEntity
 * @category Library
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

 class VSCategoryEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    private $__children        = [];

    /**
     * Store custom attributes and theirs values
     * @var array( key => value )
     */
    private $__attributes = [];

    public function addAttributes($attributes = [])
    {
        $this->__attributes = $attributes;

        return $this;
    }

    public function attributes()
    {
        return $this->__attributes;
    }

    public function attribute($key = '')
    {
        if (empty($key) || !isset($this->__attributes[$key])) {
            return null;
        }

        return $this->__attributes[$key];
    }

    public function addAttribute(VSAttribute $attribute)
    {
        $this->__attributes[$attribute->key()] = $attribute;

        return $this;
    }

    public function addAttributeItem($key = '', $item)
    {
        $this->__attributes[$key][$item->getId()] = $item;

        return $this;
    }

    public function attributeGroup()
    {
        return $this->__attributeGroup;
    }

    public function setAttributeGroup(VSAttributeGroupEntity $group)
    {
        $this->__attributeGroup = $group;

        return $this;
    }

    public function children()
    {
        return $this->__children;
    }

    public function addChild(VSEntity $child)
    {
        $this->__children[$child->getId()] = $child;

        return $this;
    }

    public function setChildren($children = [])
    {
        if (VSArray::valid($children) && VSArray::current($children) instanceof VSEntity) {
            $this->__children = $children;
        }

        return $this;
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

    public function setUrl($url = '#')
    {
        if (!$url) {
            $url = '#';
        }
        $this->__url = $url;

        return $this;
    }

    public function getCategoryTitle($shiftLevel = 0, $levelShiftChar = '---')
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
}
