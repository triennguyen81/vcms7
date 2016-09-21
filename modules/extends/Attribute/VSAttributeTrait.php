<?php

/**
 * Class VSAttributeTrait
 * @author asmking <nguyen.nd@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 */
trait VSAttributeTrait
{
    protected $_tableGroupData       = TABLE_PREFIX . 'attributes_groups_data';
    protected $_groupDataFieldPrefix = 'attributes_groups_data_';

    protected $_tableItem       = TABLE_PREFIX . 'attribute_items';
    protected $_itemPrimaryKey  = 'attribute_items_id';
    protected $_itemFieldPrefix = 'attribute_items_';

    protected $_tableValueObject       = TABLE_PREFIX . 'attributes_values_objects';
    protected $_valueObjectFieldPrefix = 'attributes_values_objects_';

    protected $_tableItemObject       = TABLE_PREFIX . 'attributes_items_objects';
    protected $_itemObjectFieldPrefix = 'attributes_items_objects_';

    protected $_tableGroupObject       = TABLE_PREFIX . 'attributes_groups_objects';
    protected $_groupObjectFieldPrefix = 'attributes_groups_objects_';

    public $typeText       = 1;
    public $typeTextarea   = 5;
    public $typeRte        = 10;
    public $typeBoolean    = 15;
    public $typeList       = 20;
    public $typeColor      = 25;
    public $typeImageLabel = 30;
    public $typeImage      = 35;
    public $typeDoc        = 45;
    public $typeVideo      = 50;

    public function getListTypes()
    {
        return array(
            $this->typeText       => 'text',
            $this->typeTextarea   => 'textarea',
            $this->typeRte        => 'rte',
            $this->typeBoolean    => 'boolean',
            $this->typeList       => 'list',
            $this->typeColor      => 'color',
            $this->typeImageLabel => 'image_label',
            $this->typeImage      => 'image',
            $this->typeDoc        => 'doc',
            $this->typeVideo      => 'video',
        );
    }
}
