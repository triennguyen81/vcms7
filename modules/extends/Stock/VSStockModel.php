<?php
/**
 * Class VSStockModel
 * @category Module
 * @package Stock
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Stock 1.0
 */

require_once __DIR__.DS.'Library'.DS.'VSStock'.PHP_EXT;

class VSStockModel extends VSModelBackend {
    protected $_tableName  = TABLE_PREFIX . 'stock_exchanges';
    protected $_primaryKey = 'stock_exchanges_id';
    protected $_fieldPrefix = 'stock_exchanges_';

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
