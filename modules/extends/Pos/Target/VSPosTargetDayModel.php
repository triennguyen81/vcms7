<?php
/**
 * Class VSPosTargetDayModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosTargetDayModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'pos_target_days';
     protected $_primaryKey     = 'pos_target_days_id';
     protected $_fieldPrefix    = 'pos_target_days_';
     //protected $_multipleCategory = true;

     public function has($targetId = 0, $date = '') {
         $data = $this->first(array(), array(
             $this->_fieldPrefix.'target_id' => $targetId,
             $this->_fieldPrefix.'date' => $date
         ));

         if(empty($data)) return false;

         return $this->parseEntity($data);
     }

     public function add($data = array()) {
         if(empty($data['target_id'])) {
             throw new VSException(
                 'Không xác định được sản phẩm chỉ tiêu để cập nhật',
                 'add_target_day_target_id_empty'
             );
         }

         if(empty($data['quantity'])) return;

         $targetDay = $this->has($data['target_id'], $data['date']);
         if(false === $targetDay) {
             $data['creator_id'] = $this->_getCreatorId();
             return parent::add($data);
         }

         return parent::edit($targetDay->getId(), $data);
     }

     public function loadByTarget(VSPosTargetEntity $target, VSDateTimeRange $dateRange) {
         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'target_id = '.$target->getId().'
            AND ('.$this->_fieldPrefix.'date BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d')).'
            AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d')).')';
         $data = $this->query($sql);

         $dayTargets = array();
         foreach($data as $row) {
             $dayTarget = $this->parseEntity($row);
             $target->addDayTarget($dayTarget);
             $dayTargets[$dayTarget->getId()] = $dayTarget;
         }

         return $dayTargets;
     }

     public function loadByTargets($targets = array(), VSDateTimeRange $dateRange = null) {
         if(empty($targets) || null === $dateRange) return array();

         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'target_id IN ('.VSString::implode(',', VSArray::keys($targets)).')
            AND ('.$this->_fieldPrefix.'date BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d')).'
            AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d')).')';
         $data = $this->query($sql);

         $dayTargets = array();
         foreach($data as $row) {
             $dayTarget = $this->parseEntity($row);
             $targets[$row[$this->_fieldPrefix.'target_id']]->addDayTarget($dayTarget);
             $dayTargets[$dayTarget->getId()] = $dayTarget;
         }

         return $dayTargets;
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
