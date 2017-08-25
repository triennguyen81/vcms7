<?php
/**
 * Class VSPosSale
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosSale {
    /**
     * Mapping from target_id in database.
     * @var integer
     */
    protected $_id = null;
    protected $_date = null;
    protected $_quantity = null;
    protected $_total = null;

    public function total() {
        return $this->_total;
    }

    public function quantity() {
        return $this->_quantity;
    }

    public function id() {
        return $this->_id;
    }

    public function date() {
        return $this->_date;
    }

    public function __construct($data = array()) {
        $this->_id = empty($data['id'])?0:$data['id'];
        $this->_date = empty($data['date'])?null:VSDateTime::createFromFormat('Y-m-d', $data['date']);
        $this->_quantity = empty($data['quantity'])?0:$data['quantity'];
        $this->_total = empty($data['total'])?0:$data['total'];
    }
}
