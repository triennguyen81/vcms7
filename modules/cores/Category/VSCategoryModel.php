<?php
/**
 * Class VSCategoryModel
 */

class VSCategoryModel extends VSBinaryTree
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories';
    protected $_primaryKey     = 'categories_id';
    protected $_fieldPrefix    = 'categories_';
    protected $_keyField       = 'categories_key';
    protected $_menuTree;
    protected $_rootModules = array();
    protected $_dataModel   = null;
    public $dataSetting     = false;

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

        $this->_entity    = VSEntity::getInstance()->load($this);
        $this->_dataModel = VSModel::getInstance()->load($this, "VSCategoryDataModel");
    }

    public function getItemCategories($object, $itemId = 0)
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

        $coTable  = TABLE_PREFIX . "categories_objects";
        $coPrefix = "categories_objects_";

        $sqlString = "SELECT c.* FROM " . $coTable . " AS co " .
        "LEFT JOIN " . $this->_tableName . " AS c ON co." . $coPrefix . "categories_id=c." . $this->_fieldPrefix . "id " .
            "WHERE co." . $coPrefix . "object_type=? AND co." . $coPrefix . "item_id=? " .
            "ORDER BY co." . $coPrefix . "id";

        $results = $this->query($sqlString, array($moduleName, $itemId));

        $categories = array();
        foreach ($results as $data) {
            $category                       = $this->_entity->init($data);
            $categories[$category->getId()] = $category;
        }

        $this->_items = array_merge($categories, $this->_items);

        return $categories;
    }

    public function addCategories($object, $itemId = 0, $categoryIds = array())
    {
        if (empty($itemId) || empty($categoryIds)) {
            return;
        }

        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        if ($moduleName == 'Category') {
            return;
        }

        $itemId = intval($itemId);

        $deleteString = "DELETE FROM " . TABLE_PREFIX . "categories_objects WHERE " .
            "`categories_objects_object_type`= ? AND `categories_objects_item_id`= ?";

        $result = $this->query($deleteString, array($moduleName, $itemId));

        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'category_add_object_error');
        }

        $data = array(
            'categories_objects_object_type' => $moduleName,
            'categories_objects_item_id'     => $itemId,
        );

        $vlString = array();
        $values   = array();
        foreach ($categoryIds as $id) {
            $data['categories_objects_categories_id'] = $id;
            $values                                   = array_merge(array_values($data), $values);
            $vlString[]                               = "(?,?,?)";
        }
        $sqlString = "INSERT INTO " . TABLE_PREFIX . "categories_objects (" . VSDatabase::getColumnString('', array_keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);

        $result = $this->query($sqlString, $values);
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'category_add_object_error');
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
    public function getEntity($data = array())
    {
        $item = parent::getEntity($data);

        if ($this->dataSetting) {
            $dataItem = $this->_dataModel->getEntity($data);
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
     * Getting all module categories.
     * @return array - all categories entity of module
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleCategories($arg = null)
    {
        if (empty($arg)) {
            throw new VSException("Argument must be specified to get categories");
        }

        // Identify class name
        if (is_object($arg)) {
            $className = get_class($arg);
        } else {
            $className = $arg;
        }

        $moduleName = ucfirst(VSModule::parse($className));
        // First getting root module category
        $rootCategory = $this->getModuleRootCategory($moduleName);
        $rootCategory->setKey('@' . $moduleName);
        $levels = $this->_getLevels($rootCategory->getId());

        $categories = array();
        foreach ($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level - 1);
            $categories[$id] = $this->_items[$id];
        }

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

    public function getCategoryChildren($parentId = 0)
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

    private function __uploadImage()
    {
        $imagePath = VSImage::upload('category_data_image', VS_UPLOAD_PATH . 'category' . DS . VSDatetime::getNowPath() . DS);
        return $imagePath;
    }

    public function add($data = array())
    {
        $item = clone $this->_entity->init($data);
        // Begin transaction
        $this->start();
        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            $this->back(); // Rollback
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Danh mục", 'categories_insert_error');
        }

        $this->_entity->setId($id);

        $this->_addPath();

        // Add category data
        if ($this->dataSetting) {
            $data['category_data_image'] = $this->__uploadImage();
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
        $item    = $this->_entity->init($data);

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
                $dataId                      = $data['category_data_id'];
                $data['category_data_image'] = $this->__uploadImage();
                if (empty($dataId)) {
                    $this->_dataModel->add($id, $data);
                } else {
                    $this->_dataModel->edit($dataId, $data);
                }
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        $this->_editPath($oldItem);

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

    public function move($nodeId = 0, $parentId = 0, $index = 0)
    {
        if (empty($nodeId) || empty($parentId)) {
            throw new VSException("Node id and parent id cannot be empty");
        }

        return $this->_moveNodeAtIndex($nodeId, $parentId, $index);
    }
}
