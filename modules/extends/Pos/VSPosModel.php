<?php
/**
 * Class VSPosModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

require_once __DIR__ . DS . 'VSPosStatistic' . PHP_EXT;

class VSPosModel extends VSModelERP
{
    protected $_tableName   = TABLE_PREFIX . 'poss';
    protected $_primaryKey  = 'poss_id';
    protected $_fieldPrefix = 'poss_';

    protected $_tableRole  = TABLE_PREFIX . 'pos_roles';
    protected $_prefixRole = 'pos_roles_';

    protected $_tableAdmin  = TABLE_PREFIX . 'admin';
    protected $_prefixAdmin = 'admin_';

    protected $_tableGroup  = TABLE_PREFIX . 'groups';
    protected $_prefixGroup = 'groups_';

    protected $_tablePermission  = TABLE_PREFIX . 'permissions';
    protected $_prefixPermission = 'permissions_';

    protected $_tableGroupPermission  = TABLE_PREFIX . 'groups_permissions';
    protected $_prefixGroupPermission = 'groups_permissions_';

    protected $_tablePosWarehouse  = TABLE_PREFIX . 'pos_warehouses';
    protected $_prefixPosWarehouse = 'pos_warehouses_';

    protected $_tableTransactionCategory  = TABLE_PREFIX . 'pos_transaction_category';
    protected $_prefixTransactionCategory = 'pos_transaction_category_';

    public $modelTarget         = null;
    public $modelTargetPrice    = null;
    public $modelTargetWeekdays = null;

    protected $_userPosIds = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPosEntity');

        $this->modelTarget         = VSModel::load($this, 'Target/');
        $this->modelTargetPrice    = VSModel::load($this, 'Target/TargetPrice');
        $this->modelTargetWeekdays = VSModel::load($this, 'Target/TargetWeekdays');
        $this->admin               = VSAdmin::getInstance()->getAuthenticated();
    }

    /**
     * Overwite method of VSModelBackend::updateField.
     * Trigger if the update field is status. Update Warehouse and Accounting as well.
     * @param  integer $posId
     * @param  string  $field
     * @param  string  $value
     * @return string - Updated value.
     */
    public function updateField($posId = 0, $field = '', $value = '')
    {
        parent::updateField($posId, $field, $value);

        $modelAccounting = VSModel::load('Accounting');
        $accounting      = $modelAccounting->hasDefaultOfObject('Pos', $posId);
        // If default accounting does exist, synchronize status
        if (false !== $accounting) {
            $modelAccounting->updateField($accounting->getId(), $field, $value);
        }

        $warehouse = $this->hasWarehouse($posId);
        if (false !== $warehouse) {
            $modelWarehouse = VSModel::load('Warehouse');
            $modelWarehouse->updateField($warehouse->getId(), $field, $value);
        }

        return $value;
    }

    /**
     * Overwrite method of parent.
     * @param  integer $posId
     */
    public function remove($posId = 0)
    {
        parent::remove($posId);
        $warehouse = $this->hasWarehouse($posId);
        if (false !== $warehouse) {
            $modelWarehouse = VSModel::load('Warehouse');
            $modelWarehouse->remove($warehouse->getId());
        }

        // Load accounting model
        $modelAccounting = VSModel::load('Accounting');
        // No need to create account if this POS has already have account
        $accounting = $modelAccounting->hasDefaultOfObject('Pos', $posId, true);
        // If default accounting does not exist, create it
        if (false !== $accounting) {
            $modelAccounting->remove($accounting->getId());
        }
        // Clean sales with empty pos id
        $modelSale = VSModel::load($this,'Sale/');
        $modelSale->clean();
    }

    /**
     * Recover a POS from trash.
     * @param  VSPosEntity $pos
     */
    public function recover(VSPosEntity $pos)
    {
        $this->updateField($pos->getId(), 'is_deleted', 0);
        $warehouse = $this->hasWarehouse($pos->getId());
        if (false !== $warehouse) {
            $modelWarehouse = VSModel::load('Warehouse');
            $modelWarehouse->updateField($warehouse->getId(), 'is_deleted', 0);
        }

        // Load accounting model
        $modelAccounting = VSModel::load('Accounting');
        // No need to create account if this POS has already have account
        $accounting = $modelAccounting->hasDefaultOfObject('Pos', $pos->getId(), true);
        // If default accounting does not exist, create it
        if (false !== $accounting) {
            $modelAccounting->updateField($accounting->getId(), 'is_deleted', 0);
        }
    }

    /**
     * Move a POS to trash.
     * @param  VSPosEntity $pos
     */
    public function trash(VSPosEntity $pos)
    {
        $this->updateField($pos->getId(), 'is_deleted', 1);
        $warehouse = $this->hasWarehouse($pos->getId());
        if (false !== $warehouse) {
            $modelWarehouse = VSModel::load('Warehouse');
            $modelWarehouse->updateField($warehouse->getId(), 'is_deleted', 1);
        }

        // Load accounting model
        $modelAccounting = VSModel::load('Accounting');
        // No need to create account if this POS has already have account
        $accounting = $modelAccounting->hasDefaultOfObject('Pos', $pos->getId(), true);
        // If default accounting does not exist, create it
        if (false !== $accounting) {
            $modelAccounting->updateField($accounting->getId(), 'is_deleted', 1);
        }
    }

    public function suggest($keyword = '', $ignoreIds = '', $limit = 30)
    {
        if (empty($keyword)) {
            return array();
        }

        $joins        = [];
        $conditions   = [];
        $conditions[] = 'p.' . $this->_fieldPrefix . 'title LIKE (' . $this->doQuote('%' . $keyword . '%') . ')
            AND p.' . $this->_fieldPrefix . 'is_deleted = 0
            AND p.' . $this->_fieldPrefix . 'status = 1';

        if (!empty($ignoreIds)) {
            $conditions[] = 'p.' . $this->_primaryKey . ' NOT IN(' . $ignoreIds . ')';
        }

        if (!$this->admin->hasPermission('pos/owner')) {
            $joins[] = 'LEFT JOIN ' . $this->_tableRole . ' r
                ON r.' . $this->_prefixRole . 'pos_id = ' . $this->_primaryKey;
            $conditions[] = 'r.' . $this->_prefixRole . 'user_id = ' . $this->admin->getId();
        }

        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';
        if (!empty($joins)) {
            $sql .= VSString::implode(' ', $joins);
        }

        $sql .= 'WHERE ' . VSString::implode(' AND ', $conditions) . ' LIMIT 0,' . $limit;

        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    public function getWarehouseIdsByUser(VSAdminEntity $user)
    {
        if ($user->hasPermission('pos/owner')) {
            return;
        }

        $sql = 'SELECT ' . $this->_prefixPosWarehouse . 'warehouse_id AS id FROM ' . $this->_tablePosWarehouse . ' pw
            LEFT JOIN ' . $this->_tableRole . ' r
                ON r.' . $this->_prefixRole . 'pos_id = ' . $this->_prefixPosWarehouse . 'pos_id
            WHERE r.' . $this->_prefixRole . 'user_id = ' . $user->getId();
        $data = $this->query($sql);

        $ids = array();
        foreach ($data as $row) {
            $ids[] = $row['id'];
        }

        return $ids;
    }

    public function getIdsByUser(VSAdminEntity $user)
    {
        if ($user->hasPermission('pos/owner')) {
            return;
        }

        if (isset($this->_userPosIds[$user->getId()])) {
            return $this->_userPosIds[$user->getId()];
        }

        $data = $this->get(array(), array(
            $this->_prefixRole . 'user_id' => $user->getId(),
        ), '', $this->_tableRole);

        $ids = array();
        foreach ($data as $row) {
            $ids[] = $row[$this->_prefixRole . 'pos_id'];
        }

        $this->_userPosIds[$user->getId()] = $ids;

        return $ids;
    }
    /**
     * Load permissions for users in POS.
     * @param  VSAdminEntity $admin
     */
    public function loadAdminPermissions(VSAdminEntity $admin)
    {
        // First get all group that this user belong to
        $sql = 'SELECT p.' . $this->_prefixPermission . 'id, ' . $this->_prefixPermission . 'path FROM ' . $this->_tableRole . ' r
            LEFT JOIN ' . $this->_tableGroup . ' g
                ON g.' . $this->_prefixGroup . 'id = r.' . $this->_prefixRole . 'group_id
            LEFT JOIN ' . $this->_tableGroupPermission . ' gp
                ON gp.' . $this->_prefixGroupPermission . 'group_id = g.' . $this->_prefixGroup . 'id
            RIGHT JOIN ' . $this->_tablePermission . ' p
                ON p.' . $this->_prefixPermission . 'id = gp.' . $this->_prefixGroupPermission . 'permission_id
            WHERE r.' . $this->_prefixRole . 'user_id = ' . $admin->getId() . '
            GROUP BY ' . $this->_prefixPermission . 'id';
        $data = $this->query($sql);

        $modelPermission = VSModel::load('Permission');
        foreach ($data as $row) {
            $permission = $modelPermission->parseEntity($row);
            $admin->setPermission($permission->getPath(), true);
        }
    }

    public function countByPosType($type = '')
    {
        $condition = '';
        if ($type == 'enable') {
            $condition = $this->_fieldPrefix . 'status = 1 AND ' . $this->_fieldPrefix . 'is_deleted = 0';
        }
        if ($type == 'disable') {
            $condition = $this->_fieldPrefix . 'status = 0 AND ' . $this->_fieldPrefix . 'is_deleted = 0';
        }

        if ($type == 'trash') {
            $condition = $this->_fieldPrefix . 'is_deleted = 1';
        }

        return $this->count($condition);
    }

    public function getAll($filters = array())
    {
        $sql = 'SELECT p.* FROM ' . $this->_tableName . ' p ';

        $isSearch   = false;
        $joins      = array();
        $conditions = array();

        if (!empty($filters['store'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['store']);
            $noSpace      = str_replace(' ', '', $cleanKeyword);
            if (strlen($noSpace) < 3) {
                VSAlert::setWarning(
                    $this->lang->t('pos_search_pos_length_warning',
                        'Từ khoá tìm kiếm cho cửa hàng phải có ít nhất 3 ký tự (không tính khoảng trắng và các ký tự đặc biệt). Hệ thống đã tự loại bỏ tiêu chí này cho kết quả hiển thị.')
                );
            } else {
                $conditions[] = 'MATCH(p.' . $this->_fieldPrefix . 'title, p.' . $this->_fieldPrefix . 'description, p.' . $this->_fieldPrefix . 'address)
                    AGAINST(' . $this->doQuote($cleanKeyword) . ' IN NATURAL LANGUAGE MODE)';
            }

            unset($filters['store']);
        }

        if (!empty($filters['phone'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['phone']);
            $noSpace      = str_replace(' ', '', $cleanKeyword);
            if (strlen($noSpace) < 3) {
                VSAlert::setWarning(
                    $this->lang->t('pos_search_phone_length_warning',
                        'Điện thoại nhập vào phải có ít nhất 3 ký tự (không tính khoảng trắng và các ký tự đặc biệt). Hệ thống đã tự loại bỏ tiêu chí này cho kết quả hiển thị.')
                );
            } else {
                $conditions[] = 'p.' . $this->_fieldPrefix . 'phone LIKE ' . $this->doQuote('%' . $cleanKeyword . '%');
            }

            unset($filters['phone']);
        }

        if (isset($filters['date_range']) && $filters['date_range'] instanceof VSDateTimeRange) {
            $dateRange    = $filters['date_range'];
            $conditions[] = 'p.' . $this->_fieldPrefix . 'created_at
                BETWEEN ' . $this->doQuote($dateRange->getStartDate()->format(VSDateTime::DB_DATETIME)) . '
                AND ' . $this->doQuote($dateRange->getEndDate()->format(VSDateTime::DB_DATETIME));
            unset($filters['date_range']);
        }

        // Make status condition default is enabled filter.
        if (!isset($filters['status'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'status = 1';
        } elseif ($filters['status'] !== 'all') {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'status = ' . intval($filters['status']);
            unset($filters['status']);
        }

        // Make deleted condition default is not deleted filter.
        if (!isset($filters['is_deleted'])) {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'is_deleted = 0';
        } elseif ($filters['is_deleted'] !== 'all') {
            $conditions[] = 'p.' . $this->_fieldPrefix . 'is_deleted = ' . intval($filters['is_deleted']);
            unset($filters['is_deleted']);
        }

        if (!$this->admin->hasPermission('pos/owner')) {
            $joins[] = 'LEFT JOIN ' . $this->_tableRole . ' r
                ON r.' . $this->_prefixRole . 'pos_id = ' . $this->_primaryKey;
            $conditions[] = 'r.' . $this->_prefixRole . 'user_id = ' . $this->admin->getId();
        }

        // Get sort filters
        if (isset($filters['sort'])) {
            $sort = $filters['sort'];
            unset($filters['sort']);
        }

        /**
         * Simple filters
         */
        foreach ($filters as $key => $value) {
            if (!$this->_entity->hasField($value)) {
                continue;
            }

            $conditions[] = 'p.' . $this->_fieldPrefix . $key . ' = ' . $value;
        }

        /**
         * For sorting
         */
        $order = '';
        if ($isSearch === false) {
            // Default sorting
            $order = 'ORDER BY p.' . $this->_fieldPrefix . 'title';
            if (!empty($sort)) {
                $order = 'ORDER BY ' . $this->_buildSortQuery($sort);
            }
        }

        if (!empty($joins)) {
            $sql .= VSString::implode(' ', $joins);
        }

        if (!empty($conditions)) {
            $sql .= ' WHERE ' . VSString::implode(' AND ', $conditions);
        }

        $sql .= ' ' . $order;

        $limit = 15;
        if (isset($filters['limit'])) {
            $limit = $filters['limit'];
        }

        $data = $this->getPagingByCustomSQL($sql, $limit, true);
        $poss = $this->parseEntities($data);

        return $poss;
    }

    /**
     * Check if a user has role in POS yet.
     * @param  integer $posId   - POS id.
     * @param  integer $userId  - User id.
     * @param  integer $groupId - Group id.
     * @return boolean
     */
    public function hasRole($posId, $userId, $groupId)
    {
        $result = $this->count(
            $this->_prefixRole . 'pos_id = ' . $posId .
            ' AND ' . $this->_prefixRole . 'user_id = ' . $userId .
            ' AND ' . $this->_prefixRole . 'group_id'
            , $this->_tableRole);

        return $result > 0;
    }

    /**
     * Change role for a user in pos.
     * @param  integer $posId   - POS id.
     * @param  integer $userId  - User id.
     * @param  integer $groupId - Group id.
     * @return boolean
     */
    public function changeGroup($posId, $userId, $groupId)
    {
        if ($this->hasRole($posId, $userId, $groupId)) {
            $result = $this->update(array(
                $this->_prefixRole . 'group_id' => $groupId,
            ), array(
                $this->_prefixRole . 'pos_id'  => $posId,
                $this->_prefixRole . 'user_id' => $userId,
            ), '', $this->_tableRole);

            if (false === $result) {
                throw new VSException('Có lỗi xảy ra trong quá trình cập nhật vai trò', 'pos_update_role_error');
            }

            return true;
        }

        $result = $this->insert(array(
            $this->_prefixRole . 'pos_id'   => $posId,
            $this->_prefixRole . 'user_id'  => $userId,
            $this->_prefixRole . 'group_id' => $groupId,
        ), $this->_tableRole);

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật vai trò', 'pos_update_role_error');
        }

        return true;
    }

    public function __addRoles($posId = 0, $data = array())
    {
        if (empty($posId)) {
            throw new VSException(__METHOD__ . ' - Pos id is empty to add role');
        }

        foreach ($data['user_id'] as $key => $userId) {
            if (empty($userId)) {
                continue;
            }
            if (empty($data['group_id'][$key])) {
                continue;
            }

            $this->insert(array(
                $this->_prefixRole . 'pos_id'   => $posId,
                $this->_prefixRole . 'user_id'  => $userId,
                $this->_prefixRole . 'group_id' => $data['group_id'][$key],
            ), $this->_tableRole);
        }
    }

    public function __addTargets($posId = 0, $data = array())
    {
        if (empty($posId)) {
            throw new VSException(__METHOD__ . ' - Pos id is empty to add target');
        }

        $modelProduct = VSModel::load('Product');

        foreach ($data['product_ids'] as $key => $productId) {
            if (empty($productId)) {
                continue;
            }

            $product    = $modelProduct->getItem($productId);
            $targetData = array(
                'creator_id'    => $this->_getCreatorId(),
                'pos_id'        => $posId,
                'product_id'    => $product->getId(),
                'product_title' => $product->getTitle(),
                'product_sku'   => $product->getSku(),
            );
            $targetId = $this->modelTarget->add($targetData);

            $this->modelTargetPrice->add(array(
                'target_id' => $targetId,
                'price'     => $product->getPrice(),
            ));

            $targetWeekdaysData = array(
                'target_id' => $targetId,
                'monday'    => $data[1][$key],
                'tuesday'   => $data[2][$key],
                'wednesday' => $data[3][$key],
                'thursday'  => $data[4][$key],
                'friday'    => $data[5][$key],
                'saturday'  => $data[6][$key],
                'sunday'    => $data[7][$key],
            );

            $this->modelTargetWeekdays->add($targetWeekdaysData);
        }
    }

    /**
     * Check if the POS has internal warehouse yet.
     * @param  integer $posId - Id of POS to retrieve warehouse.
     * @return mixed - FALSE if no warehouse yet, ware house entity if there is ware house
     */
    public function hasWarehouse($posId = 0)
    {
        $data = $this->get(array(), array(
            $this->_prefixPosWarehouse . 'pos_id'      => intval($posId),
            $this->_prefixPosWarehouse . 'is_internal' => 1,
        ), '', $this->_tablePosWarehouse);

        if (empty($data)) {
            return false;
        }

        $row            = VSArray::first($data);
        $warehouseId    = $row[$this->_prefixPosWarehouse . 'warehouse_id'];
        $modelWarehouse = VSModel::load('Warehouse');
        // Check if warehouse is alreay exist
        $warehouse = $modelWarehouse->hasId($warehouseId);
        if (false === $warehouse) {
            // Warehouse does not existd, delete the relationship
            $this->massDelete(array(
                $this->_prefixPosWarehouse . 'warehouse_id' => $warehouseId,
            ), $this->_tablePosWarehouse);

            return false;
        }

        return $warehouse;
    }

    /**
     * Update warehouse, add products and synchronize POS information.
     * @param  integer $posId - Id of pos.
     * @param  array   $data  - Data to add to warehouse.
     */
    private function __updateWarehouse($posId = 0, $data = array())
    {
        // Checking pos id
        if (empty($posId)) {
            throw new VSException(__METHOD__ . ' - Pos id is empty to add products to warehouse');
        }
        // No need to do anything if data is empty
        if (empty($data['product_ids'])) {
            return;
        }

        // Check if POS has its internal warehouse yet
        $pos            = parent::getItem($posId);
        $warehouse      = $this->hasWarehouse($posId);
        $modelWarehouse = VSModel::load('Warehouse');
        if (false === $warehouse) {
            // Creating internal warehouse with info same as POS
            $warehouseId = $modelWarehouse->add(array(
                'creator_id'  => $this->_getCreatorId(),
                'title'       => $pos->getTitle(),
                'description' => $pos->getDescription(),
                'phone'       => $pos->getPhone(),
                'email'       => $pos->getEmail(),
                'address'     => $pos->getAddress(),
                'status'      => 1,
            ));

            // Mapping created warehouse as POS' internal warehouse
            $this->insert(array(
                $this->_prefixPosWarehouse . 'pos_id'       => $posId,
                $this->_prefixPosWarehouse . 'warehouse_id' => $warehouseId,
                $this->_prefixPosWarehouse . 'is_internal'  => 1,
            ), $this->_tablePosWarehouse);

            $warehouse = $modelWarehouse->getItem($warehouseId);
        } else {
            // Synchronize internal warehouse info with POS if warehouse is existed
            $modelWarehouse->edit($warehouse->getId(), $pos->toArray(true));
            $warehouseId = $warehouse->getId();
        }

        // Loading neccessary model
        $modelWarehouseTracking     = VSModel::load($modelWarehouse, 'Tracking/');
        $modelWarehouseTrackingItem = VSModel::load($modelWarehouse, 'Tracking/TrackingItem');
        $modelProduct               = VSModel::load('Product');

        $count             = 0;
        $dataTrackingItems = array();
        // For old tracking
        foreach ($data['trackings'] as $trackingId => $dataTracking) {
            $deposit  = $dataTracking['deposit'];
            $quantity = $dataTracking['quantity'];
            if (empty($deposit) xor empty($quantity)) {
                continue;
            }

            $trackingId = intval($trackingId);
            try {
                $tracking = $modelWarehouseTracking->getItem($trackingId);
                // Ignore if tracking status is disabled
                if ($tracking->getStatus() == 0) {
                    VSAlert::setWarning(VSString::format(
                        $this->lang->t('warehouse_tracking_disabled', 'Nguyên liệu <b>%s</b> đang ở trạng thái vô hiệu hoá nên không thể ghi nhận'),
                        $tracking->getProductTitle()
                    ));
                    continue;
                }

                $inventory = $tracking->getInventory() + $deposit;
                $modelWarehouseTracking->updateField($trackingId, 'inventory', $inventory);
            } catch (VSException $e) {
                // Notify errors
                VSAlert::setErrors($e->message());
                continue;
            }

            $dataTrackingItem = array(
                'tracking_id'      => $trackingId,
                'tracking_time_id' => $trackingTimeId,
                'inventory'        => $inventory,
            );

            if (!empty($deposit)) {
                $dataTrackingItem['deposit'] = $deposit;
            }

            if ($quantity != '') {
                $dataTrackingItem['quantity'] = $quantity;
            }

            $dataTrackingItems[] = $dataTrackingItem;
            $count++;
        }

        $userId = $this->_getCreatorId();
        // For new trackings
        foreach ($data['product_ids'] as $key => $productId) {
            if (empty($productId)) {
                continue;
            }

            $deposit   = $data['deposits'][$key];
            $quantity  = $data['quantities'][$key];
            $unitValue = $data['units'][$key];
            if (empty($deposit) xor empty($quantity)) {
                continue;
            }

            $unitId   = $modelProduct->getUnitId($unitValue);
            $tracking = $modelWarehouseTracking->has($warehouseId, $productId, $unitId);
            if (false === $tracking) {
                // If there is no tracking recored in warehouse yet, create it
                $product = $modelProduct->getItem($productId);
                // This time inventory will be quantity if not empty, otherwise its deposit
                $inventory  = empty($quantity) ? $deposit : $quantity;
                $trackingId = $modelWarehouseTracking->add(array(
                    'creator_id'    => $userId,
                    'warehouse_id'  => $warehouse->getId(),
                    'product_id'    => $product->getId(),
                    'product_title' => $product->getTitle(),
                    'product_sku'   => $product->getSku(),
                    'unit_id'       => $unitId,
                    'inventory'     => $inventory, // Initialize quantity
                    'status'        => 1,
                ));
            } else {
                $trackingId   = $tracking->getId();
                $dataTracking = [];
                // Update new quantity
                if (!empty($deposit)) {
                    $dataTracking['inventory'] = $inventory = $tracking->getInventory() + $deposit;
                }

                // Re-enable if status is disabled
                if ($tracking->getStatus() == 0) {
                    $dataTracking['status'] = 1;
                }

                // Edit if data is not empty
                if (!empty($dataTracking)) {
                    $modelWarehouseTracking->edit($trackingId, $dataTracking);
                }
            }

            $dataTrackingItem = array(
                'tracking_id'      => $trackingId,
                'tracking_time_id' => $trackingTimeId,
            );

            if (empty($deposit)) {
                $dataTrackingItem['deposit'] = $deposit;
            }

            if ($quantity != '') {
                $dataTrackingItem['quantity'] = $quantity;
            }

            $dataTrackingItems[] = $dataTrackingItem;
            $count++;
        }

        // If tracking item is empty, just return
        if ($count == 0) {
            return;
        }

        // Tracking time have to be placed here to prevent empty tracking items inserted
        // Parsing date
        $date = $this->parseInputDate($data['date']);

        // Add tracking time
        $modelWarehouseTrackingTime = VSModel::load($modelWarehouse, 'Tracking/TrackingTime');
        $trackingTimeId             = $modelWarehouseTrackingTime->add(array(
            'warehouse_id' => $warehouseId,
            'user_id'      => $userId,
            'deliver_id'   => $data['deliver_id'],
            'date'         => $date->format(VSDateTime::DB_DATE),
            'note'         => $data['note'],
        ));
        // Add tracking items now
        foreach ($dataTrackingItems as $dataTrackingItem) {
            $dataTrackingItem['tracking_time_id'] = $trackingTimeId;
            $modelWarehouseTrackingItem->add($dataTrackingItem);
        }
    }

    /**
     * Get sale transaction category of POS.
     * @param  integer $posId
     * @return VSAccountingTransactionCategoryEntity
     */
    public function getSaleTransactionCategory($posId = 0)
    {
        if (empty($posId)) {
            throw new VSException(__METHOD__ . ' - Pos id is empty');
        }

        $data = $this->get(array(), array(
            $this->_prefixTransactionCategory . 'pos_id' => $posId,
        ), 'LIMIT 0,1', $this->_tableTransactionCategory);

        if (empty($data)) {
            $transactionCategory = $this->getTransactionCategory();

            $result = $this->insert(array(
                $this->_prefixTransactionCategory . 'pos_id'      => $posId,
                $this->_prefixTransactionCategory . 'category_id' => $transactionCategory->getId(),
            ), $this->_tableTransactionCategory);

            if (false === $result) {
                throw new VSException(
                    'Có lỗi xảy ra trong quá trình tạo liên kết hạng mục giao dịch bán hàng với cửa hàng',
                    'pos_insert_sale_transaction_category_error'
                );
            }

            return $transactionCategory;
        }

        try {
            $modelAccounting          = VSModel::load('Accounting');
            $modelTransactionCategory = VSModel::load($modelAccounting, 'Transaction/TransactionCategory');

            $transactionCategoryId = VSArray::first($data)[$this->_prefixTransactionCategory . 'category_id'];
            $transactionCategory   = $modelTransactionCategory->getItem($transactionCategoryId);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            return false;
        }

        return $transactionCategory;
    }

    /**
     * Get transaction category from module Accounting.
     * If this category does not exist yet, auto creating it.
     * @return VSAccountingTransactionCategory
     */
    public function getTransactionCategory()
    {
        // Load Accounting model
        $modelAccounting = VSModel::load('Accounting');
        // Check if there is transaction category for POS sale yet
        $modelTransactionCategory = VSModel::load($modelAccounting, 'Transaction/TransactionCategory');
        // Check if there is transaction category for POS sale yet
        $transactionCategory = $modelTransactionCategory->getByKey('pos_sale');
        // If not create it
        if (false === $transactionCategory) {
            // Append it under super root
            $transactionCategory = $modelTransactionCategory->appendChild(null, array(
                'title'       => $this->lang->t('pos_sale_transaction_category_title', 'Bán hàng'),
                'key'         => 'pos_sale',
                'description' => $this->lang->t('pos_sale_transaction_category_description', 'Bán hàng tại các cửa hàng (POS)'),
            ));
        }

        return $transactionCategory;
    }
    /**
     * Add default acounting to POS.
     * @param  integer $posId - POS id.
     * @return VSAccountingEntity
     */
    private function __addDefaultAccounting($posId = 0)
    {
        $pos = parent::getItem($posId);
        // Load accounting model
        $modelAccounting = VSModel::load('Accounting');
        $description     = $this->lang->t('pos_accounting_description_prefix', 'Tài khoản cho cửa hàng');
        $description .= ' ' . $pos->getTitle();

        $accountingId = $modelAccounting->add(array(
            'title'       => $pos->getTitle(),
            'description' => $description,
            'owner_id'    => $this->_getCreatorId(),
            'object_type' => 'Pos',
            'object_id'   => $pos->getId(),
            'is_default'  => 1,
            'status'      => 1,
        ));

        $accounting = $modelAccounting->getItem($accountingId);
        // Get transaction category, it will be sale category for POS
        $transactionCategory = $this->getTransactionCategory();
        // Add it for later search
        $modelTransactionCategory = VSModel::load($modelAccounting, 'Transaction/TransactionCategory');
        $modelTransactionCategory->addToAccounting(
            $transactionCategory->getId(), $accounting->getId(), true
        );

        // Link transaction category to POS sale category
        $result = $this->insert(array(
            $this->_prefixTransactionCategory . 'pos_id'      => $pos->getId(),
            $this->_prefixTransactionCategory . 'category_id' => $transactionCategory->getId(),
        ), $this->_tableTransactionCategory);

        if (false === $result) {
            throw new VSException(
                'Có lỗi xảy ra trong quá trình tạo liên kết hạng mục giao dịch bán hàng với cửa hàng',
                'pos_insert_sale_transaction_category_error'
            );
        }

        return $accounting;
    }

    public function getDefaultAccounting(VSPosEntity $pos)
    {
        // Load accounting model
        $modelAccounting          = VSModel::load('Accounting');
        $modelTransactionCategory = VSModel::load($modelAccounting, 'Transaction/TransactionCategory');
        // No need to create account if this POS has already have account
        $accounting = $modelAccounting->hasDefaultOfObject('Pos', $pos->getId(), true);
        // If default accounting does not exist, create it
        if (false === $accounting) {
            $accounting = $this->__addDefaultAccounting($pos->getId());
        }

        $pos->setAccounting($accounting);
        // Check if there is transaction category for POS sale yet
        // Check if POS have default transaction category yet
        $transactionCategory = $this->getSaleTransactionCategory($pos->getId());
        // In case accounting & category existed but not linked yet
        $hasCategoryId = $modelAccounting->hasCategoryId($accounting, $transactionCategory->getId());
        if (!$hasCategoryId) {
            // Add it for later search
            $modelTransactionCategory->addToAccounting($transactionCategory->getId(), $accounting->getId(), true);
        }

        $pos->setSaleTransactionCategory($transactionCategory);

        return $accounting;
    }

    /**
     * Update accounting account's information when add/edit POS.
     * @param  integer $posId
     * @return VSAccountingEntity
     */
    private function __updateAccounting($posId = 0)
    {
        $pos = parent::getItem($posId);
        // Load accounting model
        $modelAccounting = VSModel::load('Accounting');
        // No need to create account if this POS has already have account
        $accounting = $modelAccounting->hasDefaultOfObject('Pos', $posId, true);
        // If default accounting does not exist, create it
        if (false === $accounting) {
            $accounting = $this->__addDefaultAccounting($posId);
        } else {
            $dataAccounting                = $pos->toArray(true);
            $dataAccounting['description'] = $this->lang->t('pos_accounting_description_prefix', 'Tài khoản cho cửa hàng');
            $dataAccounting['description'] .= ' ' . $pos->getTitle();
            $modelAccounting->edit($accounting->getId(), $dataAccounting);
        }

        // Check if there is transaction category for POS sale yet
        $modelTransactionCategory = VSModel::load($modelAccounting, 'Transaction/TransactionCategory');
        // Check if POS have default transaction category yet
        $transactionCategory = $this->getSaleTransactionCategory($posId);
        // In case accounting & category existed but not linked yet
        $hasCategoryId = $modelAccounting->hasCategoryId($accounting, $transactionCategory->getId());
        if (!$hasCategoryId) {
            // Add it for later search
            $modelTransactionCategory->addToAccounting($transactionCategory->getId(), $accounting->getId(), true);
        }

        return $accounting;
    }

    /**
     * Overwrite method of parent.
     * @param  array $data - Data to add.
     * @return integer - Id of added pos.
     * @see VSModelBackend::add().
     */
    public function add($data = array())
    {
        // First add pos data
        $data['creator_id'] = $this->_getCreatorId();
        $posId              = parent::add($data);

        // Add roles to pos
        $this->__addRoles($posId, $data['roles']);
        // Add product targets to pos
        $this->__addTargets($posId, $data['targets']);
        // Add initial products to warehouse
        $this->__updateWarehouse($posId, $data['warehouse']);
        // Add default accounting account if accounting module is installled
        if (VSModule::checkInstall('Accounting')) {
            $this->__addDefaultAccounting($posId);
        }

        $this->end();

        return $posId;
    }

    public function removeRole($posId, $userId)
    {
        $result = $this->massDelete(array(
            $this->_prefixRole . 'pos_id'  => $posId,
            $this->_prefixRole . 'user_id' => $userId,
        ), $this->_tableRole);

        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình xoá vai trò', 'pos_remove_role_error');
        }
    }

    public function changeUser($posId, $userId, $newUserId)
    {
        $sql = 'UPDATE ' . $this->_tableRole . '
            SET ' . $this->_prefixRole . 'user_id = ?
            WHERE ' . $this->_prefixRole . 'pos_id = ?
            AND ' . $this->_prefixRole . 'user_id = ?';

        $result = $this->query($sql, array($newUserId, $posId, $userId));
        if (false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật người dùng', 'pos_change_user_error');
        }
    }

    public function edit($posId = 0, $data = array())
    {
        parent::edit($posId, $data);

        // Add roles to pos
        $this->__addRoles($posId, $data['roles']);
        // Add product targets to pos
        $this->__addTargets($posId, $data['targets']);
        // Add initial products to warehouse
        $this->__updateWarehouse($posId, $data['warehouse']);
        // Add default accounting account if accounting module is installled
        if (VSModule::checkInstall('Accounting')) {
            $this->__updateAccounting($posId);
        }
    }

    public function loadRoleByPoss($poss = array())
    {
        if(empty($poss)) return null;
        
        $sql = 'SELECT * FROM ' . $this->_tableRole . '
            WHERE ' . $this->_prefixRole . 'pos_id IN (' . VSString::implode(',', VSArray::keys($poss)) . ')';
        $data = $this->query($sql);

        foreach ($data as $row) {
            $poss[$row[$this->_prefixRole . 'pos_id']]->addRole(
                $row[$this->_prefixRole . 'group_id'],
                $row[$this->_prefixRole . 'user_id']
            );
        }
    }

    public function loadRoles(VSPosEntity $pos)
    {
        $sql = 'SELECT * FROM ' . $this->_tableRole . ' r
            LEFT JOIN ' . $this->_tableAdmin . ' a
            ON a.' . $this->_prefixAdmin . 'id=r.' . $this->_prefixRole . 'user_id
            LEFT JOIN ' . $this->_tableGroup . ' g
            ON g.' . $this->_prefixGroup . 'id=r.' . $this->_prefixRole . 'group_id
            WHERE ' . $this->_prefixRole . 'pos_id=' . $pos->getId();
        $data = $this->query($sql);

        $modelAdmin      = VSModel::load('Admin');
        $modelPermission = VSModel::load('Permission');
        $modelGroup      = VSModel::load($modelPermission, 'Group');
        foreach ($data as $row) {
            $user  = $modelAdmin->parseEntity($row);
            $group = $modelGroup->parseEntity($row);
            $user->addGroup($group);
            $pos->addUser($user);
        }
    }

    public function loadTargets(VSPosEntity $pos)
    {
        $targets = $this->modelTarget->loadByPos($pos);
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
