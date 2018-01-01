<?php
/**
 * Class VSPosSaleStatistic
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

require_once __DIR__.DS.'VSPosSales'.PHP_EXT;
require_once __DIR__.DS.'VSPosSale'.PHP_EXT;
require_once __DIR__.DS.'VSPosSaleDetail'.PHP_EXT;

class VSPosSaleStatistic {
    private static $__instance = null;
    protected $_targets = array();
    protected $_saleTargetByDays = array();

    protected $_sales = null;

    protected $_totalSaleTargetByDateRange = array();

    /**
     * Get total of sale target by date range.
     * @param  VSDateTimeRange $dateRange
     * @return float
     */
    public function totalSaleTargetByDateRange(VSDateTimeRange $dateRange) {
        $stringDateRange = $dateRange->toString('Y-m-d',null,'-');
        if(isset($this->_totalSaleTargetByDateRange[$stringDateRange])) {
            return $this->_totalSaleTargetByDateRange[$stringDateRange];
        }

        $total = 0;
        foreach($this->_targets as $target) {
            $total += $target->totalSaleByDateRange($dateRange);
        }

        $this->_totalSaleTargetByDateRange[$stringDateRange] = $total;

        return $total;
    }

    public function saleTargetOnDay(VSDateTime $date) {
        $stringDate = $date->format('Y-m-d');
        if(isset($this->_saleTargetByDays[$stringDate])) return $this->_saleTargetByDays[$stringDate];

        $saleTarget = 0;
        foreach($this->_targets as $target) {
            $saleTarget += $target->daySale($date);
        }

        $this->_saleTargetByDays[$stringDate] = $saleTarget;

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
