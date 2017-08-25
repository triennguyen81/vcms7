<?php
/**
 * Class VSPosSales
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPosSales {
    private static $__instance = null;

    protected $_saleByTargets = array();

    protected $_saleByDays = array();
    protected $_totalByDays = array();

    protected $_total = null;

    /**
     * Get sale on a day.
     * @param  VSDateTime $date - Date to get sale.
     * @return float
     */
    public function saleOnDay(VSDateTime $date) {
        $dateString = $date->format('Y-m-d');
        if(isset($this->_totalByDays[$dateString])) return $this->_totalByDays[$dateString];

        foreach($this->_saleByDays as $sale) {
            // Save total by days for later access
            $dateString = $sale->date()->format('Y-m-d');
            $this->_totalByDays[$dateString] = $sale->total();

            if($dateString == $date->format('Y-m-d')) return $this->_totalByDays[$dateString];
        }

        return 0;
    }

    public function total() {
        if(null !== $this->_total) return $this->_total;

        $sales = $this->_saleByDays;
        if(empty($sales)) $sales = $this->_saleByTargets;

        $total = 0;
        foreach($sales as $sale) {
            $total += $sale->total();
            if(null === $sale->date()) continue;
            // Save total by days for later access
            $dateString = $sale->date()->format('Y-m-d');
            $this->_totalByDays[$dateString] = $sale->total();
        }

        $this->_total = $total;

        return $total;
    }

    public function saleByTarget($targetId = 0) {
        if(!isset($this->_saleByTargets[$targetId])) return null;

        return $this->_saleByTargets[$targetId];
    }

    public function addSaleByDay(VSPosSale $sale) {
        $this->_saleByDays[$sale->date()->format('Y-m-d')] = $sale;
    }

    public function addSaleByTarget(VSPosSale $sale) {
        $this->_saleByTargets[$sale->id()] = $sale;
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
}
