<?php
/**
 * Class VSEmailGroupModel
 */

class VSEmailGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'email_groups';
    protected $_primaryKey  = 'email_groups_id';
    protected $_fieldPrefix = 'email_groups_';

    protected $_tableGroups  = TABLE_PREFIX . 'emails_groups';
    protected $_groupsPrefix = 'emails_groups_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get all email groups in table
     * @param boolean $getDisabled just get any group with status=1 if false, otherwise get all
     * @param int     $limit       limit of result
     * @return array array object email group entity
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

        $list = $this->getPaging($elements);

        return $this->parseEntities($list);
    }

    public function loadForEmails($emails = [])
    {
        if (empty($emails)) {
            return [];
        }

        $sql = 'SELECT * FROM `' . $this->_tableGroups . '` ' .
        'WHERE ' . $this->_groupsPrefix . 'email_id IN (' . VSString::implode(',', VSArray::keys($emails)) . ') ';

        $list     = $this->query($sql);
        $groupIds = [];

        foreach ($list as $v) {
            $groupIds[] = $v[$this->_groupsPrefix . 'group_id'];
        }

        $groups = $this->getByIds($groupIds);

        foreach ($list as $v) {
            $emails[$v[$this->_groupsPrefix . 'email_id']]->addGroup($groups[$v[$this->_groupsPrefix . 'group_id']]);
        }

    }

    public function addGroups($groupId = 0, $emailIds = [])
    {
        if (empty($groupId) || empty($emailIds)) {
            throw new VSException('Nhóm không tồn tại hoặc chưa có email nào được chọn', 'email_add_groups_error_params');
        }

        $groupId = intval($groupId);

        // Remove first
        $deleteSql = 'DELETE FROM `' . $this->_tableGroups . '` ' .
        'WHERE ' . $this->_groupsPrefix . 'group_id=? ' .
        'AND ' . $this->_groupsPrefix . 'email_id IN (' . VSString::implode(',', $emailIds) . ')';
        $this->query($deleteSql, [$groupId]);

        // Start building mass insert query
        $data = [
            $this->_groupsPrefix . 'group_id' => $groupId,
        ];

        $arrValues = $arrBind = [];
        foreach ($emailIds as $email) {
            $data[$this->_groupsPrefix . 'email_id'] = intval($email);

            $arrValues = VSArray::merge(VSArray::values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableGroups . '` ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Add group to list emails error.');
        }

        return true;
    }
}
