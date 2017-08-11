<?php
/**
 * Class VSStoreModel
 * @category Module
 * @package Store
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
 */

class VSStoreModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'stores';
    protected $_primaryKey = 'stores_id';
    protected $_fieldPrefix = 'stores_';

    protected $_tableRole = TABLE_PREFIX.'store_roles';
    protected $_rolePrefix = 'store_roles_';

    protected $_tableAdmin = TABLE_PREFIX.'admin';
    protected $_adminPrefix = 'admin_';

    protected $_tableGroup = TABLE_PREFIX.'groups';
    protected $_groupPrefix = 'groups_';

    public $modelTarget = null;
    public $modelTargetWeekdays = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSStoreEntity');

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
        $this->_stores  = $this->parseEntities($data);

        return $this->_stores;
    }

    public function __addRoles($storeId = 0, $data = array())
    {
        if (empty($storeId)) {
            throw new VSException(__METHOD__.' - Store id is empty to add role');
        }

        foreach ($data['user_id'] as $key => $userId) {
            if (empty($userId)) {
                continue;
            }
            if (empty($data['group_id'][$key])) {
                continue;
            }

            $this->insert(array(
                $this->_rolePrefix.'store_id' => $storeId,
                $this->_rolePrefix.'user_id' => $userId,
                $this->_rolePrefix.'group_id' => $data['group_id'][$key]
            ), $this->_tableRole);
        }
    }

    public function __addTargets($storeId = 0, $data = array())
    {
        if (empty($storeId)) {
            throw new VSException(__METHOD__.' - Store id is empty to add target');
        }

        $store = $this->getItem($storeId);
        $modelProduct = VSModel::getInstance()->load('Product');

        $targetTime = $this->modelTarget->countByStoreId($storeId);
        if($data['save_type'] == 0) {
            // Not first time setup
            if($targetTime > 0) {
                $target = $this->modelTarget->getLastByStore($store);
                // Copy from old target
                foreach($target->productTargets() as $productTarget) {
                    $data['product_ids'][] = $productTarget->getProductId();
                    $data['1'][] = $productTarget->getMonday();
                    $data['2'][] = $productTarget->getTuesday();
                    $data['3'][] = $productTarget->getWednesday();
                    $data['4'][] = $productTarget->getThursday();
                    $data['5'][] = $productTarget->getFriday();
                    $data['6'][] = $productTarget->getSaturday();
                    $data['7'][] = $productTarget->getSunday();
                }
            }

            $targetTime++;
            $targetId = $this->modelTarget->add(array(
                'store_id' => $storeId,
                'time' => $targetTime
            ));
        }
        else {
            // Editing saving type
            $target = $this->modelTarget->getLastByStore($store);
            $targetId = $target->getId();
        }

        foreach ($data['product_ids'] as $key => $productId) {
            if (empty($productId)) {
                continue;
            }

            $product = $modelProduct->getItem($productId);
            $targetWeekdaysData = array(
                'target_id' => $targetId,
                'product_id' => $product->getId(),
                'product_title' => $product->getTitle(),
                'product_sku' => $product->getSku(),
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
        // First add store data
        $storeId = parent::add($data);

        // Add roles to store
        $this->__addRoles($storeId, $data['roles']);
        $this->__addTargets($storeId, $data['targets']);

        $this->end();
    }

    public function removeRole($storeId, $userId)
    {
        $result = $this->massDelete(array(
            $this->_rolePrefix.'store_id' => $storeId,
            $this->_rolePrefix.'user_id' => $userId
        ), $this->_tableRole);

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình xoá vai trò', 'store_remove_role_error');
        }
    }

    public function changeGroup($storeId, $userId, $groupId)
    {
        $sql = 'UPDATE '.$this->_tableRole.'
            SET '.$this->_rolePrefix.'group_id = ?
            WHERE '.$this->_rolePrefix.'store_id = ?
            AND '.$this->_rolePrefix.'user_id = ?';

        $result = $this->query($sql, array($groupId, $storeId, $userId));
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật vai trò', 'store_change_group_error');
        }
    }

    public function changeUser($storeId, $userId, $newUserId)
    {
        $sql = 'UPDATE '.$this->_tableRole.'
            SET '.$this->_rolePrefix.'user_id = ?
            WHERE '.$this->_rolePrefix.'store_id = ?
            AND '.$this->_rolePrefix.'user_id = ?';

        $result = $this->query($sql, array($newUserId, $storeId, $userId));
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật người dùng', 'store_change_user_error');
        }
    }

    public function edit($storeId = 0, $data = array())
    {
        $this->start();
        parent::setNoCommit();
        parent::edit($storeId, $data);

        // Add roles to store
        $this->__addRoles($storeId, $data['roles']);
        $this->__addTargets($storeId, $data['targets']);

        $this->end();
    }

    public function loadRoles(VSStoreEntity $store)
    {
        $sql = 'SELECT * FROM '.$this->_tableRole.' r
            LEFT JOIN '.$this->_tableAdmin.' a
            ON a.'.$this->_adminPrefix.'id=r.'.$this->_rolePrefix.'user_id
            LEFT JOIN '.$this->_tableGroup.' g
            ON g.'.$this->_groupPrefix.'id=r.'.$this->_rolePrefix.'group_id
            WHERE '.$this->_rolePrefix.'store_id='.$store->getId();
        $data = $this->query($sql);

        $modelAdmin = VSModel::getInstance()->load('Admin');
        $modelPermission = VSModel::getInstance()->load('Permission');
        $modelGroup = VSModel::getInstance()->load($modelPermission, 'Group');
        foreach ($data as $row) {
            $user = $modelAdmin->parseEntity($row);
            $group = $modelGroup->parseEntity($row);
            $user->addGroup($group);
            $store->addUser($user);
        }
    }

    public function loadTargets(VSStoreEntity $store)
    {
        $target = $this->modelTarget->getLastByStore($store);
        $store->addTargets(array($target->getId() => $target));
    }

    public function getItem($itemId = 0, $reload = false)
    {
        $store = parent::getItem($itemId, $reload);
        // Get roles
        $this->loadRoles($store);
        // Get targets
        $this->loadTargets($store);

        return $store;
    }
}
