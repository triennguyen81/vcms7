<?php
/**
 * Class VSShippingPublicModel
 * @area Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Shipping 1.0
 */

require_once VS_EXTEND_PATH . 'Product' . DS . 'VSProductPublicModel' . PHP_EXT;

class VSShippingPublicModel extends VSModelPublic
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'products';
    protected $_primaryKey     = 'products_id';
    protected $_fieldPrefix    = 'products_';

    protected $_tableShippingArea  = TABLE_PREFIX . 'shippings_areas';
    protected $_prefixShippingArea = 'shippings_areas_';

    /**
     * Calculate the shipping fee by area data.
     * @param  array  $data - Usually include ids of province, district, ward.
     * @return float - The shipping fee, -1 mean unidentified.
     */
    public function calculate($data = []) {
        if(empty($data)) return -1;

        $amount = $data['amount'];
        unset($data['amount']);

        $data = VSArray::removeNull($data);
        $shipping = VSArray::first($this->getByAreaIds($data));

        if(false === $shipping) {
            return -1;
        }

        $modelProduct   = VSModel::load('Product');
        $modelTierPrice = VSModel::load($modelProduct, 'TierPrice/');
        $modelTierPrice->loadByProduct($shipping);

        $modelCart = VSModel::load('Cart');
        $cart = $modelCart->get();
        $cart->applyShipping($shipping);
// var_dump($shipping->fee($cart->total()));
        return $shipping->fee($cart->total());
    }

    public function getByAreaIds($ids = [], $filters = []) {
        $ids = VSArray::removeEmpty($ids);
        if(empty($ids)) return [];

        $limit = 10;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
            unset($filters['limit']);
        }

        $sql = 'SELECT s.* FROM ' . $this->_tableName . ' s
            LEFT JOIN ' . $this->_tableShippingArea . ' sa
            ON sa.' . $this->_prefixShippingArea . 'shipping_id = s.' . $this->_primaryKey;

        $condition   = [];
        $condition[] = 's.' . $this->_fieldPrefix . 'status = 1
             AND s.' . $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguagePublic::getInstance()->getLanguage()->getCode()) . '
             AND sa.' . $this->_prefixShippingArea . 'area_id IN (' . VSString::trim(VSString::implode(',', $ids),',') . ')' . '
             AND s.' . $this->_fieldPrefix . 'visibility = ' . VSProductVisibility::NOT_INDIVIDUALLY;

        $sql .= ' WHERE ' . VSString::implode(' AND ', $condition) .' GROUP BY s.' . $this->_primaryKey;
        // Ordering
        $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'price';

        $data = $this->getPagingByCustomSQL($sql, $limit, false);
        if (empty($data)) {
            return [];
        }

        return $this->parseEntities($data);
    }

    /**
     * Get the shipping entity by user address.
     * @param  VSUserEntity $user
     * @return VSShipingEntity
     */
    public function getByUserAddress(VSUserEntity $user = null)
    {
        if (null === $user) {
            return null;
        }

        $areaIds = [$user->getWard(), $user->getDistrict(), $user->getProvince()];

        $shippings = $this->getByAreaIds($areaIds);
        if(empty($shippings)) return null;

        $shipping = VSArray::first($shippings);

        $modelProduct   = VSModel::load('Product');
        $modelTierPrice = VSModel::load($modelProduct, 'TierPrice/');
        $modelTierPrice->loadByProduct($shipping);

        return $shipping;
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
        // $elements = array();
        // $where    = array($this->_fieldPrefix . '' => );
        // if ($active) {
        //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        // }
        // $elements['where'] = $where;
        // $elements['pagesize'] = ;
        //
        // $data     = $this->getPaging($elements);
        // $items = array();
        // foreach ($data as $k => $v) {
        //     $item                     = clone $this->_entity->init($v);
        //     $items[$item->getId()] = $item;
        // }
        //
        // $this->_items = array_merge($items, $this->_items);
        //
        // return $items;
    }
}
