<?php
/**
 * Class VSAccountingTransactionCategoryModel
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Accounting 1.0
 */

class VSAccountingTransactionCategoryModel extends VSBinaryTree {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'accounting_transaction_categories';
     protected $_primaryKey     = 'accounting_transaction_categories_id';
     protected $_fieldPrefix    = 'accounting_transaction_categories_';
     protected $_keyField       = 'key';
     protected $_useLanguageRoot = false;

     protected $_tableAccountingCategory = TABLE_PREFIX.'accountings_transaction_categories';
     protected $_accountingCategoryPrefix = 'accountings_transaction_categories_';

     protected $_tableTransaction = TABLE_PREFIX.'accounting_transactions';
     protected $_prefixTransaction = 'accounting_transactions_';

     /**
      * Get category specified value (id or title).
      * If category name does not existed, create it.
      * @param  string $value
      * @return VSAccountingTransactionCategoryEntity
      */
     public function getByValue($value = '') {
         if (is_numeric($value)) return $this->getItem($value);
         // User may input a string
         $category = $this->getByTitle($value);
         if (false === $category) {
             $category = $this->appendChild(null, array(
                 'title' => $value
             ));
         }

         return $category;
     }
     /**
      * Perform deleteing transaction category.
      * This method will move all transactions in deleted category to new specified destination.
      * @param  VSAccountingTransactionCategoryEntity $category    - Category want to delete.
      * @param  VSAccountingTransactionCategoryEntity $destination - Destination category want to move all deleted transaction to.
      * @return boolean
      * @throws VSException
      */
     public function doDelete(VSAccountingTransactionCategoryEntity $category, VSAccountingTransactionCategoryEntity $destination) {
         // First moving all transaction in category want to delete to new one
         $sql = 'UPDATE '.$this->_tableTransaction.'
            SET '.$this->_prefixTransaction.'category_id = ?
            WHERE '.$this->_prefixTransaction.'category_id = ?';

         $resultMoving = $this->query($sql, array($destination->getId(), $category->getId()));
         if(false === $resultMoving) {
             throw new VSException(
                 'Có lỗi xảy ra trong quá trình chuyển giao dịch qua hạng mục mới',
                 'accounting_category_delete_moving_error'
             );
         }

         // Now just delete the requested category
         return $this->remove($category->getId());
     }

     public function getByAccounting(VSAccountingEntity $accounting, $transactionType = null) {
         if(!empty($transactionType) && !VSArray::hasKey($transactionType, VSAccountingTransactionType::TYPE)) {
             throw new VSException(__METHOD__.' - Transaction type is illegal to get categories');
         }

         $filterField = 'is_income';
         if($transactionType == VSAccountingTransactionType::WITHDRAW) {
             $filterField = 'is_outcome';
         }

         $sql = 'SELECT * FROM '.$this->_tableName.' tc
            LEFT JOIN '.$this->_tableAccountingCategory.' ac
            ON ac.'.$this->_accountingCategoryPrefix.'category_id = tc.'.$this->_primaryKey;

        $conditions = [];
        $conditions[] = 'ac.'.$this->_accountingCategoryPrefix.'accounting_id = '.$accounting->getId();
        if(!empty($transactionType)) {
            $conditions[] = 'ac.'.$this->_accountingCategoryPrefix.$filterField.' = 1';
        }

        $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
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
      * Suggest transaction category.
      * @param  string  $keyword
      * @param  integer $limit   [description]
      * @return array   - List of VSAccountingTransactionCategoryEntity
      */
     public function suggest($keyword = '', $limit = 30) {
         if(empty(trim($keyword))) return array();

         $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'title LIKE '.$this->doQuote('%'.$keyword.'%').'
            LIMIT 0,'.intval($limit);
         $data = $this->query($sql);

         $categories = $this->parseEntities($data);

         return $categories;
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

     public function getAll() {
         $categories = $this->getLevels();

         VSArray::shift($categories);

         return $categories;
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
}
