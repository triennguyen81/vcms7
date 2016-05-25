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
    public function validate($email = "")
    {

        $result = $this->first(array(), array(
            $this->_fieldPrefix . 'email' => $email,
        ));
        if (!empty($result)) {
            return;
        }
        $data = array(
            $this->_fieldPrefix . 'email' => $email,
        );
        return $data;
    }
}
