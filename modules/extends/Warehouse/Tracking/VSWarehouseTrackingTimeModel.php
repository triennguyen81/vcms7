<?php
/**
 * Class VSWarehouseTrackingTimeModel
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSWarehouseTrackingTimeModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'warehouse_tracking_times';
    protected $_primaryKey     = 'warehouse_tracking_times_id';
    protected $_fieldPrefix    = 'warehouse_tracking_times_';

    protected $_tableTrackingItem  = TABLE_PREFIX . 'warehouse_tracking_items';
    protected $_prefixTrackingItem = 'warehouse_tracking_items_';

    protected $_tableTracking  = TABLE_PREFIX . 'warehouse_trackings';
    protected $_prefixTracking = 'warehouse_trackings_';

    public $modelTrackingItem = null;

    public function lock(VSWarehouseEntity $warehouse = null) {
        $sql = 'UPDATE '.$this->_tableName.'
           SET '.$this->_fieldPrefix.'locked = ?';

        $params[] = 1;
        $subText = $this->lang->t('warehouse_all_warehouse', 'Tất cả kho hàng');
        if(null !== $warehouse) {
            $sql .= ' WHERE '.$this->_fieldPrefix.'warehouse_id = ?';
            $params[] = $warehouse->getId();
            $subText = $this->lang->t('warehouse_title','Cửa hàng').' '.$warehouse->getTitle();
        }

        $result = $this->query($sql, $params);
        if(false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình khoá dữ liệu <b>%s</b>',
                'warehouse_lock_error', $subText
            );
        }
    }

    /**
     * Check if a tracking time has item by tracking time id.
     * @param  integer $trackingTimeId
     * @return boolean
     */
    public function hasItemById($trackingTimeId = 0) {
        return $this->count(
            $this->_prefixTrackingItem.'tracking_time_id = '.intval($trackingTimeId), $this->_tableTrackingItem
        ) > 0;
    }

    public function getStatisticByDateRange(VSDateTimeRange $dateRange, VSWarehouseEntity $warehouse = null)
    {
        $subConditions = [];

        $subConditions[] = '(tt.' . $this->_fieldPrefix . 'date
             BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format('Y-m-d')) . '
             AND ' . $this->doQuote($dateRange->getEndDate()->format('Y-m-d')) . ')';

        if (null !== $warehouse) {
            $subConditions[] = 'tt.' . $this->_fieldPrefix . 'warehouse_id = ' . $warehouse->getId();
        }

        $sql = 'SELECT tt.*, ti.*,t.* FROM ' . $this->_tableName . ' tt
         	LEFT JOIN ' . $this->_tableTrackingItem . ' ti
         		ON ti.' . $this->_prefixTrackingItem . 'tracking_time_id=tt.' . $this->_primaryKey . '
            LEFT JOIN ' . $this->_tableTracking . ' t
                ON t.' . $this->_prefixTracking . 'id = ti.' . $this->_prefixTrackingItem . 'tracking_id
         	WHERE ' . VSString::implode(' AND ', $subConditions) . '
            ORDER BY tt.' . $this->_fieldPrefix . 'date';
        $data = $this->query($sql);

        $statistic     = VSWarehouseStatistic::getInstance();
        $modelTracking = VSModel::load($this, 'Tracking');

        $unitIds       = [];
        $trackings     = [];
        $trackingTimes = [];
        foreach ($data as $row) {
            $trackingTime = $this->parseEntity($row);
            $trackingItem = $this->modelTrackingItem->parseEntity($row);
            $tracking     = $modelTracking->parseEntity($row);

            $trackingItem->setTracking($tracking);
            $trackingTime->addTrackingItem($trackingItem);

            $trackingTimes[$trackingTime->getId()] = $trackingTime;
            $trackings[$tracking->getId()]         = $tracking;

            $unitIds[] = $tracking->getUnitId();
        }

        $statistic->addTrackingTimes($trackingTimes);

        // Load unit for tracking
        $modelProduct     = VSModel::load('Product');
        $modelProductUnit = VSModel::load($modelProduct, 'Unit');

        $units = $modelProductUnit->getByIds($unitIds);
        foreach ($trackings as $tracking) {
            if (!isset($units[$tracking->getUnitId()])) {
                continue;
            }

            $tracking->setUnit($units[$tracking->getUnitId()]);
        }

        return $statistic;
    }

    public function loadByTracking(VSWarehouseTrackingEntity $tracking, $dateRange = null)
    {
        $sql = 'SELECT * FROM ' . $this->_tableTrackingItem . ' ti
             LEFT JOIN ' . $this->_tableName . ' tt
                 ON tt.' . $this->_primaryKey . ' = ti.' . $this->_prefixTrackingItem . 'tracking_time_id
             WHERE ti.' . $this->_prefixTrackingItem . 'tracking_id = ' . $tracking->getId() . '
             AND (tt.' . $this->_fieldPrefix . 'date
                 BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format(VSDateTime::DB_DATE)) . '
                 AND ' . $this->doQuote($dateRange->getEndDate()->format(VSDateTime::DB_DATE)) . ')
             ORDER BY tt.' . $this->_fieldPrefix . 'date, tt.' . $this->_fieldPrefix . 'created_at';
        $data = $this->query($sql);

        $trackingTimes = array();
        foreach ($data as $row) {
            $trackingTime = $this->parseEntity($row);
            $trackingItem = $this->modelTrackingItem->parseEntity($row);
            $trackingItem->setTracking($tracking);
            $trackingTime->addTrackingItem($trackingItem);
            $trackingTimes[$trackingTime->getId()] = $trackingTime;
        }

        return $trackingTimes;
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
        $this->_entity           = VSEntity::getInstance()->load($this);
        $this->modelTrackingItem = VSModel::load($this, 'TrackingItem');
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
