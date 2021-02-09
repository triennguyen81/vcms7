<?php
/**
 * Class VSStockQuarterReportModel
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since 
 */

class VSStockQuarterReportModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'stock_quarter_reports';
    protected $_primaryKey = 'stock_quarter_reports_id';
    protected $_fieldPrefix = 'stock_quarter_reports_';

    public function getNextYearOfReport($report) {
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_primaryKey.' > '.$report->getId().'
                AND (('.$this->_fieldPrefix.'year > '.$report->getYear().'
                    AND '.$this->_fieldPrefix.'code_id = '.$report->getCodeId().')
                    OR '.$this->_fieldPrefix.'code_id <> '.$report->getCodeId().')
            LIMIT 0,1';
        $data = $this->query($sql);

        if(empty($data)) return null;

        return $this->parseEntity(VSArray::first($data));
    }

    public function getNextYear(VSStockCodeEntity $code, $year) {
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'code_id = '.$code->getId().'
                AND '.$this->_fieldPrefix.'year > '.intval($year).'
            LIMIT 0,1';
        $data = $this->query($sql);

        if(empty($data)) return null;

        return $this->parseEntity(VSArray::first($data));
    }

    /**
     * Check if a stock code has year reported
     *
     * @param VSStockCodeEntity $code
     * @param integer $year
     * @return boolean
     */
    public function hasYear(VSStockCodeEntity $code, $year) {
        return $this->count(
            $this->_fieldPrefix.'code_id = '.$code->getId().'
            AND '.$this->_fieldPrefix.'year = '.intval($year)
        ) > 0;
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
    public function getByQuarter($stockCodeId = 0, $year = 0, $quarter = 0) {
        $data = $this->first([],[
            $this->_fieldPrefix.'code_id' => $stockCodeId,
            $this->_fieldPrefix.'year' => $year,
            $this->_fieldPrefix.'quarter' => $quarter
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

        // Limited
        $limit = null;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data     = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $reports = $this->parseEntities($data);

        return $reports;
    }
}