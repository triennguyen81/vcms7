<?php
/**
 * Class VSProfileLanguageModel
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.1, Profile 1.0.1
 */

class VSProfileLanguageModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'profile_languages';
     protected $_primaryKey     = 'profile_languages_id';
     protected $_fieldPrefix    = 'profile_languages_';

     public $modelLanguage = null;

     public function removeFromProfile($languageId, VSProfileEntity $profile) {
         return $this->massDelete([
             $this->_fieldPrefix.'profile_id' => $profile->getId(),
             $this->_fieldPrefix.'language_id' => $languageId
         ]);
     }

     public function getByProfileId($profileId = 0) {
         $data = $this->get([], [
             $this->_fieldPrefix.'profile_id' => $profileId
         ]);

         if(empty($data)) return [];

         $languageIds = [];
         foreach($data as $row) {
             $languageIds[] = $row[$this->_fieldPrefix.'language_id'];
         }

         return $this->modelLanguage->getByIds($languageIds);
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

         $this->modelLanguage = VSModel::load('Language');
     }

     public function getAll($active = false)
     {
         // $elements = array();
         // $where    = array($this->_fieldPrefix . '' => );
         // if ($active) {
         //     $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         // }
         // $elements['where'] = $where;
         // $elements['pagesize'] = ;
         //
         // $data     = $this->getPagingData($elements);
         // $items = array();
         // foreach ($data as $k => $v) {
         //     $item                     = clone $this->_entity->init($v);
         //     $items[$item->getId()] = $item;
         // }
         //
         // $this->_items = array_merge($items, $this->_items);
         //
         // return $items;
     }
}
