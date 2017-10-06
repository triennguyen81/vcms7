<?php
/**
 * Class VSAccountingTransactionEntity
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Accounting 1.0
 */

class VSAccountingTransactionEntity extends VSEntity {
    private $__category = null;
    private $__receipt = null;
    private $__date = null;
    private $__person = null;

    public function getNumber() {
        return intval(parent::getNumber());
    }

    public function person() {
        return $this->__person;
    }

    public function setPerson(VSProfileEntity $person) {
        $this->__person = $person;
    }

    public function amount() {
        if($this->getType() == VSAccountingTransactionType::DEPOSIT) {
            return $this->getDeposit();
        }

        return $this->getWithdraw();
    }

    public function date() {
        return $this->__date;
    }

    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        try {
            $this->__date = VSDateTime::createFromFormat(VSDateTime::DB_DATE, $this->getDate());
        }
        catch(Exception $e) {}

        return $this;
    }

    public function removeReceipt() {
        $this->__receipt = null;
    }

    public function receipt() {
        return $this->__receipt;
    }

    public function setReceipt(VSAccountingTransactionReceiptEntity $receipt) {
        $this->__receipt = $receipt;
    }

    public function category() {
        return $this->__category;
    }

    public function setCategory(VSAccountingTransactionCategoryEntity $category) {
        $this->__category = $category;
    }
}
