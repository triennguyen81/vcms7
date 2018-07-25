<?php
/**
 * Class VSAttributeTrait
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

trait VSAttributeModelTrait
{
    protected $_tableGroup = TABLE_PREFIX."attribute_groups";
    protected $_groupPrefix = "attribute_groups_";

    protected $_tableAttributeGroup       = TABLE_PREFIX . 'attributes_groups';
    protected $_attributeGroupPrefix = 'attributes_groups_';

    protected $_tableItem       = TABLE_PREFIX . 'attribute_items';
    protected $_itemPrimaryKey  = 'attribute_items_id';
    protected $_itemPrefix = 'attribute_items_';

    protected $_tableObject       = TABLE_PREFIX . 'attributes_objects';
    protected $_objectPrefix = 'attributes_objects_';

    // protected $_tableValueObject       = TABLE_PREFIX . 'attributes_values_objects';
    // protected $_valueObjectFieldPrefix = 'attributes_values_objects_';

    // protected $_tableItemObject       = TABLE_PREFIX . 'attributes_items_objects';
    // protected $_itemObjectFieldPrefix = 'attributes_items_objects_';
    //
    protected $_tableGroupObject       = TABLE_PREFIX . 'attribute_groups_objects';
    protected $_groupObjectPrefix = 'attribute_groups_objects_';

    public $typeText       = 1;
    public $typeNumber       = 2;
    public $typeTextarea   = 5;
    public $typeRte        = 10;
    public $typeBoolean    = 15;
    public $typeDate = 16;
    public $typeDateTime = 17;
    public $typeTime = 18;
    public $typeList       = 20;
    public $typeColor      = 25;
    public $typeImageLabel = 30;
    public $typeImage      = 35;
    public $typeDoc        = 45;
    public $typeVideo      = 50;

    public function getTypes()
    {
        return array(
            $this->typeText       => 'text',
            $this->typeNumber       => 'number',
            $this->typeTextarea   => 'textarea',
            $this->typeRte        => 'rte',
            $this->typeBoolean    => 'boolean',
            $this->typeDate => 'date',
            $this->typeDateTime => 'datetime',
            $this->typeTime => 'time',
            $this->typeList       => 'list',
            $this->typeColor      => 'color',
            // $this->typeImageLabel => 'image_label',
            $this->typeImage      => 'image',
            // $this->typeDoc        => 'doc',
            // $this->typeVideo      => 'video',
        );
    }
}
