<?php
/**
 * Class VSContactModel
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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

    public function getForDownload() {
        $data = $this->get();
        $contacts = $this->parseEntities($data);

        return $contacts;
    }

    public function getAll()
    {
        $elements = array(
            'paging' => true,
            'pagesize' => VSSetting::s('contact_admin_pagesize', 20),
            'order'    => $this->_primaryKey . ' DESC',
        );

        $data = $this->getPagingData($elements);
        $contacts = $this->parseEntities($data);

        return $contacts;
    }

    public function countByStatus($status = self::NOT_VIEW)
    {
        $status = intval($status);
        $select = 'COUNT(' . $this->_primaryKey . ') as total';
        $groupBy = '';
        $hasVirtual = false;
        if($this->_entity->hasField('virtual')) {
            $select .= ', '.$this->_fieldPrefix.'virtual';
            $groupBy = ' GROUP BY '.$this->_fieldPrefix.'virtual';
            $hasVirtual = true;
        }

        $sql    = 'SELECT '.$select.' FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'view = '.$status.$groupBy;

        $data = $this->query($sql);

        $result = [];
        foreach($data as $row) {
            $virtualModule = 'contact';
            if($hasVirtual) $virtualModule = $row[$this->_fieldPrefix.'virtual'];

            $result[$virtualModule] = $row['total'];
        }

        return $result;
    }
}
