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
	private $__objectIds = array();
	private $__products = array();
	private $__users = array();
	private $__usedUserIds = array();

	public function hasUsedByUserId($userId = 0) {
		if(in_array($userId,$this->__usedUserIds)) return true;

		return false;
	}

	public function addUsedUserId($userId = 0) {
		$this->__usedUserIds[] = $userId;
	}

	public function users() {
		return $this->__users;
	}

	public function promotion() {
		return $this->firstParent();
	}

	public function products() {
		return $this->__products;
	}

	public function addUser(VSUserEntity $user) {
		$this->__users[$user->getId()] = $user;
		$this->addObjectId('User',$user->getId());
	}

	public function addProduct(VSProductEntity $product) {
		$this->__products[$product->getId()] = $product;
		$this->addObjectId('Product',$product->getId());
	}

	public function addObjectData($objectData = array()) {
		if(empty($objectData)) return;

		$this->__objectIds = $objectData;
	}

	public function objectIds() {
		return $this->__objectIds;
	}

	public function hasObjectId($type = "", $id = 0) {
		if(empty($type) || empty($id) || empty($this->__objectIds[$type])
		|| !in_array($id, $this->__objectIds[$type])) return false;

		return true;
	}

	public function addObjectId($type = "", $id = 0) {
		if(empty($type) || empty($id)) {
			return;
		}

		$this->__objectIds[$type][] = intval($id);
	}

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
