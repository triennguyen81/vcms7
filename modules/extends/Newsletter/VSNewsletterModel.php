<?php
/**
 * Class VSNewsletterModel
 */

class VSNewsletterModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'newsletters';
    protected $_primaryKey  = 'newsletters_id';
    protected $_fieldPrefix = 'newsletters_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
