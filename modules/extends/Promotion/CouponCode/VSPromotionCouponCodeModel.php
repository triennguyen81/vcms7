<?php
/**
 * Class VSPromotionCouponCodeModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'promotion_coupon_codes';
    protected $_primaryKey = 'promotion_coupon_codes_id';
    protected $_fieldPrefix    = 'promotion_coupon_codes_';

    protected $_tableObject = TABLE_PREFIX . 'promotion_coupon_codes_objects';
    protected $_objectPrefix = 'promotion_coupon_codes_objects_';

    protected $_tableProduct = TABLE_PREFIX . 'products';
    protected $_productPrefix = 'products_';

    protected $_tableUser = TABLE_PREFIX . 'users';
    protected $_userPrefix = 'users_';

    protected $_tableLimit = TABLE_PREFIX.'promotion_coupon_code_limit';
    protected $_limitPrefix = 'promotion_coupon_code_limit_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function editLimit($couponCodeId = 0, $limit = 0) {
        if(empty($couponCodeId)) {
            throw new VSException(__METHOD__." - Coupon code id is empty");
        }

        $result = $this->update(array(
            $this->_limitPrefix.'limit' => $limit
        ), array(
            $this->_limitPrefix.'code_id' => $couponCodeId
        ), '', $this->_tableLimit);

        if($result === false) {
            throw new VSException(__METHOD__." - Error while updating limit for public coupon code");
        }

        if($result != 0) return;

        $result = $this->insert(array(
            $this->_limitPrefix.'code_id' => $couponCodeId,
            $this->_limitPrefix.'limit' => $limit
        ), $this->_tableLimit);

        if($result === false) {
            throw new VSException(__METHOD__." - Error while updating limit for public coupon code");
        }
    }

    /**
     * Just overwrite method of VSModel::getItem().
     * @param  integer $itemId
     * @param  boolean $reload
     * @return VSPromotionCouponCodeEntity
     */
    public function getItem($itemId = 0, $reload = false) {
        $item = parent::getItem($itemId, $reload);

        $data = $this->get(array(),array(
            $this->_limitPrefix.'code_id' => $item->getId()
        ), '', $this->_tableLimit);

        if(empty($data)) return $item;
        $limitData = current($data);
        $item->setLimit($limitData['limit']);

        return $item;
    }

    /**
     * Load coupon code to list of promotions.
     * @param  array  $promotions
     * @return array - List or loaded coupon codes.
     */
    public function getForPromotions($promotions = array()) {
        $promotionIds = array();
        foreach($promotions as $promotion) {
            if(!$promotion instanceof VSPromotionEntity
            || $promotion->getType() != VSPromotionType::COUPON_CODE) continue;

            $promotionIds[] = $promotion->getId();
        }

        if(empty($promotionIds)) return;

        $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."promotion_id IN (".VSString::implode(",",$promotionIds).")";
        $data = $this->query($sql);

        $couponCodes = array();
        foreach($data as $row) {
            $couponCode = $this->parseEntity($row);
            $promotions[$couponCode->getPromotionId()]->setCouponCode($couponCode);
            $couponCodes[$couponCode->getId()] = $couponCode;
        }

        return $couponCodes;
    }

    public function getForPromotion(VSPromotionEntity $promotion) {
        if($promotion->getType() != VSPromotionType::COUPON_CODE) return;

        $data = $this->get(array(),array(
            $this->_fieldPrefix."promotion_id" => $promotion->getId()
        ));

        $couponCode = $this->parseEntity(current($data));
        $promotion->setCouponCode($couponCode);
        $this->loadProducts($couponCode);

        if($couponCode->getType()==VSPromotionCouponCodeType::PRIVATE_CODE) {
            $this->loadUsers($couponCode);
            return $couponCode;
        }

        $data = $this->get(array(),array(
            $this->_limitPrefix.'code_id' => $couponCode->getId()
        ), '', $this->_tableLimit);

        if(empty($data)) return $couponCode;
        $limitData = current($data);
        $couponCode->setLimit($limitData[$this->_limitPrefix.'limit']);

        return $couponCode;
    }

    /**
     * Load products for a coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     */
    public function loadUsers(VSPromotionCouponCodeEntity $couponCode) {
        $sql = "SELECT u.* FROM ".$this->_tableUser." u ".
            "LEFT JOIN ".$this->_tableObject." cco ".
            "ON u.".$this->_userPrefix."id=cco.".$this->_objectPrefix."object_id ".
            "WHERE cco.".$this->_objectPrefix."code_id=? ".
            "AND cco.".$this->_objectPrefix."object_type=? ".
            "ORDER BY u.".$this->_userPrefix."first_name,u.".$this->_userPrefix."last_name";

        $data = $this->query($sql,array($couponCode->getId(),'User'));

        $modelUser = VSModel::getInstance()->load("User");
        foreach($data as $row) {
            $user = $modelUser->parseEntity($row);
            $couponCode->addUser($user);
        }
    }

    /**
     * Load products for a coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     */
    public function loadProducts(VSPromotionCouponCodeEntity $couponCode) {
        $sql = "SELECT p.* FROM ".$this->_tableProduct." p ".
            "LEFT JOIN ".$this->_tableObject." cco ".
            "ON p.".$this->_productPrefix."id=cco.".$this->_objectPrefix."object_id ".
            "WHERE cco.".$this->_objectPrefix."code_id=? ".
            "AND cco.".$this->_objectPrefix."object_type=?";

        $data = $this->query($sql,array($couponCode->getId(),'Product'));

        $modelProduct = VSModel::getInstance()->load("Product");
        foreach($data as $row) {
            $product = $modelProduct->parseEntity($row);
            $couponCode->addProduct($product);
        }
    }

    /**
     * Get coupon code by promotion id.
     * @param  integer $promotionId
     * @return VSPromotionCouponCodeEntity
     */
    public function getByPromotionId($promotionId = 0) {
        if(!is_numeric($promotionId)) return false;

        $data = $this->get(array(),array(
            $this->_fieldPrefix."promotion_id" => intval($promotionId)
        ));

        if(empty($data)) return false;

        $couponCode = $this->parseEntity(current($data));

        return $couponCode;
    }

    /**
     * Override method of parent. This method just add users and products.
     * @param  integer $id   - Coupon code id.
     * @param  array   $data - Data to edit.
     * @return VSPromotionCouponCodeEntity
     */
    public function edit($id = 0, $data = array()) {
        if(empty($data)) return;

        if(empty($id)) {
            throw new VSException(__METHOD__." - Id is empty to edit coupon code");
        }

        // Add linked products
        if(!empty($data['product_ids'])) {
            $this->addObjects($id,'Product',$data['product_ids']);
        }
        // Add linked users if coupon code type is once
        if($data['coupon_code_type'] == VSPromotionCouponCodeType::PRIVATE_CODE
        || !empty($data['user_ids'])) {
            $this->addObjects($id,'User',$data['user_ids']);
        }

        return $this->getItem($id);
    }

    /**
     * Add coupon code data.
     */
    public function add($data = array()) {
        if(empty($data)) return;

        if(empty($data['id'])) {
            throw new VSException(__METHOD__." - Promotion id is empty to add coupon code");
        }

        $data['promotion_id'] = $data['id'];
        $data['code'] = VSString::toUpper($data['coupon_code']);
        $data['type'] = $data['coupon_code_type'];

        $codeId = parent::add($data);
        // Add limit for coupon code
        $this->addLimit($codeId, $data);

        // Add linked products
        $this->addObjects($codeId,'Product',$data['product_ids']);
        // Add linked users if coupon code type is once
        if($data['coupon_code_type'] == VSPromotionCouponCodeType::PRIVATE_CODE) {
            $this->addObjects($codeId,'User',$data['user_ids']);
        }

        return $codeId;
    }

    /**
     * Add limit for public coupon code.
     * @param  integer $codeId - Id of coupon code.
     * @param  array   $data   - Posted form data.
     */
    public function addLimit($codeId = 0, $data = array()) {
        if(VSSetting::s('promotion_coupon_code_public_limit_quantity',0) == 0 || empty($codeId)
        || $data['type'] != VSPromotionCouponCodeType::PUBLIC_CODE) return;

        $limit = abs(intval($data['coupon_code_public_limit']));
        if($limit < 1) return;

        $data = array(
            $this->_limitPrefix."code_id" => $codeId,
            $this->_limitPrefix."limit" => $limit
        );

        $this->insert($data, $this->_tableLimit);
    }

    /**
     * Add objects or coupon code to database.
     * @param  integer $codeId
     * @param  mixed  $object
     * @param  array   $objectIds
     */
    public function addObjects($codeId = 0, $object = null, $objectIds = array()) {
        if(empty($object) || empty($objectIds)) {
            return;
        }

        if(empty($codeId)) {
            throw new VSException (__METHOD__." - Coupon code id is empty to add objects");
        }

        $moduleName = VSModule::parseModuleName($object);

        $data = array(
            $this->_objectPrefix."code_id" => $codeId,
            $this->_objectPrefix."object_type" => $moduleName,
        );
        foreach($objectIds as $id) {
            $data[$this->_objectPrefix."object_id"] = $id;
            $this->insert($data,$this->_tableObject);
        }
    }

    /**
     * Remove an object link to coupon code.
     * @param  integer $couponCodeId
     * @param  mixed  $object       - Instance of object to identify module name or string of module name.
     * @param  integer $objectId
     */
    public function removeObject($couponCodeId = 0, $object = null, $objectId = 0) {
        if(empty($couponCodeId) || empty($object)) {
            throw new VSException(__METHOD__." - Coupon code id or object is empty");
        }

        if(!is_object($object) && empty($objectId)) {
            throw new VSException(__METHOD__." - Object id is empty");
        }

        if(is_object($object) && empty($objectId)) $objectId = $object->getId();

        $objectName = VSModule::parseModuleName($object);
        $result = $this->massDelete(array(
            $this->_objectPrefix."object_type" => $objectName,
            $this->_objectPrefix."object_id" => $objectId,
            $this->_objectPrefix."code_id" => $couponCodeId
        ),$this->_tableObject);

        if($result === false) {
            throw new VSException(__METHOD__." - There was an error while deleting object");
        }
    }

    public function getAll()
    {
        $elements = array();

        $elements['order'] = $this->_fieldPrefix . 'id DESC';

        $data     = $this->getPaging($elements);

        $codes = array();
        foreach ($data as $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $codes[$item->getId()] = $item;
        }
        return $codes;
    }
}
