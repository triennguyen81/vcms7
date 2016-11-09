<?php
/**
 * Class VSOrderModel
 */

class VSOrderModel extends VSModelBackend
{
    protected $_tableName          = TABLE_PREFIX . 'orders';
    protected $_primaryKey         = 'orders_id';
    protected $_fieldPrefix        = 'orders_';
    protected $_objectsTableName   = TABLE_PREFIX . 'orders_objects';
    protected $_objectsFieldPrefix = 'orders_objects_';
    const STATUS_NEW               = 1;
    const STATUS_PROCESSED         = 2;
    const STATUS_SUCCESS           = 3;
    const STATUS_CANCEL            = 4;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getShipping($address = null) {
        if(is_string($address)) {
            $areas = VSString::explode($address,",");
            array_shift($areas);
        }
        else {
            $areas = $address;
        }

        $areas = VSArray::trim($areas);
        $modelCategory = VSModel::getInstance()->load("Category");
        $categories = $modelCategory->getByTitle($areas);
        $modelProduct = VSModel::getInstance()->load("Product");
        $filters = array(
            'limit' => 1,
            'sort' => array('price' => "ASC")
        );

        $product = current($modelProduct->getByCategoryIds(VSArray::keys($categories), $filters));

        return $product;
    }

    private function __getStringObjectFields()
    {
        $dataFiledsSelect = $this->__getArrayObjectFields();

        return implode(',', $dataFiledsSelect);
    }

    private function __getArrayObjectFields()
    {
        return array(
            $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . 'item_id',
            $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . 'title',
            $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . 'description',
            $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . 'image',
            $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . 'price',
            $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . 'currency',
            $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . 'amount',
        );
    }

    private function __getJoinOnObjects()
    {
        return $this->_tableName . '.' . $this->_primaryKey . '=' . $this->_objectsTableName . '.' . $this->_objectsFieldPrefix . $this->_primaryKey;
    }

