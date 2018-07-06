<?php
/**
 * Class VSCoinModel
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSCoinPublicModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'coins';
     protected $_primaryKey     = 'coins_id';
     protected $_fieldPrefix    = 'coins_';

     private $__valueToCoin = 10000;
     private $__coinToValue = 5;

     private $__modelLog = null;

     //protected $_multipleCategory = true;

     public function hasAccount(VSUserEntity $user) {
         $result = $this->count($this->_fieldPrefix."user_id = ".$user->getId());
         if(intval($result) < 1) return false;

         return true;
     }

     /**
      * Add new coin account.
      * @param  VSUserEntity $user
      * @return VSCoinEntity
      */
     public function addAccount(VSUserEntity $user, $initAmount = 0) {
         if($this->hasAccount($user)) return;

         $data = array(
             'user_id' => $user->getId(),
             'status' => 1,
             'amount' => intval(VSSetting::s('coin_init_amount',0))
         );

         $accountId = parent::add($data);
         $account = $this->getItem($accountId);

         return $account;
     }

     /**
      * Get coin account by user.
      * @param  VSUserEntity $user
      * @return VSCoinEntity
      */
     public function getByUser(VSUserEntity $user = null) {
         if(null === $user) return null;

         $data = $this->get(array(),array(
             $this->_fieldPrefix.'user_id' => $user->getId()
         ));

         if(empty($data)) return null;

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

         $this->__modelLog = VSModel::load($this,"CoinLog");
         $this->__valueToCoin = VSSetting::s('coin_value_to_coin','10000');
         $this->__coinToValue = VSSetting::s('coin_to_value','5');
     }
}
