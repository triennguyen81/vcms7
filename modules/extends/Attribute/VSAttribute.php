<?php
/**
 * Class VSAttribute
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSAttribute
{
    private $__entity = null;
    private $__value  = null;

    /**
     * When treat attribute as string it will auto display value.
     * @see value function.
     *
     * @return string
     */
    public function __toString()
    {
        if (!VSString::valid($this->value())) {
            return '';
        }

        return $this->value();
    }

    /**
     * Get item id of an attribute.
     *
     * @return integer|null
     */
    public function itemId():?int
    {
        if (!$this->__entity->hasItems()) {
            return null;
        }

        return intval($this->__value);
    }

    public function name()
    {
        if ($this->__entity->hasItems()) {
            $item = $this->__entity->getItem($this->__value);
            if ($item === false) {
                return '';
            }

            return $item->getTitle();
        }

        return '';
    }

    public function title($public = true)
    {
        $title = $this->__entity->getTitle();
        if($public && !empty($this->__entity->getPublicTitle())) {
            $title = $this->__entity->getPublicTitle();
        }

        return $title;
    }

    public function value()
    {
        if ($this->__entity->hasItems()) {
            $item = $this->__entity->getItem($this->__value);
            if ($item === false) {
                return '';
            }

            return $item->getValue();
        }

        // Parsing some value type
        switch($this->__entity->getType()) {
            case VSAttributeType::YESNO:
                    $this->__value = boolval($this->__value);
                break;

            case VSAttributeType::NUMBER:
                    $this->__value = is_int($this->__value)?intval($this->__value):floatval($this->__value);
                break;
        }

        return $this->__value;
    }

    public function setValue($value = null)
    {
        $this->__value = $value;
    }

    public function entity()
    {
        return $this->__entity;
    }

    public function setEntity(VSEntity $entity)
    {
        $this->__entity = $entity;
    }

    public function key()
    {
        return $this->__entity->getKey();
    }
}
