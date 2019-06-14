<?php
/**
 * Class ProfileModel
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Profile 1.0
 */

class VSProfileModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'profiles';
     protected $_primaryKey     = 'profiles_id';
     protected $_fieldPrefix    = 'profiles_';

     public $modelLanguage = null;

     public function loadByAdmins($admins = []) {
         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'admin_id IN ('.VSString::implode(',', VSArray::parseInt( VSArray::keys($admins))).')';
         $data = $this->query($sql);

         if(empty($data)) return [];

         $profiles = [];
         foreach($data as $row) {
             $profile = $this->parseEntity($row);
             $admins[$profile->getAdminId()]->setProfile($profile);
             $profiles[$profile->getId()] = $profile;
         }

         return $profiles;
     }

     public function loadByAdmin(VSAdminEntity $admin) {
         $data = $this->first([], [
             $this->_fieldPrefix.'admin_id' => $admin->getId()
         ]);

         if(empty($data)) return null;

         $profile = $this->parseEntity($data);
         $admin->setProfile($profile);

         return $profile;
     }

     public function getItem($itemId = 0, $reload = false) {
         $profile = parent::getItem($itemId, $reload);
         $profile->addLanguages($this->modelLanguage->getByProfileId($profile->getId()));

         return $profile;
     }

     public function edit($profileId = 0, $data = []) {
         $profile = parent::edit($profileId, $data);

         $languages = $this->modelLanguage->getByProfileId($profile->getId());
         $languageIds = VSArray::keys($languages);//ddd($languages,$languageIds, $data['languages']);
         foreach($data['languages'] as $languageId) {
             if(in_array($languageId, $languageIds)) continue;

             $dataLanguage = [
                 'profile_id' => $profile->getId(),
                 'language_id' => $languageId
             ];

             $this->modelLanguage->add($dataLanguage);
         }

         foreach($languageIds as $languageId) {
             if(in_array($languageId, $data['languages'])) continue;
             $this->modelLanguage->removeFromProfile($languageId, $profile);
         }

         return $profile;
     }

     public function add($data = []) {
         $profileId = parent::add($data);
         foreach($data['languages'] as $languageId) {
             $dataLanguage = [
                 'profile_id' => $profileId,
                 'language_id' => $languageId
             ];

             $this->modelLanguage->add($dataLanguage);
         }

         return $profileId;
     }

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

         $this->modelLanguage = VSModel::load($this,'Language');
     }

     public function getAll($active = false)
     {
        //  $elements = [];
        //  $where    = [$this->_fieldPrefix . '' => ];
        //  if ($active) {
        //      $where = array_merge($where, [$this->_fieldPrefix . 'status' => 1]);
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPagingData($elements);
        //  $items = [];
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
