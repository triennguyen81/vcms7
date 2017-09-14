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

    protected $_records = array();
    /**
     * List of sales by targets.
     * @var array
     */
    protected $_saleByTargets = array();
    /**
     * List of sale by dates
     * @var array
     */
    protected $_saleByDates = array();
    /**
     * Total of sale by dates
     * @var array
     */
    protected $_totalByDates = array();
    /**
     * Total of sale, final total for this holder.
     * @var float
     */
    protected $_total = null;
    /**
     * Total quantity, final quantity total for this holder.
     * @var integer
     */
    protected $_totalQuantity = null;

    public function records() {
        return $this->_records;
    }
    /**
     * Add a sale record (order).
     * @param  VSOrderEntity $order
     */
    public function addRecord(VSPosSale $sale) {
        $this->_records[$sale->id()] = $sale;
        return $this;
    }

    /**
     * Get sale on a day.
     * @param  VSDateTime $date - Date to get sale.
     * @return float
     */
    public function saleOnDay(VSDateTime $date) {
        $dateString = $date->format('Y-m-d');
        if(isset($this->_totalByDates[$dateString])) return $this->_totalByDates[$dateString];

        foreach($this->_saleByDates as $sale) {
            // Save total by days for later access
            $dateString = $sale->date()->format('Y-m-d');
            $this->_totalByDates[$dateString] = $sale->total();

            if($dateString == $date->format('Y-m-d')) return $this->_totalByDates[$dateString];
        }

        return 0;
    }

    public function totalQuantity() {
        if(null !== $this->_totalQuantity) return $this->_totalQuantity;

        $sales = $this->_saleByDates;
        if(empty($sales)) $sales = $this->_saleByTargets;

        $total = 0;
        $totalQuantity = 0;
        foreach($sales as $sale) {
            $total += $sale->total();
            $totalQuantity += $sale->quantity();
            if(null === $sale->date()) continue;
            // Save total by days for later access
            $dateString = $sale->date()->format('Y-m-d');
            $this->_totalByDates[$dateString] = $sale->total();
        }

        $this->_total = $total;
        $this->_totalQuantity = $totalQuantity;

        return $totalQuantity;
    }

    public function total() {
        if(null !== $this->_total) return $this->_total;

        $sales = $this->_saleByDates;
        if(empty($sales)) $sales = $this->_saleByTargets;
        if(empty($sales)) $sales = $this->_records;
        
        $total = 0;
        $totalQuantity = 0;
        foreach($sales as $sale) {
            $total += $sale->total();
            $totalQuantity += $sale->quantity();
            if(null === $sale->date()) continue;
            // Save total by days for later access
            $dateString = $sale->date()->format('Y-m-d');
            $this->_totalByDates[$dateString] = $sale->total();
        }

        $this->_total = $total;
        $this->_totalQuantity = $totalQuantity;

        return $total;
    }

    public function saleByTarget($targetId = 0) {
        if(!isset($this->_saleByTargets[$targetId])) return null;

        return $this->_saleByTargets[$targetId];
    }

    public function addSaleByDay(VSPosSale $sale) {
        $this->_saleByDates[$sale->date()->format('Y-m-d')] = $sale;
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
