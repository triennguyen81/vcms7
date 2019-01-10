<?php
/**
 * Class VSPosTargetWeekdaysModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosTargetWeekdaysModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'pos_target_weekdays';
     protected $_primaryKey     = 'pos_target_weekdays_id';
     protected $_fieldPrefix    = 'pos_target_weekdays_';

     public function loadByTarget(VSPosTargetEntity $target) {
         $data = $this->first(array(), array(
             $this->_fieldPrefix.'target_id' => $target->getId()
         ));

         $weekdaysTarget = $this->parseEntity($data);
         $target->setWeekdaysTarget($weekdaysTarget);

         return $weekdaysTarget;
     }

     /**
      * Load weekdays target to list of targets.
      * @param  array  $targets
      * @return array - List of VSEntity (weekdays target object).
      */
     public function loadByTargets($targets = array()) {
         if(empty($targets)) return array();

         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'target_id IN ('.VSString::implode(',', VSArray::keys($targets)).')';
         $data = $this->query($sql);

         $weekdaysTargets = array();
         foreach($data as $row) {
             $weekdaysTarget = $this->parseEntity($row);
             $targets[$row[$this->_fieldPrefix.'target_id']]->setWeekdaysTarget($weekdaysTarget);
             $weekdaysTargets[$weekdaysTarget->getId()] = $weekdaysTarget;
         }

         return $weekdaysTargets;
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


     /**
     * GetItem
     * @param  integer $itemId
     * @param boolean $reload reload item (query db) or get it from cache
     * @return object return Entity object
     */

    public function getAll($active = false)
    {
        $elements = array();
         $data     = $this->getPagingData($elements);
         $exercises = $this->parseEntities($data);
         return $exercises;
    }
}
