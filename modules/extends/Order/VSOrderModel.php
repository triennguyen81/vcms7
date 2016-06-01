<?php
/**
 * Class VSOrderModel
 */

class VSOrderModel extends VSModelBackend
{
    protected $_tableName         = TABLE_PREFIX . 'orders';
    protected $_primaryKey        = 'orders_id';
    protected $_fieldPrefix       = 'orders_';
    protected $_objectTableName   = TABLE_PREFIX . 'orders_objects';
    protected $_objectFieldPrefix = 'orders_objects_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getFieldPrefix()
    {
        return $this->_fieldPrefix;
    }

    private function __getStringObjectFields()
    {
        $dataFiledsSelect = array(
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'item_id',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'order',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'representative',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'title',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'description',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'alt',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'url',
        );

        return implode(',', $dataFiledsSelect);
    }

    private function __getArrayObjectFields()
    {
        return array(
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . $this->_primaryKey,
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'object_type',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'item_id',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'title',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'description',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'image',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'price',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'currency',
            $this->_objectTableName . '.' . $this->_objectFieldPrefix . 'amount',
        );
    }

    public function getAll()
    {
        $list = $this->all();
        $data = array();

        foreach ($list as $k => $v) {
            $item                                 = clone $this->_entity->init($v);
            $data[$v[$this->_primaryKey]]         = $item;
            $this->_items[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }

    private function __addObjects($orderId = 0, $listObjects = array(), $currency = 'VND')
    {
        if (empty($listObjects) || empty($orderId)) {
            return false;
        }

        // Start building mass insert query
        $data = array(
            $this->_objectFieldPrefix . $this->_primaryKey => intval($orderId),
            $this->_objectFieldPrefix . 'currency'         => $currency,
        );
        $arrValues = $arrBind = array();
        foreach ($listObjects as $k => $v) {
            $data[$this->_objectFieldPrefix . 'object_type'] = $v['object_type'];
            $data[$this->_objectFieldPrefix . 'item_id']     = intval($v['item_id']);
            $data[$this->_objectFieldPrefix . 'title']       = $v['title'];
            $data[$this->_objectFieldPrefix . 'description'] = $v['description'];
            $data[$this->_objectFieldPrefix . 'image']       = $v['image'];
            $data[$this->_objectFieldPrefix . 'price']       = intval($v['price']);
            $data[$this->_objectFieldPrefix . 'amount']      = intval($v['amount']);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?,?,?,?,?,?,?)';
        }

        // Beginning transaction
        $this->start();

        $insertSql = 'INSERT INTO `' . $this->_objectTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);
        // ddd($listProductIds, $data, $arrValues, $arrBind, $insertSql);
        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add orders objects: insert into sql error. SQL: ' . $insertSql);
            return false;
        }

        $this->end();

        return true;
    }

    public function add($data = array(), $listObjects = array(), $currency = 'VND')
    {
        // Beginning transaction
        $this->start();
        parent::setNoCommit();

        try {
            $orderId = parent::add($data);
        } catch (VSException $e) {
            VSDebug::logError('Add orders error: ' . $e->message());
            $this->back();
            return false;
        }

        if ($this->__addObjects($orderId, $listObjects, $currency)) {
            $this->end();
        } else {
            $this->back();
            return false;
        }

        return $orderId;
    }
}
