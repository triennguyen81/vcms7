<?php
/**
 * Class VSAccountingTransactionModel
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Accounting 1.0
 */

class VSAccountingTransactionModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'accounting_transactions';
     protected $_primaryKey     = 'accounting_transactions_id';
     protected $_fieldPrefix    = 'accounting_transactions_';

     public $modelReceipt = null;

     public function getItem($transactionId = 0, $reload = false) {
         $transaction = parent::getItem($transactionId);
         // Get category
         if(!empty($transaction->getCategoryId())) {
             $transactionCategory = $this->modelCategory->getItem($transaction->getCategoryId());
             $transaction->setCategory($transactionCategory);
         }

         return $transaction;
     }

     /**
      * Overwrite method of parent.
      * @param  array $data
      * @return integer - Id of added object.
      */
     public function add($data = array()) {
         if(!empty($data['person_id'])) {
             try {
                 $modelProfile = VSModel::getInstance()->load('Profile');
                 $person = $modelProfile->getItem($data['person_id']);
                 $data['person_first_name'] = $person->getFirstName();
                 $data['person_last_name'] = $person->getLastName();
             } catch(VSException $e) {}
         }

         if(!empty($data['user_id'])) {
             try {
                 $modelAdmin = VSModel::getInstance()->load('Admin');
                 $admin = $modelAdmin->getItem($data['user_id']);
                 $data['user_first_name'] = $admin->getFirstName();
                 $data['user_last_name'] = $admin->getLastName();
             } catch(VSException $e) {}
         }

         $transactionId = parent::add($data);

         if(!empty($data['receipt'])) {
             $data['receipt']['transaction_id'] = $transactionId;
             $receiptId = $this->modelReceipt->add($data['receipt']);
         }

         return $transactionId;
     }

     /**
      * Get last transaction of an account.
      * @param  VSAccountingEntity $accounting
      * @return VSAccountingTransactionEntity
      */
     public function getLastByAccounting(VSAccountingEntity $accounting) {
         $data = $this->get(array(),array(
             $this->_fieldPrefix.'accounting_id' => $accounting->getId()
         ),'ORDER BY '.$this->_primaryKey.' DESC');

         if(empty($data)) return false;

         return $this->parseEntity(VSArray::first($data));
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
         $this->modelReceipt = VSModel::getInstance()->load($this,'TransactionReceipt');
         $this->modelCategory = VSModel::getInstance()->load($this,'TransactionCategory');
     }

     public function getAll($active = false)
     {
        //  $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPaging($elements);
        //  $items = array();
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
