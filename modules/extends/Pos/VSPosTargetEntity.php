<?php
/**
 * Class VSPosTargetEntity
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosTargetEntity extends VSEntity {
	protected $_weekdaysTarget = null;

	public function weekdaysTarget() {
		return $this->_weekdaysTarget;
	}
	
	public function setWeekdaysTarget(VSEntity $weekdaysTarget) {
		$this->_weekdaysTarget = $weekdaysTarget;
	}
}
