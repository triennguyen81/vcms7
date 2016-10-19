<?php
/**
 * Class VSAttributeItemPublicModel
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAttributeItemPublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'attribute_items';
    protected $_primaryKey  = 'attribute_items_id';
    protected $_fieldPrefix = 'attribute_items_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSAttributeItemEntity');
    }

    /**
     * Get attribute items by attribute id.
     * @param  integer $attributeId - Attribute id.
     * @param  string  $order       - Order items sql statement.
     * @param  integer $limit       - Number of item.
     * @return array               - List of VSAttributeItemEntity.
     */
    public function getByAttributeId($attributeId = 0, $order = "", $limit = 0) {
        if(empty($attributeId)) return array();

        $attributeId = intval($attributeId);

        if(empty($order)) $order = "order DESC";
        $sql = "ORDER BY ".$this->_fieldPrefix.$order;

        if(!empty($limit)) $sql .= " LIMIT 0,".$limit;

        $data = $this->get(array(),array(
            $this->_fieldPrefix.'attribute_id' => $attributeId
        ), $sql);

        $items = array();
        foreach($data as $row) {
            $item = clone $this->_entity->init($row);
            $items[$item->getId()] = $item;
        }

        $this->_items += $items;

        return $items;
    }

    /**
     * Load item by list of id to a list of attributes.
     * @param  array  $ids - List of id.
     * @param array $attributes - List of VSAttributeEntity.
     * @return array - List of VSAttributeItemEntity.
     */
    public function loadByIds($ids = array(), $attributes = array()) {
        if (empty($ids)) {
            return array();
        }

        $ids = VSArray::unique($ids);
        $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_primaryKey." IN (".VSString::implode(",", $ids) . ")";

        $data = $this->query($sql);

        $items = array();
        foreach ($data as $row) {
            $item                  = clone $this->_entity->init($row);
            $items[$item->getId()] = $item;

            if(isset($attributes[$item->getAttributeId()])) {
                $attributes[$item->getAttributeId()]->addItem($item);
            }
        }

        $this->_items += $items;

        return $items;
    }
}
