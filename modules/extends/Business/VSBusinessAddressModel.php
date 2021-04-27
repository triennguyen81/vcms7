<?php
/**
 * Class VSBusinessModel
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2, Business 1.0
 */

class VSBusinessAddressModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'business_address';
    protected $_primaryKey  = 'business_address_id';
    protected $_fieldPrefix = 'business_address_';
    
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
    public function add($data = [], $option = '')
    {
        $language     = VSLanguageBackend::getInstance()->getContentLanguage();
        $data['lang'] = $language->getCode();
        return parent::add($data);
    }
    public function getAll($filters=[])
    {
        if (!empty($filters['lang'])) {
            $lang = $filters['lang'];
        }
        else{
            $lang = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        }
        $condition = [$this->_fieldPrefix . 'lang' => $lang];
        if (!empty($filters['status'])) {
            $condition += [$this->_fieldPrefix . 'status' => $filters['status']];
        }
        $list = $this->get([], $condition,
            'ORDER BY ' . $this->_fieldPrefix . 'address ASC,' . $this->_primaryKey . ' DESC');
        $address = $this->parseEntities($list);

        return $address;
    }
}
