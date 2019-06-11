<?php

class VSProfilePublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'profiles';
     protected $_primaryKey     = 'profiles_id';
     protected $_fieldPrefix    = 'profiles_';
     protected $_multipleCategory = true;

     public $modelLanguage = null;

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

     public function getAll($filters = [])
     {
         $sql = 'SELECT * FROM '.$this->_tableName;

         $conditions = [];
         if (!empty($filters['name'])) {
             $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'first_name,'.$this->_fieldPrefix.'last_name)
                 AGAINST(' . $this->doQuote($filters['name']) . ' IN NATURAL LANGUAGE MODE)';
             $isSearch = true;
         }

         if(!empty($conditions)) $where = ' WHERE '.VSString::implode(' AND ', $conditions);
         $sql .= $where;

         $paging = false;
         if (!empty($filters['paging'])) {
             $paging = $filters['paging'];
         }

         $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
         if (!empty($filters['limit'])) {
             $limit = $filters['limit'];
         }

         $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
         $profiles = $this->parseEntities($data);

         return $profiles;
     }
}
