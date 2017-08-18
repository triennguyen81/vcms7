<?php
/**
 * Class VSAccountingModel
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Accounting 1.0
 */

class VSAccountingModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'accountings';
     protected $_primaryKey     = 'accountings_id';
     protected $_fieldPrefix    = 'accountings_';

     public $modelTransaction = null;

     public function addOrder(VSAccountingEntity $accounting, VSOrderEntity $order) {
         // Add transaction
         $stringTime = $order->getCreatedAt();
         $date = VSDateTime::createFromFormat('Y-m-d H:i:s', $stringTime);

         $lastTransaction = $this->modelTransaction->getLastByAccounting($accounting);
         if(false === $lastTransaction) $transactioNumber = 1;
         else $transactionNumber = $lastTransaction->getNumber()+1;

         $language = VSLanguageBackend::getInstance();
         $description = sprintf($language->t(
             'accounting_add_transaction_by_order_description',
             'Bán hàng theo đơn hàng số %s'), $order->getCode()
         );

         $balance = $accounting->getBalance()+$order->getTotal();
         $transactionId = $this->modelTransaction->add(array(
             'accounting_id' => $accounting->getId(),
             'date' => $date->format('Y-m-d'),
             'number' => $transactionNumber,
             'description' => $description,
             'deposit' => $order->getTotal(),
             'balance' => $balance
         ));

         $this->modelTransactionReceipt->add(array(
             'transaction_id' => $transactionId,
             'code' => $order->getCode(),
             'date' => $date->format('Y-m-d'),
             'object_type' => 'Order',
             'object_id' => $order->getId()
         ));

         $this->edit($accounting->getId(), array(
            'balance' => $balance
         ));
     }

     public function add($data = array()) {
         // If no currency id passed, get default
         if(empty($data['currency_id'])) {
             $modelCurrency = VSModel::getInstance()->load('Currency');
             $currency = $modelCurrency->getDefault();
             $data['currency_id'] = $currency->getId();
         }

         return parent::add($data);
     }

     /**
      * Check if an object has already have default account.
      * @param  mixed  $object      - String object name or instance of object.
      * @param  integer $objectId   - Id of object. Can leave it null if $object is an instance of object.
      * @return boolean             - FALSE not existed, otherwise return VSAccountingEntity.
      */
     public function hasDefaultOfObject($object = null, $objectId = 0) {
         $accounts = $this->hasObject($object, $objectId, true);
         if(false === $accounts) return false;

         return VSArray::first($accounts);
     }

     /**
      * Check if an object has already have account.
      * @param  mixed  $object      - String of object name or instance of object.
      * @param  integer $objectId   - Id of object. Can leave it null if $object is an instance of object.
      * @param  boolean $isDefault  - Check for default account only.
      * @return array - FALSE not existed, otherwise return list of VSAccountingEntity.
      */
     public function hasObject($object = null, $objectId = 0, $isDefault = false) {
         if(is_object($object)) $objectId = $object->getId();
         if(empty($object) || empty($objectId))
            throw new VSException(__METHOD__.' - Object is empty');

         $objectType = VSModule::parseName($object);

         $conditions = array(
             $this->_fieldPrefix.'object_type' => $objectType,
             $this->_fieldPrefix.'object_id' => $objectId
         );

         if($isDefault) $conditions[$this->_fieldPrefix.'is_default'] = 1;

         $data = $this->get(array(), $conditions);
         if(empty($data)) return false;

         return $this->parseEntities($data);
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

         $this->modelTransaction = VSModel::getInstance()->load($this,'Transaction');
         $this->modelTransactionReceipt = VSModel::getInstance()->load($this,'TransactionReceipt');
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
