<?php
/**
 * Class VSCurrencyModel
 * @category Module
 * @package Currency
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Currency 1.0
 */

class VSCurrencyModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'currencies';
    protected $_primaryKey = 'currencies_id';
    protected $_fieldPrefix = 'currencies_';

    public function setDefault($currencyId = 0) {
        if(empty($currencyId)) {
            throw new VSException(__METHOD__.' - Currency id is empty to set default');
        }

        // First set the current default to not default
        $currentDefault = $this->getDefault();
        $this->updateField($currentDefault->getId(), 'is_default', 0);
        // Then update the specified currency by its id to default
        $this->updateField($currencyId, 'is_default', 1);
    }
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
        $data = $this->getPagingData();

        $currencies = $this->parseEntities($data);

        return $currencies;
    }
}
