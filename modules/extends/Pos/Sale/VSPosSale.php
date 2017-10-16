<?php
/**
 * Class VSPosSale
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosSale {
    /**
     * Mapping from target_id in database.
     * @var integer
     */
    protected $_id = null;
    protected $_posId = null;
    protected $_date = null;
    protected $_order = null;
    protected $_quantity = null;
    protected $_total = null;
    protected $_user = null;
    protected $_locked = false;

    public function isLocked() {
        return $this->_locked;
    }

    public function user() {
        return $this->_user;
    }

    public function setUser(VSAdminEntity $user) {
        $this->_user = $user;

        return $this;
    }

    public function order() {
        return $this->_order;
    }

    public function setOrder(VSOrderEntity $order) {
        $this->_order = $order;
        $this->_id = $order->getId();

        return $this;
    }

    public function total() {
        if(null !== $this->_order) return $this->_order->getTotal();

        return $this->_total;
    }

    public function quantity() {
        return $this->_quantity;
    }

    public function posId() {
        return $this->_posId;
    }

    public function id() {
        return $this->_id;
    }

    public function date() {
        return $this->_date;
    }

    public function __construct($data = array()) {
        $this->_id = empty($data['id'])?0:$data['id'];
        $this->_posId = empty($data['pos_id'])?0:$data['pos_id'];
        $this->_date = empty($data['date'])?null:VSDateTime::createFromFormat('Y-m-d', $data['date']);
        $this->_quantity = empty($data['quantity'])?0:$data['quantity'];
        $this->_total = empty($data['total'])?0:$data['total'];

        if(!empty($data['locked'])) $this->_locked = true;
    }
}
