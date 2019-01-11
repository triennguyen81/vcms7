<?php
/**
 * Class VSPromotionQuantityModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionQuantityPublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'promotions_quantities';
    protected $_primaryKey     = 'promotions_quantities_id';
    protected $_fieldPrefix    = 'promotions_quantities_';
    //protected $_multipleCategory = true;

    /**
     * Get quantity configuration object by promotions.
     * @param array $promotion - List of VSPromotionEntity
     * @return array VSPromotionQuantityEntity
     */
    public function getForPromotions($promotions = array())
    {
        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "promotion_id IN (" . VSString::implode(", ", VSArray::keys($promotions)) . ")";
        $data = $this->query($sql);

        if (empty($data)) {
            return false;
        }

        $items = array();
        foreach ($data as $row) {
            $item = $this->parseEntity($row);
            $promotions[$item->getPromotionId()]->setTypeEntity($item);
            $items[$item->getId()] = $item;
        }

        $this->_items += $items;

        return $items;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll($active = false)
    {
        //  $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
        //
        //  $data     = $this->getPagingData($elements);
        //  $items = array();
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
        //
        //  $this->_items = array_merge($items, $this->_items);
        //
        //  return $items;
    }

    /**
     * Get quantity configuration object by promotion.
     * @param  VSPromotionEntity $promotion
     * @return VSPromotionQuantityEntity
     */
    public function getByPromotion(VSPromotionEntity $promotion)
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'promotion_id' => $promotion->getId(),
        ));

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity(current($data));
    }
}
