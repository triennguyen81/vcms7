<?php
/**
 * Class VSCategoryModel
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCategoryModel extends VSCategory
{
    private static $__instance = null;

    // Schema config
    protected $_tableName   = TABLE_PREFIX . 'categories';
    protected $_primaryKey  = 'categories_id';
    protected $_fieldPrefix = 'categories_';
    protected $_keyField    = 'categories_key';
    protected $_coTable     = TABLE_PREFIX . 'categories_objects';
    protected $_coPrefix    = "categories_objects_";

    protected $_menuTree;
    protected $_rootModules      = array();
    protected $_moduleCategories = array();
    protected $_dataModel        = null;
    /**
     * Flag to identify if module use this module want to store category data.
     * @var boolean
     */
    public $dataSetting = false;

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
        if ($this->dataSetting) {
            $this->_dataModel = VSModel::getInstance()->load($this, "Data");
        }
    }

    public function getSize($id = null) {
        return $this->_getSize($id);
    }

    public function setDataSetting($setting)
    {
        $this->dataSetting = $setting;

        if ($setting) {
            $this->_dataModel = VSModel::getInstance()->load($this, "Data");
        }
    }

    /**
     * Retrieve all the descendants of a category
     * @param $id (int or NULL) - id of the category whose descendants we’re searching for, or NULL to start from the category root.
     * @return array -  list items of descendants
     */
    public function getDescendants($id)
    {
        $ids = $this->_getDescendants($id);
        $data    = array();

        foreach ($ids as $v) {
            $data[$v] = $this->_items[$v];
        }

        return $data;
    }

    /**
     * Retrieve all the descendants of a category
     * @param $id (int or NULL) - id of the category whose descendants we’re searching for, or NULL to start from the category root.
     * @return array -  ids of category descendants
     */
    public function getDescendantIds($id)
    {
        return $this->_getDescendants($id);
    }

    /**
     * Load categories for an item.
     * @param  mixed  $object - Object to identify module name load categories.
     * @param  integer $itemId - Object id.
     * @return array - Loaded categories.
     */
    public function getByItem($object, $itemId = 0)
    {
        if (empty($itemId)) {
            return array();
        }
        // Identify module name
        $moduleName = VSModule::parseModuleName($object);
        // Build the query
        $sqlString = "SELECT c.* FROM " . $this->_coTable . " AS co " .
        "LEFT JOIN " . $this->_tableName . " AS c ON co." . $this->_coPrefix . "categories_id=c." . $this->_fieldPrefix . "id " .
        "WHERE co." . $this->_coPrefix . "object_type=? AND co." . $this->_coPrefix . "item_id=? " .
        "ORDER BY c." . $this->_fieldPrefix . "left";

        $data = $this->query($sqlString, array($moduleName, $itemId));

        $categories = $this->parseEntities($data);

        return $categories;
    }

    /**
     * Add multiple categories to an object.
     * @param $object (mixed) - object to add categories.
     * @param $itemId (int) - Id of item to add categories.
     * @param $categoryIds (array) - array of categories' id.
     * @return boolean.
     */
    public function addCategories($object, $itemId = 0, $categoryIds = array())
    {
        if (empty($itemId)) {
            throw new VSException(__METHOD__ . " - Item id cannot be empty to add categories");
        }
        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        // If module name is category, no thing to do next
        if ($moduleName == 'Category') {
            return;
        }

        $itemId = intval($itemId);
        // First deleting current relationship
        $deleteString = "DELETE FROM " . $this->_coTable . " WHERE " .
        "`" . $this->_coPrefix . "object_type`= ? AND `" . $this->_coPrefix . "item_id`= ?";

        $result = $this->query($deleteString, array($moduleName, $itemId));

        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'category_add_object_error');
        }
        // If categories' ids is empty, nothing to do next
        if (empty($categoryIds)) {
            return;
        }
        // Start building mass insert query
        $data = array(
            $this->_coPrefix . 'object_type' => $moduleName,
            $this->_coPrefix . 'item_id'     => $itemId,
        );

        $vlString = array();
        $values   = array();
        foreach ($categoryIds as $id) {
            $data[$this->_coPrefix . 'categories_id'] = intval($id);
            $values                                   = array_merge(array_values($data), $values);
            $vlString[]                               = "(?,?,?)";
        }

        $sqlString = "INSERT INTO " . $this->_coTable . " (" . VSDatabase::getColumnString('', array_keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);

        $result = $this->query($sqlString, $values);
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'category_add_object_error');
        }

        return true;
    }

    /**
     * Overwrite getItem method of VSModel
     */
    public function getItem($id = 0, $reload = false)
    {
        $item = parent::getItem($id, $reload);
        if ($this->dataSetting) {
            $dataItem = $this->_dataModel->getCategoryData($item->getId());

            if ($dataItem !== false) {
                $item->addData($dataItem);
            }
        }

        return $item;
    }

    /**
     * Overwrite getItem method of VSModel
     */
    public function parseEntity($data = array(), $fieldPrefix="")
    {
        $item = parent::parseEntity($data, $fieldPrefix);

        if ($this->dataSetting) {
            $dataItem = $this->_dataModel->parseEntity($data);
            $item->addData($dataItem);
        }

        return $item;
    }

    /**
     * Getting root category of a module.
     * @return VSCategoryEntity - root category of module.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleRootCategory($moduleName = "")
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

        // Root category doesn't existed?
        $moduleModel = VSModel::getInstance()->load('Module');
        $moduleTitle = "Root";
        if ($module = $moduleModel->getByClass($moduleName)) {
            $moduleTitle = $module->getTitle();
        } else {
            $virtualModel = VSModel::getInstance()->load('Virtual');
            try {
                $module      = $virtualModel->getByClass($moduleName);
                $moduleTitle = $module->getName();
            } catch (VSException $e) {
                $moduleTitle = $moduleName;
            }
        }

        $data = array(
            $this->_keyField              => $key,
            $this->_fieldPrefix . 'title' => $moduleTitle,
        );
        $itemId                          = $this->_appendChild($rootId, $data);
        $node                            = $this->_getNode($itemId);
        $this->_rootModules[$moduleName] = $node;

        return $node;
    }

    /**
     * Getting all module categories.
     * @return array - all categories entity of module
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleCategories($arg = null, $getDisable = true)
    {
        if (empty($arg)) {
            throw new VSException("Argument must be specified to get categories");
        }

        $moduleName = VSModule::parseModuleName($arg);
        if (isset($this->_moduleCategories[$moduleName])) {
            return $this->_moduleCategories[$moduleName];
        }

        // First getting root module category
        $rootCategory = $this->getModuleRootCategory($moduleName);
        $rootCategory->setKey('@' . $moduleName);
        $levels = $this->_getLevels($rootCategory->getId());

        $categories = array();
        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];

            if ((!$this->_items[$node->getParentId()]->getStatus() || !$node->getStatus()) && !$getDisable) {
                $node->setStatus(0);
                continue;
            }

            $node->setLevel($level - 1);

            $categories[$id] = $node;
        }

        // add category data
        if ($this->dataSetting) {
            $dataItem = $this->_dataModel->getCategoryData(array_keys($categories));

            if ($dataItem !== false) {
                foreach ($categories as $id => $c) {
                    if (isset($dataItem[$id]) && !empty($dataItem[$id])) {
                        $c->addData($dataItem[$id]);
                    }
                }
            }
        }

        $this->_moduleCategories[$moduleName] = $categories;

        return $categories;
    }

    /**
     * Getting root categories of all modules
     * @return array - root module categories
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleRootCategories()
    {
        $rootId      = $this->_getRoot();
        $childrenIds = $this->_getChildren($rootId);

        $categories = array();
        foreach ($childrenIds as $id) {
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    public function getChildren($parentId = 0)
    {
        $childrenIds = $this->_getChildren($parentId);

        $categories = array();
        foreach ($childrenIds as $id) {
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    public function getAll()
    {
        try {
            $rootId = $this->_getRoot();
            $levels = $this->_getLevels($rootId);
        } catch (VSException $e) {return array();}

        $categories = array();
        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level - 1);
            $categories[$id] = $node;
        }

        return $categories;
    }

    public function add($data = array(), $addPath = true)
    {
        $item = clone $this->_entity->init($data,$this->_fieldPrefix);
        // Begin transaction
        $this->start();
        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            $this->back(); // Rollback
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Danh mục", 'category_insert_error');
        }

        $this->_entity->setId($id);

        if ($addPath) {
            VSModel::getInstance()->load('Path')->addPath($this->_entity);
        }

        // Add category data
        if ($this->dataSetting) {
            try {
                $this->_dataModel->add($id, $data);
            } catch (VSException $e) {
                $this->back(); // Rollback
                throw $e;
            }
        }

        // Commit transaction
        $this->end();
        return $id;
    }

    public function edit($id = 0, $data = array())
    {
        $oldItem = $this->_getNode($id);
        $item    = $this->_entity->init($data,$this->_fieldPrefix);

        // Check if admin choose itself as parent category
        if ($oldItem->getId() == $item->getParentId()) {
            throw new VSException(
                "Không thể chọn danh mục đang chỉnh sửa là danh mục cha",
                'category_update_self_parent'
            );
        }

        // Begin transaction
        $this->start();
        // Check if parent id has changed
        if ($oldItem->getParentId() != $item->getParentId()) {
            $result = $this->_moveNodeAtIndex($id, $item->getParentId());
            if ($result === false) {
                $this->back();
                throw new VSException("Có lỗi xảy ra trong quá trình chuyển vị trí danh mục", 'category_update_move_error');
            }
        }

        $result = $this->_updateNode($id, $item->getMappingData());
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'category_update_error');
        }

        // Updating category data
        if ($this->dataSetting) {
            try {
                $dataItem = $this->_dataModel->getCategoryData($id);
                if ($dataItem) {
                    $this->_dataModel->edit($id, $data);
                } else {
                    $this->_dataModel->add($id, $data);
                }
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        VSModel::getInstance()->load('Path')->editPath($oldItem, $this->_entity);

        $this->end();
        return true;
    }

    public function remove($id = 0)
    {
        $this->start();
        try {
            // First delete category data
            if ($this->dataSetting) {
                $this->_dataModel->removeCategoryData($id);
            }
            $this->_deleteNode($id);
            unset($this->_items[$id]);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        $this->end();
        return true;
    }

    /**
     * Move a node as nth child of another node.
     * @param $nodeId int - Id of node to move.
     * @param $parentId int - Id of new parent node.
     * @param $index int - new child position between his siblings (0 is first).
     * Negative indexes are allowed (-1 is the position before the last sibling).
     * @return boolean - TRUE if successful, neither is FALSE
     */
    public function move($nodeId = 0, $parentId = 0, $index = 0)
    {
        if (empty($nodeId) || empty($parentId)) {
            throw new VSException(__METHOD__ . " - Node id and parent id cannot be empty");
        }

        return $this->_moveNodeAtIndex($nodeId, $parentId, $index);
    }

    public function reset($moduleName = '')
    {
        if (empty($moduleName)) {
            throw new VSException(__METHOD__ . " - Could not identify module name or it's empty");
        }

        $rootCategory = $this->getModuleRootCategory($moduleName);
        $this->_resetTree($rootCategory->getId());
    }
}
