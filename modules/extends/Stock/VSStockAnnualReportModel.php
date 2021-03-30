<?php
/**
 * Class VSStockAnnualReportModel
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since 
 */

class VSStockAnnualReportModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'stock_annual_reports';
    protected $_primaryKey = 'stock_annual_reports_id';
    protected $_fieldPrefix = 'stock_annual_reports_';

    public function getPreviousByRangeOfYear(VSStockCodeEntity $code, $year, $range) {
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'code_id = '.$code->getId().'
                AND ('.$this->_fieldPrefix.'year BETWEEN '.(intval($year) - intval($range) + 1).'
                AND '.intval($year).')
            ORDER BY '.$this->_fieldPrefix.'year DESC';
        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    public function getYearByCode(VSStockCodeEntity $code, $year = 2004) {
        $data = $this->first([],[
            $this->_fieldPrefix.'code_id' => $code->getId(),
            $this->_fieldPrefix.'year' => $year
        ]);

        if(empty($data)) return null;

        $report = $this->parseEntity($data);

        return $report;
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

        $conditions = [];
        if(!empty($filters['code_id'])) {
            $conditions[] = $this->_fieldPrefix.'code_id = '.intval($filters['code_id']);
        }

        if(!empty($conditions)) {
            $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY '.$this->_primaryKey;

        // Limited
        $limit = null;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }
        if ($paging == true) {
            $data     = $this->getPagingByCustomSQL($sql, $limit, $paging);
        }
        else{
            $data=$this->query($sql);
        }
        $reports = $this->parseEntities($data);

        return $reports;
    }
}