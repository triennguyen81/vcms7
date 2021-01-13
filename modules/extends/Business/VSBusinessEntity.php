<?php
/**
 * Class VSBusinessEntity
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2, Business 1.0
 */

class VSBusinessEntity extends VSEntity
{
    private static $__instance = null;
    /**
     * Store custom attributes and theirs values
     * @var [ key => value ]
     */
    private $__attributes    = [];
    /**
     * Attribute group that product belong to.
     * @var VSAttributeGroupEntity
     */
    private $__attributeGroup = null;

    private $__location = null;
    //private $__services = [];
    public function location() {
        return $this->__location;
    }

    public function setLocation(VSLocationEntity $location) {
        $this->__location = $location;

        return $this;
    }

    public function attributeGroup() {
        return $this->__attributeGroup;
    }

    public function setAttributeGroup(VSAttributeGroupEntity $group) {
        $this->__attributeGroup = $group;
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
    }

    public function addAttributeItem($key = '', $item)
    {
        $this->__attributes[$key][$item->getId()] = $item;
    }

    public function addAttributes($attributes = [])
    {
        $this->__attributes = $attributes;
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
    public function hasService($serviceId = 0)
    {
        $services = $this->getServices();
        return VSArray::hasKey($serviceId,$services);
    }
}
