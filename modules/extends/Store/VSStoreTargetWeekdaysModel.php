<?php
/**
 * Class VSStoreTargetWeekdaysModel
 * @category Module
 * @package Store
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
 */

class VSStoreTargetWeekdaysModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'store_target_weekdays';
     protected $_primaryKey     = 'store_target_weekdays_id';
     protected $_fieldPrefix    = 'store_target_weekdays_';

     public function getByTarget(VSStoreTargetEntity $target) {
         $data = $this->get(array(), array(
             $this->_fieldPrefix.'target_id' => $target->getId()
         ));

         return $this->parseEntities($data);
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
         $data     = $this->getPaging($elements);
         $exercises = $this->parseEntities($data);
         return $exercises;
    }
}
