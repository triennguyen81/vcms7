<?php
/**
 * Class VSStockCashflowAnnualReportModel
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since 
 */

class VSStockCashflowAnnualReportModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'stock_annual_cashflows';
    protected $_primaryKey = 'stock_annual_cashflows_id';
    protected $_fieldPrefix = 'stock_annual_cashflows_';

    public function loadByReport(VSStockAnnualReportEntity $report) {
        $data = $this->first([],[
            $this->_fieldPrefix.'code_id' => $report->getCodeId(),
            $this->_fieldPrefix.'year' => $report->getYear()
        ]);

        if(empty($data)) return null;

        $cashflowReport = $this->parseEntity($data);
        $report->setCashflow($cashflowReport);

        return $cashflowReport;
    }

    public function getNextId($currentId = 0) {
        $data = $this->next($currentId);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }
    
    public function getFirstYear(VSStockCodeEntity $code) {
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'code_id = '.$code->getId().'
            ORDER BY '.$this->_fieldPrefix.'year ASC
            LIMIT 0,1';
        $data = $this->query($sql);
        if(empty($data)) return null;

        return $this->parseEntity(VSArray::first($data));
    }

    /**
     * Retrieve a report by year.
     *
     * @param integer $stockCodeId
     * @param integer $year
     * @return VSEntity
     */
    public function getByYear($stockCodeId = 0, $year = 0) {
        $data = $this->first([],[
            $this->_fieldPrefix.'code_id' => $stockCodeId,
            $this->_fieldPrefix.'year' => $year
        ]);
        
        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM '.$this->_tableName;
        $sql .= ' ORDER BY '.$this->_primaryKey;

        $data     = $this->query($sql);

        $exchanges = $this->parseEntities($data);

        return $exchanges;
    }
}