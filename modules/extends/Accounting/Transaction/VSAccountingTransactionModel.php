<?php
/**
 * Class VSAccountingTransactionModel
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Accounting 1.0
 */

class VSAccountingTransactionModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'accounting_transactions';
     protected $_primaryKey     = 'accounting_transactions_id';
     protected $_fieldPrefix    = 'accounting_transactions_';

     protected $_tableAccounting = TABLE_PREFIX.'accountings';
     protected $_prefixAccounting = 'accountings_';

     protected $_tableReceipt = TABLE_PREFIX.'accounting_transaction_receipts';
     protected $_prefixReceipt = 'accounting_transaction_receipts_';

     protected $_tableCategory = TABLE_PREFIX.'accounting_transaction_categories';
     protected $_prefixCategory = 'accounting_transaction_categories_';

     protected $_tableAccountingCategory = TABLE_PREFIX.'accountings_transaction_categories';
     protected $_prefixAccountingCategory = 'accountings_transaction_categories_';

     public $modelCategory = null;
     public $modelReceipt = null;
     public $modelAdmin = null;
     public $modelProfile = null;
     public $admin = null;

     public function lock(VSAccountingEntity $accounting = null) {
         $sql = 'UPDATE '.$this->_tableName.'
            SET '.$this->_fieldPrefix.'locked = ?';

         $params[] = 1;
         $subText = $this->lang->t('accounting_all_account', 'Tất cả sổ quỹ');
         if(null !== $accounting) {
             $sql .= ' WHERE '.$this->_fieldPrefix.'accounting_id = ?';
             $params[] = $accounting->getId();
             $subText = $this->lang->t('accounting_title','Sổ quỹ').' '.$accounting->getTitle();
         }

         $result = $this->query($sql, $params);
         if(false === $result) {
             throw new VSException(
                 'Có lỗi xảy ra trong quá trình khoá dữ liệu <b>%s</b>',
                 'accounting_lock_error', $subText
             );
         }
     }

     public function getOperatingCostByDateRange(VSDateTimeRange $dateRange, VSAccountingEntity $accounting = null) {
         $joins = array();
         $conditions = array();

         if(null !== $accounting) {
             $joins[] = 'LEFT JOIN '.$this->_tableAccounting.' a
             	ON a.'.$this->_prefixAccounting.'id = t.'.$this->_fieldPrefix.'accounting_id';
             $conditions[] = 'a.'.$this->_prefixAccounting.'id = '.$accounting->getId();
         }
         elseif(VSModule::checkInstall('Pos')
         && !$this->admin->hasPermission('pos/owner')) {
             $modelPos = VSModel::load('Pos');
             $posIds = $modelPos->getIdsByUser($this->admin);

             if(empty($posIds)) return array();

             $joins[] = 'LEFT JOIN '.$this->_tableAccounting.' a
                ON a.'.$this->_prefixAccounting.'id = t.'.$this->_fieldPrefix.'accounting_id';

             $conditions[] = 'a.'.$this->_prefixAccounting.'object_type = '.$this->doQuote('Pos').'
                AND a.'.$this->_prefixAccounting.'object_id IN ('.VSString::implode(',', $posIds).')';
         }

         $joins[] = 'LEFT JOIN '.$this->_tableCategory.' tc
             ON tc.'.$this->_prefixCategory.'id = t.'.$this->_fieldPrefix.'category_id';

         $conditions[] = 't.'.$this->_fieldPrefix.'withdraw IS NOT NULL
            AND tc.'.$this->_prefixCategory.'is_operating = 1
            AND (t.'.$this->_fieldPrefix.'date
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d')).'
                AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d')).')';



         $sql = 'SELECT SUM(t.'.$this->_fieldPrefix.'withdraw) AS total_withdraw, t.* FROM '.$this->_tableName.' t
            '.VSString::implode(' ', $joins).'
            WHERE '.VSString::implode(' AND ', $conditions).'
            GROUP BY t.'.$this->_fieldPrefix.'date
            ORDER BY t.'.$this->_fieldPrefix.'date';
         $data = $this->query($sql);

         $transactions = array();
         foreach($data as $row) {
             // Replace column value
             $row[$this->_fieldPrefix.'withdraw'] = $row['total_withdraw'];
             $transaction = $this->parseEntity($row);
             $transactions[$transaction->getId()] = $transaction;
         }

         return $transactions;
     }

     /**
      * Get transaction of an accounting's account.
      * @param  VSAccountingEntity $accounting
      * @return array - List of transactions in account.
      */
     public function getByAccounting(VSAccountingEntity $accounting, VSDateTimeRange $dateRange = null, $filters = array()) {
         $conditions = array();
         $conditions[] = 't.'.$this->_fieldPrefix.'accounting_id = '.$accounting->getId();
         // For date range filter
         if(null === $dateRange) {
             $conditions[] = '(t.'.$this->_fieldPrefix.'date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE())';
         }
         else {
             $conditions[] = '(t.'.$this->_fieldPrefix.'date
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d')).'
                AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d')).')';
         }

         // For transaction type filter
         if(!empty($filters['transaction_type'])) {
             if($filters['transaction_type'] == VSAccountingTransactionType::DEPOSIT) {
                 $conditions[] = 't.'.$this->_fieldPrefix.'deposit IS NOT NULL';
             }
             else $conditions[] = 't.'.$this->_fieldPrefix.'withdraw IS NOT NULL';
         }
         // Category filter
         if(!empty($filters['category_id'])) {
             $conditions[] = 't.'.$this->_fieldPrefix.'category_id = '.intval($filters['category_id']);
         }

         if(!$this->admin->hasPermission('pos/owner')) {
             $conditions[] = 'tr.'.$this->_prefixReceipt.'object_type != '.$this->doQuote('Order');
         }

         $sql = 'SELECT * FROM '.$this->_tableName.' t
            LEFT JOIN '.$this->_tableReceipt.' tr
            ON tr.'.$this->_prefixReceipt.'transaction_id=t.'.$this->_primaryKey.'
            LEFT JOIN '.$this->_tableCategory.' tc
            ON tc.'.$this->_prefixCategory.'id=t.'.$this->_fieldPrefix.'category_id
            WHERE '.VSString::implode(' AND ', $conditions).'
            ORDER BY t.'.$this->_fieldPrefix.'date, t.'.$this->_fieldPrefix.'created_at';
        $data = $this->query($sql);

        $transactions = array();
        foreach($data as $row) {
            $transaction = $this->parseEntity($row);

            if(!empty($row[$this->_prefixReceipt.'id'])) {
                $receipt = $this->modelReceipt->parseEntity($row);
                $transaction->setReceipt($receipt);
            }

            if(!empty($row[$this->_prefixCategory.'id'])) {
                $category = $this->modelCategory->parseEntity($row);
                $transaction->setCategory($category);
            }

            $transactions[$transaction->getId()] = $transaction;
        }

        $accounting->addTransactions($transactions);

        return $transactions;
     }

     /**
      * Overwrite method of parent.
      * @param  integer $transactionId
      * @param  boolean $reload
      * @return VSAccountingTransactionEntity
      */
     public function getItem($transactionId = 0, $reload = false) {
         try {
             $transaction = parent::getItem($transactionId);
             // Get category
             if(!empty($transaction->getCategoryId())) {
                 $transactionCategory = $this->modelCategory->getItem($transaction->getCategoryId());
                 $transaction->setCategory($transactionCategory);
             }

             if(!empty($transaction->getPersonId())) {
                 $person = $this->modelProfile->getItem($transaction->getPersonId());
                 $transaction->setPerson($person);
             }

             $this->modelReceipt->loadByTransaction($transaction);
         }
         catch(VSException $e) {
             throw new VSAccountingTransactionException($e->message());
         }

         return $transaction;
     }

     public function balanceTransactions(VSAccountingTransactionEntity $transaction, $balanceValue = 0) {
         $sql = 'UPDATE '.$this->_tableName.' SET
            '.$this->_fieldPrefix.'balance = '.$this->_fieldPrefix.'balance + (?)
            WHERE '.$this->_fieldPrefix.'date >= ?
            AND '.$this->_fieldPrefix.'number > ?
            AND '.$this->_fieldPrefix.'accounting_id = ?';

         $result = $this->query($sql, array(
             intval($balanceValue), $transaction->getDate(),
             $transaction->getNumber(), $transaction->getAccountingId()
         ));

         if(false === $result) {
             throw new VSException(
                 'Có lỗi xảy ra trong quá trình cập nhật các giao dịch',
                 'accounting_balance_transaction_error'
             );
         }
     }

     /**
      * Edit transaction. Overwrite of VSModelBackend::edit().
      * @param  integer $transactionId
      * @param  array   $data
      * @return VSAccountingTransactionEntity
      */
     public function edit($transactionId = 0, $data = array()) {
         if(!empty($data['person_id'])) {
             try {
                 $person = $this->modelProfile->getItem($data['person_id']);
                 $data['person_first_name'] = $person->getFirstName();
                 $data['person_last_name'] = $person->getLastName();
             } catch(VSException $e) {}
         }

         $transaction = $this->getItem($transactionId);
         parent::edit($transactionId, $data);

         if(!empty($data['receipt'])) {
             $receipt = $this->modelReceipt->loadByTransaction($transaction);

             if(false === $receipt) {
                 $data['receipt']['transaction_id'] = $transaction->getId();
                 $receiptId = $this->modelReceipt->add($data['receipt']);
             }
             else {
                 if(empty($data['receipt']['code'])) {
                     $this->modelReceipt->remove($receipt->getId());
                     $transaction->removeReceipt();
                     VSAlert::setSuccess(VSString::format(
                         $this->lang->t('accounting_transaction_receipt_remove_success','Chứng từ với mã %s (#%d) đã được xoá khỏi giao dịch %s (#%d)'),
                         $receipt->getCode(), $receipt->getId(), $transaction->category()->getTitle(), $transaction->getId()
                     ));
                 }
                 else {
                     $this->modelReceipt->edit($receipt->getId(), $data['receipt']);
                 }
             }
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
                 $person = $this->modelProfile->getItem($data['person_id']);
                 $data['person_first_name'] = $person->getFirstName();
                 $data['person_last_name'] = $person->getLastName();
             } catch(VSException $e) {}
         }

         if(!empty($data['user_id'])) {
             try {
                 $admin = $this->modelAdmin->getItem($data['user_id']);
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
      * Overwrite method of parent.
      * @param  integer $transactionId
      * @return VSAccountingTransactionEntity
      */
     public function remove($transactionId = 0) {
         $transaction = $this->getItem($transactionId);
         parent::remove($transactionId);
         // Balance all other later transaction.
         $balanceValue = $transaction->getWithdraw()-$transaction->getDeposit();
         $this->balanceTransactions($transaction, $balanceValue);

         if(null !== $transaction->receipt()) {
             VSAlert::setSuccess(VSString::format(
                $this->lang->t('accounting_receipt_delete_success', 'Chứng từ với mã %s (#%d) đã bị xoá khỏi hệ thống'),
                $transaction->receipt()->getCode(), $transaction->receipt()->getId()
             ));
         }

         return $transaction;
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
         $this->modelCategory = VSModel::load($this,'TransactionCategory');
         $this->modelReceipt = VSModel::load($this,'TransactionReceipt');
         $this->modelAdmin = VSModel::load('Admin');
         $this->modelProfile = VSModel::load('Profile');

         $this->admin = VSAdmin::getInstance()->getAuthenticated();
     }

     public function getAll($filters = array())
     {
         $joins = [];
         $conditions = [];
         // For date range filter
         if(empty($filters['date_range']) || !$filters['date_range'] instanceof VSDateTimeRange) {
             $conditions[] = '(t.'.$this->_fieldPrefix.'date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE())';
         }
         else {
             $dateRange = $filters['date_range'];
             $conditions[] = '(t.'.$this->_fieldPrefix.'date
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d')).'
                AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d')).')';
         }

         // For transaction type filter
         if(!empty($filters['transaction_type'])) {
             if($filters['transaction_type'] == VSAccountingTransactionType::DEPOSIT) {
                 $conditions[] = 't.'.$this->_fieldPrefix.'deposit IS NOT NULL';
             }
             else $conditions[] = 't.'.$this->_fieldPrefix.'withdraw IS NOT NULL';
         }
         // Category filter
         if(!empty($filters['category_id'])) {
             $conditions[] = 't.'.$this->_fieldPrefix.'category_id = '.intval($filters['category_id']);
         }

         if(VSModule::checkInstall('Pos')
         && !$this->admin->hasPermission('pos/owner')) {
             $modelPos = VSModel::load('Pos');
             $posIds = $modelPos->getIdsByUser($this->admin);

             if(empty($posIds)) return array();

             $joins[] = 'LEFT JOIN '.$this->_tableAccounting.' a
                ON a.'.$this->_prefixAccounting.'id = t.'.$this->_fieldPrefix.'accounting_id';

             $conditions[] = 'a.'.$this->_prefixAccounting.'object_type = '.$this->doQuote('Pos').'
                AND a.'.$this->_prefixAccounting.'object_id IN ('.VSString::implode(',', $posIds).')
                AND tr.'.$this->_prefixReceipt.'object_type != '.$this->doQuote('Order');
         }

         $sql = 'SELECT * FROM '.$this->_tableName.' t
            LEFT JOIN '.$this->_tableReceipt.' tr
            ON tr.'.$this->_prefixReceipt.'transaction_id = t.'.$this->_primaryKey.'
            LEFT JOIN '.$this->_tableCategory.' tc
            ON tc.'.$this->_prefixCategory.'id = t.'.$this->_fieldPrefix.'category_id
            '.VSString::implode(' ', $joins).'
            WHERE '.VSString::implode(' AND ', $conditions).'
            ORDER BY t.'.$this->_fieldPrefix.'date, t.'.$this->_fieldPrefix.'created_at';
        $data = $this->query($sql);

        $transactions = array();
        foreach($data as $row) {
            $transaction = $this->parseEntity($row);

            if(!empty($row[$this->_prefixReceipt.'id'])) {
                $receipt = $this->modelReceipt->parseEntity($row);
                $transaction->setReceipt($receipt);
            }

            if(!empty($row[$this->_prefixCategory.'id'])) {
                $category = $this->modelCategory->parseEntity($row);
                $transaction->setCategory($category);
            }

            $transactions[$transaction->getId()] = $transaction;
        }

        return $transactions;
     }
}
