<?php
/**
 * Class VSUserGroupModel
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSUserGroupModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'user_groups';
    protected $_primaryKey  = 'user_groups_id';
    protected $_fieldPrefix = 'user_groups_';

    protected $_tableUser  = TABLE_PREFIX . 'users_groups';
    protected $_userPrefix = 'users_groups_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Load all groups for list of users.
     * @param  array  $users [description]
     * @return [type]        [description]
     * @author BabyWolf (Tony Nguyen)
     */
    public function loadForUsers($users = [])
    {
        if (empty(VSSetting::s('user_use_group', 0)) || empty($users)) {
            return;
        }

        $sql = 'SELECT g.*, ug.' . $this->_userPrefix . 'user_id FROM ' . $this->_tableName . ' g ' .
        'LEFT JOIN ' . $this->_tableUser . ' ug ON ug.' . $this->_userPrefix . 'group_id=g.' . $this->_primaryKey . ' ' .
        'WHERE ug.' . $this->_userPrefix . 'user_id IN (' . VSString::implode(',', VSArray::parseInt( VSArray::keys($users))) . ')';
        $data = $this->query($sql);

        $groups = [];
        foreach ($data as $row) {
            if (isset($groups[$row[$this->_primaryKey]])) {
                $group = $groups[$row[$this->_userPrefix . 'group_id']];
            } else {
                $group                   = clone $this->_entity->init($row);
                $groups[$group->getId()] = $group;
            }

            $users[$row[$this->_userPrefix . 'user_id']]->addParent($group);
        }

        return $groups;
    }

    public function getAll($filters = [])
    {
        $sql = 'SELECT * FROM ' . $this->_tableName;

        $conditions = [];

        if (isset($filters['status'])) {
            $conditions[] = $this->_fieldPrefix . 'status = ' . $filters['status'];
        }

        if(!empty($conditions)) $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);

        $order = ' ORDER BY ' . $this->_primaryKey . ' DESC';
        $sql .= $order;

        $limit = VSSetting::s(VSRequest::vs(0) . '_admin_limit', 15);
        if (!empty($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, $paging);

        $groups = [];
        foreach ($data as $k => $v) {
            $group                   = clone $this->_entity->init($v);
            $groups[$group->getId()] = $group;
        }

        $this->_items += $groups;

        return $groups;
    }
}
