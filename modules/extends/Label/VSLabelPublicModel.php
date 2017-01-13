<?php
/**
 * Class VSLabelPublicModel
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */

class VSLabelPublicModel extends VSBinaryTree
{
    private static $__instance   = null;
    protected $_tableName        = TABLE_PREFIX . 'labels';
    protected $_primaryKey       = 'labels_id';
    protected $_fieldPrefix      = 'labels_';
    protected $_keyField         = 'labels_key';
    protected $_loTable          = TABLE_PREFIX . 'labels_objects';
    protected $_loPrefix         = "labels_objects_";
    protected $_multipleCategory = true;

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Get top level lable of a module.
     * @param  string $moduleName - Module name
     * @return array             - List of VSLabelEntity
     */
    public function getModuleTopLevelLabels($moduleName = "") {
        $rootLabel = $this->getModuleRootLabel($moduleName);
        return $this->getChildren($rootLabel->getId());
    }

    /**
     * Get children of a label.
     * @param  integer $parentId - Id of label to get its children.
     * @return array            - List of VSLabelEntity.
     */
    public function getChildren($parentId = 0)
    {
        $childrenIds = $this->_getChildren($parentId);
        $labels      = array();

        foreach ($childrenIds as $id) {
            $labels[$id] = $this->_items[$id];
        }

        return $labels;
    }

    /**
     * Getting root label of a module.
     * @return VSLabelEntity - Root label of module.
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
            if ($node->isRoot()) {
                continue;
            }

            $node->setLevel($level - 1);
            $labels[$id] = $this->_items[$id];
        }

        return $labels;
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

        $sqlString = "SELECT c.* FROM " . $this->_loTable . " AS co " .
        "LEFT JOIN " . $this->_tableName . " AS c ON co." . $this->_loPrefix . "labels_id=c." . $this->_fieldPrefix . "id " .
        "WHERE co." . $this->_loPrefix . "object_type=? AND co." . $this->_loPrefix . "item_id=? " .
        "ORDER BY co." . $this->_loPrefix . "labels_id";

        $results = $this->query($sqlString, array($moduleName, $itemId));

        $labels = array();
        foreach ($results as $data) {
            $label                   = $this->_entity->init($data);
            $labels[$label->getId()] = $label;
        }

        $this->_items = array_merge($labels, $this->_items);

        return $labels;
    }

    /**
     * get labels by list object
     * @param  string|object $object     string name of object or instance of object
     * @param  array         $listItemId list object id
     * @return array                     array of object lable entity
     */
    public function getByListObject($object = '', $listItemId = array())
    {
        if (empty($listItemId) || empty($object)) {
            return array();
        }

        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        $sqlString = 'SELECT l.*, lo.' . $this->_loPrefix . 'item_id ' .
        'FROM ' . $this->_loTable . ' AS lo ' .
        'LEFT JOIN ' . $this->_tableName . ' AS l ON lo.' . $this->_loPrefix . 'labels_id=l.' . $this->_fieldPrefix . 'id ' .
        'WHERE lo.' . $this->_loPrefix . 'object_type=? ' .
        'AND lo.' . $this->_loPrefix . 'item_id IN (' . implode(',', $listItemId) . ') ' .
        'ORDER BY lo.' . $this->_loPrefix . 'labels_id';

        $list = $this->query($sqlString, array($moduleName));
        $data = array();

        foreach ($list as $v) {
            $item                                                   = $this->_entity->init($v);
            $this->_items[$item->getId()]                           = $item;
            $data[$v[$this->_loPrefix . 'item_id']][$item->getId()] = $item;
        }

        return $data;
    }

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

    public function getLabelChildren($parentId = 0)
    {
        $childrenIds = $this->_getChildren($parentId);

        $labels = array();
        foreach ($childrenIds as $id) {
            $labels[$id] = $this->_items[$id];
        }

        return $labels;
    }

    /**
     * get descendants of label with key
     * @param  string $key key of label
     * @return array return array object label entity
     */
    public function getDescendantsByKey($key = '')
    {
        if (empty($key)) {
            return array();
        }

        $result = $this->first(
            array($this->_primaryKey),
            array($this->_fieldPrefix . 'key' => $key)
        );

        if (isset($result[$this->_primaryKey]) && !empty($result[$this->_primaryKey])) {
            $levels = $this->_getLevels($result[$this->_primaryKey]);
            $labels = array();

            foreach ($levels as $id => $level) {
                $node = $this->_items[$id];

                if (!$node->getStatus() || (isset($this->_items[$node->getParentId()])
                && !$this->_items[$node->getParentId()]->getStatus())) {
                    $node->setStatus(0);
                    continue;
                }

                $node->setLevel($level - 1);
                $labels[$id] = $this->_items[$id];
            }

            return $labels;
        }

        return array();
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

        if (is_array($key)) {
            $sql = 'SELECT * FROM `' . $this->_tableName . '` ' .
            'WHERE ' . $this->_fieldPrefix . 'key IN (' . implode(',', array_map(function () {return '?';}, $key)) . ')';

            $list = $this->query($sql, $key);
            $data = array();

            foreach ($list as $v) {
                $item                  = clone $this->_entity->init($v);
                $data[$item->getKey()] = $this->_items[$item->getId()] = $item;
            }

            return $data;
        }

        $result = $this->first(
            array($this->_primaryKey),
            array($this->_fieldPrefix . 'key' => $key)
        );

        if (isset($result[$this->_primaryKey])) {
            return $this->getItem($result[$this->_primaryKey]);
        }

        return false;
    }
}
