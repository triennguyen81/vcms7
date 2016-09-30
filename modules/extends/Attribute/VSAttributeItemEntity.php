<?php
/**
 * Class VSAttributeItemEntity
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAttributeItemEntity extends VSEntity
{
    private $__objectValue = '';

    public function __construct()
    {
    }

    public function addObjectValue($value)
    {
        $this->__objectValue = $value;
    }

    public function getObjectValue()
    {
        return $this->__objectValue;
    }
}
