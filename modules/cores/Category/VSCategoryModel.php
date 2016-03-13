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

    /**
     * Getting root category of a module.
     * @return VSCategoryEntity - root category of module.
     * @author BabyWolf (Tony Nguyen)
     */
    private function __getModuleRootCategory($moduleName="") {
        if(isset($this->_rootModules[$moduleName])) return $this->_rootModules[$moduleName];

        $rootId = $this->_getRoot();
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'parent_id' => $rootId,
            $this->_keyField  => '@'.$moduleName
        ));

        if(!empty($data)) {
            $node = $this->_entity->init(current($data));
            $this->_items[$node->getId()] = $node;
            $this->_rootModules[$moduleName] = $node;
            return $node;
        }

        // Root category doesn't existed?
        $data = array(
            $this->_keyField => '@'.$moduleName,
            $this->_fieldPrefix.'title' => "Root of ".$moduleName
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

        $moduleName = strtolower(VSString::getModuleName($className));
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

    public function getCategory($id = 0)
    {
        $id = intval($id);

        if (isset($this->__data[$id])) {
            return $this->__data[$id];
        }

        $data = $this->get(array(), array($this->_primaryKey => $id));
        if (empty($data)) {
            throw new VSException("Không tìm thấy Danh mục với id được cung cấp", 'categories_not_exist');
        }

        $item                         = clone $this->_entity->init(current($data));
        $this->__data[$item->getId()] = $item;

        return $item;
    }

    public function insertCategory($data = array())
    {
        $item = clone $this->_entity->init($data);
        $this->start();
        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu Danh mục", 'categories_insert_error');
        }

        $this->_entity->setId($id);

        // Check if this entity has slug field, insert to path
        if ($this->_entity->hasField('slug')) {
            try {
                $languageId      = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
                $realPath        = strtolower($this->_entity->getModuleName()) . "/detail/" . $id;
                $aliasPath       = $this->_entity->getItemSlug();
                $itemSlug        = VSPath::getInstance()->getOriginalSlug($this->_entity->getSlug());
                $duplicatedCount = VSPath::getInstance()->getDuplicatedCount($itemSlug);

                $pathData = array(
                    'paths_languages_id'     => $languageId,
                    'paths_real'             => $realPath,
                    'paths_alias'            => $aliasPath,
                    'paths_item_slug'        => $itemSlug,
                    'paths_duplicated_count' => ($duplicatedCount + 1),
                );

                VSPath::getInstance()->add($pathData);
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        $this->end();
        return $id;
    }

    public function updateCategory($id = 0, $data = array())
    {
        $item = $this->_getNode($id);

        // Get old slug, old item slug to compare and update later
        if ($this->_entity->hasField('slug')) {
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
        }

        $item->init($data);

        $this->start();
        //s($item->getParentId() . $node->getParentId());exit;
        if ($item->getParentId() != $item->getParentId()) {
            $result = $this->_moveNodeAtIndex($id, $item->getParentId());
            if ($result === false) {
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'categories_update_error');
            }
        }
        $result = $this->_updateNode($id, $item->getMappingData());
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu Danh mục", 'categories_update_error');
        }

        // Check if this entity has slug field, processing update to path
        if ($this->_entity->hasField('slug')) {
            // Get new item slug
            $currentSlug = $item->getSlug();

            // Get new item slug
            $newItemSlug = $item->getItemSlug();
            // Do new slug to make sure new one won't duplicate
            $newSlug         = VSPath::getInstance()->doSlug($currentSlug);
            $newSlug         = VSPath::getInstance()->getOriginalSlug($newSlug);
            $duplicatedCount = VSPath::getInstance()->getDuplicatedCount($newSlug);

            $pathData = array(
                'paths_alias'            => $newItemSlug,
                'paths_item_slug'        => $newSlug,
                'paths_duplicated_count' => ($duplicatedCount + 1),
            );

            if ($updatePath === false) {
                try {
                    // Path has been deleted some where?
                    $pathData['paths_languages_id'] = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
                    $pathData['paths_real']         = strtolower($this->_entity->getModuleName()) . "/detail/" . $id;

                    VSPath::getInstance()->add($pathData);
                } catch (VSException $e) {
                    $this->back();
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình thêm slug cho đối tượng",
                        'global_add_slug_error'
                    );
                }
            }

            if ($oldSlug != $currentSlug && $updatePath) {
                try {
                    VSPath::getInstance()->edit($path->getId(), $pathData);
                } catch (VSException $e) {
                    $this->back();
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình cập nhật slug cho đối tượng",
                        'global_update_slug_error'
                    );
                }
            }
        }
        $this->end();
        return true;
    }

    public function deleteCategory($id = 0)
    {
        // Error deleting?
        if (!$this->_deleteNode($id)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu Danh mục", 'categories_delete_error');
        }

        unset($this->__data[$id]);

        return true;
    }
}
