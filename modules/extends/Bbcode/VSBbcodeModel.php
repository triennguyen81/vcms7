<?php
/**
 * Class VSBbcodeModel
 * @category Module
 * @package Bbcode
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Bbcode 1.0
 */

class VSBbcodeModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'bbcodes';
     protected $_primaryKey     = 'bbcodes_id';
     protected $_fieldPrefix    = 'bbcodes_';

     /**
      * Check if BBcode existed.
      * @param  string  $bbcode   - BBcode to check.
      * @param  integer  $ignoreId - Id to ignore checking.
      * @return boolean
      */
     public function has($bbcode = '', $ignoreId = null) {
         $condition = $this->_fieldPrefix.'name = '.$this->doQuote($bbcode);
         if(null !== $ignoreId) {
             $condition .= ' AND '.$this->_primaryKey.' <> '.intval($ignoreId);
         }

         return $this->count($condition) > 0;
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
         $data     = $this->getPagingData();
         $bbcodes = $this->parseEntities($data);

         return $bbcodes;
     }
}
