<?php
/**
 * Class VSMenuModel
 */

class VSMenuModel extends VSMenu
{
    private static $__instance = null;
    protected $_menuTree;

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

    public function move($nodeId=0,$parentId=0,$index=0) {
        if(empty($nodeId) || empty($parentId)) {
            throw new VSException("Node id and parent id cannot be empty");
        }

        return $this->_moveNodeAtIndex($nodeId,$parentId,$index);
    }

    public function addArticles($menuId = 0, $articleIds = array()) {
        $articleModel = VSModel::getInstance()->load("VSArticleModel");
        foreach($articleIds as $id) {
            $article = $articleModel->getItem($id);
            $data = array(
                $this->_fieldPrefix.'title' => $article->getTitle(),
                $this->_fieldPrefix.'object_type' => 'Article',
                $this->_fieldPrefix.'item_id' => $article->getId()
            );
            $this->_appendChild($menuId, $data);
        }
    }

    public function addCategories($menuId = 0, $categoryIds = array()) {
        // Loading category model
        $categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        // Adding category to menu
        foreach($categoryIds as $id) {
            $category = $categoryModel->getItem($id);
            $data = array(
                $this->_fieldPrefix.'title' => $category->getTitle(),
                $this->_fieldPrefix.'object_type' => 'Category',
                $this->_fieldPrefix.'item_id' => $category->getId()
            );
            $this->_appendChild($menuId, $data);
        }
    }

    public function addCustomLink($data = array()) {
        // Begin transaction
        $this->start();

        try {
            // Insert custom link
            $customLinkModel = VSModel::getInstance()->load($this,"VSMenuCustomLinkModel");
            $customLinkId = $customLinkModel->add($data);
            // Setting data
            $data[$this->_fieldPrefix.'object_type'] = 'MenuCustomLink';
            $data[$this->_fieldPrefix.'item_id'] = $customLinkId;

            $item = clone $this->_entity->init($data);

            $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

            if (!$id) {
                throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu menu", 'menus_add_customlink_error');
            }

            $this->_entity->setId($id);
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }

        return $id;
    }

    /**
     * Getting items of a menu.
     * @return array - VSMenuEntity objects.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getMenuItems($menuId) {
        $levels = $this->_getLevels($menuId);
        $menuItems = array();
        foreach($levels as $id => $level) {
            if($id == $menuId) continue;
            $node = $this->_items[$id];
            $node->setLevel($level-1);
            $menuItems[$id] = $node;
        }

        return $menuItems;
    }

    public function getFirstMenuId() {
        $rootId = $this->_getRoot();
        return $this->_getFirstChild($rootId);
    }

    public function getRootId() {
        return $this->_getRoot();
    }

    /**
     * Getting top level menus under language root
     * @return array - top level menus
     * @author BabyWolf (Tony Nguyen)
     */
    public function getMenus() {
        $rootId = $this->_getRoot();
        $childrenIds = $this->_getChildren($rootId);

        $menus = array();
        foreach($childrenIds as $id) {
            $menus[$id] = $this->_items[$id];
        }

        return $menus;
    }

    public function getTree()
    {
        $this->_menuTree = $this->_getTree();
        return $this->_menuTree;
    }

    public function getLevels($menuId)
    {
        return $this->_getLevels($menuId);
    }

    public function insertMenu($data = array())
    {
        $item = clone $this->_entity->init($data);

        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu menu", 'menus_insert_error');
        }

        $this->_entity->setId($id);

        return $id;
    }

    public function updateMenu($id = 0, $data = array())
    {
        $item = clone $this->_entity->init($data);
        $node = $this->_getNode($id);

        try
        {
            //s($item->getParentId() . $node->getParentId());exit;
            if ($item->getParentId() != $node->getParentId()) {
                $result = $this->_moveNodeAtIndex($id, $item->getParentId());
                if ($result === false) {
                    throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menus_update_error');
                }
            }
            $result = $this->_updateNode($id, $item->getMappingData());
            if ($result === false) {
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menus_update_error');
            }
        } catch (VSException $e) {
            throw $e;
        }

        return true;
    }

    public function remove($id = 0)
    {
        try {
            $this->_deleteNode($id);
        }
        catch(VSException $e) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu menu", 'menus_delete_error');
        }

        unset($this->_items[$id]);

        return true;
    }
}
