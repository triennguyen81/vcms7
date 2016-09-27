<?php
/**
 * Class VSAttributeEntity
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAttributeEntity extends VSEntity
{

    public function __construct()
    {
    }

    public function getListItems()
    {
        $attributeModel = VSModel::getInstance()->load('Attribute');
        return VSModel::getInstance()->load($attributeModel, 'AttributeItem')
            ->getByAttributeId($this->getId());
    }

    public function getTitlePublic()
    {
        $title = parent::getTitlePublic();

        if (empty($title)) {
            return $this->getTitle();
        }

        return $title;
    }
}
