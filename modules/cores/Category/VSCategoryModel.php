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
    private $__data            = array();
    protected $_menuTree;
    protected $_rootModules = array();
    protected $_dataModel = null;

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
        $this->_dataModel   = VSModel::getInstance()->load($this, "VSCategoryDataModel");
    }

    /**
     * Overwrite getItem method of VSModel
     */
    public function getItem($id = 0) {
        $item = parent::getItem($id);
        if(VSSetting::s('category_data',0)) {
            $dataItem = $this->_dataModel->getCategoryData($item->getId());
            $item->addData($dataItem);
        }

        return $item;
    }

    /**
     * Overwrite getItem method of VSModel
     */
    public function getEntity($data = array()) {
        $item = parent::getEntity($data);

        if(VSSetting::s('category_data',0)) {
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
    private function __getModuleRootCategory($moduleName="") {
        if(isset($this->_rootModules[$moduleName])) return $this->_rootModules[$moduleName];

        $key = strtolower($moduleName);
        $rootId = $this->_getRoot();
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'parent_id' => $rootId,
            $this->_keyField  => $key
        ));

        if(!empty($data)) {
            $node = $this->_entity->init(current($data));
            $this->_items[$node->getId()] = $node;
            $this->_rootModules[$moduleName] = $node;
            return $node;
        }

        // Root category doesn't existed?
        $data = array(
            $this->_keyField => $key,
            $this->_fieldPrefix.'title' => $moduleName
        );
        $itemId = $this->_appendChild($rootId,$data);
        $node = $this->_getNode($itemId);
        $this->_rootModules[$moduleName] = $node;

        return $node;
    }

    /**
     * Getting all module categories.
     * @return array - all categories entity of module
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleCategories($arg=null) {
        if(empty($arg)) throw new VSException("Argument must be specified to get categories");

        // Identify class name
        if(is_object($arg)) $className = get_class($arg);
        else $className = $arg;

        $moduleName = VSString::getModuleName($className);
        // First getting root module category
        $rootCategory = $this->__getModuleRootCategory($moduleName);
        $levels = $this->_getLevels($rootCategory->getId());

        $categories[$rootCategory->getId()] = $rootCategory;
        foreach($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level);
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    /**
     * Getting root categories of all modules
     * @return array - root module categories
     * @author BabyWolf (Tony Nguyen)
     */
    public function getModuleRootCategories() {
        $rootId = $this->_getRoot();
        $childrenIds = $this->_getChildren($rootId);

        $categories = array();
        foreach($childrenIds as $id) {
            $categories[$id] = $this->_items[$id];
        }

        return $categories;
    }

    public function getAll() {
        $rootId = $this->_getRoot();
        $levels = $this->_getLevels($rootId);

        $categories = array();
        foreach($levels as $id => $level) {
            $node = $this->_items[$id];
            $node->setLevel($level);
            $categories[$id] = $node;
        }

        return $categories;
    }

    private function __uploadImage()
    {
        $imagePath = VSImageUpload::upload('category_data_image', VS_UPLOAD_PATH . 'category' . DS . VSDatetime::getNowPath() . DS);
        return $imagePath;
    }

    public function add($data = array())
    {
        $item = clone $this->_entity->init($data);
        $this->start();
        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Danh mục", 'categories_insert_error');
        }

        $this->_entity->setId($id);

        $this->_addPath($this->_entity);

        // Add category data
        if(VSSetting::s('category_data',0)) {
            $data['category_data_image'] = $this->__uploadImage();
            $this->dataModel->insertCategoryData($id, $data);
        }

        $this->end();
        return $id;
    }

    public function edit($id = 0, $data = array())
    {
        $item = $this->_getNode($id);

        // Check if admin choose itself as parent category
        if($item->getId() == $data[$this->_fieldPrefix.'parent_id']) {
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
        if($item->getParentId() != $data[$this->_fieldPrefix.'parent_id']) {
            $result = $this->_moveNodeAtIndex($id, $item->getParentId());
            if ($result === false) {
                $this->back();
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'categories_update_error');
            }
        }

        // Initalize new data
        $item->init($data);

        $result = $this->_updateNode($id, $item->getMappingData());
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'categories_update_error');
        }

        // Check if this entity has slug field, processing update to path
        if ($this->_entity->hasField('slug')) {
            if ($updatePath === false) {
                try {
                    $this->_addPath($item);
                } catch (VSException $e) {
                    $this->back();
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình thêm slug cho đối tượng",
                        'global_add_slug_error'
                    );
                }
            }

            if ($oldSlug != $currentSlug && $updatePath) {
                $this->_editPath($path,$item);
            }
        }
        $this->end();
        return true;
    }

    public function remove($id = 0)
    {
        $this->start();
        try {
            $this->_deleteNode($id);
        }
        catch(VSException $e) {
            $this->back();
            VSDebug::log($e->message());
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu Danh mục", 'categories_delete_error');
        }

        unset($this->_items[$id]);

        $this->_dataModel->deleteCategoryData($item->getId());

        $this->end();
        return true;
    }
}
