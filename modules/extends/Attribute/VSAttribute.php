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

    public function __toString()
    {
        if (!VSString::valid($this->value())) {
            return '';
        }

        return $this->value();
    }

    public function itemId()
    {
        if (!$this->__entity->hasItems()) {
            return false;
        }

        return $this->__value;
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
