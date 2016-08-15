<?php
/**
 * Class VSEmailModel
 */

class VSEmailModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'emails';
    protected $_primaryKey  = 'emails_id';
    protected $_fieldPrefix = 'emails_';
    protected $_emails      = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSEmailEntity');
    }

    public function getAll()
    {
        $emailsData = $this->get(array(), array(), "LIMIT 0,10");
        foreach ($emailsData as $k => $v) {
            $emailItem                          = clone $this->_entity->init($v);
            $this->_emails[$emailItem->getId()] = $emailItem;
        }

        return $this->_emails;
    }

    public function checkExistEmail($email = '', $except = '')
    {
        if (empty($email)) {
            return 0;
        }

        $where = $this->_fieldPrefix . "email='$email'";

        if (!empty($except)) {
            $where .= 'AND ' . $this->_fieldPrefix . "email!='$except'";
        }

        return $this->count($where);
    }
}
