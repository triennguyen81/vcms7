<?php
/**
 * Class VSTagEntity
 * @category Library
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSTagEntity extends VSEntity {
    protected $_quantity = 0;
    protected $_size = 0;

    /**
     * Store custom attributes and theirs values
     * @var array( key => value )
     */
    private $__attributes = array();

    public function addAttributes($attributes = array())
    {
        $this->__attributes = $attributes;
    }

    public function attributes()
    {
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

    public function attributeGroup()
    {
        return $this->__attributeGroup;
    }

    public function setAttributeGroup(VSAttributeGroupEntity $group)
    {
        $this->__attributeGroup = $group;
    }
    
    public function size() {
        return $this->_size;
    }

    public function setSize($size = 0) {
        $this->_size = intval($size);
    }

    public function quantity() {
        return $this->_quantity;
    }

    public function setQuantity($quantity = 0) {
        $this->_quantity = intval($quantity);
    }

    public function init($data = array(), $fieldPrefix = "") {
        parent::init($data, $fieldPrefix);
        if(isset($data['quantity'])) {
            $this->setQuantity($data['quantity']);
        }

        return $this;
    }
}
