<?php
/**
 * Class VSProductOptionItemModel
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSProductOptionItemModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'product_option_items';
    protected $_primaryKey = 'product_option_items_id';
    protected $_fieldPrefix = 'product_option_items_';
    //protected $_multipleCategory = true;

    /**
     * Check if an item has value yet. Mean there is its records in value tables.
     * @return boolean
     */
    public function hasValue($itemId = 0, $group = '')
    {
        if(empty($itemId) || empty($group)) return false;

        return $this->count(
            $this->_fieldPrefix . $group . '_item_id = ' . intval($itemId), $this->_tableName . '_' . $group
        ) > 0;
    }

    public function updateValue($itemId = 0, $type = '', $field = '', $value = '')
    {
        $item = $this->getItem($itemId);
        $data = [$field => $value];

        if ($this->hasValue($itemId)) {
            $result = $this->update($data,
                [$this->_fieldPrefix . $type . '_item_id' => $item->getId()], '',
                $this->_tableName . '_' . $type
            );
        } else {
            $data[$this->_fieldPrefix . $type . '_item_id'] = $itemId;
            $result = $this->insert($data, $this->_tableName . '_' . $type);
        }

        if ($result === false) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật đối tượng', 'global_update_item_error');
        }

        return $value;
    }

    /**
     * Load values to items by field type
     *
     * @param array $items
     * @param string $type
     * @return void
     */
    private function __loadByFieldType($items = [], $type = 'text')
    {
        $propertyClassName = 'VSProductOptionItem' . ucfirst($type) . 'Entity';

        $sql = 'SELECT * FROM ' . $this->_tableName . '_' . $type . '
            WHERE ' . $this->_fieldPrefix . $type . '_item_id IN (' . VSString::implode(',', VSArray::keys($items)) . ')';
        $data = $this->query($sql);

        foreach ($data as $v) {
            $itemProperty = new $propertyClassName($v);
            $items[$itemProperty->getItemId()]->setProperty($itemProperty);
        }
    }

    /**
     * Retrieve option items and add to list of options.
     * @param  array $options - List of option to get theirs item.
     */
    public function loadByOptions($options = [])
    {
        if (empty($options)) {
            return;
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'option_id IN (' . VSString::implode(',', VSArray::keys($options)) . ')
            ORDER BY ' . $this->_fieldPrefix . 'order';
        $data = $this->query($sql);

        // Add item to option
        $items = [];
        foreach ($data as $row) {
            $item = $this->parseEntity($row);
            $option = $options[$item->getOptionId()];
            $option->addItem($item);
            $items[$item->getId()] = $item;
        }
        // Retrieve item value
        $this->__loadByFieldType($items, 'text');
        $this->__loadByFieldType($items, 'file');
        $this->__loadByFieldType($items, 'select');
    }

    public function addItemWithoutValue($data = [])
    {
        $itemId = parent::add($data);
        return $itemId;
    }

    public function edit($itemId = 0, $data = []) {
        parent::edit($itemId, $data);

        $group = VSProductOptionInputType::getGroup($data['type']);
        $dataItem[$this->_fieldPrefix . $group . '_item_id'] = $itemId;

        switch ($group) {
            case 'text':
                $dataItem[$this->_fieldPrefix . $group . '_max_characters'] = $data['max_characters'];
                break;
            case 'file':
                $dataItem[$this->_fieldPrefix . $group . '_allowed_extensions'] = trim(str_replace(' ', '', $data['allowed_extensions']));
                $dataItem[$this->_fieldPrefix . $group . '_max_width'] = $data['max_width'];
                $dataItem[$this->_fieldPrefix . $group . '_max_height'] = $data['max_height'];
                break;
            case 'select':
                $dataItem[$this->_fieldPrefix . $group . '_title'] = $data['title'];
                break;
            default:
                return $itemId;
                break;
        }

        // Insert item value
        $tableName = $this->_tableName . '_' . $group;
        if($this->hasValue($itemId, $group)) {
            $this->update($dataItem, [
                $this->_fieldPrefix.$group.'_item_id' => $itemId
            ], '', $tableName);
        }
        else $this->insert($dataItem, $tableName);

        return $itemId;
    }

    /**
     * Add an option item.
     * @param  array $data - Option item data.
     */
    public function add($data = [])
    {
        $itemId = parent::add($data);

        $group = VSProductOptionInputType::getGroup($data['type']);
        $dataItem[$this->_fieldPrefix . $group . '_item_id'] = $itemId;

        switch ($group) {
            case 'text':
                $dataItem[$this->_fieldPrefix . $group . '_max_characters'] = $data['max_characters'];
                break;
            case 'file':
                $dataItem[$this->_fieldPrefix . $group . '_allowed_extensions'] = trim(str_replace(' ', '', $data['allowed_extensions']));
                $dataItem[$this->_fieldPrefix . $group . '_max_width'] = $data['max_width'];
                $dataItem[$this->_fieldPrefix . $group . '_max_height'] = $data['max_height'];
                break;
            case 'select':
                $dataItem[$this->_fieldPrefix . $group . '_title'] = $data['title'];
                break;
            default:
                return $itemId;
                break;
        }

        // Insert item value
        $this->insert($dataItem, $this->_tableName . '_' . $group);

        return $itemId;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($active = false)
    {
        //  $elements = [];
        //  $where    = [$this->_fieldPrefix . '' => ];
        //  if ($active) {
        //      $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
        //
        //  $data     = $this->getPagingData($elements);
        //  $items = [];
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
        //
        //  $this->_items = array_merge($items, $this->_items);
        //
        //  return $items;
    }
}
