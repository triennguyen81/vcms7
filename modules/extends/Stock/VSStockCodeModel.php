<?php
/**
 * Class VSStockCodeModel
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Stock 1.0
 */

class VSStockCodeModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'stock_codes';
    protected $_primaryKey = 'stock_codes_id';
    protected $_fieldPrefix = 'stock_codes_';

    protected $_tableRatios =TABLE_PREFIX . 'stock_annual_ratios';
    protected $_fieldPrefixRatios = 'stock_annual_ratios_';
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
    }

    public function getFirstByFormat($format = VSStockFinancialReportingFormat::NORMAL, $isTest = false) {
        return $this->getNextIdByFormat(0, $format, $isTest);
    }

    public function getNextIdByFormat($currentId = 0, $format = VSStockFinancialReportingFormat::NORMAL, $isTest = false) {
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_primaryKey.' > '.intval($currentId).'
                AND '.$this->_fieldPrefix.'format = '.intval($format);
        
        if($isTest) $sql .= ' AND '.$this->_fieldPrefix.'is_test = 1';

        $sql .= ' ORDER BY '.$this->_primaryKey.' ASC LIMIT 0,1';
        $data = $this->query($sql);

        if(empty($data)) return null;

        return $this->parseEntity(VSArray::first($data));
    }

    public function getFirst() {
        return $this->getNextId(0);
    }

    public function getNextId($currentId = 0) {
        $data = $this->next($currentId);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    /**
     * Get a stock code entity by specified code
     *
     * @return VSStockCodeEntity
     * @throws VSException
     */
    public function getByCode(string $code = '') {
        $code = VSStock::validateCode($code);

        $data = $this->first([],[
            $this->_fieldPrefix.'code' => $code
        ]);

        if(empty($data)) return null;

        return $this->parseEntity($data);
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;
        $conditions = [];
        if ($filters['type'] == 1) {
            if (!empty($filters['keyword'])) {
                $conditions[] = $this->_fieldPrefix . 'code LIKE ' . $this->doQuote('%' . $filters['keyword'] . '%');
            }
        }
        if ($filters['type'] == 2) {
            if (!empty($filters['keyword'])) {
                $cleanKeyword = VSString::unicodeAlphaNumeric($filters['keyword']);
                $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'client_name, ' . $this->_fieldPrefix . 'client_name_en)
                AGAINST(' . $this->doQuote($cleanKeyword) . ' IN NATURAL LANGUAGE MODE)';
            }
        }
        $paging = true;
        if (isset($filters['paging']) && false === $filters['paging']) {
            $paging = false;
        }

        $limit = 30;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }
        // Default order
        $order = ' ORDER BY ' . $this->_fieldPrefix . 'code ';
        $sql .= $order;
        if (false === $paging) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
        }

        $exchanges = $this->parseEntities($data);

        return $exchanges;
    }

    public function getByTopPoint($year = 2019)
    {
        $sql = 'SELECT  c.*, r.' . $this->_fieldPrefixRatios . 'point AS point
            FROM ' . $this->_tableName . ' c
            LEFT JOIN '. $this->_tableRatios . ' r
                ON c.' . $this->_fieldPrefix . 'id = r.' . $this->_fieldPrefixRatios . 'code_id 
            WHERE r.' . $this->_fieldPrefixRatios . 'year = ' . $year . '
            ORDER BY point DESC LIMIT 0,100';
        $data = $this->query($sql);

        $codes = [];
        foreach($data as $row) {
            $code = $this->parseEntity($row);
            $code->setPoint($row['point']);
            $codes[$code->getId()] = $code;
        }

        return $codes;
    }
}
