<?php
/**
 * Class VSPromotionEntity
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionEntity extends VSEntity {
	private $__couponCode = null;
	private $__start = null;
	private $__end = null;

	public function start() {
		if(empty($this->__start)) {
			$this->__start = VSDatetime::createFromFormat('Y-m-d H:i:s', $this->getStart());
		}

		return $this->__start;
	}

	public function end() {
		if(empty($this->__end)) {
			$this->__end = VSDatetime::createFromFormat('Y-m-d H:i:s', $this->getEnd());
		}

		return $this->__end;
	}

	/**
	 * Check if promotion is expired.
	 * @return boolean
	 */
	public function isValidNow() {
		$currentTime = VSDatetime::create();
		// Promotion is not come yet
		if($currentTime->isEarlier($this->start())) {
			return 1;
		}
		// Promotion is expire
		if($this->getEnd()!='0000-00-00 00:00:00' && $currentTime->isLater($this->end())) {
			return 2;
		}

		return true;
	}

	public function couponCode() {
		return $this->__couponCode;
	}

	public function setCouponCode(VSPromotionCouponCodeEntity $couponCode) {
		$this->__couponCode = $couponCode;
	}

    public function __construct()  {
    }
}
