<?php
/**
 * Class VSEmailModel
 */

require_once __DIR__ . DS . 'VSEmailTaskStatus' . PHP_EXT;

class VSEmailModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'emails';
    protected $_primaryKey  = 'emails_id';
    protected $_fieldPrefix = 'emails_';

    protected $_tableGroups  = TABLE_PREFIX . 'emails_groups';
    protected $_groupsPrefix = 'emails_groups_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get all emails in table
     * @param  boolean $getDisabled just get any emails with status=1 if false, otherwise get all
     * @param int     $limit       limit of result
     * @return array array object email entity
     */
    public function getAll($getDisabled = true, $limit = 0)
    {
        $elements = ['order' => $this->_primaryKey . ' DESC'];

        if (!empty($limit)) {
            $elements['pagesize'] = $limit;
        }

        if (!$getDisabled) {
            $elements['where'][$this->_fieldPrefix . 'status'] = 1;
        }

        $list = $this->getPagingData($elements);

        return $this->parseEntities($list);
    }

    public function countListActive()
    {
        return $this->count($this->_fieldPrefix . 'status=1');
    }

    public function getByEmail($email = '')
    {
        if (empty($email)) {
            return [];
        }

        $data = $this->get([], [$this->_fieldPrefix . 'email' => $email]);

        if (empty($data)) {
            return [];
        }

        return $this->parseEntity($data[0]);
    }

    public function getByEmails($emails = [], $limit = 0)
    {
        if (empty($emails)) {
            return [];
        }

        if (!VSArray::valid($emails)) {
            return [];
        }

        $strEmails = VSString::implode(',', $emails, '"%s"');
        $sql       = 'SELECT * FROM ' . $this->_tableName . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'email IN (' . $strEmails . ') ' .
        'AND ' . $this->_fieldPrefix . 'status=1';

        if (!empty($limit)) {
            $sql .= ' LIMIT 0,' . intval($limit);
        }

        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Get emails remain with list email entites and list email string
     * @param  array   $list   List email entities
     * @param  array   $emails List email string
     * @param  integer $limit  Limit of result
     * @return array           List email entities
     */
    public function getRemains($list = [], $emails = [], $limit = 0)
    {
        if (empty($list)) {
            return [];
        }

        if (!VSArray::valid($emails)) {
            return [];
        }

        if (empty($emails)) {
            return $list;
        }

        $strEmails = VSString::implode(',', $emails, '"%s"');
        $sql       = 'SELECT * FROM ' . $this->_tableName . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'email NOT IN (' . $strEmails . ') ' .
        'AND ' . $this->_primaryKey . ' IN (' . VSString::implode(',', VSArray::keys($list)) . ') ' .
        'AND ' . $this->_fieldPrefix . 'status=1';

        if (!empty($limit)) {
            $sql .= ' LIMIT 0,' . intval($limit);
        }

        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * check email exist in database
     * @param  string $email  email need check
     * @param  string $except check any email except this email
     * @return int return amount of email in database
     */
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

    /**
     * Get emails by list groups
     * @param  array  $groups List email group entities
     * @return array  List email entities
     */
    public function getByGroups($groups = [])
    {
        if (empty($groups)) {
            return [];
        }

        $sql = 'SELECT * FROM `' . $this->_tableName . '` ' .
        'LEFT JOIN `' . $this->_tableGroups . '` ' .
        'ON ' . $this->_primaryKey . '=' . $this->_groupsPrefix . 'email_id ' .
        'WHERE ' . $this->_groupsPrefix . 'group_id IN (' . VSString::implode(',', VSArray::parseInt( VSArray::keys($groups))) . ') ' .
        'GROUP BY ' . $this->_primaryKey;

        $list = $this->query($sql);

        return $this->parseEntities($list);
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     */
    public function add($data = [], $options = [])
    {
        $itemId = parent::add($data);

        if (!empty($data['group'])) {
            $groupModel = VSModel::load($this, 'Group');
            $groupModel->addEmailsGroups(intval($data['group']), [$itemId]);
        }
    }
}
