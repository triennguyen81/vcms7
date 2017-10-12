<?php
/**
 * Class VSContactEntity
 */

class VSContactEntity extends VSEntity
{
	/**
     * Store custom attributes and theirs values
     * @var array( key => value )
     */
    private $__attributes    = array();

    public function attributes() {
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
    }
}
