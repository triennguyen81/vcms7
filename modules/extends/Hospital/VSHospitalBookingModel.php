<?php
/**
 * Class VSHospitalBookingModel
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1
 */

class VSHospitalBookingModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'hospital_bookings';
     protected $_primaryKey     = 'hospital_bookings_id';
     protected $_fieldPrefix    = 'hospital_bookings_';

     const NOT_VIEW          = 0;
     const VIEWED            = 1;
     const REPLIED           = 2;

     public function countByStatus($status = self::NOT_VIEW)
     {
         $status = intval($status);
         $select = 'COUNT(' . $this->_primaryKey . ') as total';
         $groupBy = '';
         $hasVirtual = false;
         if($this->_entity->hasField('virtual')) {
             $select .= ', '.$this->_fieldPrefix.'virtual';
             $groupBy = ' GROUP BY '.$this->_fieldPrefix.'virtual';
             $hasVirtual = true;
         }

         $sql    = 'SELECT '.$select.' FROM ' . $this->_tableName . '
             WHERE ' . $this->_fieldPrefix . 'status = '.$status.$groupBy;

         $data = $this->query($sql);

         $result = [];
         foreach($data as $row) {
             $virtualModule = 'hospitalbooking';
             if($hasVirtual) $virtualModule = $row[$this->_fieldPrefix.'virtual'];

             $result[$virtualModule] = $row['total'];
         }

         return $result;
     }

     public function getItem($bookingId = 0, $reload = false) {
         $booking = parent::getItem($bookingId, $reload);

         if(!empty($booking->getDepartmentId())) {
             try {
                 $modelLabel = VSModel::load('Label');
                 $department = $modelLabel->getItem($booking->getDepartmentId());
                 $booking->setDeparment($department);
             }
             catch(VSException $e) {}
         }

         return $booking;
     }

     public function add($data = []) {
         $modelLabel = VSModel::load('Label');

         if(!empty($data['department_id'])) {
             try {
                 $department = $modelLabel->getItem($data['department_id']);
                 $data['department_title'] = $department->getTitle();
             }
             catch(VSException $e) {}
         }

         return parent::add($data);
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

     public function getAll($filters = [])
     {
         $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
         if (!empty($filters['limit'])) {
             $limit = $filters['limit'];
         }

         $isSearch = false;
         $sql      = 'SELECT b.* FROM ' . $this->_tableName . ' b ';
         /**
          * Determine condition
          */
         $conditions   = [];
         if (!empty($filters['user_id'])) {
             $conditions[] = 'b.' . $this->_fieldPrefix . 'user_id=' . intval($filters['user_id']);
         }

         /**
          * For sorting
          */
         $order = '';
         if ($isSearch === false) {
             // Default sorting
             $orderSetting = 'created_at';
             $order = 'ORDER BY b.' . $this->_fieldPrefix . $orderSetting . ' DESC';
             if (isset($filters['sort'])) {
                 $filters['sort'] = VSArray::removeNull($filters['sort']);
             }

             if (!empty($filters['sort'])) {
                 $order = 'ORDER BY ' . $this->_buildSortQuery($filters['sort']);
             }
         }

         $paging = false;
         if (!empty($filters['paging'])) {
             $paging = $filters['paging'];
         }

         if(!empty($conditions)) $sql .= 'WHERE ' . VSString::implode(' AND ', $conditions);
         $sql .= ' '.$order;

         $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

         $bookings = $this->parseEntities($data);

         return $bookings;
     }
}
