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
        return VSModel::getInstance()->load('VSAttributeModel', 'AttributeItem')
            ->getByAttributeId($this->getId());
    }
}
