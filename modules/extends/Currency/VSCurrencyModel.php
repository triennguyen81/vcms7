<?php
/**
 * Class VSCurrencyModel
 * @category Module
 * @package Currency
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Currency 1.0
 */

class VSCurrencyModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'currencies';
    protected $_primaryKey = 'currencies_id';
    protected $_fieldPrefix = 'currencies_';

    /**
     * Get default currency.
     * @return VSCurrencyEntity
     */
    public function getDefault() {
        $data = $this->first(array(),array(
            $this->_fieldPrefix.'is_default' => 1
        ));

        return $this->parseEntity($data);
    }

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll() {
        $list = $this->get(array(),array(),"LIMIT 0,10");
        $data = array();

        foreach($list as $k => $v) {
            $item = clone $this->_entity->init($v);

            $this->_items[$v[$this->_primaryKey]] = $item;
            $data[$v[$this->_primaryKey]] = $item;
        }

        return $data;
    }
}
