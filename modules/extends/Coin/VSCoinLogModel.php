<?php
/**
 * Class VSCoinLogModel
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCoinLogModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'coin_logs';
     protected $_primaryKey     = 'coin_logs_id';
     protected $_fieldPrefix    = 'coin_logs_';

     protected $_tableOrder = TABLE_PREFIX."orders";
     protected $_orderPrefix = "orders_";

     //protected $_multipleCategory = true;

     public function getByUser(VSUserEntity $user, $filters = array(), $limit = 25) {
         $sql = "SELECT cl.*,o.* FROM ".$this->_tableName." cl ".
            "LEFT JOIN ".$this->_tableOrder." o ".
            "ON cl.".$this->_fieldPrefix."order_id=o.".$this->_orderPrefix."id ";

         $condition = array();
         $condition[] = "cl.".$this->_fieldPrefix."user_id=".$user->getId();
         if(!empty($filters['order_from'])) {
             $condition[] = "o.".$this->_orderPrefix."created_at>=".$this->doQuote($filters['order_from']);
         }

         if(!empty($filters['order_to'])) {
             $condition[] = "o.".$this->_orderPrefix."created_at<=".$this->doQuote($filters['order_to']);
         }

         $sql .= "WHERE ".VSString::implode(" AND ", $condition).
            " ORDER BY cl.".$this->_fieldPrefix."created_at DESC";

        if(empty($limit)) $limit = VSSetting::s('coin_log_limit',25);

        $data = $this->getPagingByCustomSQL($sql,$limit);
        $modelOrder = VSModel::getInstance()->load("Order");

        $logs = array();
        foreach($data as $row) {
            $log = $this->parseEntity($row);
            $order = $modelOrder->parseEntity($row);
            $log->setOrder($order);
            $logs[$log->getId()] = $log;
        }

        $this->_items += $logs;

        return $logs;
     }

     public function hasOrder(VSOrderEntity $order) {
         $result = $this->count($this->_fieldPrefix."order_id = ".$order->getId());
         if(intval($result) < 1) return false;

         return true;
     }

     public function addByOrder(VSOrderEntity $order, VSUserEntity $user, VSCoinEntity $account, $income = 0, $outcome = 0) {
         $lang = VSLanguageBackend::getInstance();

         $message = sprintf(
            $lang->t('coin_earn_by_order',"%s tích luỹ %d xu và sử dụng %d xu với giao dịch #%d"),
            $user->getName(), $income, $outcome, $order->getId()
            );

         $data = array(
             $this->_fieldPrefix.'user_id' => $user->getId(),
             $this->_fieldPrefix.'order_id' => $order->getId(),
             $this->_fieldPrefix.'income' => $income,
             $this->_fieldPrefix.'outcome' => $outcome,
             $this->_fieldPrefix.'balance' => $account->getAmount(),
             $this->_fieldPrefix.'message' => $message

         );

         parent::setNoCommit();
         return parent::add($data);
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
