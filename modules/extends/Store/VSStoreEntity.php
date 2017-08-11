<?php
/**
 * Class VSStoreEntity
 * @category Module
 * @package Store
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
 */

class VSStoreEntity extends VSEntity {
	private $__users = array();
	private $__targets = array();

	public function targets() {
		return $this->__targets;
	}

	public function addTargets($targets = array()) {
		$this->__targets += $targets;
	}

	public function users() {
		return $this->__users;
	}

	public function addUser(VSAdminEntity $user) {
		$this->__users[$user->getId()] = $user;
	}

	// protected $_product = array();
	//
    // public function __construct()  {
    // }
	//
    // public function addProduct($product = array()){
    // 	$this->_product = $product;
    // }
	//
    // public function getProduct(){
    // 	return $this->_product;
    // }
}
