<?php
/**
 * Class VSAccountingModel
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Accounting 1.0
 */

require_once __DIR__ . DS . 'Type' . DS . 'VSTransaction' . PHP_EXT;

class VSAccountingModel extends VSModelERP
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'accountings';
    protected $_primaryKey     = 'accountings_id';
    protected $_fieldPrefix    = 'accountings_';

    protected $_tableAccountingCategory  = TABLE_PREFIX . 'accountings_transaction_categories';
    protected $_prefixAccountingCategory = 'accountings_transaction_categories_';

    protected $_tableCategory  = TABLE_PREFIX . 'accounting_transaction_categories';
    protected $_prefixCategory = 'accounting_transaction_categories_';

    public $modelTransaction = null;
    public $modelReceipt     = null;
    public $modelCategory    = null;

    public $modelCurrency = null;

    /**
     * Check if an account has linked category id.
     * @param  VSAccountingEntity $accounting
     * @param  integer            $categoryId
     * @return boolean
     */
    public function hasCategoryId(VSAccountingEntity $accounting, $categoryId = 0)
    {
        $result = $this->count(
            $this->_prefixAccountingCategory . 'accounting_id=' . $accounting->getId() . '
             AND ' . $this->_prefixAccountingCategory . 'category_id=' . $categoryId
            , $this->_tableAccountingCategory);

        return $result > 0;
    }

    /**
     * Get transaction category of an accounting account by value (id or name).
     * This function also map category to accounting account.
     * @param  VSAccountingEntity $accounting
     * @param  mixed             $value - Id of category or name.
     * @return VSAccountingTransactionCategoryEntity
     */
    public function getCategoryByValue(VSAccountingEntity $accounting, $value = '', $isIncome = false, $isOutcome = false) {
        // Check if accounting has linked with input category id
        $transactionCategory = $this->modelCategory->getByValue($value);
        $hasCategoryId = $this->hasCategoryId($accounting, $transactionCategory->getId());
        if (!$hasCategoryId) {
            // Add it for later search
            $this->modelCategory->addToAccounting($transactionCategory->getId(), $accounting->getId(), $isIncome, $isOutcome);
        }

        return $transactionCategory;
    }

    /**
     * Remove a transaction from an accounting account.
     * This function also update the balance of account.
     * @param  VSAccountingEntity $accounting
     * @param  integer            $transactionId
     * @return VSAccountingTransactionEntity - The deleted transaction.
     */
    public function removeTransaction(VSAccountingEntity $accounting, $transactionId = 0) {
        $transaction = $this->modelTransaction->remove($transactionId);
        $accountBalance = $accounting->getBalance()+$transaction->getWithdraw()-$transaction->getDeposit();

        $this->edit($accounting->getId(), array(
            'balance' => $accountBalance
        ));

        return $transaction;
    }

    /**
     * Edit a transaction.
     * @param  VSAccountingEntity $accounting    - The accounting account that transaction belong to.
     * @param  integer            $transactionId - Id of transaction want to edit.
     * @param  array              $data          - Data to edit transaction.
     * @return VSAccountingTransactionEntity     - Edited transaction.
     */
    public function editTransaction(VSAccountingEntity $accounting, $transactionId = 0, $data = array()) {
        // Identify category id
        $transactionCategory = $this->getCategoryByValue($accounting, $data['category']);
        $data['category_id'] = $transactionCategory->getId();
        // Parsing date
        $date         = $this->parseInputDate($data['date']);
        $data['date'] = $date->format(VSDateTime::DB_DATE);

        // Get transaction to re-calculate the balance
        $transaction = $this->modelTransaction->getItem($transactionId);
        // Identify deposit or withdraw
        if ($data['type'] == VSAccountingTransactionType::DEPOSIT) {
            $data['deposit'] = $data['amount'];
            $data['withdraw'] = 0;
            $balanceValue = $data['amount'] - $transaction->getDeposit() + $transaction->getWithdraw();
        } else {
            $data['deposit'] = 0;
            $data['withdraw'] = $data['amount'];
            $balanceValue = $transaction->getWithdraw() - $data['amount'] - $transaction->getDeposit();
        }

        $data['balance'] = $transaction->getBalance() + $balanceValue;
        $this->modelTransaction->edit($transactionId, $data);
        // Update balance for this transaction and later one
        $this->modelTransaction->balanceTransactions($transaction, $balanceValue);

        $accountBalance = $accounting->getBalance() + $balanceValue;
        // Edit accounting balance
        $this->edit($accounting->getId(), array(
            'balance' => $accountBalance,
        ));

        return $this->modelTransaction->getItem($transactionId, true);
    }

    /**
     * Add a transaction to accounting's account.
     * @param  VSAccountingEntity $accounting - Account to add transaction.
     * @param  array              $data       - Transaction data.
     */
    public function addTransaction(VSAccountingEntity $accounting, $data = array())
    {
        $data['accounting_id'] = $accounting->getId();
        // Identify transaction type
        $isIncome = true;
        $isOutcome = false;
        if($data['type'] == VSAccountingTransactionType::WITHDRAW) {
            $isIncome = false;
            $isOutcome = true;
        }

        // Check if accounting has linked with input category id
        $transactionCategory = $this->getCategoryByValue($accounting, $data['category'], $isIncome, $isOutcome);

        $data['category_id'] = $transactionCategory->getId();
        $data['user_id']     = $this->_getCreatorId();
        // Parsing date
        $date         = $this->parseInputDate($data['date']);
        $data['date'] = $date->format(VSDateTime::DB_DATE);
        // Get last transaction to identify number
        $lastTransaction = $this->modelTransaction->getLastByAccounting($accounting);
        if (false === $lastTransaction) {
            $transactionNumber = 1;
        } else {
            $transactionNumber = $lastTransaction->getNumber() + 1;
        }
        $data['number'] = $transactionNumber;

        // Identify deposit or withdraw
        if ($data['type'] == VSAccountingTransactionType::DEPOSIT) {
            $data['deposit'] = $data['amount'];
            $data['balance'] = $accounting->getBalance() + $data['amount'];
        } else {
            if($accounting->getBalance() < $data['amount']) {
                throw new VSException(
                    'Số dư trong quỹ không đủ để chi, vui lòng nhập thêm tiền vào sổ quỹ',
                    'accounting_balance_not_enough'
                );
            }

            $data['withdraw'] = $data['amount'];
            $data['balance']  = $accounting->getBalance() - $data['amount'];
        }

        $transactionId = $this->modelTransaction->add($data);
        // Adding transaction receipt
        if (!empty($data['receipt']) & !empty($data['receipt']['code'])) {
            $dataReceipt                   = $data['receipt'];
            $dataReceipt['transaction_id'] = $transactionId;
            $dataReceipt['date']           = $date->format(VSDateTime::DB_DATE);
            $this->modelReceipt->add($dataReceipt);
        }

        // Edit accounting balance
        $this->edit($accounting->getId(), array(
            'balance' => $data['balance'],
        ));

        return $this->modelTransaction->getItem($transactionId);
    }

    public function getItem($accountingId = 0, $reload = false)
    {
        try {
            $accounting = parent::getItem($accountingId, $reload);
            $currency   = $this->modelCurrency->getItem($accounting->getCurrencyId());
            $accounting->setCurrency($currency);
        } catch (VSException $e) {
            throw new VSAccountingException($e->message());
        }

        return $accounting;
    }

    public function add($data = array())
    {
        // If no currency id passed, get default
        if (empty($data['currency_id'])) {
            $currency            = $this->modelCurrency->getDefault();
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
    public function hasDefaultOfObject($object = null, $objectId = 0)
    {
        $accounts = $this->hasObject($object, $objectId, true);
        if (false === $accounts) {
            return false;
        }

        return VSArray::first($accounts);
    }

    /**
     * Check if an object has already have account.
     * @param  mixed  $object      - String of object name or instance of object.
     * @param  integer $objectId   - Id of object. Can leave it null if $object is an instance of object.
     * @param  boolean $isDefault  - Check for default account only.
     * @return array - FALSE not existed, otherwise return list of VSAccountingEntity.
     */
    public function hasObject($object = null, $objectId = 0, $isDefault = false)
    {
        if (is_object($object)) {
            $objectId = $object->getId();
        }

        if (empty($object) || empty($objectId)) {
            throw new VSException(__METHOD__ . ' - Object is empty');
        }

        $objectType = VSModule::parseName($object);

        $conditions = array(
            $this->_fieldPrefix . 'object_type' => $objectType,
            $this->_fieldPrefix . 'object_id'   => $objectId,
        );

        if ($isDefault) {
            $conditions[$this->_fieldPrefix . 'is_default'] = 1;
        }

        $data = $this->get(array(), $conditions);
        if (empty($data)) {
            return false;
        }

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

        $this->modelTransaction = VSModel::load($this, 'Transaction/');
        $this->modelReceipt     = VSModel::load($this, 'Transaction/TransactionReceipt');
        $this->modelCategory    = VSModel::load($this, 'Transaction/TransactionCategory');
        $this->modelCurrency    = VSModel::load('Currency');
    }

    public function getAll($filters = array())
    {
        $conditions = array();
        if (!empty($filters['object']) && !empty($filters['object']['ids'])) {
            $object       = $filters['object'];
            $conditions[] = $this->_fieldPrefix . 'object_type = ' . $this->doQuote($object['type']) . '
                AND ' . $this->_fieldPrefix . 'object_id IN (' . VSString::implode(',', $object['ids']) . ')';
        }

        // Make status condition default is enabled filter.
        if (!isset($filters['status'])) {
            $conditions[] = $this->_fieldPrefix . 'status = 1';
        } elseif ($filters['status'] !== 'all') {
            $conditions[] = $this->_fieldPrefix . 'status = ' . intval($filters['status']);
            unset($filters['status']);
        }

        // Make deleted condition default is not deleted filter.
        if (!isset($filters['is_deleted'])) {
            $conditions[] = $this->_fieldPrefix . 'is_deleted = 0';
        } elseif ($filters['is_deleted'] !== 'all') {
            $conditions[] = $this->_fieldPrefix . 'is_deleted = ' . intval($filters['is_deleted']);
            unset($filters['is_deleted']);
        }

        $sql = 'SELECT * FROM ' . $this->_tableName;

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY ' . $this->_fieldPrefix . 'title';
        $data = $this->query($sql);

        $adminIds    = array();
        $currencyIds = array();
        $accountings = array();
        foreach ($data as $row) {
            $accounting                                = $this->parseEntity($row);
            $accountings[$accounting->getId()]         = $accounting;
            $currencyIds[$accounting->getCurrencyId()] = $accounting->getCurrencyId();
            $adminIds[$accounting->getOwnerId()]       = $accounting->getOwnerId();
        }

        $modelAdmin = VSModel::load('Admin');
        $admins     = $modelAdmin->getByIds($adminIds);

        $currencies = $this->modelCurrency->getByIds($currencyIds);
        foreach ($accountings as $accounting) {
            $accounting->setCurrency($currencies[$accounting->getCurrencyId()]);
            $accounting->setOwner($admins[$accounting->getOwnerId()]);
        }

        return $accountings;
    }
}
