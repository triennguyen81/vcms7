<?php
/**
 * Class VSPromotionModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS.'Type'.DS.'VSLoader.php';

class VSPromotionModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'promotions';
    protected $_primaryKey = 'promotions_id';
    protected $_fieldPrefix    = 'promotions_';
    protected $_objectTableName    = TABLE_PREFIX . 'promotions_objects';
    protected $_objectFieldPrefix  = 'promotions_objects_';
    protected $_codeObjectTableName    = TABLE_PREFIX . 'codes_objects';
    protected $_codeObjectFieldPrefix  = 'codes_objects_';
    protected $_promotions = array();

    private $__modelCouponCode = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPromotionEntity');
        $this->__modelCouponCode = VSModel::getInstance()->load($this,"CouponCode/");
    }

    public function getItem($id = 0, $reload = false) {
        $promotion = parent::getItem($id,$reload);
        if($promotion->getType()==VSPromotionType::COUPON_CODE) {
            $this->__modelCouponCode->loadForPromotion($promotion);
        }

        return $promotion;
    }

    public function getAll()
    {
        $elements = array();

        $elements['order'] = $this->_fieldPrefix . 'created_at DESC';

        $data     = $this->getPaging($elements);

        $promotions = array();
        foreach ($data as $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $promotions[$item->getId()] = $item;
        }
        return $promotions;
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     * @return integer - Promotion id.
     */
    public function add($data = array())
    {
        $this->start();
        parent::setNoCommit();
        $promotionId = parent::add($data);
        $data[$this->_primaryKey] = $promotionId;

        if($data[$this->_fieldPrefix.'type'] == VSPromotionType::COUPON_CODE) {
            $this->__modelCouponCode->add($data);
        }

        $this->end();

        return $promotionId;
    }
}
