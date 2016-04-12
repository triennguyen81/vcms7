<?php
/**
 * Class VSContactModel
 */

class VSContactModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'contacts';
    protected $_primaryKey  = 'contacts_id';
    protected $_fieldPrefix = 'contacts_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll()
    {
        $list = $this->getPaging(
            array(
                'columns' => '',
                'where'   => '',
                'order'   => $this->_primaryKey . ' DESC',
            )
        );

        $data = array();
        foreach ($data as $k => $v) {
            $data[$v[$this->_primaryKey]] = clone $this->_entity->init($v);
        }

        return $data;
    }
}
