<?php
/**
 * Class VSMapModel
 * @category Module
 * @package Map
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Map 1.0
 */

require_once __DIR__.DS.'Type'.DS.'VSMap'.PHP_EXT;

class VSMapModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'maps';
     protected $_primaryKey     = 'maps_id';
     protected $_fieldPrefix    = 'maps_';
     //protected $_multipleCategory = true;

     public function getByLanguage(VSLanguageEntity $language) {
         $data = $this->get([],[
             $this->_fieldPrefix.'lang' => $language->getCode()
         ]);

         return $this->parseEntities($data);
     }

     public function add($data = array()) {
         $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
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

     public function getAll()
     {
         $elements = array();
         $elements['where'] = array(
             $this->_fieldPrefix.'lang' => VSLanguageBackend::getInstance()->getContentLanguage()->getCode()
         );

         $data     = $this->getPagingData($elements);
         $maps = $this->parseEntities($data);

         return $maps;
     }
}
