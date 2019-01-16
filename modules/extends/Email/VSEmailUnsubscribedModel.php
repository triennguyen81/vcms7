<?php
/**
 * Class VSEmailUnsubscribedModel
 */

class VSEmailUnsubscribedModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'emails_unsubscribed';
    protected $_primaryKey  = 'emails_unsubscribed_id';
    protected $_fieldPrefix = 'emails_unsubscribed_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get all emails has unsubscribed
     * @return array array object email entity
     */
    public function getAll($limit = 0)
    {
        $elements['pagesize'] = $limit;
        $list                 = $this->getPagingData($elements);

        return $this->parseEntities($list);
    }
}
