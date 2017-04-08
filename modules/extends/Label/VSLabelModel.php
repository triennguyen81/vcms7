<?php
/**
 * Class VSLabelModel
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */

class VSLabelModel extends VSBinaryTree
{
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'labels';
    protected $_primaryKey  = 'labels_id';
    protected $_fieldPrefix = 'labels_';
    protected $_keyField    = 'labels_key';
    protected $_loTable     = TABLE_PREFIX . 'labels_objects';
    protected $_loPrefix    = "labels_objects_";

    protected $_rootModules = array();

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();

        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getItemLabels($object, $itemId = 0)
    {
        if (empty($itemId)) {
            return array();
        }

        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        $this->_loTable = TABLE_PREFIX . 'labels_objects';

        $sqlString = "SELECT c.* FROM " . $this->_loTable . " AS co " .
        "LEFT JOIN " . $this->_tableName . " AS c ON co." . $this->_loPrefix . "labels_id=c." . $this->_fieldPrefix . "id " .
        "WHERE co." . $this->_loPrefix . "object_type=? AND co." . $this->_loPrefix . "item_id=? " .
        "ORDER BY co." . $this->_loPrefix . "labels_id";

        $results = $this->query($sqlString, array($moduleName, $itemId));
        $labels  = array();

        foreach ($results as $data) {
            $label                   = $this->_entity->init($data);
            $labels[$label->getId()] = $label;
        }

        $this->_items = array_merge($labels, $this->_items);

        return $labels;
    }

    /**
     * Add multiple labels to an object.
     * @param $object (mixed) - object to add labels.
     * @param $itemId (int) - Id of item to add labels.
     * @param $labelIds (array) - array of labels' id.
     * @return boolean.
     */
    public function addLabels($object, $itemId = 0, $labelIds = array())
    {
        if (empty($itemId)) {
            throw new VSException(__METHOD__ . " - Item id cannot be empty to add labels");
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        // If module name is label, no thing to do next
        if ($moduleName == 'Label') {
            return;
        }

        // Beginning transaction
        $this->start();

        $itemId = intval($itemId);

        // First deleting current relationship
        $deleteString = "DELETE FROM " . $this->_loTable . " WHERE " .
        "`" . $this->_loPrefix . "object_type`= ? AND `" . $this->_loPrefix . "item_id`= ?";

        $result = $this->query($deleteString, array($moduleName, $itemId));

        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'label_add_object_error');
        }

        // If labels' ids is empty, nothing to do next
        if (empty($labelIds)) {
            return;
        }

        // Start building mass insert query
        $data = array(
            $this->_loPrefix . 'object_type' => $moduleName,
            $this->_loPrefix . 'item_id'     => $itemId,
        );

        $vlString = array();
        $values   = array();

        foreach ($labelIds as $id) {
            $data[$this->_loPrefix . 'labels_id'] = intval($id);
            $values                               = array_merge(array_values($data), $values);
            $vlString[]                           = "(?,?,?)";
        }

