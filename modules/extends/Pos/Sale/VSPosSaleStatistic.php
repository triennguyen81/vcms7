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

require_once __DIR__.DS.'VSPosSales'.PHP_EXT;
require_once __DIR__.DS.'VSPosSale'.PHP_EXT;
require_once __DIR__.DS.'VSPosSaleDetail'.PHP_EXT;

class VSPosSaleStatistic {
    private static $__instance = null;
    protected $_targets = array();
    protected $_saleTargetByDays = array();

    protected $_sales = null;

    public function saleTargetOnDay(VSDateTime $date) {
        $dateString = $date->format('Y-m-d');
        if(isset($this->_saleTargetByDays[$dateString])) return $this->_saleTargetByDays[$dateString];

        $saleTarget = 0;
        foreach($this->_targets as $target) {
            $saleTarget += $target->daySale($date);
        }

        $this->_saleTargetByDays[$dateString] = $saleTarget;

        return $saleTarget;
    }

    public function sales() {
        return $this->_sales;
    }

    public function setSales(VSPosSales $sales) {
        $this->_sales = $sales;
    }
    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    private function __construct()
    {
    }

    public function targets() {
        return $this->_targets;
    }

    public function addTargets($targets = array()) {
        $this->_targets += $targets;
    }
}
