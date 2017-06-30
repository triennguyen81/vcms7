<?php
/**
 * Class VSCoinModel
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCoinModel extends VSModelBackend {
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
     public function addAccount(VSUserEntity $user) {
         if($this->hasAccount($user)) return;

         $data = array(
             'user_id' => $user->getId(),
             'status' => 1,
             'amount' => 0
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
     public function getByUser(VSUserEntity $user) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'user_id' => $user->getId()
         ));

         if(empty($data)) {
            throw new VSException(
                "Không xác định được thông tin tài khoản của người dùng %s",
                'coin_unidentify_user_account', $user->getName()
            );
         }

         return $this->parseEntity(current($data));
     }

     /**
      * Add coin amount by order.
      * @param  VSOrderEntity $order
      * @param  VSUserEntity  $user
      */
     public function addByOrder(VSOrderEntity $order, VSUserEntity $user) {
         // Starting transaction
         $this->start();
         parent::setNoCommit();

         // Get user account
         try {
             $account = $this->getByUser($user);
         }
         catch(VSException $e) {
             // If there is no account of this user, creating it
             $account = $this->addAccount($user);
         }

         // If coin has been already added, ignore process
         // Just in case admin keep changing status
         if($this->__modelLog->hasOrder($order)) {
             return $account;
         }

         // Calculate coin amount
         // Get promotion
         $promotion = null;
         if(VSModule::checkInstall('Promotion')) {
             $modelPromotion = VSModel::getInstance()->load('Promotion');
             $promotions = $modelPromotion->getActiveCoinPromotionsByTime(VSDatetime::create()->toDateTimeString());
             if(!empty($promotions)) $promotion = current($promotions);
         }

         $coinAmount = intval(ceil($order->calculateOrderCoinEarning($this->__valueToCoin, $promotion)));

         // Update coin account
         $account->addAmount($coinAmount);
         $data = $this->parseData($account);
         parent::edit($account->getId(),$data);
         // Get coin using of order
         $modelCoinUsing = VSModel::getInstance()->load($this,"CoinUsing");
         $coinUsing = $modelCoinUsing->getByOrderId($order->getId());
         if(!empty($coinUsing)) $this->__modelLog->addByOrder($order,$user,$account,$coinAmount,$coinUsing->getAmount());

         $this->end();

         return $account;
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

         $this->__modelLog = VSModel::getInstance()->load($this,"CoinLog");
         $this->__valueToCoin = VSSetting::s('coin_value_to_coin','10000');
         $this->__coinToValue = VSSetting::s('coin_to_value','5');
     }

     public function getAll($filters = array())
     {
         $elements = array();
         if(isset($filters['sort'])) {
             $elements['order'] = $this->_buildSortQuery($filters['sort']);
         }
         
         $data     = $this->getPaging($elements);

         $coinAccounts = array();
         $userIds = array();
         foreach($data as $row) {
             $coinAccount = $this->parseEntity($row);
             $coinAccounts[$coinAccount->getId()] = $coinAccount;
             $userIds[$coinAccount->getId()] = $coinAccount->getUserId();
         }

         // Load users for coin acounts
         if(isset($filters['load_users']) && true === $filters['load_users']) {
             $modelUser = VSModel::getInstance()->load("User");
             $users = $modelUser->getByIds($userIds);

             foreach($userIds as $coinAccountId => $userId) {
                 $coinAccounts[$coinAccountId]->addParent($users[$userId]);
             }
         }

         return $coinAccounts;
     }
}
