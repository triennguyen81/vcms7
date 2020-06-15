<?php
/**
 * Class VSOrderItemModel
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSOrderAddressModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'order_address';
    protected $_primaryKey  = 'order_address_id';
    protected $_fieldPrefix = 'order_address_';

    /**
     * Remove an order item. This function also update order total.
     * @param  integer $itemId
     * @return VSOrderAddressEntity
     */
    public function remove($itemId = 0) {
        $item = parent::remove($itemId);
        
        return $item;
    }
    public function add($data){
        $itemId = parent::add($data);
        return $itemId;
    }
    /**
     * Edit an order item. The new total of order should be edited too.
     * @param  integer $orderItemId
     * @param  array   $data
     * @return VSOrderAddressEntity
     */
    public function edit($orderItemId = 0, $data = []) {
        $item = parent::edit($orderItemId,$data);
        return $item;
    }

    public function loadByOrder(VSOrderEntity $order)
    {
        $data = $this->get([], array(
            $this->_fieldPrefix . "order_id" => $order->getId()
        ));
        $items=$this->parseEntities($data);
        return $items;
    }
    public function loadByOrderId($id)
    {
        $data = $this->get([], array(
            $this->_fieldPrefix . "order_id" => $id
        ));
        $items=$this->parseEntities($data);
        return $items;
    }
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
