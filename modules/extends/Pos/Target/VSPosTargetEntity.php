<?php
/**
 * Class VSPosTargetEntity
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosTargetEntity extends VSEntity {
	protected $_weekdaysTarget = null;
	protected $_dayTargets = array();

	protected $_totalQuantityTarget = array();
	protected $_totalSaleTarget = array();

	protected $_product = null;

	protected $_prices = array();
	protected $_currentPrice = null;
	protected $_nextPrice = null;

	public function addPrice(VSPosTargetPriceEntity $price) {
		$this->_prices[$price->getId()] = $price;

		return $this;
	}

	public function product() {
		return $this->_product;
	}

	public function setProduct(VSProductEntity $product = null) {
		$this->_product = $product;
	}

	public function totalSaleByDateRange(VSDateTimeRange $dateRange) {
		$stringDateRange = $dateRange->toString('Y-m-d','-');
		if(isset($this->_totalSaleTarget[$stringDateRange])) return $this->_totalSaleTarget[$stringDateRange];

		$totalDays = $dateRange->getTotalDays();
		// Clone start date so it won't affect the value
		$date = clone $dateRange->getStartDate();

		$totalQuantityTarget = 0;
		$totalSaleTarget = 0;
		for($i=0; $i < $totalDays; $i++) {
			$date->addDay($i);
			$dayQuantityTarget = $this->dayQuantity($date);
			$totalQuantityTarget += $dayQuantityTarget;

			$daySaleTarget = $dayQuantityTarget*$this->getPriceAt($date);
			$totalSaleTarget += $daySaleTarget;
		}

		$this->_totalQuantityTarget[$stringDateRange] = $totalQuantityTarget;
		$this->_totalSaleTarget[$stringDateRange] = $totalSaleTarget;

		return $totalSaleTarget;
	}

	public function getPriceAt(VSDateTime $time) {
		if(empty($this->_prices)) {
			if(null === $this->_product) return 0;

			return $this->_product->getPrice();
		}

		if(null === $this->_currentPrice) $this->_currentPrice = VSArray::first($this->_prices);
		if(null === $this->_nextPrice) $this->_nextPrice = VSArray::first($this->_prices);

		if($time->isEarlier($this->_currentPrice->time())) {
			if(null === $this->_product) return 0;

			return $this->_product->getPrice();
		}

		if($time->isLater($this->_nextPrice->time())) {
			// Shift current price to next one
			$this->_currentPrice = $this->_nextPrice;
			foreach($this->_prices as $price) {
				if($price->time()->isLater($this->_nextPrice->time())) {
					$this->_nextPrice = $price;
					break;
				}
			}
		}

		return $this->_currentPrice->getPrice();
	}

	public function totalQuantityByDateRange(VSDateTimeRange $dateRange) {
		$stringDateRange = $dateRange->toString('Y-m-d','-');
		if(isset($this->_totalQuantityTarget[$stringDateRange])) return $this->_totalQuantityTarget[$stringDateRange];

		$totalDays = $dateRange->getTotalDays();
		// Clone start date so it won't affect the value
		$date = clone $dateRange->getStartDate();

		$totalQuantityTarget = 0;
		$totalSaleTarget = 0;
		for($i=0; $i < $totalDays; $i++) {
			$date->addDay($i);
			$dayQuantityTarget = $this->dayQuantity($date);
			$totalQuantityTarget += $dayQuantityTarget;

			$daySaleTarget = $dayQuantityTarget*$this->getPriceAt($date);
			$totalSaleTarget += $daySaleTarget;
		}

		$this->_totalQuantityTarget[$stringDateRange] = $totalQuantityTarget;
		$this->_totalSaleTarget[$stringDateRange] = $totalSaleTarget;

		return $totalQuantityTarget;
	}

	public function daySale(VSDateTime $date) {
		$dayQuantity = $this->dayQuantity($date);
		$price = $this->getPriceAt($date);

		return $dayQuantity*$price;
	}

	public function dayQuantity(VSDateTime $date) {
		$stringDate = $date->format('Y-m-d');
		if(isset($this->_dayTargets[$stringDate])) return $this->_dayTargets[$stringDate]->getQuantity();

		if(null == $this->_weekdaysTarget) return 0;
		$stringWeekDay = $date->format('l');
		$quantity = $this->_weekdaysTarget->{'get'.$stringWeekDay}();

		return $quantity;
	}

	public function dayTargets() {
		return $this->_dayTargets;
	}

	public function addDayTarget(VSPosTargetDayEntity $dayTarget)  {
		$this->_dayTargets[$dayTarget->getDate()] = $dayTarget;
	}

	public function weekdaysTarget() {
		return $this->_weekdaysTarget;
	}

	public function setWeekdaysTarget(VSEntity $weekdaysTarget) {
		$this->_weekdaysTarget = $weekdaysTarget;
	}
}
