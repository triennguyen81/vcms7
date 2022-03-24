<?php
/**
 * Class VSOrderModel
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . 'VSOrderStatus' . PHP_EXT;

class VSOrderModel extends VSModelBackend
{
    protected $_tableName          = TABLE_PREFIX . 'orders';
    protected $_primaryKey         = 'orders_id';
    protected $_fieldPrefix        = 'orders_';
    protected $_tableProduct       = TABLE_PREFIX . 'orders_products';
    protected $_productFieldPrefix = 'orders_products_';

    public function countByStatus($status = null)
    {
        $condition = '';
        if (null !== $status) {
            $condition = $this->_fieldPrefix . 'status=' . intval($status);
        }

        return $this->count($conditions);
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }

    public function processFinishedStatus(VSOrderEntity $order, $items = [])
    {
        if (VSSetting::s('order_call_finished_api', 0) != 1) {
            return;
        }

        $stockAPIName = VSSetting::s('order_use_stock_api', '');
        if ($stockAPIName != '') {
            $stockAPI = $this->__getStockAPI($stockAPIName);
            $stockAPI->postOrder($order, $items);
        }
    }

    private function __getStockAPI($apiName = '')
    {
        $apiName   = ucfirst($apiName);
        $className = VS . $apiName . 'Stock';
        $path      = __DIR__ . DS . 'Stock' . DS . $apiName . DS . $className . PHP_EXT;

        if (!VSFile::exists($path)) {
            throw new VSException(__METHOD__ . ' - File not found: ' . $path);
        }

        require_once $path;
        if (!class_exists($className)) {
            throw new VSException(__METHOD__ . ' - Class not found: ' . $className);
        }

        $stockAPI = new $className;

        return $stockAPI;
    }

    public function getByTrackingCode($trackingCode = '')
    {
        $data = $this->get([], array(
            $this->_fieldPrefix . 'tracking_code' => $trackingCode,
        ));

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity(current($data));
    }

    public function getUserBoughtProductIds(VSUserEntity $user)
    {
        $sql = 'SELECT DISTINCT(p.' . $this->_productFieldPrefix . 'product_id) AS id FROM ' . $this->_tableName . ' o ' .
        'LEFT JOIN ' . $this->_tableProduct . ' p ' .
        'ON p.' . $this->_productFieldPrefix . 'order_id=o.' . $this->_primaryKey .
        ' WHERE o.' . $this->_fieldPrefix . 'user_id=' . $user->getId();
        $data = $this->query($sql);

        $ids = [];
        foreach ($data as $row) {
            $ids[] = $row['id'];
        }

        return $ids;
    }

    public function getShippingController()
    {
        $shippingName           = VSString::toTitle(VSSetting::s('order_shipping_api', 'Internal'));
        $shippingClassName      = 'VS' . $shippingName . 'Shipping';
        $shippingControllerPath = __DIR__ . DS . 'Shipping' . DS . $shippingName . DS . $shippingClassName . PHP_EXT;

        if (!VSFile::exists($shippingControllerPath)) {
            throw new VSException(
                'Hệ thống không hỗ trợ hình thức shipping mà bạn chọn',
                'order_shipping_not_supported'
            );
        }

        // Require necessary files
        require_once __DIR__ . DS . 'Shipping' . DS . 'VSShippingInterface' . PHP_EXT;
        require_once __DIR__ . DS . 'Shipping' . DS . 'VSShipping' . PHP_EXT;
        require_once __DIR__ . DS . 'Shipping' . DS . 'VSShippingEntity' . PHP_EXT;
        require_once __DIR__ . DS . 'Shipping' . DS . 'VSShippingEntityInterface' . PHP_EXT;
        require_once $shippingControllerPath;

        $shippingController = VSLoad::getInstance()->load($shippingClassName, $shippingControllerPath);
        if (!$shippingController instanceof VSShippingInterface) {
            throw new VSException('Hình thức shipping không hợp lệ', 'order_invalid_shipping');
        }

        return $shippingController;
    }

    public function export(Datetime $dtFrom, Datetime $dtTo)
    {
        $fields = ['code', 'name', 'phone', 'email', 'address', 'total', 'shipping_fee', 'created_at', 'status', 'payment_type'];
        $sql    = 'SELECT ' . VSDatabase::getColumnString($this->_fieldPrefix, $fields) . ',u.users_email,c.coins_amount, cl.coin_used, cc.promotion_coupon_codes_code FROM ' . $this->_tableName . ' o ' .
        'LEFT JOIN ' . TABLE_PREFIX . 'users u ON u.users_id=o.' . $this->_fieldPrefix . 'user_id ' .
        'LEFT JOIN ' . TABLE_PREFIX . 'coins c ON c.coins_user_id=o.' . $this->_fieldPrefix . 'user_id ' .
        'LEFT JOIN (SELECT SUM(coin_logs_outcome) AS coin_used,coin_logs_user_id FROM ' . TABLE_PREFIX . 'coin_logs GROUP BY coin_logs_user_id) cl ON cl.coin_logs_user_id=o.' . $this->_fieldPrefix . 'user_id ' .
        'LEFT JOIN ' . TABLE_PREFIX . 'promotion_coupon_code_logs ccl ON ccl.promotion_coupon_code_logs_order_id=o.' . $this->_primaryKey .
        ' LEFT JOIN ' . TABLE_PREFIX . 'promotion_coupon_codes cc ON cc.promotion_coupon_codes_id=ccl.promotion_coupon_code_logs_code_id ' .
        'WHERE o.' . $this->_fieldPrefix . 'created_at >= ' . $this->doQuote($dtFrom->format('Y-m-d H:i:s')) .
        ' AND o.' . $this->_fieldPrefix . 'created_at <= ' . $this->doQuote($dtTo->format('Y-m-d H:i:s'));
        $data = $this->query($sql);

        foreach ($data as $key => $row) {
            $data[$key]['orders_status']       = VSOrderStatus::STATUS[$data[$key]['orders_status']];
            $data[$key]['orders_payment_type'] = VSPaymentType::TYPE[$data[$key]['orders_payment_type']];
        }

        return $data;
    }

    /**
     * Clean all checking out order (unfinised order).
     * @return integer - Deletion result
     */
    public function cleanCheckingOut()
    {
        $token = VSCookie::system();
        if (empty($token)) {
            return;
        }

        $conditions = array(
            $this->_fieldPrefix . 'token'  => $token,
            $this->_fieldPrefix . 'status' => VSOrderStatus::CHECKING_OUT,
        );

        $result = $this->massDelete($conditions);

        return $result;
    }
    /**
     * Get last order that is in status checking out.
     * @return VSOrderEntity
     */
    public function getLastCheckingOut($orderId = 0)
    {
        $token = VSCookie::system();
        
        if (empty($token)) {
            throw new VSException(
                'Không xác định được đơn hàng để xử lý giao dịch',
                'order_checking_out_token_empty'
            );
        }
        $conditions = [
            $this->_fieldPrefix . 'token'  => $token,
            $this->_fieldPrefix . 'status' => VSOrderStatus::CHECKING_OUT,
        ];

        if (!empty($orderId) && $orderId > 0) {
            $conditions[$this->_primaryKey] = $orderId;
        }

        $data = $this->get([], $condition,
            'ORDER BY ' . $this->_primaryKey . ' DESC LIMIT 0,1'
        );

        if (empty($data)) {
            throw new VSException(
                'Không xác định được đơn hàng với dữ liệu của bạn',
                'order_checking_out_token_nodata'
            );
        }

        $order = $this->parseEntity(VSArray::first($data));

        return $order;
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM '.$this->_tableName;

        $conditions = [];
        $isSearch = false;
        if (isset($filters['search']) && !empty($keyword = $filters['search'])) {
            $searchConditions = [];
            if(is_numeric($keyword)) {
                $searchConditions[] = $this->_primaryKey.' = '.$keyword;
            }

            $searchConditions[] = 'MATCH(' . $this->_fieldPrefix . 'code,'
                . $this->_fieldPrefix . 'name,'.$this->_fieldPrefix.'billing_name,'.$this->_fieldPrefix.'receiver_name,'
                . $this->_fieldPrefix . 'email, '.$this->_fieldPrefix.'billing_email, '.$this->_fieldPrefix.'receiver_email,'
                . $this->_fieldPrefix . 'phone, '.$this->_fieldPrefix.'billing_phone, '.$this->_fieldPrefix.'receiver_phone,'
                . $this->_fieldPrefix . 'address, '.$this->_fieldPrefix.'billing_address, '.$this->_fieldPrefix.'receiver_address)
                AGAINST(' . $this->doQuote($keyword) . ' IN NATURAL LANGUAGE MODE)';

            $isSearch = true;
            $conditions[] = '('.VSString::implode(' OR ', $searchConditions).')';
        }

        // Status condition
        if(isset($filters['status']) && !empty($statuses = $filters['status'])) {
            if(is_array($statuses)) {
                $conditions[] = $this->_fieldPrefix.'status IN('.VSString::implode(',', $statuses).')';
            } else {
                $conditions[] = $this->_fieldPrefix.'status='.$statuses;
            }
        }

        if (!empty($filters['from'])) {
            // Converting datetime input value
            $from = VSDateTime::createFromFormat('d/m/Y', $filters['from']);
            $conditions[] = $this->_fieldPrefix . 'created_at >= ' . $this->doQuote($from->format(VSDateTime::DB_DATETIME));
        }

        if (!empty($filters['to'])) {
            // Converting datetime input value
            $to = VSDateTime::createFromFormat('d/m/Y', $filters['to']);
            $conditions[] = $this->_fieldPrefix . 'created_at <= ' . $this->doQuote($to->format(VSDateTime::DB_DATETIME));
        }

        /**
         * For sorting
         */
        $order = '';
        if (!$isSearch) {
            // Default sorting
            $order = ' ORDER BY ' . $this->_fieldPrefix . 'status, ' . $this->_fieldPrefix . 'created_at DESC';
            if (!empty($filters['sort'])) {
                $orderString = '';
                foreach ($filters['sort'] as $field => $type) {
                    if ($this->_entity->hasField($field)) {
                        $orderString .= $this->_fieldPrefix . $field . ' ' . $type . ',';
                    }
                }

                if (!empty($orderString)) {
                    $order = ' ORDER BY ' . trim($orderString, ',');
                }
            }
        }

        if(!empty($conditions)) $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        $sql .= $order;

        if (empty($filters['limit'])) {
            $pageSize = VSSetting::s('order_admin_pagesize', 20);
        } else {
            $pageSize = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $pageSize, true);

        $orders = $this->parseEntities($data);

        return $orders;
    }

    /**
     * Get orders by specified user.
     *
     * @param VSUserEntity $user
     * @param array $filters
     * @param integer $limit
     * @return array
     */
    public function getByUser(VSUserEntity $user, $filters = [], $limit = 12):array
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions   = [];
        $conditions[] = $this->_fieldPrefix . 'user_id = ' . $user->getId();

        if (!empty($filters['order_from'])) {
            $conditions[] = $this->_fieldPrefix . 'created_at >= ' . $this->doQuote($filters['order_from']);
        }

        if (!empty($filters['order_to'])) {
            $conditions[] = $this->_fieldPrefix . 'created_at <= ' . $this->doQuote($filters['order_to']);
        }

        $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        $sql .= ' ORDER BY ' . $this->_primaryKey . ' DESC';

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data   = $this->getPagingByCustomSQL($sql, $limit, $paging);
        
        return $this->parseEntities($data);
    }

    public function getObjectId($object, $listOrderIds = [])
    {
        if (empty($object) || empty($listOrderIds)) {
            VSDebug::logError('Get object id by list order id error: object or list order id is empty.');
            return [];
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        $joinSql = 'SELECT ' . $this->_productFieldPrefix . $this->_primaryKey . ',
                ' . $this->_productFieldPrefix . 'object_type,
                ' . $this->_productFieldPrefix . 'item_id
            FROM ' . $this->_tableProduct . '
            WHERE ' . $this->_productFieldPrefix . 'object_type = ' . $this->doQuote($moduleName) . '
            AND ' . $this->_productFieldPrefix . $this->_primaryKey . ' IN (' . implode(',', $listOrderIds) . ')';

        $listObjects = $this->query($joinSql);
        $data        = [];

        foreach ($listObjects as $obj) {
            $data[$obj[$this->_productFieldPrefix . $this->_primaryKey]] = $obj[$this->_productFieldPrefix . 'item_id'];
        }

        return $data;
    }

    public function getObjectById($object, $orderId = 0)
    {
        if (empty($object) || empty($orderId)) {
            VSDebug::logError('Get object by order id error: object or order id is empty.');
            return [];
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $orderId    = intval($orderId);

        $joinSql = 'SELECT ' . $this->__getStringObjectFields() . ' FROM `' . $this->_tableProduct . '` ' .
        'WHERE ' . $this->_productFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_productFieldPrefix . $this->_primaryKey . ' = ?';

        $listObjects = $this->query($joinSql, [$moduleName, $orderId]);
        $data        = [];

        foreach ($listObjects as $obj) {
            $item = [];

            foreach ($obj as $k => $v) {
                $item[str_replace($this->_productFieldPrefix, '', $k)] = $v;

            }

            $data[] = $item;
        }

        return $data;
    }

    public function getByObject($object, $itemId = 0, $status = '')
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Get order by object error: object or itemId is empty.');
            return [];
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);
        $arrBind    = [$moduleName, $itemId];

        $joinSql = 'SELECT `' . $this->_tableName . '`.* FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN ' . $this->_tableProduct . ' ON ' . $this->__getJoinOnObjects() . ' ' .
        'WHERE ' . $this->_productFieldPrefix . 'object_type = ? ' .
        'AND ' . $this->_productFieldPrefix . 'item_id = ? ' .
        (empty($status) ? '' : 'AND ' . $this->_fieldPrefix . 'status = ? ') .
        'ORDER BY ' . $this->_fieldPrefix . 'status,' . $this->_primaryKey . ' DESC';

        if (!empty($status)) {
            $arrBind[] = intval($status);
        }

        $list = $this->query($joinSql, $arrBind);
        $data = [];

        foreach ($list as $v) {
            $item                                 = clone $this->_entity->init($v);
            $data[$v[$this->_primaryKey]]         = $item;
            $this->_items[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }

    /**
     * Add order items.
     * @param  integer $orderId    - Order id to add items.
     * @param  array   $orderItems - List of order items.
     */
    private function __addObjects($orderId = 0, $orderItems = [])
    {
        if (empty($orderItems) || empty($orderId)) {
            throw new VSException(
                'Không có sản phẩm nào để hoàn tất quá trình đặt hàng',
                'order_add_items_empty'
            );
        }

        $modelOrderItem    = VSModel::load($this, 'Item');
        $modelOrderSubItem = VSModel::load($this, 'SubItem');
        foreach ($orderItems as $item) {
            $item['order_id'] = $orderId;
            $orderItemId      = $modelOrderItem->add($item);
            if ($orderItemId === false) {
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình xử lý sản phẩm để hoàn tất giao dịch',
                    'order_add_items_error'
                );
            }

            if (!empty($item['subItems'])) {
                foreach ($item['subItems'] as $subItem) {
                    $subItem['parent_id'] = $orderItemId;
                    $result               = $modelOrderSubItem->add($subItem);

                    if ($result === false) {
                        throw new VSException(
                            'Có lỗi xảy ra trong quá trình xử lý sản phẩm để hoàn tất giao dịch',
                            'order_add_items_error'
                        );
                    }
                }
            }
        }

        return true;
    }

    /**
     * Get order by code.
     * @param  string $code
     * @return VSOrderEntity
     */
    public function getByCode($code = '')
    {
        $data = $this->get([], [$this->_fieldPrefix . 'code' => $code]);
        if (empty($data)) {
            return null;
        }

        $order = $this->parseEntity(current($data));

        return $order;
    }

    public function add($data = [],  $options = [])
    {
        // Beginning transaction
        $data['total']        = number_format($data['total'], 6, '.', '');
        if(isset($data['shipping_fee'])) {
            $data['shipping_fee'] = number_format($data['shipping_fee'], 6, '.', '');
        }

        $orderId              = parent::add($data, $options);
        // Edit order code
        $order = $this->getItem($orderId);
        // Combine code prefix with order id
        $code = $order->getCode() . $orderId;
        parent::edit($orderId, ['code' => $code]);

        $this->__addObjects($orderId, $data['items']);

        return $orderId;
    }

    public function cancel($orderId)
    {
        if (empty($orderId)) {
            VSDebug::logError('Cancel order error: empty order id.');
            return false;
        }

        try {
            $this->updateField($orderId, $this->_fieldPrefix . 'status', VSOrderStatus::CANCELED);
        } catch (VSException $e) {
            VSDebug::logError($e->message());
            return false;
        }

        return true;
    }

    /**
     * Count orders by specified user
     *
     * @param VSUserEntity $user
     * @param array $filters
     * @return integer
     */
    public function countByUser(VSUserEntity $user, $filters = []):int
    {
        
        $conditions[] = $this->_fieldPrefix . 'user_id = ' . $user->getId();

        if (!empty($filters['order_from'])) {
            $conditions[] = $this->_fieldPrefix . 'created_at >= ' . $this->doQuote($filters['order_from']);
        }

        if (!empty($filters['order_to'])) {
            $conditions[] = $this->_fieldPrefix . 'created_at <= ' . $this->doQuote($filters['order_to']);
        }

        $where = VSString::implode(' AND ', $conditions);

        return $this->count($where);
    }
}
