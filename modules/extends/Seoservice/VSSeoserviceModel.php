<?php
/**
 * Class VSSeoserviceModel
 * @category Module
 * @package Seoserivce
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSSeoserviceModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'seo_clients';
     protected $_primaryKey     = 'seo_clients_id';
     protected $_fieldPrefix    = 'seo_clients_';

     public $admin = null;

     /**
      * Quickly create a client by name.
      * @param  string $name
      */
     public function addByName($name = "") {
         $data['creator_id'] = $this->admin->getId();
         $data['name'] = $name;

         $id = parent::add($data);

         $client = $this->getItem($id);

         return $client;
     }

     public function add($data = array()) {
         $this->start();
         parent::setNoCommit();

         $creatorId = VSAdmin::getInstance()->getAuthenticatedAdmin()->getId();
         $data['creator_id'] = $creatorId;
         $clientId = parent::add($data);
         // First make address clean
         $modelSeoWebsite = VSModel::getInstance()->load($this,"Website");
         foreach($data['website'] as $key => $website) {
             $website['domain'] = VSString::replace(trim($website['domain'],"/"),"http://");
             $website['client_id'] = $clientId;
             $website['creator_id'] = $creatorId;
             $modelSeoWebsite->add($website);
         }

         $this->end();

         return $clientId;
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
         $this->admin = VSAdmin::getInstance()->getAuthenticatedAdmin();
     }

     public function getAll()
     {
         $elements = array();
         $elements['pagesize'] = 15;

         if(!$this->admin->isRoot() && !$this->admin->hasPermission('seoservice/quotation/all')) {
             $elements['where'] = array(
                 $this->_fieldPrefix.'creator_id' => $this->admin->getId()
             );
         }

         $data     = $this->getPaging($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
