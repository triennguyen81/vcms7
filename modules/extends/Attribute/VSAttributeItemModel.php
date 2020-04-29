<?php
/**
 * Class VSAttributeItemModel
 * @category Module
 * @package Attribute
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'Trait' . DS . 'VSItem' . PHP_EXT;

class VSAttributeItemModel extends VSModelBackend
{
    use VSAttributeItemModelTrait;

    protected $_tableName   = TABLE_PREFIX . 'attribute_items';
    protected $_primaryKey  = 'attribute_items_id';
    protected $_fieldPrefix = 'attribute_items_';
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }

    public function getByTitle(VSAttributeEntity $attribute, $title = '') {
        if(empty($name)) return null;

        $data = $this->first([], [
            $this->_fieldPrefix.'title' => $title
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    public function getByValue(VSAttributeEntity $attribute, $value = '') {
        if(empty($value)) return null;

        $data = $this->first([], [
            $this->_fieldPrefix.'value' => $value
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    /**
     * Load item by list of id to a list of attributes.
     * @param  array  $ids - List of id.
     * @param array $attributes - List of VSAttributeEntity.
     * @return array - List of VSAttributeItemEntity.
     */
    public function loadByIds($ids = [], $attributes = [])
    {
        if (empty($ids)) {
            return [];
        }

        $ids = VSArray::unique($ids);
        $sql = 'SELECT * FROM ' . $this->_tableName .' 
            WHERE ' . $this->_primaryKey . ' IN (' . VSString::implode(',', VSArray::parseInt($ids)) . ')';

        $data = $this->query($sql);

        $items = [];
        foreach ($data as $row) {
            $item                  = $this->parseEntity($row);
            $items[$item->getId()] = $item;

            if (isset($attributes[$item->getAttributeId()])) {
                $attributes[$item->getAttributeId()]->addItem($item);
            }
        }

        return $items;
    }

    public function getAll()
    {
        $list = $this->get();
        $data = [];

        foreach ($list as $v) {
            $item                         = $this->parseEntity($v);
            $data[$item->getId()]         = $item;
        }

        return $data;
    }

    /**
     * get list item by attribute id
     * @param  integer $attributeId attribute id
     * @return array                return array of item entity
     */
    public function getByAttributeId($attributeId = 0)
    {
        if (empty($attributeId)) {
            return [];
        }

        $data = $this->get([], array(
            $this->_fieldPrefix . 'attribute_id' => intval($attributeId),
        ),
            'ORDER BY ' . $this->_fieldPrefix . 'order DESC,' . $this->_primaryKey . ' DESC'
        );

        $items = $this->parseEntities($data);

        return $items;
    }

    /**
     * Add attribute items (values' options) to an attribute.
     *
     * @param VSAttributeEntity $attribute
     * @param array $data
     * @return boolean|null
     */
    public function addToAttribute(VSAttributeEntity $attribute, $data = []):?bool
    {
        if(empty($data)) return null;

        $dataItem = [
            $this->_fieldPrefix . 'attribute_id' => $attribute->getId(),
        ];

        $useTitle = in_array($attribute->getType(),VSAttributeType::TITLE2VALUE)?true:false;

        $arrValues = $arrBind = [];
        $count = 0;
        foreach ($data as $key => $dataInput) {
            if(empty($dataInput['title'])) continue;

            $title = VSString::trim($dataInput['title']);
            $dataItem[$this->_fieldPrefix . 'title'] = $title;
            $dataItem[$this->_fieldPrefix . 'value'] = $useTitle?$title:$dataInput['value'];
            $dataItem[$this->_fieldPrefix . 'order'] = $dataInput['order'] ? $dataInput['order'] : $count;

            $arrValues = array_merge(array_values($dataItem), $arrValues);
            $arrBind[] = '(?,?,?,?)';

            $count++;
        }

        $insertSql = 'INSERT INTO ' . $this->_tableName . '
            (' . VSDatabase::getColumnString('', array_keys($dataItem)) . ')' .'
            VALUES ' . implode(',', $arrBind);
        
        $result = $this->query($insertSql, $arrValues);

        if (false === $result) {
            throw new VSException(__METHOD__ . ' - Insert attribute options error');
        }

        return true;
    }

    /**
     * update items data
     * @param  array  $ids    list id of items
     * @param  array  $titles list title of items need update
     * @param  array  $orders list order of items need update
     * @return void
     */
    public function updateData($ids = [], $titles = [], $values = [], $orders = [])
    {
        if (empty($ids) || empty($titles)) {
            return;
        }

        foreach ($ids as $k => $id) {
            $data = [];

            if (isset($titles[$k])) {
                $data[$this->_fieldPrefix . 'title'] = $titles[$k];
            }

            if (isset($values[$k])) {
                $data[$this->_fieldPrefix . 'value'] = $values[$k];
            }

            if (isset($orders[$k])) {
                $data[$this->_fieldPrefix . 'order'] = $orders[$k];
            }

            if (!empty($data)) {
                $this->update(
                    $data,
                    [$this->_primaryKey => $id]
                );
            }
        }
    }

    public function updateTitle($itemId, $title)
    {
        try {
            $this->updateField($itemId, $this->_fieldPrefix . 'title', $title);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return false;
        }

        return true;
    }

    public function updateValue($itemId, $value)
    {
        try {
            $this->updateField($itemId, $this->_fieldPrefix . 'value', $value);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return false;
        }

        return true;
    }
}
