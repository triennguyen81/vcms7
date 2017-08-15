<?php
/**
 * Class ProfileModel
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Profile 1.0
 */

class VSProfileModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'profiles';
     protected $_primaryKey     = 'profiles_id';
     protected $_fieldPrefix    = 'profiles_';
     //protected $_multipleCategory = true;

     public function suggest($keyword = '', $ignoreIds = '', $limit = 30) {
         $condition = $this->_fieldPrefix.'first_name LIKE ('.$this->doQuote('%'.$keyword.'%').')
         OR '.$this->_fieldPrefix.'last_name LIKE ('.$this->doQuote('%'.$keyword.'%').')
         OR '.$this->_fieldPrefix.'email LIKE('.$this->doQuote('%'.$keyword.'%').')';

         if(!empty($ignoreIds)) {
             $condition = '('.$condition.') AND '.$this->_primaryKey.' NOT IN('.$ignoreIds.')';
         }

         $sql = 'SELECT * FROM '.$this->_tableName.' WHERE '.$condition.' LIMIT 0,'.$limit;
         $data = $this->query($sql);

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
        //  $data     = $this->getPaging($elements);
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
