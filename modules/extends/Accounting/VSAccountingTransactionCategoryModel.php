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

     protected $_tableAccountingCategory = TABLE_PREFIX.'accountings_transaction_categories';
     protected $_accountingCategoryPrefix = 'accountings_transaction_categories_';

     public function getByAccounting(VSAccountingEntity $accounting, $transactionType = null) {
         if(!VSArray::hasKey($transactionType, VSAccountingTransactionType::TYPE)) {
             throw new VSException(__METHOD__.' - Transaction type is illegal to get categories');
         }

         $filterField = 'is_income';
         if($transactionType == VSAccountingTransactionType::WITHDRAW) {
             $filterField = 'is_outcome';
         }

         $sql = 'SELECT * FROM '.$this->_tableName.' tc
            LEFT JOIN '.$this->_tableAccountingCategory.' ac
            ON ac.'.$this->_accountingCategoryPrefix.'category_id = tc.'.$this->_primaryKey.'
            WHERE ac.'.$this->_accountingCategoryPrefix.'accounting_id = '.$accounting->getId().'
            AND ac.'.$this->_accountingCategoryPrefix.$filterField.' = 1';
        $data = $this->query($sql);
        
        $categories = $this->parseEntities($data);

        return $categories;
     }

     public function getByTitle($title = '') {
         $data = $this->first(array(),array(
             $this->_fieldPrefix.'title' => $title
         ));

         if(empty($data)) return false;

         return $this->parseEntity($data);
     }

     /**
      * Load transaction categories of an accounting account together with transaction type.
      * @param  VSAccountingEntity  - $accounting
      * @param  integer             - $transactionType. @see: VSAccountingTransactionType
      * @return array               - List of VSAccountingTransactionCategoryEntity
      */
     public function suggestByAccounting(VSAccountingEntity $accounting, $transactionType = 0, $keyword = '') {
         if(!VSArray::hasKey($transactionType, VSAccountingTransactionType::TYPE)) {
             throw new VSException(__METHOD__.' - Using undefined transaction type.
             Please refer or define more type in Accounting/Type/VSTransaction.php');
         }

         $sql = 'SELECT tc.* FROM '.$this->_tableName.' tc
            LEFT JOIN '.$this->_tableAccountingCategory.' ac
            ON ac.'.$this->_accountingCategoryPrefix.'category_id=tc.'.$this->_primaryKey.'
            WHERE tc.'.$this->_fieldPrefix.'title LIKE '.$this->doQuote('%'.$keyword.'%').'
            AND ac.'.$this->_accountingCategoryPrefix.'accounting_id='.$accounting->getId();
         $data = $this->query($sql);

         $categories = $this->parseEntities($data);

         return $categories;
     }

     public function addToAccounting($categoryId = 0, $accountingId = 0, $isIncome = false, $isOutcome = false) {
         if(empty($categoryId) || empty($accountingId)) {
             throw new VSException(__METHOD__.' - Category id or accounting id is empty');
         }

         $data = array(
             $this->_accountingCategoryPrefix.'accounting_id' => $accountingId,
             $this->_accountingCategoryPrefix.'category_id' => $categoryId,
             $this->_accountingCategoryPrefix.'is_income' => $isIncome?1:0,
             $this->_accountingCategoryPrefix.'is_outcome' => $isOutcome?1:0,
         );

         $result = $this->insert($data, $this->_tableAccountingCategory);

         if(false === $result) {
             throw new VSException(__METHOD__.' - There is an error while adding category to accounting');
         }
     }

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
