<?php
/**
 * Class VSPosModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'poss';
    protected $_primaryKey = 'poss_id';
    protected $_fieldPrefix = 'poss_';

    protected $_tableRole = TABLE_PREFIX.'pos_roles';
    protected $_rolePrefix = 'pos_roles_';

    protected $_tableAdmin = TABLE_PREFIX.'admin';
    protected $_adminPrefix = 'admin_';

    protected $_tableGroup = TABLE_PREFIX.'groups';
    protected $_groupPrefix = 'groups_';

    public $modelTarget = null;
    public $modelTargetWeekdays = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPosEntity');

        $this->modelTarget = VSModel::getInstance()->load($this, 'Target');
        $this->modelTargetWeekdays = VSModel::getInstance()->load($this,'TargetWeekdays');
    }


    public function getAll($filters = array())
    {
        $elements = array();
        $where    = array();
        if (isset($filters['status']) && $filters['status'] === true) {
            $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        }

        $elements['where'] = $where;

        $data     = $this->getPaging($elements);
        $this->_poss  = $this->parseEntities($data);

        return $this->_poss;
    }

    public function __addRoles($posId = 0, $data = array())
    {
        if (empty($posId)) {
            throw new VSException(__METHOD__.' - Pos id is empty to add role');
        }

        foreach ($data['user_id'] as $key => $userId) {
            if (empty($userId)) {
                continue;
            }
            if (empty($data['group_id'][$key])) {
                continue;
            }

            $this->insert(array(
                $this->_rolePrefix.'pos_id' => $posId,
                $this->_rolePrefix.'user_id' => $userId,
                $this->_rolePrefix.'group_id' => $data['group_id'][$key]
            ), $this->_tableRole);
        }
    }

    public function __addTargets($posId = 0, $data = array())
    {
        if (empty($posId)) {
            throw new VSException(__METHOD__.' - Pos id is empty to add target');
        }

        $modelProduct = VSModel::getInstance()->load('Product');

        foreach ($data['product_ids'] as $key => $productId) {
            if (empty($productId)) {
                continue;
            }

            $product = $modelProduct->getItem($productId);
            $targetData = array(
                'pos_id' => $posId,
                'product_id' => $product->getId(),
                'product_title' => $product->getTitle(),
                'product_sku' => $product->getSku()
            );
            $targetId = $this->modelTarget->add($targetData);

            $targetWeekdaysData = array(
                'target_id' => $targetId,
                'monday' => $data[1][$key],
                'tuesday' => $data[2][$key],
                'wednesday' => $data[3][$key],
                'thursday' => $data[4][$key],
                'friday' => $data[5][$key],
                'saturday' => $data[6][$key],
                'sunday' => $data[7][$key]
            );

            $this->modelTargetWeekdays->add($targetWeekdaysData);
        }
    }

    public function add($data = array())
    {
        $this->start();
        parent::setNoCommit();
        // First add pos data
        $posId = parent::add($data);

        // Add roles to pos
        $this->__addRoles($posId, $data['roles']);
        $this->__addTargets($posId, $data['targets']);

        $this->end();
    }

    public function removeRole($posId, $userId)
    {
        $result = $this->massDelete(array(
            $this->_rolePrefix.'pos_id' => $posId,
            $this->_rolePrefix.'user_id' => $userId
        ), $this->_tableRole);

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình xoá vai trò', 'pos_remove_role_error');
        }
    }

    public function changeGroup($posId, $userId, $groupId)
    {
        $sql = 'UPDATE '.$this->_tableRole.'
            SET '.$this->_rolePrefix.'group_id = ?
            WHERE '.$this->_rolePrefix.'pos_id = ?
            AND '.$this->_rolePrefix.'user_id = ?';

        $result = $this->query($sql, array($groupId, $posId, $userId));
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật vai trò', 'pos_change_group_error');
        }
    }

    public function changeUser($posId, $userId, $newUserId)
    {
        $sql = 'UPDATE '.$this->_tableRole.'
            SET '.$this->_rolePrefix.'user_id = ?
            WHERE '.$this->_rolePrefix.'pos_id = ?
            AND '.$this->_rolePrefix.'user_id = ?';

        $result = $this->query($sql, array($newUserId, $posId, $userId));
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật người dùng', 'pos_change_user_error');
        }
    }

    public function edit($posId = 0, $data = array())
    {
        $this->start();
        parent::setNoCommit();
        parent::edit($posId, $data);

        // Add roles to pos
        $this->__addRoles($posId, $data['roles']);
        $this->__addTargets($posId, $data['targets']);

        $this->end();
    }

    public function loadRoles(VSPosEntity $pos)
    {
        $sql = 'SELECT * FROM '.$this->_tableRole.' r
            LEFT JOIN '.$this->_tableAdmin.' a
            ON a.'.$this->_adminPrefix.'id=r.'.$this->_rolePrefix.'user_id
            LEFT JOIN '.$this->_tableGroup.' g
            ON g.'.$this->_groupPrefix.'id=r.'.$this->_rolePrefix.'group_id
            WHERE '.$this->_rolePrefix.'pos_id='.$pos->getId();
        $data = $this->query($sql);

        $modelAdmin = VSModel::getInstance()->load('Admin');
        $modelPermission = VSModel::getInstance()->load('Permission');
        $modelGroup = VSModel::getInstance()->load($modelPermission, 'Group');
        foreach ($data as $row) {
            $user = $modelAdmin->parseEntity($row);
            $group = $modelGroup->parseEntity($row);
            $user->addGroup($group);
            $pos->addUser($user);
        }
    }

    public function loadTargets(VSPosEntity $pos) {
        $targets = $this->modelTarget->getByPos($pos);
        $pos->addTargets($targets);

        return $targets;
    }

    public function getItem($itemId = 0, $reload = false)
    {
        $pos = parent::getItem($itemId, $reload);
        // Get roles
        $this->loadRoles($pos);
        // Get targets
        $this->loadTargets($pos);

        return $pos;
    }
}
