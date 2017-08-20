<?php
/**
 * Class VSAccountingTransactionCategoryModel
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Accounting 1.0
 */

class VSAccountingTransactionCategoryModel extends VSBinaryTree {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'accounting_transaction_categories';
     protected $_primaryKey     = 'accounting_transaction_categories_id';
     protected $_fieldPrefix    = 'accounting_transaction_categories_';
     protected $_keyField    = 'accounting_transaction_categories_key';
     protected $_useLanguageRoot = false;

     /**
      * Get a category by its key.
      * @param  string $key
      * @return VSAccountingTransactionCategoryEntity
      */
     public function getByKey($key = '') {
         if(empty($key)) {
             throw new VSException(__METHOD__.' - Key is empty');
         }

         $data = $this->get(array(),array(
             $this->_fieldPrefix.'key' => $key
         ));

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
