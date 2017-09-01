<?php
/**
 * Class VSPosEntity
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosEntity extends VSEntity {
	private $__users = array();
	private $_targets = array();
	private $__roles = array();

	/**
	 * The main accounting account of this store that hold the sale transactions
	 * @var VSAccountingEntity
	 */
	private $__accounting = null;
	/**
	 * Internal warehouse of this store.
	 * @var VSWarehouseEntity
	 */
	private $__warehouse = null;
	private $__saleTransactionCategory = null;
	protected $_totalQuantityTargetByDateRange = array();

	public function isDeleted() {
		return $this->getIsDeleted() == 1;
	}
	
	public function totalQuantityTargetByDateRange(VSDateTimeRange $dateRange) {
		$stringDateRange = $dateRange->toString('Y-m-d',null,'-');
        if(isset($this->_totalQuantityTargetByDateRange[$stringDateRange])) {
            return $this->_totalQuantityTargetByDateRange[$stringDateRange];
        }

		$totalQuantity = 0;
        foreach($this->_targets as $target) {
            $totalQuantity += $target->totalQuantityByDateRange($dateRange);
        }

        $this->_totalQuantityTargetByDateRange[$stringDateRange] = $totalQuantity;

        return $totalQuantity;
	}

	public function accounting() {
		return $this->__accounting;
	}

	public function setAccounting(VSAccountingEntity $accounting) {
		$this->__accounting = $accounting;

		return $this;
	}

	public function hasUser(VSAdminEntity $user) {
		return isset($this->__users[$user->getId()]);
	}

	public function addRole($groupId, $userId) {
		$this->__roles[$groupId][] = $userId;
	}

	public function userHasRole(VSAdminEntity $user = null, VSPermissionGroupEntity $group) {
		if(null === $user) return false;
		if(!isset($this->__roles[$group->getId()])) return false;
		if(!in_array($user->getId(), $this->__roles[$group->getId()])) return false;

		return true;
	}

	public function saleTransactionCategory() {
		return $this->__saleTransactionCategory;
	}

	public function setSaleTransactionCategory(VSAccountingTransactionCategoryEntity $transactionCategory) {
		$this->__saleTransactionCategory = $transactionCategory;
	}

	public function warehouse() {
		return $this->__warehouse;
	}

	public function setWarehouse(VSWarehouseEntity $warehouse) {
		$this->__warehouse = $warehouse;
	}

	public function targets() {
		return $this->_targets;
	}

	public function addTargets($targets = array()) {
		$this->_targets += $targets;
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
