<?php
/**
 * Class VSPosSaleStatistic
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

require_once __DIR__.DS.'VSPosSale'.PHP_EXT;
require_once __DIR__.DS.'VSPosSaleDetail'.PHP_EXT;

class VSPosSaleStatistic {
    protected $_targets = array();
    protected $_sales = array();

    public function sale($saleId = 0) {
        if(!isset($this->_sales[$saleId])) return null;

        return $this->_sales[$saleId];
    }

    public function addSale(VSPosSale $sale) {
        $this->_sales[$sale->id()] = $sale;
    }

    public function targets() {
        return $this->_targets;
    }

    public function addTargets($targets = array()) {
        $this->_targets += $targets;
    }
}
