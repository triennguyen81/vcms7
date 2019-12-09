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
    protected $_tableGroup = TABLE_PREFIX.'attribute_groups';
    protected $_groupPrefix = 'attribute_groups_';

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

    /**
     * Load attributes and theirs value for list of objects.
     * @param  array  $objects - List of VSEntity objects.
     * @return array          - VSEntity objects with loaded attributes and their values.
     */
    public function loadByObjects($objects = [])
    {
        if (empty($objects)) {
            return;
        }

        $moduleName = VSModule::parseName(current($objects));
        $objectIds  = VSArray::keys($objects);

        // If attributes of object type not loaded. Load it.
        $attributes = $this->getByObjectType($moduleName);

        $sql = 'SELECT * FROM ' . $this->_tableObject . '
            WHERE ' . $this->_objectPrefix . 'object_type = ?
            AND ' . $this->_objectPrefix . 'object_id IN (' . VSString::implode(',', VSArray::parseInt($objectIds)) . ')';

        $data = $this->query($sql, [$moduleName]);

        $attributeItemIds = [];
        foreach ($data as $row) {
            $attribute       = $attributes[$row[$this->_objectPrefix . 'attribute_id']];
            $objectAttribute = new VSAttribute();
            $objectAttribute->setEntity($attribute);

            $object = $objects[$row[$this->_objectPrefix . 'object_id']];
            $object->addAttribute($objectAttribute);

            // If attribute type is having item type, save item ids
            if (in_array($attribute->getType(), VSAttributeType::HAS_ITEM)) {
                $attributeItemIds[] = $row[$this->_objectPrefix . 'value'];
            }

            $objectAttribute->setValue($row[$this->_objectPrefix . 'value']);
        }

        // Load attribute items
        if (!empty($attributeItemIds)) {
            $this->_modelItem->loadByIds($attributeItemIds, $attributes);
        }
    }
}
