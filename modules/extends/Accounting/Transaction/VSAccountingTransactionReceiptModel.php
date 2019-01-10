<?php
/**
 * Class VSAccountingTransactionReceiptModel
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Accounting 1.0
 */

class VSAccountingTransactionReceiptModel extends VSModelERP
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'accounting_transaction_receipts';
    protected $_primaryKey     = 'accounting_transaction_receipts_id';
    protected $_fieldPrefix    = 'accounting_transaction_receipts_';

    /**
     * Get receipt by object associated with receipt.
     * @param  mixed  $object   - instance of VSEntity or string name of object.
     * @param  integer $objectId - Optional. Must be specified when object param is string name.
     * @return VSAccountingTransactionReceiptEntity
     */
    public function getByObject($object = null, $objectId = 0) {
        if(empty($object)) {
            throw new VSException(__METHOD__.' - Object is empty to get receipt');
        }

        $objectName = VSModule::parseName($object);
        $objectId = intval($objectId);
        if (!is_string($object)) {
            $objectId = $object->getId();
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix.'object_type' => $objectName,
            $this->_fieldPrefix.'object_id' => $objectId
        ));

        if(empty($data)) return false;
        
        return $this->parseEntity(VSArray::first($data));
    }

    public function loadByTransaction(VSAccountingTransactionEntity $transaction)
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'transaction_id' => $transaction->getId(),
        ));

        if (empty($data)) {
            return false;
        }

        $receipt = $this->parseEntity(VSArray::first($data));
        $transaction->setReceipt($receipt);

        return $receipt;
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
        //  $data     = $this->getPagingData($elements);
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
