<?php
/**
 * Class VSOrderItemModel
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSOrderItemModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'orders_products';
    protected $_primaryKey  = 'orders_products_id';
    protected $_fieldPrefix = 'orders_products_';

    /**
     * Remove an order item. This function also update order total.
     * @param  integer $itemId
     * @return VSOrderItemEntity
     */
    public function remove($itemId = 0) {
        $item = parent::remove($itemId);
        // Load order
        $modelOrder = VSModel::load('Order');
        $order = $modelOrder->getItem($item->getOrderId());
        // Subtract order total by item total
        $orderTotal = $order->getTotal()-$item->getTotal();
        // Update order total
        $modelOrder->updateField($order->getId(), 'total', strval($orderTotal));

        return $item;
    }

    /**
     * Edit an order item. The new total of order should be edited too.
     * @param  integer $orderItemId
     * @param  array   $data
     * @return VSOrderItemEntity
     */
    public function edit($orderItemId = 0, $data = [], $options = []) {
        $item = parent::getItem($orderItemId);
        // Calculate balance for order
        $balance = $data['total'] - $item->getTotal();
        $modelOrder = VSModel::load('Order');
        $order = $modelOrder->getItem($item->getOrderId());
        $orderTotal = $order->getTotal()+$balance;

        parent::edit($item->getId(), $data);
        $modelOrder->edit($order->getId(), [
            'total' => $orderTotal
        ], $options);

        return $item;
    }

    public function loadByOrder(VSOrderEntity $order, $loadProduct = false)
    {
        $data = $this->get([], array(
            $this->_fieldPrefix . "order_id" => $order->getId(),
        ));

        if(empty($data)) return [];
        $items = [];
        $productIds = [];
        foreach($data as $row) {
            $item = $this->parseEntity($row);
            $productIds[] = $item->getProductId();
            $items[$item->getId()] = $item;
        }

        if($loadProduct) {
            $modelProduct = VSModel::load('Product');
            $products = $modelProduct->getByIds($productIds);
            foreach($items as $item) {
                if(!isset($products[$item->getProductId()])) continue;
                $item->setProduct($products[$item->getProductId()]);
            }
        }

        $order->addItems($items);

        return $items;
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
