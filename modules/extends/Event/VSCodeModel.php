<?php
/**
 * Class VSCodeModel
 */

class VSCodeModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'codes';
    protected $_primaryKey = 'codes_id';
    protected $_fieldPrefix    = 'codes_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSEventEntity');
    }
    
    public function getAll()
    {
        $elements = array();
       
        $elements['order'] = $this->_fieldPrefix . 'created_at DESC';
        
        $data     = $this->getPaging($elements);

        $codes = array();
        foreach ($data as $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $codes[$item->getId()] = $item;
        }
        return $codes;
    }
}
