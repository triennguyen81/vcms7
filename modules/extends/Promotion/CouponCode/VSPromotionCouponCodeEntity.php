<?php
/**
 * Class VSPromotionCouponCodeEntity
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeEntity extends VSEntity {
	/**
	 * Store list of object id
	 * @var array
	 */
	private $__objectIds = array();

	/**
	 * Store list of products
	 * @var array
	 */
	private $__products = array();

	/**
	 * Store list of users
	 * @var array
	 */
	private $__users = array();
	private $__usedUserIds = array();

	private $__limit = 0;
	private $__usedQuantity = 0;

	public function getUsedQuantity() {
		return $this->__usedQuantity;
	}
	
	public function setUsedQuantity($quantity = 0) {
		$this->__usedQuantity = $quantity;
	}

	public function getLimit() {
		return $this->__limit;
	}

	public function setLimit($limit = 0) {
		$this->__limit = $limit;
	}

	public function hasUsedByUserId($userId = 0) {
		if(in_array($userId,$this->__usedUserIds)) return true;

		return false;
	}

	public function addUsedUserId($userId = 0) {
		$this->__usedUserIds[] = $userId;
	}

	/**
	 * Check if coupon code has user.
	 * @param  VSUserEntity $user
	 * @return boolean
	 */
	public function hasUser(VSUserEntity $user) {
		if($this->getType()==VSPromotionCouponCodeType::PUBLIC_CODE) return false;
		if(!isset($this->__users[$user->getId()])) return false;

		return true;
	}

	/**
	 * Retrieve list of users link to this coupon code.
	 * Only once time coupon code have list of users.
	 * @return array - List of VSUserEntity
	 */
	public function users() {
		return $this->__users;
	}

	/**
	 * Retrieve promotion of coupon code.
	 * @return VSPromotionEntity
	 */
	public function promotion() {
		return $this->firstParent();
	}

	/**
	 * Retrieve list of products link to this coupon code.
	 * @return array - List of VSProductEntity.
	 */
	public function products() {
		return $this->__products;
	}

	/**
	 * Add a user link to coupon code.
	 * @param  VSUserEntity $user
	 */
	public function addUser(VSUserEntity $user) {
		$this->__users[$user->getId()] = $user;
		// $this->addObjectId('User',$user->getId());
	}

	/**
	 * Add product link to coupon code.
	 * @param  VSProductEntity $product
	 */
	public function addProduct(VSProductEntity $product) {
		$this->__products[$product->getId()] = $product;
		// $this->addObjectId('Product',$product->getId());
	}

	/**
	 * Add object data that apply this coupon code.
	 * Use for tracking product that apply coupon code in cart.
	 * @param  array $objectData
	 */
	public function addObjectData($objectData = array()) {
		if(empty($objectData)) return;

		$this->__objectIds = $objectData;
	}

	/**
	 * Just retrieve list of object ids.
	 * @return array
	 */
	public function objectIds() {
		return $this->__objectIds;
	}

	/**
	 * Check if coupon code has an object id.
	 * @param  string  $type - Type of object.
	 * @param  integer $id   - Id of object.
	 * @return boolean
	 */
	public function hasObjectId($type = "", $id = 0) {
		if(empty($type) || empty($id) || empty($this->__objectIds[$type])
		|| !in_array($id, $this->__objectIds[$type])) return false;

		return true;
	}

	/**
	 * Add an object id.
	 * @param  string  $type - Type of object.
	 * @param  integer $id   - Id of object.
	 */
	public function addObjectId($type = "", $id = 0) {
		if(empty($type) || empty($id)) {
			return;
		}

		$this->__objectIds[$type][] = intval($id);
	}

	/**
	 * Parse a price with apllied coupon code.
	 * @param  integer $price - Price to parse.
	 * @return float - Parsed price.
	 */
	public function parsePrice($price = 0) {
        $promotion = $this->firstParent();
        if($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $price = $price - $promotion->getValue();
            return $price;
        }

        $price = $price*(100-$promotion->getValue())/100;
        return $price;
    }

    public function __construct()  {
    }
}
