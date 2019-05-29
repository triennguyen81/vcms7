<?php
/**
 * Class VSSeoURLRemovalModel
 * @category Module
 * @package SEO
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSSeoURLRemovalModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'seo_remove_urls';
     protected $_primaryKey     = 'seo_remove_urls_id';
     protected $_fieldPrefix    = 'seo_remove_urls_';
     //protected $_multipleCategory = true;

     public function hasPath($path = '') {
         if(empty($path)) return false;

         return $this->count($this->_fieldPrefix.'path = '.$this->doQuote($path)) > 0;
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
         $data     = $this->getPagingData([
             'order' => $this->_primaryKey.' DESC'
         ]);

         return $this->parseEntities($data);
     }
}