    public function getAll()
    {
        $list = $this->getPaging(array(
            'pagesize' => VSSetting::s('order_admin_pagesize', 20),
            'order'    => $this->_fieldPrefix . 'status,' . $this->_primaryKey . ' DESC',
        ));
        $data = array();

        foreach ($list as $k => $v) {
            $item                                 = clone $this->_entity->init($v);
            $data[$v[$this->_primaryKey]]         = $item;
            $this->_items[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }

    public function getByUser($object, $userId = 0, $status = '')
    {
        if (empty($object) || empty($userId)) {
            VSDebug::logError('Get order by user error: object or userId is empty.');
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $userId     = intval($userId);
        $listOrders = $this->getByObject('User', $userId, $status);

        foreach ($listOrders as $orderId => $order) {
            $listOrders[$orderId]->addObjects($this->getObjectById($moduleName, $orderId));
        }

        return $listOrders;
    }

    public function getObjectId($object, $listOrderIds = array())
    {
        if (empty($object) || empty($listOrderIds)) {
            VSDebug::logError('Get object id by list order id error: object or list order id is empty.');
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        $joinSql = 'SELECT ' .
        $this->_objectsFieldPrefix . $this->_primaryKey . ',' .
        $this->_objectsFieldPrefix . 'object_type' . ',' .
        $this->_objectsFieldPrefix . 'item_id ' .
        'FROM `' . $this->_objectsTableName . '` ' .
        'WHERE ' . $this->_objectsFieldPrefix . "object_type = '$moduleName' " .
        'AND ' . $this->_objectsFieldPrefix . $this->_primaryKey . ' IN (' . implode(',', $listOrderIds) . ')';

        $listObjects = $this->query($joinSql);
        $data        = array();

        foreach ($listObjects as $obj) {
            $data[$obj[$this->_objectsFieldPrefix . $this->_primaryKey]] = $obj[$this->_objectsFieldPrefix . 'item_id'];
        }

        return $data;
    }

    public function getObjectById($object, $orderId = 0)
    {
        if (empty($object) || empty($orderId)) {
            VSDebug::logError('Get object by order id error: object or order id is empty.');
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $orderId    = intval($orderId);

        $joinSql = 'SELECT ' . $this->__getStringObjectFields() . ' FROM `' . $this->_objectsTableName . '` ' .
        'WHERE ' . $this->_objectsFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectsFieldPrefix . $this->_primaryKey . ' = ?';

        $listObjects = $this->query($joinSql, array($moduleName, $orderId));
        $data        = array();

        foreach ($listObjects as $obj) {
            $item = array();

            foreach ($obj as $k => $v) {
                $item[str_replace($this->_objectsFieldPrefix, '', $k)] = $v;

            }

            $data[] = $item;
        }

        return $data;
    }

    public function getByObject($object, $itemId = 0, $status = '')
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Get order by object error: object or itemId is empty.');
            return array();
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);
        $arrBind    = array($moduleName, $itemId);

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->_objectsTableName . ' ON ' . $this->__getJoinOnObjects() . ' ' .
        'WHERE ' . $this->_objectsFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_objectsFieldPrefix . 'item_id = ? ' .
        (empty($status) ? '' : 'AND ' . $this->_fieldPrefix . 'status = ? ') .
        'ORDER BY ' . $this->_fieldPrefix . 'status,' . $this->_primaryKey . ' DESC';

        if (!empty($status)) {
            $arrBind[] = intval($status);
        }

        $list = $this->query($joinSql, $arrBind);
        $data = array();

        foreach ($list as $v) {
            $item                                 = clone $this->_entity->init($v);
            $data[$v[$this->_primaryKey]]         = $item;
            $this->_items[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }

    private function __addOneObject($orderId = 0, $objectType = '', $itemId = 0)
    {
        if (empty($objectType) || empty($orderId) || empty($itemId)) {
            VSDebug::logError('Có 1 tham số của hàm __addOneObject bị rỗng.');
            return false;
        }

        // Start building mass insert query
        $data = array(
            $this->_objectsFieldPrefix . $this->_primaryKey => intval($orderId),
            $this->_objectsFieldPrefix . 'object_type'      => $objectType,
            $this->_objectsFieldPrefix . 'item_id'          => intval($itemId),
        );

        // Beginning transaction
        $this->start();

        $insertSql = 'INSERT INTO `' . $this->_objectsTableName . '` ' .
        '(' . VSDatabase::getColumnString('', array_keys($data)) . ') VALUES (?,?,?)';

        $result = $this->query($insertSql, array_values($data));

        if ($result === false) {
            $this->back();
            VSDebug::logError('Add orders objects: insert into sql error. SQL: ' . $insertSql);
            return false;
        }

        $this->end();

        return true;
    }

    private function __addObjects($orderId = 0, $listObjects = array(), $currency = 'VND')
    {
        if (empty($listObjects) || empty($orderId)) {
            return false;
        }

        // Start building mass insert query
        $data = array(
            $this->_objectsFieldPrefix . $this->_primaryKey => intval($orderId),
            $this->_objectsFieldPrefix . 'currency'         => $currency,
        );
        $arrValues = $arrBind = array();
        foreach ($listObjects as $k => $v) {
            $data[$this->_objectsFieldPrefix . 'object_type'] = $v['object_type'];
            $data[$this->_objectsFieldPrefix . 'item_id']     = intval($v['item_id']);
            $data[$this->_objectsFieldPrefix . 'title']       = $v['title'];
            $data[$this->_objectsFieldPrefix . 'description'] = $v['description'];
            $data[$this->_objectsFieldPrefix . 'image']       = $v['image'];
            $data[$this->_objectsFieldPrefix . 'price']       = intval($v['price']);
            $data[$this->_objectsFieldPrefix . 'amount']      = intval($v['amount']);

            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?,?,?,?,?,?,?)';
        }

        // Beginning transaction
        $this->start();

        $insertSql = 'INSERT INTO `' . $this->_objectsTableName . '` ' .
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

        if (VSModule::checkInstall('User')) {
            if ($user = VSModel::getInstance()->load('User')->getLoggedIn()) {
                if ($this->__addOneObject($orderId, 'User', $user->getId())) {
                    $this->end();
                } else {
                    $this->back();
                    return false;
                }
            }
        }

        return $orderId;
    }

    public function cancel($orderId)
    {
        if (empty($orderId)) {
            VSDebug::logError('Cancel order error: empty order id.');
            return false;
        }

        try {
            $this->updateField($orderId, $this->_fieldPrefix . 'status', self::STATUS_CANCEL);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return false;
        }

        return true;
    }
}
