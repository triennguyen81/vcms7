<?php
/**
 * Class VSPosSaleModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

require_once __DIR__ . DS . 'VSPosSaleStatistic' . PHP_EXT;

class VSPosSaleModel extends VSModelERP
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'pos_sales';
    protected $_primaryKey     = 'pos_sales_id';
    protected $_fieldPrefix    = 'pos_sales_';

    protected $_tableOrder  = TABLE_PREFIX . 'orders';
    protected $_prefixOrder = 'orders_';

    protected $_tableOrderProduct  = TABLE_PREFIX . 'orders_products';
    protected $_prefixOrderProduct = 'orders_products_';

    protected $_tableTarget  = TABLE_PREFIX . 'pos_targets';
    protected $_prefixTarget = 'pos_targets_';

    protected $_tableUser  = TABLE_PREFIX . 'admin';
    protected $_prefixUser = 'admin_';

    public $modelOrder = null;
    public $admin      = null;

    public function lock(VSPosEntity $pos = null)
    {
        $sql = 'UPDATE ' . $this->_tableName . '
            SET ' . $this->_fieldPrefix . 'locked = ?';

        $params[] = 1;
        $subText  = $this->lang->t('pos_all_pos', 'Tất cả cửa hàng');
        if (null !== $pos) {
            $sql .= ' WHERE ' . $this->_fieldPrefix . 'pos_id = ?';
            $params[] = $pos->getId();
            $subText  = $this->lang->t('pos_title', 'Cửa hàng') . ' ' . $pos->getTitle();
        }

        $result = $this->query($sql, $params);
        if (false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình khoá dữ liệu <b>%s</b>',
                'pos_sale_lock_error', $subText
            );
        }
    }

    /**
     * Clean all POS' sales with POS id is null.
     */
    public function clean()
    {
        $sqlOrder = 'SELECT pos_sales_order_id AS order_id FROM ' . $this->_tableName . '
                WHERE ' . $this->_fieldPrefix . 'pos_id IS NULL';
        $dataOrder = $this->query($sqlOrder);

        foreach ($dataOrder as $row) {
            $this->modelOrder->remove($row['order_id']);
            $this->massDelete([$this->_fieldPrefix . 'order_id' => $row['order_id']]);
        }
    }

    /**
     * Edit a sale detail. This actually edit order item.
     * But this function need to update the transaction for accounting as well.
     * @param  integer $itemId   - Id of order item want to edit.
     * @param  integer $quantity - Quantity of order item want to edit.
     * @return VSOrderItemEntity - The edited item.
     */
    public function editDetail($itemId = 0, $quantity = 0) {
        // Load order item model
        $modelOrderItem = VSModel::load($this->modelOrder, 'Item');
        // Load order item
        $item  = $modelOrderItem->getItem($itemId);
        $order = $this->modelOrder->getItem($item->getOrderId());
        // Calculate new total
        $total = $item->getSellPrice() * $quantity;
        // Update order item, this already updated order as well
        $modelOrderItem->edit($item->getId(), array(
            'quantity' => $quantity,
            'total'    => $total,
        ));

        // Update accounting transaction associated with the order.
        $modelAccounting        = VSModel::load('Accounting');
        $modelAccountingReceipt = VSModel::load($modelAccounting, 'Transaction/TransactionReceipt');
        $receipt                = $modelAccountingReceipt->getByObject($order);

        if (false !== $receipt && !empty($receipt->getTransactionId())) {
            $modelAccountingTransaction = VSModel::load($modelAccounting, 'Transaction/');
            $transaction                = $modelAccountingTransaction->getItem($receipt->getTransactionId());
            $accounting                 = $modelAccounting->getItem($transaction->getAccountingId());

            $amount = $transaction->getDeposit() + ($total - $item->getTotal());
            $modelAccounting->editTransaction($accounting, $transaction->getId(), array(
                'category' => $transaction->getCategoryId(),
                'date'     => $this->parseOutputDate($transaction->date()),
                'type'     => $transaction->getType(),
                'amount'   => $amount
            ));
        }

        $item->setQuantity($quantity);
        $item->setTotal($total);

        return $item;
    }

    /**
     * Remove a sale detail. This actually remove order item.
     * But this function need to update the transaction for accounting as well.
     * @param  integer $itemId - Id of order item want to remove.
     * @return VSOrderEntity - The order that contain item with specified item id.
     */
    public function removeDetail($itemId = 0)
    {
        $modelOrderItem = VSModel::load($this->modelOrder, 'Item');

        $item  = $modelOrderItem->getItem($itemId);
        $order = $this->modelOrder->getItem($item->getOrderId());
        $order->addItem($item);

        $modelOrderItem->remove($item->getId());
        // Update accounting transaction associated with the order.
        $modelAccounting        = VSModel::load('Accounting');
        $modelAccountingReceipt = VSModel::load($modelAccounting, 'Transaction/TransactionReceipt');
        $receipt                = $modelAccountingReceipt->getByObject($order);

        if (false !== $receipt && !empty($receipt->getTransactionId())) {
            $modelAccountingTransaction = VSModel::load($modelAccounting, 'Transaction/');
            $transaction                = $modelAccountingTransaction->getItem($receipt->getTransactionId());
            $accounting                 = $modelAccounting->getItem($transaction->getAccountingId());
            // New amount will be the deposit subtract the total of delete item
            $amount = $transaction->getDeposit()-$item->getTotal();
            $modelAccounting->editTransaction($accounting, $transaction->getId(), array(
                'category' => $transaction->getCategoryId(),
                'date'     => $this->parseOutputDate($transaction->date()),
                'type'     => $transaction->getType(),
                'amount'   => $amount
            ));
        }

        return $order;
    }

    /**
     * Remove a sale record (order).
     * Just delete order, sale link to order and order items will be deleted.
     * @param  integer $saleId
     * @return boolean
     */
    public function remove($saleId = 0)
    {
        $order = $this->modelOrder->remove($saleId);
        // Remove accounting transaction associated with the order.
        $modelAccounting        = VSModel::load('Accounting');
        $modelAccountingReceipt = VSModel::load($modelAccounting, 'Transaction/TransactionReceipt');
        $receipt                = $modelAccountingReceipt->getByObject($order);

        if (false !== $receipt && !empty($receipt->getTransactionId())) {
            $modelAccountingTransaction = VSModel::load($modelAccounting, 'Transaction/');
            $transaction                = $modelAccountingTransaction->getItem($receipt->getTransactionId());
            $accounting                 = $modelAccounting->getItem($transaction->getAccountingId());

            $modelAccounting->removeTransaction($accounting, $transaction->getId());
        }
    }

    public function getByTarget(VSPosTargetEntity $target, VSDateTimeRange $dateRange = null)
    {
        $sql = 'SELECT ps.' . $this->_fieldPrefix . 'date AS \'date\',
                SUM(op.' . $this->_prefixOrderProduct . 'quantity) AS quantity,
                SUM(op.' . $this->_prefixOrderProduct . 'total) AS total
            FROM ' . $this->_tableName . ' ps
            LEFT JOIN ' . $this->_tableOrder . ' o
                ON o.' . $this->_prefixOrder . 'id = ps.' . $this->_fieldPrefix . 'order_id
            LEFT JOIN ' . $this->_tableOrderProduct . ' op
                ON op.' . $this->_prefixOrderProduct . 'order_id = ps.' . $this->_fieldPrefix . 'order_id
            WHERE op.' . $this->_prefixOrderProduct . 'product_id = ' . $target->getProductId() . '
            AND ps.' . $this->_fieldPrefix . 'pos_id = ' . $target->getPosId() . '
            AND (ps.' . $this->_fieldPrefix . 'date
                BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format('Y-m-d')) . '
                AND ' . $this->doQuote($dateRange->getEndDate()->format('Y-m-d')) . ')
            GROUP BY ps.' . $this->_fieldPrefix . 'date
            ORDER BY ps.' . $this->_fieldPrefix . 'date';
        $data = $this->query($sql);

        $saleDetails = [];
        foreach ($data as $row) {
            $saleDetails[] = new VSPosSaleDetail($row);
        }

        return $saleDetails;
    }

    /**
     * Get sale by record id
     * @param  integer $recordId - Record id (Actually order id).
     * @return VSPosSale
     */
    public function getByRecordId($recordId = 0)
    {
        $sql = 'SELECT * FROM ' . $this->_tableName . ' ps
             LEFT JOIN ' . $this->_tableOrder . ' o
                 ON o.' . $this->_prefixOrder . 'id = ps.' . $this->_fieldPrefix . 'order_id
             LEFT JOIN ' . $this->_tableUser . ' u
                 ON u.' . $this->_prefixUser . 'id = ps.' . $this->_fieldPrefix . 'user_id
             WHERE ' . $this->_fieldPrefix . 'order_id = ' . intval($recordId);
        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $modelAdmin = VSModel::load('Admin');

        $row   = VSArray::first($data);
        $order = $this->modelOrder->parseEntity($row);
        $user  = $modelAdmin->parseEntity($row);

        $row['date']   = $row[$this->_fieldPrefix . 'date'];
        $row['locked'] = $row[$this->_fieldPrefix . 'locked'];
        $posSale       = new VSPosSale($row);
        $posSale->setOrder($order);
        $posSale->setUser($user);

        // Load order item
        $modelOrderItem = VSModel::load($this->modelOrder, 'Item');
        $orderItems     = $modelOrderItem->getByOrderId($order->getId());
        $order->addItems($orderItems);

        return $posSale;
    }

    public function getRecordsByDateRange(VSDateTimeRange $dateRange = null, VSPosEntity $pos = null)
    {
        if (null === $dateRange) {
            $startDate = VSDateTime::create()->subtractDay(7);
            $dateRange = VSDateTimeRange::create($startDate);
        }

        $conditions   = [];
        $conditions[] = 'ps.' . $this->_fieldPrefix . 'date
            BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format('Y-m-d')) . '
            AND ' . $this->doQuote($dateRange->getEndDate()->format('Y-m-d'));

        if (null !== $pos) {
            $conditions[] = 'ps.' . $this->_fieldPrefix . 'pos_id = ' . $pos->getId();
        } elseif (!$this->admin->hasPermission('pos/owner')) {
            $modelPos     = VSModel::load('Pos');
            $posIds       = $modelPos->getIdsByUser($this->admin);
            $conditions[] = 'ps.' . $this->_fieldPrefix . 'pos_id IN (' . VSString::implode(',', VSArray::parseInt( $posIds)) . ')';
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . ' ps
            LEFT JOIN ' . $this->_tableOrder . ' o
                ON o.' . $this->_prefixOrder . 'id = ps.' . $this->_fieldPrefix . 'order_id
            LEFT JOIN ' . $this->_tableUser . ' u
                ON u.' . $this->_prefixUser . 'id = ps.' . $this->_fieldPrefix . 'user_id
            WHERE ' . VSString::implode(' AND ', $conditions) . '
            ORDER BY ps.' . $this->_fieldPrefix . 'date, ' . $this->_prefixOrder . 'created_at';
        $data = $this->query($sql);

        $statistic = VSPosSaleStatistic::getInstance();

        $posSales = VSPosSales::getInstance();
        $statistic->setSales($posSales);

        $modelAdmin = VSModel::load('Admin');

        $userIds = [];
        foreach ($data as $row) {
            $order = $this->modelOrder->parseEntity($row);
            $user  = $modelAdmin->parseEntity($row);

            $row['date']   = $row[$this->_fieldPrefix . 'date'];
            $row['pos_id'] = $row[$this->_fieldPrefix . 'pos_id'];
            $row['locked'] = $row[$this->_fieldPrefix . 'locked'];
            $posSale       = new VSPosSale($row);
            $posSale->setOrder($order)->setUser($user);
            $posSales->addRecord($posSale);

            $userIds[] = $row[$this->_fieldPrefix . 'user_id'];
        }

        return $statistic;
    }

    /**
     * Get sale statistics (total & quantity) by date range.
     * @param  VSDateTimeRange $dateRange  - Optional. If not specified, date range initialize by last 7 days.
     * @param  VSPosEntity     $pos        - Optional. Filter stats by POS.
     * @return VSPosStatistic
     */
    public function getStatisticByDateRange(VSDateTimeRange $dateRange = null, VSPosEntity $pos = null)
    {
        if (null === $dateRange) {
            $startDate = VSDateTime::create()->subtractDay(7);
            $dateRange = VSDateTimeRange::create($startDate);
        }

        $conditions   = [];
        $conditions[] = 'ps.' . $this->_fieldPrefix . 'date
            BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format('Y-m-d')) . '
            AND ' . $this->doQuote($dateRange->getEndDate()->format('Y-m-d'));

        if (null !== $pos) {
            $conditions[] = 'ps.' . $this->_fieldPrefix . 'pos_id = ' . $pos->getId();
        } elseif (!$this->admin->hasPermission('pos/owner')) {
            $modelPos     = VSModel::load('Pos');
            $posIds       = $modelPos->getIdsByUser($this->admin);
            $conditions[] = 'ps.' . $this->_fieldPrefix . 'pos_id IN (' . VSString::implode(',', VSArray::parseInt( $posIds)) . ')';
        }

        $sql = 'SELECT SUM(op.' . $this->_prefixOrderProduct . 'quantity) AS quantity,
            SUM(op.' . $this->_prefixOrderProduct . 'total) as total,
            ps.' . $this->_fieldPrefix . 'date FROM ' . $this->_tableName . ' ps
            LEFT JOIN ' . $this->_tableOrder . ' o
                ON o.' . $this->_prefixOrder . 'id = ps.' . $this->_fieldPrefix . 'order_id
            LEFT JOIN ' . $this->_tableOrderProduct . ' op
                ON op.' . $this->_prefixOrderProduct . 'order_id = o.' . $this->_prefixOrder . 'id
            WHERE ' . VSString::implode(' AND ', $conditions) . '
            GROUP BY ps.' . $this->_fieldPrefix . 'date
            ORDER BY ps.' . $this->_fieldPrefix . 'date';
        $data = $this->query($sql);

        $statistic = VSPosSaleStatistic::getInstance();

        $posSales = VSPosSales::getInstance();
        $statistic->setSales($posSales);

        $count = 0;
        foreach ($data as $row) {
            if (empty($row['quantity'])) {
                continue;
            }

            $row['id']   = $count;
            $row['date'] = $row[$this->_fieldPrefix . 'date'];
            $posSale     = new VSPosSale($row);
            $posSales->addSaleByDay($posSale);
            $count++;
        }

        return $statistic;
    }

    /**
     * Get statistic by POS targets (group by targets)
     * @param  VSPosEntity     $pos        - Optional. Filter stats by POS.
     * @param  VSDateTimeRange $dateRange  - Optional. If not specified filter by current date.
     * @return VSPosSaleStatistic
     */
    public function getStatisticByPosTargets(VSPosEntity $pos = null, VSDateTimeRange $dateRange = null)
    {
        $subConditions = [];
        $conditions    = [];
        if (null !== $pos) {
            $subConditions[] = 'ps.' . $this->_fieldPrefix . 'pos_id = ' . $pos->getId();
            $conditions[]    = 't.' . $this->_prefixTarget . 'pos_id = ' . $pos->getId();
        } elseif (!$this->admin->hasPermission('pos/owner')) {
            $modelPos     = VSModel::load('Pos');
            $posIds       = $modelPos->getIdsByUser($this->admin);
            $subConditions[] = 'ps.' . $this->_fieldPrefix . 'pos_id IN (' . VSString::implode(',', VSArray::parseInt( $posIds)) . ')';
            $conditions[]    = 't.' . $this->_prefixTarget . 'pos_id IN (' . VSString::implode(',', VSArray::parseInt( $posIds)) . ')';
        }

        if (null === $dateRange) {
            $subConditions[] = 'ps.' . $this->_fieldPrefix . 'date = CURDATE()';
        } else {
            $subConditions[] = 'ps.' . $this->_fieldPrefix . 'date
                BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format('Y-m-d')) . '
                AND ' . $this->doQuote($dateRange->getEndDate()->format('Y-m-d'));
        }

        $sql = 'SELECT t.' . $this->_prefixTarget . 'id AS id, p.*
            FROM ' . $this->_tableTarget . ' t
            LEFT JOIN
            	(SELECT ' . $this->_prefixOrderProduct . 'product_id AS product_id,
                    SUM(' . $this->_prefixOrderProduct . 'quantity) AS quantity,
                    SUM(' . $this->_prefixOrderProduct . 'total) AS total
            	FROM (
            		SELECT op.' . $this->_prefixOrderProduct . 'product_id,
                        op.' . $this->_prefixOrderProduct . 'quantity,
                        op.' . $this->_prefixOrderProduct . 'total
            		FROM ' . $this->_tableOrderProduct . ' op
            		LEFT JOIN ' . $this->_tableOrder . ' o
                        ON o.' . $this->_prefixOrder . 'id = op.' . $this->_prefixOrderProduct . 'order_id
            		RIGHT JOIN ' . $this->_tableName . ' ps
                        ON ps.' . $this->_fieldPrefix . 'order_id = o.' . $this->_prefixOrder . 'id
            		WHERE ' . VSString::implode(' AND ', $subConditions) . '
            		GROUP BY o.' . $this->_prefixOrder . 'id, op.' . $this->_prefixOrderProduct . 'product_id
            		ORDER BY ps.' . $this->_fieldPrefix . 'date
            	) pl
            	GROUP BY pl.' . $this->_prefixOrderProduct . 'product_id) p
            ON p.product_id = t.' . $this->_prefixTarget . 'product_id';

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $data = $this->query($sql);

        $statistic = VSPosSaleStatistic::getInstance();
        $posSales  = VSPosSales::getInstance();
        $statistic->setSales($posSales);
        foreach ($data as $row) {
            if (empty($row['quantity'])) {
                continue;
            }

            $posSale = new VSPosSale($row);
            $posSales->addSaleByTarget($posSale);
        }

        return $statistic;
    }

    /**
     * Add sale to POS.
     * @param  VSPosEntity $pos
     * @param  array       $data
     * @return VSOrderEntity
     */
    public function addToPos(VSPosEntity $pos, $data = [])
    {
        // Load product model
        $modelProduct = VSModel::load('Product');
        // First build order items
        $count        = 0;
        $orderTotal   = 0;
        $dataProducts = [];
        foreach ($data['product_ids'] as $key => $productId) {
            $quantity = $data['quantities'][$key];
            if (empty($productId) || empty($quantity)) {
                continue;
            }

            try {
                $product = $modelProduct->getItem($productId);
            } catch (VSException $e) {
                // Notify errors
                VSAlert::setError($e->message());
                continue;
            }

            $productTotal = $product->getPrice() * $quantity;
            $dataProduct  = array(
                'product_id'  => $product->getId(),
                'title'       => $product->getTitle(),
                'sku'         => $product->getSku(),
                'description' => $product->getDescription(),
                'price'       => $product->getPrice(),
                'sell_price'  => $product->getPrice(),
                'quantity'    => $quantity,
                'total'       => $productTotal,
            );

            $dataProducts[] = $dataProduct;
            $orderTotal += $productTotal;
            $count++;
        }

        if ($count === 0) {
            throw new VSException('Bạn chưa nhập sản phẩm nào để ghi nhận bán hàng', 'pos_sale_product_empty');
        }

        $dataOrder = array(
            'code'             => VSSetting::s('order_code_prefix', 'VSO'),
            'name'             => $pos->getTitle(),
            'phone'            => $pos->getPhone(),
            'email'            => $pos->getEmail(),
            'address'          => $pos->getAddress(),
            'note'             => $data['note'],
            'billing_name'     => $pos->getTitle(),
            'billing_phone'    => $pos->getPhone(),
            'billing_email'    => $pos->getEmail(),
            'billing_address'  => $pos->getAddress(),
            'receiver_name'    => $pos->getTitle(),
            'receiver_phone'   => $pos->getPhone(),
            'receiver_email'   => $pos->getEmail(),
            'receiver_address' => $pos->getAddress(),
            'total'            => $orderTotal,
            'items'            => $dataProducts,
        );

        $this->modelOrder = VSModel::load('Order');
        $orderId    = $this->modelOrder->add($dataOrder);

        $this->add(array(
            'pos_id'   => $pos->getId(),
            'user_id'  => $this->_getCreatorId(),
            'order_id' => $orderId,
            'date'     => $this->parseInputDate($data['date'])->format('Y-m-d'),
        ));

        $order = $this->modelOrder->getItem($orderId);

        // Add accounting
        if (VSModule::checkInstall('Accounting')) {
            $modelPos = VSModel::load('Pos');
            // In case default account of this POS not existed yet
            $accounting      = $modelPos->getDefaultAccounting($pos);
            $modelAccounting = VSModel::load('Accounting');
            // Add transaction
            // Get date from order
            $stringTime = $order->getCreatedAt();
            $date       = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $stringTime);
            $stringDate = $date->format($this->lang->t('datetime_format_input_date', 'd/m/Y'));

            $description = sprintf($this->lang->t(
                'accounting_add_transaction_by_order_description',
                'Bán hàng theo đơn hàng số %s'), $order->getCode()
            );

            $dataTransaction = array(
                'category'    => $pos->saleTransactionCategory()->getId(),
                'date'        => $stringDate,
                'description' => $description,
                'type'        => VSAccountingTransactionType::DEPOSIT,
                'amount'      => $order->getTotal(),
                'receipt'     => array(
                    'code'        => $order->getCode(),
                    'date'        => $stringDate,
                    'object_type' => 'Order',
                    'object_id'   => $order->getId(),
                ),
            );

            $modelAccounting->addTransaction($accounting, $dataTransaction);
        }

        return $order;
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

        $this->modelOrder = VSModel::load('Order');
        $this->admin      = VSAdmin::getAuthenticated();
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
