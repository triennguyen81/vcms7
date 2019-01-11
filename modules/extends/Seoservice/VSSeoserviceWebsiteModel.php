<?php
/**
 * Class VSSeoserviceWebsiteModel
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSSeoserviceWebsiteModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'seo_websites';
     protected $_primaryKey     = 'seo_websites_id';
     protected $_fieldPrefix    = 'seo_websites_';
     //protected $_multipleCategory = true;

     /**
      * Transfer all websites of a user to new owner.
      * @param  VSAdminEntity      $owner  - Current owner to transfer his/her websites.
      * @param  VSAdminEntity      $receiver  - New owner to transfer to.
      * @return boolean
      */
     public function massTransfer(VSAdminEntity $owner, VSAdminEntity $receiver) {
         // Update owner of all website of this client
         $sql = 'UPDATE '.$this->_tableName.'
             SET '.$this->_fieldPrefix.'owner_id = ?
             WHERE '.$this->_fieldPrefix.'owner_id = ?';
         $result = $this->query($sql, [$receiver->getId(), $owner->getId()]);

         if(false === $result) {
             throw new VSException(
                 'Có lỗi xảy ra trong quá trình chuyển quyền sở hữu cho các website',
                 'seoservice_client_transfer_website_fail'
             );
         }

         return true;
     }

     public function has($domain = "") {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'domain' => $domain
         ));

         if(empty($data)) return false;

         return $this->parseEntity(current($data));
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

     public function getAll($active = false)
     {
         $elements = array();
         if ($active) {
             $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
         }
         $elements['where'] = $where;
         $elements['pagesize'] = 15;

         $data     = $this->getPagingData($elements);
         $items = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);
             $items[$item->getId()] = $item;
         }

         $this->_items = array_merge($items, $this->_items);

         return $items;
     }
}
