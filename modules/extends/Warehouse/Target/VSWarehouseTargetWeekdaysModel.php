<?php
/**
 * Class VSWarehouseTargetWeekdaysModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.5, Warehouse 1.1
 */

class VSWarehouseTargetWeekdaysModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'warehouse_target_weekdays';
    protected $_primaryKey     = 'warehouse_target_weekdays_id';
    protected $_fieldPrefix    = 'warehouse_target_weekdays_';

    /**
     * Saving new targets.
     * @param  array  $data
     */
    public function massSave(VSWarehouseEntity $warehouse, $data = array())
    {
        $userId        = $this->_getCreatorId();
        $modelProduct  = VSModel::load('Product');
        $modelTracking = VSModel::load('Warehouse', 'Tracking/');
        foreach ($data['product_ids'] as $key => $productId) {
            if (empty($productId)) {
                continue;
            }

            // Get product
            try {
                $product = $modelProduct->getItem($productId);
                if (empty($data['units'][$key])) {
                    VSAlert::setError(VSString::format(
                        $this->lang->t('warehouse_save_target_no_unit', 'Bạn chưa chọn đơn vị tính cho nguyên liệu <b>%s</b>'),
                        $product->getTitle()
                    ));
                    continue;
                }

                $unitId     = $modelProduct->getUnitId($data['units'][$key]);
                $trackingId = $modelTracking->add(array(
                    'creator_id'    => $userId,
                    'warehouse_id'  => $warehouse->getId(),
                    'product_id'    => $product->getId(),
                    'product_title' => $product->getTitle(),
                    'product_sku'   => $product->getSku(),
                    'unit_id'       => $unitId,
                    'inventory'     => 0, // Initial inventory should be zero
                    'status'        => 1,
                ));

                // Add target
                $this->add(array(
                    'creator_id'  => $userId,
                    'tracking_id' => $trackingId,
                    'monday'      => $data['monday'][$key],
                    'tuesday'     => $data['tuesday'][$key],
                    'wednesday'   => $data['wednesday'][$key],
                    'thursday'    => $data['thursday'][$key],
                    'friday'      => $data['friday'][$key],
                    'saturday'    => $data['saturday'][$key],
                    'sunday'      => $data['sunday'][$key],
                ));
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                continue;
            }
        }
    }

    /**
     * Load weekdays target by a warehouse tracking.
     * @param  VSWarehouseTrackingEntity $tracking
     * @return VSWarehouseTargetWeekdaysEntity
     */
    public function loadByTracking(VSWarehouseTrackingEntity $tracking) {
        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'tracking_id = '.$tracking->getId();
        $data = $this->query($sql);

        if(empty($data)) return false;

        $weekdaysTarget = $this->parseEntity(VSArray::first($data));
        $tracking->setWeekdaysTarget($weekdaysTarget);

        return $weekdaysTarget;
    }

    /**
     * Load weekdays target to list of warehouse trackings.
     * @param  array  $trackings
     * @return array - List of VSEntity (weekdays target object).
     */
    public function loadByTrackings($trackings = array())
    {
        if (empty($trackings)) {
            return array();
        }

        $sql = 'SELECT * FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'tracking_id IN (' . VSString::implode(',', VSArray::keys($trackings)) . ')';
        $data = $this->query($sql);

        $weekdaysTargets = array();
        foreach ($data as $row) {
            $weekdaysTarget = $this->parseEntity($row);
            $trackings[$row[$this->_fieldPrefix . 'tracking_id']]->setWeekdaysTarget($weekdaysTarget);
            $weekdaysTargets[$weekdaysTarget->getId()] = $weekdaysTarget;
        }

        return $weekdaysTargets;
    }

    /**
     * Overwrite method of VSModelBackend::add().
     * @param  array $data
     * @return integer - Id of added target.
     */
    public function add($data = array())
    {
        $data['creator_id'] = $this->_getCreatorId();

        return parent::add($data);
    }

    /**
     * Get weekdays target by warehouse tracking.
     * @param  VSWarehouseTrackingEntity $tracking
     * @return VSEntity - Warehouse target weekdays item.
     */
    public function getByTracking(VSWarehouseTrackingEntity $tracking)
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'tracking_id' => $tracking->getId(),
        ));

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity(VSArray::first($data));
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
}
