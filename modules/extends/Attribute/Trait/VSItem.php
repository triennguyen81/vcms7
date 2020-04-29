<?php
/**
 * Class VSAttributeItemModelTrait
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

trait VSAttributeItemModelTrait
{
    /**
     * Load item for list of attributes.
     * @param  array  $attributes - List of attributes.
     * @return boolean
     */
    public function loadByAttributes($attributes = [])
    {
        if (empty($attributes)) {
            return false;
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'attribute_id IN(' . VSString::implode(',', VSArray::keys($attributes)) . ')
            ORDER BY ' . $this->_fieldPrefix . 'order DESC';

        $data = $this->query($sql);
        foreach ($data as $row) {
            $item = $this->parseEntity($row);
            $attributes[$item->getAttributeId()]->addItem($item);
        }

        return true;
    }
}
