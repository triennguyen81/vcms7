<?php
/**
 * Class VSMenuModel
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSMenuModel extends VSMenu
{
    private static $__instance = null;
    protected $_menuTree;
    protected $_customLinkObjectName = "CustomLink";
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
        // Checking if chosen menu exist
        try {
            $menu = $this->_getNode($menuId);
        }
        catch(VSException $e) {
            throw new VSException(
                "Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo",
                'menu_chosen_not_exist'
            );
        }

        if(empty($articleIds)) {
            throw new VSException(
                "Không có bài viết nào được chọn để thêm vào menu",
                'menu_no_article'
            );
        }
        $articleModel = VSModel::getInstance()->load("Article");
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
        if(empty($categoryIds)) return;

        // Checking if chosen menu exist
        try {
            $menu = $this->_getNode($menuId);
        }
        catch(VSException $e) {
            throw new VSException(
                "Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo",
                'menu_chosen_not_exist'
            );
        }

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

    public function addCustomLink($menuId = 0, $data = array()) {
        // Checking if chosen menu exist
        try {
            $menu = $this->_getNode($menuId);
        }
        catch(VSException $e) {
            throw new VSException(
                "Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo",
                'menu_chosen_not_exist'
            );
        }

        // Begin transaction
        $this->start();

        try {
            // Insert custom link
            $customLinkModel = VSModel::getInstance()->load($this,"VSMenuCustomLinkModel");
            $customLinkId = $customLinkModel->add($data);
            // Setting data
            $menuData[$this->_fieldPrefix.'title'] = $data['title'];
            $menuData[$this->_fieldPrefix.'object_type'] = $this->_customLinkObjectName;
            $menuData[$this->_fieldPrefix.'item_id'] = $customLinkId;
            $menuData[$this->_fieldPrefix.'parent_id'] = $menuId;

            $id = $this->_appendChild($menuId, $menuData);

            if (!$id) {
                throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu menu", 'menu_add_customlink_error');
            }

            $this->_entity->setId($id);
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }

        $this->end();
        return $id;
    }

    /**
     * Getting items of a menu.
     * @return array - VSMenuEntity objects.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getMenuItems($menuId) {
        try {
            $levels = $this->_getLevels($menuId);
        }
        catch(VSException $e) { return array(); }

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
        try {
            $rootId = $this->_getRoot();
            $childrenIds = $this->_getChildren($rootId);
        }
        catch(VSException $e) { return array(); }

        $menus = array();
        foreach($childrenIds as $id) {
            $menus[$id] = $this->_items[$id];
        }

        return $menus;
    }

    /**
     * Overwrite add method of VSModel.
     */
    public function add($data = array())
    {
        $item = clone $this->_entity->init($data,$this->_fieldPrefix);
        $id = $this->_appendChild($item->getParentId(), $item->getMappingData());

        if (!$id) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dữ liệu menu", 'menus_insert_error');
        }

        $this->_entity->setId($id);

        return $id;
    }

    /**
     * Overwrite edit method of VSModel.
     */
    public function edit($id = 0, $data = array())
    {
        $item = clone $this->_entity->init($data,$this->_fieldPrefix);

        try
        {
            $result = $this->_updateNode($id, $item->getMappingData());
            if ($result === false) {
                throw new VSException("Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu", 'menu_update_error');
            }
        } catch (VSException $e) {
            throw $e;
        }

        return true;
    }

    /**
     * Overwrite remove method of VSModel.
     */
    public function remove($id = 0)
    {
        $node = $this->_getNode($id);
        if ($node->isRoot()) {
            throw new VSException(
                "Bạn không được phép xoá menu root",'menu_delete_root_error'
            );
        }

        $nodeSize = $this->_getSize($id);
        // Begin transaction
        $this->start();

        // Delete menu custom link
        $sqlCustomLink = "SELECT * FROM ".$this->_tableName." WHERE ".
        $this->_fieldPrefix."left >= ".$node->getLeft()." AND ".
        $this->_fieldPrefix."right <= ".$node->getRight()." AND ".
        $this->_fieldPrefix."object_type = '".$this->_customLinkObjectName."'";
        $customLinkData = $this->query($sqlCustomLink);

        if(!empty($customLinkData)) {
            try{
                $customLinkModel = VSModel::getInstance()->load($this,"VSMenuCustomLinkModel");
                foreach($customLinkData as $data) {
                    $menu = clone $this->_entity->init($data);
                    $customLinkModel->delete($menu->getItemId());
                }
            }
            catch(VSException $e) {
                $this->back();
                throw $e;
            }
        }

        $result = $this->massDelete(array(
            $this->_fieldPrefix.'left >=' => $node->getLeft(),
            'AND '.$this->_fieldPrefix.'right <=' => $node->getRight()
        ));
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình xoá menu",'menu_delete_error');
        }

        $updateNumber = $nodeSize*2;

        // Update left & right of neccessary nodes
        $updateLeftQuery = "UPDATE " . $this->_tableName . " SET " .
        $this->_fieldPrefix . "left=" . $this->_fieldPrefix . "left-".$updateNumber." ".
        "WHERE " . $this->_fieldPrefix . "left > ?";
        $updateRightQuery = "UPDATE " . $this->_tableName . " SET " .
        $this->_fieldPrefix . "right=" . $this->_fieldPrefix . "right-".$updateNumber." ".
        "WHERE " . $this->_fieldPrefix . "right > ?";

        $result = $this->query($updateLeftQuery, array($node->getLeft()));
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật cấu trúc menu",'menu_update_structure_error');
        }

        $result = $this->query($updateRightQuery, array($node->getRight()));
        if ($result === false) {
            $this->back();
            throw new VSException("Có lỗi xảy ra trong quá trình cập nhật cấu trúc menu",'menu_update_structure_error');
        }

        $this->end();
        return true;
    }

    public function reset($menuId = 0) {
        if(empty($menuId)) {
            throw new VSException(__METHOD__."Could not identify module name or it's empty");
        }

        $this->_resetTree($menuId);
    }
}
