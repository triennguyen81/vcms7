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

class VSBusinessServiceGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'business_service_groups';
    protected $_primaryKey  = 'business_service_groups_id';
    protected $_fieldPrefix = 'business_service_groups_';
    private $__entity          = null;
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::load($this);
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
        if (!empty($filters['type'])) {
            $condition +=[$this->_fieldPrefix . 'type' => $filters['type']];
        }
        $order = $this->_fieldPrefix . 'name ASC,' . $this->_primaryKey . ' DESC';
        if ($filters['paging'] == true) {
            $list = $this->getPagingData(['where'=>$condition, 'order'=>$order,'pagesize'=>$filters['pagesize']]);
        }
        else{
            $list = $this->get([], $condition,
            'ORDER BY ' . $order);
        }
        
        $groups = $this->parseEntities($list);

        return $groups;
    }
    public function getByCode($code = 0)
    {
        $conditions = [];
        $conditions[] = $this->_fieldPrefix . 'lang = ' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());
        $conditions[] = $this->_fieldPrefix . 'code = ' . $code;
        $sql = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 1';
        $data = $this->query($sql);
        $item = $this->parseEntity($data[0]);
        return $item;
    }
    
}
