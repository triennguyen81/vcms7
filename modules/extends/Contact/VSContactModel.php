<?php
/**
 * Class VSContactModel
 */

class VSContactModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'contacts';
    protected $_primaryKey  = 'contacts_id';
    protected $_fieldPrefix = 'contacts_';
    const NOT_VIEW = 1;
    const VIEWED = 2;
    const REPLIED = 3;


    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
    public function getAll() {
        $contactsData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($contactsData as $k => $v) {
            $contactItem = clone $this->_entity->init($v);
            $this->_contacts[$contactItem->getId()] = $contactItem;
        }

        return $this->_contacts;
    } 
}