        $sqlString = "INSERT INTO " . $this->_loTable . " (" . VSDatabase::getColumnString('', array_keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);
        $result = $this->query($sqlString, $values);

        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'label_add_object_error');
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }

        return true;
    }

    /**
     * Add multiple objects to a label.
     * @param $labelId int Id of label.
     * @param $object mixed object to add labels.
     * @param $listItemId array array of objects' id.
     * @return boolean return true if add success, false otherwise.
     */
    public function addObjects($labelId = 0, $object, $listItemId = array())
    {
        if (empty($labelId)) {
            throw new VSException(__METHOD__ . " - Label id cannot be empty");
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        // If module name is label, nothing to do next
        if ($moduleName == 'Label') {
            return;
        }

        // Beginning transaction
        $this->start();

        $labelId = intval($labelId);

        // First deleting current relationship
        $deleteString = 'DELETE FROM ' . $this->_loTable . ' WHERE ' .
        '`' . $this->_loPrefix . 'object_type`= ? ' .
        'AND `' . $this->_loPrefix . 'labels_id`= ? ' .
        'AND `' . $this->_loPrefix . 'item_id` IN (' . implode(',', $listItemId) . ')';

        $result = $this->query($deleteString, array($moduleName, $labelId));

        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình xóa các label object hiện tại", 'label_add_object_error');
        }

        // If labels' ids is empty, nothing to do next
        if (empty($listItemId)) {
            return;
        }

        // Start building mass insert query
        $data = array(
            $this->_loPrefix . 'object_type' => $moduleName,
            $this->_loPrefix . 'labels_id'   => $labelId,
        );

        $vlString = array();
        $values   = array();

        foreach ($listItemId as $id) {
            $data[$this->_loPrefix . 'item_id'] = intval($id);
            $values                             = array_merge(array_values($data), $values);
            $vlString[]                         = "(?,?,?)";
        }

        $sqlString = "INSERT INTO " . $this->_loTable . " (" . VSDatabase::getColumnString('', array_keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);
        $result = $this->query($sqlString, $values);

        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'label_add_object_error');
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }

        return true;
    }


    public function addObject($labelId = 0, $object, $listItemId = array())
    {
        if (empty($labelId)) {
            throw new VSException(__METHOD__ . " - Label id cannot be empty");
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        // If module name is label, nothing to do next
        if ($moduleName == 'Label') {
            return;
        }

        // Beginning transaction
        $this->start();

        $labelId = intval($labelId);
      
        // First deleting current relationship
        $deleteString = 'DELETE FROM ' . $this->_loTable . ' WHERE ' .
        '`' . $this->_loPrefix . 'object_type`= ? ' .
        'AND `' . $this->_loPrefix . 'labels_id`= ? ';
        $result = $this->query($deleteString, array($moduleName, $labelId));
        
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình xóa các label object hiện tại", 'label_add_object_error');
        }

        // If labels' ids is empty, nothing to do next
        if (empty($listItemId)) {
            return;
        }

        // Start building mass insert query
        $data = array(
            $this->_loPrefix . 'object_type' => $moduleName,
            $this->_loPrefix . 'labels_id'   => $labelId,
        );

        $vlString = array();
        $values   = array();

        foreach ($listItemId as $id) {
            $data[$this->_loPrefix . 'item_id'] = intval($id);
            $values                             = array_merge(array_values($data), $values);
            $vlString[]                         = "(?,?,?)";
        }

        $sqlString = "INSERT INTO " . $this->_loTable . " (" . VSDatabase::getColumnString('', array_keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);
        $result = $this->query($sqlString, $values);

        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'label_add_object_error');
        }

        // Ignore commit if flag has been set to true
        if ($this->_noCommit === false) {
            $this->end();
        }

        return true;
    }
    /**
     * remove multiple label objects
     * @param $labelId int Id of label.
     * @param $object mixed object to add labels.
     * @param $listItemId array array of objects' id.
     * @return boolean return true if remove success, false otherwise.
     */
    public function removeObjects($labelId = 0, $object, $listItemId = array())
    {
        if (empty($labelId)) {
            throw new VSException(__METHOD__ . " - Label id cannot be empty");
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        // If module name is label, nothing to do next
        if ($moduleName == 'Label') {
            return;
        }

        $labelId = intval($labelId);

        // First deleting current relationship
        $deleteString = 'DELETE FROM ' . $this->_loTable . ' WHERE ' .
        '`' . $this->_loPrefix . 'object_type`= ? ' .
        'AND `' . $this->_loPrefix . 'labels_id`= ? ' .
        'AND `' . $this->_loPrefix . 'item_id` IN (' . implode(',', $listItemId) . ')';

        $result = $this->query($deleteString, array($moduleName, $labelId));

        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình xóa các label object hiện tại", 'label_add_object_error');
        }

        return true;
    }

    public function getPath($id)
    {
        try {
            $path = self::getInstance()->_getPath($id);
        } catch (VSException $e) {
            return null;
        }

        return $path;
    }

    /**
     * Getting root label of a module.
     * @return VSLabelEntity - root label of module.
     */
    public function getModuleRootLabel($moduleName = "")
    {
        $moduleName = ucfirst($moduleName);

        if (isset($this->_rootModules[$moduleName])) {
            return $this->_rootModules[$moduleName];
        }

        $key    = strtolower($moduleName);
        $rootId = $this->_getRoot();
        $data   = $this->get(array(), array(
            $this->_fieldPrefix . 'parent_id' => $rootId,
            $this->_keyField                  => $key,
        ));

        if (!empty($data)) {
            $node                            = clone $this->_entity->init(current($data));
            $this->_items[$node->getId()]    = $node;
            $this->_rootModules[$moduleName] = $node;

            return $node;
        }

        // Root label doesn't existed?
        $data = array(
            $this->_keyField              => $key,
            $this->_fieldPrefix . 'title' => $moduleName,
        );

        $itemId                          = $this->_appendChild($rootId, $data);
        $node                            = $this->_getNode($itemId);
        $this->_rootModules[$moduleName] = $node;

        return $node;
    }

    /**
     * Getting all module labels.
     * @return array - all labels entity of module
     */
    public function getModuleLabels($arg = null)
    {
        if (empty($arg)) {
            throw new VSException("Argument must be specified to get labels");
        }

        // Identify class name
        if (is_object($arg)) {
            $className = get_class($arg);
        } else {
            $className = $arg;
        }

        $moduleName = ucfirst(VSModule::parse($className));

        // First getting root module label
        $rootLabel = $this->getModuleRootLabel($moduleName);
        $rootLabel->setKey('@' . $moduleName);
        $levels = $this->_getLevels($rootLabel->getId());
        $labels = array();

        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level - 1);
            $labels[$id] = $this->_items[$id];
        }

        return $labels;
    }

    public function getLabelChildren($parentId = 0)
    {
        $childrenIds = $this->_getChildren($parentId);
        $labels      = array();

        foreach ($childrenIds as $id) {
            $labels[$id] = $this->_items[$id];
        }

        return $labels;
    }

    public function getAll()
    {
        try {
            $rootId = $this->_getRoot();
            $levels = $this->_getLevels($rootId);
        } catch (VSException $e) {return array();}

        $labels = array();

        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level - 1);
            $labels[$id] = $node;
        }

        return $labels;
    }

    public function add($data = array())
    {
        $item = clone $this->_entity->init($data);

        // Begin transaction
        $this->start();

        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            $this->back(); // Rollback
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Danh mục", 'labels_insert_error');
        }

        $this->_entity->setId($id);

        VSModel::getInstance()->load('Path')->addPath($this->_entity);

        // Commit transaction
        $this->end();

        return $id;
    }

    public function edit($id = 0, $data = array())
    {
        $oldItem = $this->_getNode($id);
        $item    = $this->_entity->init($data);

        // Check if admin choose itself as parent label
        if ($oldItem->getId() == $item->getParentId()) {
            throw new VSException(
                "Không thể chọn danh mục đang chỉnh sửa là danh mục cha",
                'label_update_self_parent'
            );
        }

        // Begin transaction
        $this->start();

        // Check if parent id has changed
        if ($oldItem->getParentId() != $item->getParentId()) {
            $result = $this->_moveNodeAtIndex($id, $item->getParentId());
            if ($result === false) {
                $this->back();
                throw new VSException("Có lỗi xảy ra trong quá trình chuyển vị trí danh mục", 'label_update_move_error');
            }
        }

        $result = $this->_updateNode($id, $item->getMappingData());
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'label_update_error');
        }

        $this->end();
        return true;
    }

    public function remove($id = 0)
    {
        $this->_deleteNode($id);
        unset($this->_items[$id]);
        return true;
    }

    /**
     * Move a node to an index of a parent node
     * @param  integer $nodeId   - Node id want to move
     * @param  integer $parentId - Id of parent node want to move to
     * @param  integer $index    - New position
     * @return mixed            - Result of moving
     */
    public function move($nodeId = 0, $parentId = 0, $index = 0)
    {
        if (empty($nodeId) || empty($parentId)) {
            throw new VSException("Node id and parent id cannot be empty");
        }

        return $this->_moveNodeAtIndex($nodeId, $parentId, $index);
    }

    public function reset($moduleName = "")
    {
        if (empty($moduleName)) {
            throw new VSException(__METHOD__ . " - Could not identify module name or it's empty");
        }

        $rootLabel = $this->getModuleRootLabel($moduleName);
        $this->_resetTree($rootLabel->getId());
    }

    /**
     * check key exist in database
     * @param  string $key  key need check
     * @param  string $except check any key except this key
     * @return int return amount of key in database
     */
    public function checkExistKey($key = '', $except = '')
    {
        if (empty($key)) {
            return 0;
        }

        $where = $this->_fieldPrefix . "key='$key'";

        if (!empty($except)) {
            $where .= 'AND ' . $this->_fieldPrefix . "key!='$except'";
        }

        return $this->count($where);
    }

    /**
     * get label by key
     * @param  string|array $key key of label
     * @return object            return object entity lable if key exist, otherwise false
     */
    public function getByKey($key)
    {
        if (empty($key)) {
            return false;
        }
        try
        {
            $sql = 'SELECT * FROM `' . $this->_tableName . '` ' .
            'WHERE ' . $this->_fieldPrefix . 'key IN ("'.$key.'")';
            $list = $this->query($sql, $key);
            $data = array();

            foreach ($list as $v) {
                $item                  = clone $this->_entity->init($v);
                $data[$item->getId()] = $this->_items[$item->getId()] = $item;
            }

            return $data;
        }catch (VSException $e) {return array();}
    }

    /**
     * get object ids
     * @param  string or object - array label id
     * @return 
     */
    public function getObjectIds($object, $listLabelIds = array())
    {
        
        if (empty($listLabelIds)) {
            return array();
        }

        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName     = VSModule::parse($className);
        $this->_loTable = TABLE_PREFIX . 'labels_objects';

        $sqlString = 'SELECT ' . $this->_loTable . '.' . $this->_loPrefix . 'item_id ' .
        'FROM ' . $this->_loTable . ' ' .
        'WHERE ' . $this->_loPrefix . 'object_type = ? ' .
        'AND ' . $this->_loPrefix . 'labels_id IN (' . implode(',', $listLabelIds) . ')';
        $results = $this->query($sqlString, array($moduleName));
        $data    = array();
        
        foreach ($results as $v) {
            $data[] = $v[$this->_loPrefix . 'item_id'];
        }
        return $data;
    }
}
