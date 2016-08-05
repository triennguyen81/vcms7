<?php
/**
 * Class VSContactModel
 */

class VSContactModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'contacts';
    protected $_primaryKey  = 'contacts_id';
    protected $_fieldPrefix = 'contacts_';
    const NOT_VIEW          = 1;
    const VIEWED            = 2;
    const REPLIED           = 3;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll()
    {
        $list = $this->getPaging(array(
            'pagesize' => VSSetting::s('contact_admin_pagesize', 20),
            'order'    => $this->_primaryKey . ' DESC',
        ));
        $data = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function countByStatus($status = self::NOT_VIEW)
    {
        $status = intval($status);
        $sql    = 'SELECT count(`' . $this->_primaryKey . '`) as total ' .
        'FROM `' . $this->_tableName . '` ' .
        'WHERE ' . $this->_fieldPrefix . "view=$status";

        $result = $this->query($sql);

        if (isset($result[0]['total'])) {
            return $result[0]['total'];
        }

        return 0;
    }
}
