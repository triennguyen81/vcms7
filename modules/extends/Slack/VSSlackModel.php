<?php
/**
 * Class VSSlackModel
 * @category Module
 * @package Slack
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSlackModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'slack_accounts';
     protected $_primaryKey     = 'slack_accounts_id';
     protected $_fieldPrefix    = 'slack_accounts_';

     public function getByAdminId($adminId = "") {
         $data = $this->first(array(),array(
             $this->_fieldPrefix.'admin_id' => $adminId
         ));

         if(empty($data)) return false;

         return $this->parseEntity($data);
     }

     public function getByUserId($userId = "")  {
         $data = $this->first(array(),array(
             $this->_fieldPrefix.'user_id' => $userId
         ));

         if(empty($data)) return false;

         return $this->parseEntity($data);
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

     public function getAll()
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
