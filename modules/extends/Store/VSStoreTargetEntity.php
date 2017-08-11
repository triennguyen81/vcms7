<?php
/**
 * Class VSStoreTargetEntity
 * @category Module
 * @package Store
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
 */

class VSStoreTargetEntity extends VSEntity {
	private $__productTargets = array();

	public function productTargets() {
		return $this->__productTargets;
	}

	public function addProductTargets($targets = array()) {
		$this->__productTargets += $targets;
	}
}
