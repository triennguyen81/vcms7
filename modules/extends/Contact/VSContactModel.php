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

    public function updateSpamByEmail($email = '') {
        if(empty($email)) return;

        $sql = 'UPDATE '.$this->_tableName.'
            SET '.$this->_fieldPrefix.'is_spam = 1
            WHERE '.$this->_fieldPrefix.'email = ?';
        $result = $this->query($sql, [$email]);
        
        if(false === $result) {
            throw new VSException('There is an error while update spam by email: '.$email);
        }

        return $result;
    }

    public function cleanSpam() {
        $spamDeleteDays = 30;

        $sql = 'DELETE FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'is_spam = ?
            AND '.$this->_fieldPrefix.'created_at < DATE_SUB(NOW(), INTERVAL ' . $spamDeleteDays . ' DAY)';

        $result = $this->query($sql,[1]);

        if(false === $result) {
            throw new VSException('There is an error while cleaning spam');
        }

        return $result;
    }

    public function builkSpamUpdate($contactIds = []) {
        $contactIds = VSArray::removeEmpty(VSArray::parseInt($contactIds));
        if(empty($contactIds)) return;

        $sql = 'UPDATE '.$this->_tableName.'
            SET '.$this->_fieldPrefix.'is_spam = 1
            WHERE '.$this->_primaryKey.' IN ('.trim(str_repeat('?,', count($contactIds)),',').')';
        
        $result = $this->query($sql, $contactIds);

        if(false === $result) {
            throw new VSException('There were an error while updating builk spam');
        }

        return true;
    }

    public function getForDownload()
    {
        $data     = $this->get();
        $contacts = $this->parseEntities($data);

        return $contacts;
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions = [];

        if (!empty($filters['name'])) {
            $conditions[] = 'MATCH(' . $this->_fieldPrefix . 'name)
                AGAINST(' . $this->doQuote($filters['name']) . ' IN NATURAL LANGUAGE MODE)';
            $isSearch = true;
        }

        if (!empty($filters['email'])) {
            $conditions[] = $this->_fieldPrefix . 'email LIKE ' . $this->doQuote('%' . $filters['email'] . '%');
            $isSearch     = true;
        }

        if (!empty($filters['phone'])) {
            $conditions[] = $this->_fieldPrefix . 'phone LIKE ' . $this->doQuote('%' . $filters['phone'] . '%');
            $isSearch     = true;
        }
        
        VSModule::blockVersion('Contact', VSVersion::create('1.2.1'),
        function() use($filters, &$conditions, &$isSearch) {
            if (is_null($filters) === false) {
                $conditions[] = $this->_fieldPrefix . 'is_spam = '. $this->doQuote($filters['is_spam']) ;
                $isSearch     = true;
            }
        });

        $paging = true;
        if (isset($filters['paging']) && false === $filters['paging']) {
            $paging = false;
        }

        $limit = 30;
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }
        // Default order
        $order = ' ORDER BY ' . $this->_primaryKey . ' DESC';
        $sql .= $order;
        if (false === $paging) {
            $data = $this->query($sql);
        } else {
            $data = $this->getPagingByCustomSQL($sql, $limit, $paging);
        }

        $contacts = $this->parseEntities($data);

        return $contacts;
    }

    public function countByStatus($status = self::NOT_VIEW)
    {
        $status     = intval($status);
        $select     = 'COUNT(' . $this->_primaryKey . ') as total';
        $groupBy    = '';
        $hasVirtual = false;
        if ($this->_entity->hasField('virtual')) {
            $select .= ', ' . $this->_fieldPrefix . 'virtual';
            $groupBy    = ' GROUP BY ' . $this->_fieldPrefix . 'virtual';
            $hasVirtual = true;
        }

        $sql = 'SELECT ' . $select . ' FROM ' . $this->_tableName . '
            WHERE ' . $this->_fieldPrefix . 'view = ' . $status;
        VSModule::blockVersion('Contact', VSVersion::create('1.2.1'),
        function() use($sql, &$conditions, &$isSearch) {
            $sql .= ' AND '.$this->_fieldPrefix.'is_spam != 1';
        });

        $sql .= $groupBy;

        $data = $this->query($sql);

        $result = [];
        foreach ($data as $row) {
            $virtualModule = 'contact';
            if ($hasVirtual) {
                $virtualModule = $row[$this->_fieldPrefix . 'virtual'];
            }

            $result[$virtualModule] = $row['total'];
        }

        return $result;
    }
}
