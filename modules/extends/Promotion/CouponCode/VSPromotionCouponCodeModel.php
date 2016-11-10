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

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function add($data = array()) {
        if(empty($data)) return;

        if(empty($data['promotions_id'])) {
            throw new VSException(__METHOD__." - Promotion id is empty to add coupon code");
        }

        $data[$this->_fieldPrefix.'promotion_id'] = $data['promotions_id'];
        $data[$this->_fieldPrefix.'code'] = VSString::toUpper($data['promotion_coupon_code']);

        $codeId = parent::add($data);
        $this->addObjects($codeId,'Product',$data['product_ids']);
        // Add linked user if coupon code type is once
        if($data['promotion_coupon_codes_type'] == VSPromotionCouponCodeType::ONCE) {
            $this->addObjects($codeId,'User',$data['user_ids']);
        }

        return $codeId;
    }

    public function addObjects($codeId = 0, $object = null, $objectIds = array()) {
        if(empty($codeId) || empty($object) || empty($objectIds)) {
            return;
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
