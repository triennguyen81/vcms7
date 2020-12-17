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

require_once __DIR__.DS.'Library'.DS.'VSStock'.PHP_EXT;

class VSStockCodeModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'stock_codes';
    protected $_primaryKey = 'stock_codes_id';
    protected $_fieldPrefix = 'stock_codes_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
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
        $sql = 'SELECT * FROM '.$this->_tableName;
        $sql .= ' ORDER BY '.$this->_primaryKey;

        $data     = $this->query($sql);

        $exchanges = $this->parseEntities($data);

        return $exchanges;
    }
}
