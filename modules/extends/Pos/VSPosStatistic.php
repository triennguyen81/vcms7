<?php
/**
 * Class VSPosStatistic
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosStatistic {
    protected $_transactions = array();
    protected $_transactionByDays = array();
    protected $_totalByDays = array();

    protected $_totalCost = null;

    protected $_accountings = array();
    protected $_balance = null;

    public function totalCostOnDay(VSDateTime $date) {
        $dateString = $date->format('Y-m-d');
        if(isset($this->_totalByDays[$dateString])) return $this->_totalByDays[$dateString];
        if(!isset($this->_transactionByDays[$dateString])) return 0;

        $transactions = $this->_transactionByDays[$dateString];
        $total = 0;
        foreach($transactions as $transaction) {
            $total += $transaction->getWithdraw();
        }

        $this->_totalByDays[$dateString] = $total;

        return $total;
    }

    public function balance() {
        if(null !== $this->_balance) return $this->_balance;

        $balance = 0;
        foreach($this->_accountings as $accounting) {
            $balance += $accounting->getBalance();
        }

        $this->_balance = $balance;

        return $balance;
    }

    public function addAccountings($accountings = array()) {
        $this->_accountings += $accountings;
    }

    public function addAccounting(VSAccountingEntity $accounting) {
        $this->_accountings[$accounting->getId()] = $accounting;
    }

    public function totalCost() {
        if(null !== $this->_totalCost) return $this->_totalCost;

        $totalCost = 0;
        foreach($this->_transactions as $transaction) {
            $totalCost += $transaction->getWithdraw();
        }

        $this->_totalCost = $totalCost;

        return $totalCost;
    }

    public function addTransactions($transactions = array()) {
        $this->_transactions = $transactions;

        foreach($transactions as $transaction) {
            $dateString = $transaction->getDate();
            $this->_transactionByDays[$dateString][] = $transaction;
        }

        return $this;
    }
}
