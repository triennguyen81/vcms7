<?php
/**
 * Class VSAccountingTransactionEntity
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Accounting 1.0
 */

class VSAccountingTransactionEntity extends VSEntity {
    private $__category = null;
    private $__receipt = null;
    private $__date = null;

    public function date() {
        return $this->__date;
    }

    public function init($data = array(), $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        $this->__date = VSDateTime::createFromFormat('Y-m-d', $this->getDate());
        return $this;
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
