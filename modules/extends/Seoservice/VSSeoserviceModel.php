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

     protected $_tableKeywordPrice = TABLE_PREFIX.'seo_keyword_prices';
     protected $_keywordPricePrefix = 'seo_keyword_prices_';

     protected $_tableWebsite = TABLE_PREFIX.'seo_websites';
     protected $_websitePrefix = 'seo_websites_';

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

     public function getSimpleList() {
         $elements = array();
         $elements['pagesize'] = 15;

         if(!$this->admin->isRoot() && !$this->admin->hasPermission('seoservice/client/all')) {
             $elements['where'] = array(
                 $this->_fieldPrefix.'creator_id' => $this->admin->getId()
             );
         }

         $data     = $this->getPaging($elements);
         $clients = $this->parseEntities($data);

         return $clients;
     }

     public function getAll($filters = array())
     {
         $sql = "SELECT w.last_website_id, w.last_quotation_time, MAX(w.".$this->_websitePrefix."id) AS last_website_id, SUM(w.total_quotation) AS total_quotation, COUNT(w.".$this->_websitePrefix."id) AS total_website, cl.*
                    FROM ".$this->_tableName." cl
                LEFT JOIN (SELECT kp1.last_website_id, kp1.last_quotation_time, kp.total_quotation, tw.".$this->_websitePrefix."client_id, tw.".$this->_websitePrefix."id
                    FROM ".$this->_tableWebsite." tw
		                    LEFT JOIN (SELECT MAX(tkp.".$this->_keywordPricePrefix."time) AS total_quotation, tkp.*
                                FROM ".$this->_tableKeywordPrice." tkp
				                GROUP BY ".$this->_keywordPricePrefix."website_id) kp
                            ON tw.".$this->_websitePrefix."id=kp.".$this->_keywordPricePrefix."website_id
                            LEFT JOIN (SELECT tkp1.".$this->_keywordPricePrefix."website_id AS last_website_id, tkp1.".$this->_keywordPricePrefix."time AS last_quotation_time
                                	FROM (SELECT * FROM ".$this->_tableKeywordPrice."
                                ORDER BY ".$this->_keywordPricePrefix."time DESC) tkp1
                                GROUP BY tkp1.".$this->_keywordPricePrefix."website_id) kp1
                            ON tw.".$this->_websitePrefix."id=kp1.last_website_id
			                ORDER BY kp1.last_website_id DESC) w
	            ON w.".$this->_websitePrefix."client_id=cl.".$this->_primaryKey;

         $condition = array();
         if(!$this->admin->isRoot() && !$this->admin->hasPermission('seoservice/client/all')) {
             $condition[] = "cl.".$this->_fieldPrefix."creator_id=".$this->admin->getId();
         }
         elseif(!empty($filters['creator_id'])) {
             $condition[] = "cl.".$this->_fieldPrefix."creator_id=".$filters['creator_id'];
         }

         if(!empty($condition)) {
             $sql .= " WHERE ".VSString::implode(" AND ",$condition);
         }

         $sql .= " GROUP BY cl.".$this->_primaryKey." ORDER BY cl.".$this->_primaryKey." DESC";
         $data = $this->getPagingByCustomSQL($sql, null, true);

         $clients = array();
         foreach ($data as $row) {
             $client = $this->parseEntity($row);
             $clients[$client->getId()] = $client;
         }

         return $clients;
     }
}
