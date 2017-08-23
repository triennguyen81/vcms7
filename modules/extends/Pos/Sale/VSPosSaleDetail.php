<?php
/**
 * Class VSPosSaleDetail
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosSaleDetail {
    protected $_date = null;
    protected $_quantity = null;
    protected $_total = null;

    public function toArray() {
        return array(
            'date' => $this->_date->format('Y-m-d'),
            'quantity' => $this->_quantity,
            'total' => $this->_total
        );
    }

    public function date() {
        return $this->_date;
    }

    public function total() {
        return $this->_total;
    }

    public function quantity() {
        return $this->_quantity;
    }

    public function __construct($data = array()) {
        if(!empty($data['date'])) $this->_date = VSDateTime::createFromFormat('Y-m-d', $data['date']);
        $this->_quantity = empty($data['quantity'])?0:$data['quantity'];
        $this->_total = empty($data['total'])?0:$data['total'];
    }
}
