<?php
/**
 * Class VSBbcodePublicModel
 * @category Module
 * @package Bbcode
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSBBcodePublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'bbcodes';
     protected $_primaryKey     = 'bbcodes_id';
     protected $_fieldPrefix    = 'bbcodes_';

     public function getForParsing($filters = array()) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'type' => 0
         ));

         $bbcodes = [];
         foreach($data as $row) {
             $bbcodes['['.$row[$this->_fieldPrefix.'name'].']'] = $row[$this->_fieldPrefix.'content'];
         }

         return $bbcodes;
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
}
