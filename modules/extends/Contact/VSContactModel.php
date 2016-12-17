<?php
/**
 * Class VSContactModel
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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
        $elements = array(
            'pagesize' => VSSetting::s('contact_admin_pagesize', 20),
            'order'    => $this->_primaryKey . ' DESC',
        );

        if($this->_entity->hasField('virtual') && !empty(VSRequest::vs(0))) {
            $elements['where'] = array($this->_fieldPrefix.'virtural' => VSRequest::vs(0));
        }

        $data = $this->getPaging($elements);
        $contacts = $this->parseEntities($data);
        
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
