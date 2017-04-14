<?php
/**
 * Class VSSeoPublicModel
 * @category Module
 * @package SEO
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSSeoPublicModel extends VSModelPublic {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'seo';
     protected $_primaryKey     = 'seo_id';
     protected $_fieldPrefix    = 'seo_';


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

    //  public function getAll($loadUsers = false)
    //  {
    //      $elements = array();
    //      $data     = $this->getPaging($elements);
     //
    //      $coinAccounts = array();
    //      $userIds = array();
    //      foreach($data as $row) {
    //          $coinAccount = $this->parseEntity($row);
    //          $coinAccounts[$coinAccount->getId()] = $coinAccount;
    //          $userIds[$coinAccount->getId()] = $coinAccount->getUserId();
    //      }
     //
    //      // Load users for coin acounts
    //      if($loadUsers) {
    //          $modelUser = VSModel::getInstance()->load("User");
    //          $users = $modelUser->getByIds($userIds);
     //
    //          foreach($userIds as $coinAccountId => $userId) {
    //              $coinAccounts[$coinAccountId]->addParent($users[$userId]);
    //          }
    //      }
     //
    //      return $coinAccounts;
    //  }
}
