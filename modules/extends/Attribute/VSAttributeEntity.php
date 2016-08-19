<?php
/**
 * Class VSAttributeEntity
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
}
