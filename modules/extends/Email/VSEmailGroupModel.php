<?php
/**
 * Class VSEmailGroupModel
 */

class VSEmailGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'email_groups';
    protected $_primaryKey  = 'email_groups_id';
    protected $_fieldPrefix = 'email_groups_';

    protected $_tableEmailsGroups  = TABLE_PREFIX . 'emails_groups';
    protected $_emailsGroupsPrefix = 'emails_groups_';

    protected $_tableTasksGroups  = TABLE_PREFIX . 'email_tasks_groups';
    protected $_tasksGroupsPrefix = 'email_tasks_groups_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * get all email groups in table
     * @param boolean $getDisabled just get any group with status=1 if false, otherwise get all
     * @param int     $limit       limit of result
     * @param bool    $pagin       paging or not (default true)
     * @return array array object email group entity
     */
    public function getAll($getDisabled = true, $limit = 0, $paging = true)
    {
        $elements = ['order' => $this->_primaryKey . ' DESC', 'paging' => $paging];

        if (empty($limit)) {
            $elements['paging'] = false;
        } else {
            $elements['pagesize'] = $limit;
        }

        if (!$getDisabled) {
            $elements['where'][$this->_fieldPrefix . 'status'] = 1;
        }

        $list = $this->getPagingData($elements);

        return $this->parseEntities($list);
    }

    public function loadForEmails($emails = [])
    {
        if (empty($emails)) {
            return [];
        }

        $sql = 'SELECT * FROM `' . $this->_tableEmailsGroups . '` ' .
        'WHERE ' . $this->_emailsGroupsPrefix . 'email_id IN (' . VSString::implode(',', VSArray::parseInt( VSArray::keys($emails))) . ') ';

        $list     = $this->query($sql);
        $groupIds = [];

        foreach ($list as $v) {
            $groupIds[] = $v[$this->_emailsGroupsPrefix . 'group_id'];
        }

        $groups = $this->getByIds($groupIds);

        foreach ($list as $v) {
            $emails[$v[$this->_emailsGroupsPrefix . 'email_id']]->addGroup($groups[$v[$this->_emailsGroupsPrefix . 'group_id']]);
        }
    }

    public function loadForTasks($tasks = [])
    {
        if (empty($tasks)) {
            return [];
        }

        $sql = 'SELECT * FROM `' . $this->_tableTasksGroups . '` ' .
        'WHERE ' . $this->_tasksGroupsPrefix . 'task_id IN (' . VSString::implode(',', VSArray::parseInt( VSArray::keys($tasks))) . ') ';

        $list     = $this->query($sql);
        $groupIds = [];

        foreach ($list as $v) {
            $groupIds[] = $v[$this->_tasksGroupsPrefix . 'group_id'];
        }

        $groups = $this->getByIds($groupIds);

        foreach ($list as $v) {
            $tasks[$v[$this->_tasksGroupsPrefix . 'task_id']]->addGroup($groups[$v[$this->_tasksGroupsPrefix . 'group_id']]);
        }
    }

    public function addEmailsGroups($groupId = 0, $emailIds = [])
    {
        if (empty($groupId) || empty($emailIds)) {
            throw new VSException('Nhóm không tồn tại hoặc chưa có email nào được chọn', 'email_add_emails_groups_error_params');
        }

        $groupId = intval($groupId);

        // Remove first
        $deleteSql = 'DELETE FROM `' . $this->_tableEmailsGroups . '` ' .
        'WHERE ' . $this->_emailsGroupsPrefix . 'group_id=? ' .
        'AND ' . $this->_emailsGroupsPrefix . 'email_id IN (' . VSString::implode(',', VSArray::parseInt( $emailIds)) . ')';
        $this->query($deleteSql, [$groupId]);

        // Start building mass insert query
        $data = [
            $this->_emailsGroupsPrefix . 'group_id' => $groupId,
        ];

        $arrValues = $arrBind = [];
        foreach ($emailIds as $email) {
            $data[$this->_emailsGroupsPrefix . 'email_id'] = intval($email);

            $arrValues = VSArray::merge(VSArray::values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableEmailsGroups . '` ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Add group to list emails error.');
        }

        return true;
    }

    public function removeEmailGroup($groupId = 0, $emailId = 0)
    {
        if (empty($groupId) || empty($emailId)) {
            throw new VSException('ID nhóm hoặc ID email rỗng', 'email_remove_email_group_error_empty');
        }

        $groupId = intval($groupId);
        $emailId = intval($emailId);

        return $this->massDelete([
            $this->_emailsGroupsPrefix . 'group_id' => $groupId,
            $this->_emailsGroupsPrefix . 'email_id' => $emailId,
        ], $this->_tableEmailsGroups);
    }

    public function addTasksGroups($taskId = 0, $groupIds = [])
    {
        if (empty($taskId)) {
            throw new VSException('Tác vụ không tồn tại', 'email_add_tasks_groups_task_not_exist');
        }

        $taskId = intval($taskId);

        // Remove first
        $deleteSql = 'DELETE FROM `' . $this->_tableTasksGroups . '` ' .
        'WHERE ' . $this->_tasksGroupsPrefix . 'task_id=?';
        $this->query($deleteSql, [$taskId]);

        if (empty($groupIds)) {
            return true;
        }

        // Start building mass insert query
        $data = [
            $this->_tasksGroupsPrefix . 'task_id' => $taskId,
        ];

        $arrValues = $arrBind = [];
        foreach ($groupIds as $groupId) {
            $data[$this->_tasksGroupsPrefix . 'group_id'] = intval($groupId);

            $arrValues = VSArray::merge(VSArray::values($data), $arrValues);
            $arrBind[] = '(?,?)';
        }

        $insertSql = 'INSERT INTO `' . $this->_tableTasksGroups . '` ' .
        '(' . VSDatabase::getColumnString('', VSArray::keys($data)) . ')' .
        ' VALUES ' . implode(',', $arrBind);

        $result = $this->query($insertSql, $arrValues);
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Add groups to task email error.');
        }

        return true;
    }

    public function removeTaskGroup($groupId = 0, $taskId = 0)
    {
        if (empty($groupId) || empty($taskId)) {
            throw new VSException('ID nhóm hoặc ID tác vụ rỗng', 'email_remove_task_group_error_empty');
        }

        $groupId = intval($groupId);
        $taskId  = intval($taskId);

        return $this->massDelete([
            $this->_tasksGroupsPrefix . 'group_id' => $groupId,
            $this->_tasksGroupsPrefix . 'task_id'  => $taskId,
        ], $this->_tableTasksGroups);
    }
}
