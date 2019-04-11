<?php
/**
 * Class VSContactInformationModel
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Contact 1.2
 */

class VSContactInformationModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'contact_informations';
     protected $_primaryKey     = 'contact_informations_id';
     protected $_fieldPrefix    = 'contact_informations_';

     protected $_modelField = null;

     public function getItem($informationId = 0, $reload = false) {
         $information = parent::getItem($informationId, $reload);
         $this->_modelField->loadValues([ $information->getId() => $information ]);

         return $information;
     }

     public function add($data = [], $options = []) {
         $informationId = parent::add($data);
         $information = $this->getItem($informationId);

         $this->_modelField->addValues($information, $data['fields']);

         return $information;
     }

     public function edit($informationId = 0, $data = [], $options = []) {
         $information = parent::edit($informationId, $data);

         $this->_modelField->addValues($information, $data['fields']);

         return $information;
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

         $this->_modelField = VSModel::load($this, 'InformationField');
     }

     public function getAll($filters = [])
     {
         $sql = 'SELECT * FROM '.$this->_tableName;

         $conditions = [];
         if(isset($filters['status']))
         $conditions[] = $this->_fieldPrefix.'status = '.intval($filters['status']);

         $isSearch = false;
         /**
          * For sorting
          */
         $order = '';
         if (false === $isSearch) {
             // Default sorting
             $orderSetting = 'order';
             // if (!empty(VSRequest::vs(0))) {
             //     $orderSetting = VSSetting::s(VSRequest::vs(0) . '_order_by', 'published_at');
             // }

             $order = ' ORDER BY ' . $this->_fieldPrefix . $orderSetting . ' DESC';
             if (isset($filters['sort'])) {
                 $filters['sort'] = VSArray::removeNull($filters['sort']);
             }

             if (!empty($filters['sort'])) {
                 $order = ' ORDER BY ' . $this->_buildSortQuery($filters['sort']);
             }
         }

         if(!empty($conditions)) $where = ' WHERE '.VSString::implode($conditions, ' AND ');
         $sql .= $where.$order;

         $limit = 15;
         $paging = false;
         if (isset($filters['paging'])) {
             $paging = $filters['paging'];
         }

         $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
         $informations = $this->parseEntities($data);

         $this->_modelField->loadValues($informations);

         return $informations;
     }
}
