<?php
/**
 * Class VSPosTargetModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosTargetModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'pos_targets';
     protected $_primaryKey     = 'pos_targets_id';
     protected $_fieldPrefix    = 'pos_targets_';

     protected $modelTargetWeekdays = null;

     /**
      * Get target by pos.
      * @param  VSPosEntity $pos
      * @return VSPosTargetEntity
      */
     public function getByPos(VSPosEntity $pos) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'pos_id' => $pos->getId()
         ));

         $targets = $this->parseEntities($data);
         $this->modelTargetWeekdays->loadByTargets($targets);

         return $targets;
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
         $this->modelTargetWeekdays = VSModel::getInstance()->load($this,'TargetWeekdays');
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

    public function removeItem($posId = 0) {
        if(empty($posId)) {
            throw new VSException(__METHOD__.' - pos id is empty');
        }
        $sqlString = 'DELETE FROM ' . $this->_tableName . ' WHERE ' . $this->_fieldPrefix .'pos_id=?';
            $arr_value = array($posId);

        $result = $this->query($sqlString, $arr_value);
        if($result===false) {
            throw new VSException(__METHOD__.' - Remove pos error');
        }
        return true;
    }
}
