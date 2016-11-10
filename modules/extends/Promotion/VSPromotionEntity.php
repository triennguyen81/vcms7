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

	public function couponCode() {
		return $this->__couponCode;
	}
	
	public function setCouponCode(VSPromotionCouponCodeEntity $couponCode) {
		$this->__couponCode = $couponCode;
	}

    public function __construct()  {
    }
}
