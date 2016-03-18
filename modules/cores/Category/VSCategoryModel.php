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

    /**
     * Overwrite getItem method of VSModel
     */
    public function getItem($id = 0)
    {
        $item = parent::getItem($id);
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

        $moduleName = ucfirst(VSString::getModuleName($className));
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

        $this->_addPath($this->_entity);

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
        $item = $this->_getNode($id);

        // Check if admin choose itself as parent category
        if ($item->getId() == $data[$this->_fieldPrefix . 'parent_id']) {
            throw new VSException(
                "Không thể chọn danh mục đang chỉnh sửa là danh mục cha",
                'category_update_self_parent'
            );
        }

        // Get old slug, old item slug to compare and update later
        $updatePath  = true;
        $oldSlug     = $item->getSlug();
        $oldItemSlug = $item->getItemSlug();
        try {
            // Get path object with old item slug
            $path = VSPath::getInstance()->getPathByAlias($oldItemSlug);
        } catch (VSException $e) {
            // Path has been deleted or not existed
            $updatePath = false;
        }

        // Begin transaction
        $this->start();
        // Check if parent id has changed
        if ($item->getParentId() != $data[$this->_fieldPrefix . 'parent_id']) {
            $result = $this->_moveNodeAtIndex($id, $item->getParentId());
            if ($result === false) {
                $this->back();
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'category_update_error');
            }
        }

        // Initalize new data
        $item->init($data);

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

        if ($updatePath === false) {
            try {
                $this->_addPath($item);
                // End transaction and return
                $this->end();
                return true;
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        if ($oldSlug != $item->getSlug() && $updatePath) {
            $this->_editPath($path, $item);
        }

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
