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
     * Get attribute items and arrange them by alphabet ranges.
     * @param  integer $attributeId - Attribute id.
     * @param  integer $rangeLimit  - Range limit.
     * @param  integer $rangeSize   - Range size.
     * @return array               - List of VSAttributeItemEntity
     */
    public function getAlphaBetRange($attributeId = 0, $rangeLimit = 4, $rangeSize = 60)
    {
        $attributeId = intval($attributeId);

        $total = $this->count($this->_fieldPrefix . "attribute_id=" . $attributeId);

        $maxRange = ceil($total / $rangeSize);
        if ($maxRange > $rangeLimit) {
            $maxRange  = $rangeLimit;
            $rangeSize = floor($total / $maxRange);

        }

        $data = $this->get(array(),
            array($this->_fieldPrefix . 'attribute_id' => $attributeId),
            "ORDER BY " . $this->_fieldPrefix . "title"
        );

        $count          = 1;
        $rangePart      = 1;
        $ranges         = array();
        $previousLetter = "";
        $letter         = "";
        foreach ($data as $row) {
            $letter = VSString::toUpper($row[$this->_fieldPrefix . 'title'][0]);

            if ($letter != $previousLetter && $count > $rangeSize) {
                $previousLetterItems = $ranges[$rangePart][$previousLetter];
                unset($ranges[$rangePart][$previousLetter]);

                $rangePart++;
                $ranges[$rangePart][$previousLetter] = $previousLetterItems;

                $count = count($previousLetterItems);
            }

            $item                                        = clone $this->_entity->init($row);
            $ranges[$rangePart][$letter][$item->getId()] = $item;
            $this->_items[$item->getId()]                = $item;
            $count++;
            $previousLetter = $letter;
        }

        return $ranges;
    }

    /**
     * Get attribute items by attribute id.
     * @param  integer $attributeId - Attribute id.
     * @param  string  $order       - Order items sql statement.
     * @param  integer $limit       - Number of item.
     * @return array               - List of VSAttributeItemEntity.
     */
    public function getByAttributeId($attributeId = 0, $order = "", $limit = 0)
    {
        if (empty($attributeId)) {
            return array();
        }

        $attributeId = intval($attributeId);

        if (empty($order)) {
            $order = "order DESC";
        }

        $sql = "ORDER BY " . $this->_fieldPrefix . $order;

        if (!empty($limit)) {
            $sql .= " LIMIT 0," . $limit;
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'attribute_id' => $attributeId,
        ), $sql);

        $items = array();
        foreach ($data as $row) {
            $item                  = clone $this->_entity->init($row);
            $items[$item->getId()] = $item;
        }

        $this->_items += $items;

        return $items;
    }

    /**
     * Load attribute items to list of attributes.
     * @param  array  $attributes - List of attributes.
     * @return array - List of VSAttributeEntity with loaded items.
     */
    public function loadForAttributes($attributes = array())
    {
        if (empty($attributes)) {
            return;
        }

        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "attribute_id IN (" . VSString::implode(",", VSArray::keys($attributes)) . ")" .
        " ORDER BY " . $this->_fieldPrefix . "order DESC";
        $data = $this->query($sql);

        foreach ($data as $row) {
            $item = clone $this->_entity->init($row);
            $attributes[$item->getAttributeId()]->addItem($item);
        }

        return $attributes;
    }

    /**
     * Load item by list of id to a list of attributes.
     * @param  array  $ids - List of id.
     * @param array $attributes - List of VSAttributeEntity.
     * @return array - List of VSAttributeItemEntity.
     */
    public function loadByIds($ids = array(), $attributes = array())
    {
        if (empty($ids)) {
            return array();
        }

        $ids = VSArray::unique($ids);
        $sql = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', $ids) . ')';

        $data = $this->query($sql);

        $items = array();
        foreach ($data as $row) {
            $item                  = clone $this->_entity->init($row);
            $items[$item->getId()] = $item;

            if (isset($attributes[$item->getAttributeId()])) {
                $attributes[$item->getAttributeId()]->addItem($item);
            }
        }

        $this->_items += $items;

        return $items;
    }
}
