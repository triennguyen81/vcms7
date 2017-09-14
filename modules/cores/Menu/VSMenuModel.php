<?php
/**
 * Class VSMenuModel
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Menu 1.0
 */

class VSMenuModel extends VSMenu
{
    private static $__instance = null;
    protected $_menuTree;
    protected $_customLinkObjectName = 'CustomLink';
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

    public function move($nodeId = 0, $parentId = 0, $index = 0)
    {
        if (empty($nodeId) || empty($parentId)) {
            throw new VSException('Node id and parent id cannot be empty');
        }

        $node       = $this->getNode($nodeId);
        $parentNode = $this->getNode($parentId);

        return $this->moveNodeAtIndex($node, $parentNode, $index);
    }

    public function addArticles($menuId = 0, $articleIds = array())
    {
        // Checking if chosen menu exist
        try {
            $menu = $this->getNode($menuId);
        } catch (VSException $e) {
            throw new VSException(
                'Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo',
                'menu_chosen_not_exist'
            );
        }

        if (empty($articleIds)) {
            throw new VSException(
                'Không có bài viết nào được chọn để thêm vào menu',
                'menu_no_article'
            );
        }
        $articleModel = VSModel::getInstance()->load('Article');
        foreach ($articleIds as $id) {
            $article = $articleModel->getItem($id);
            $data    = array(
                $this->_fieldPrefix . 'title'       => $article->getTitle(),
                $this->_fieldPrefix . 'object_type' => 'Article',
                $this->_fieldPrefix . 'item_id'     => $article->getId(),
            );
            $this->appendChild($menuId, $data);
        }
    }

    public function addCategories($menuId = 0, $categoryIds = array())
    {
        if (empty($categoryIds)) {
            return;
        }

        // Checking if chosen menu exist
        try {
            $menu = $this->getNode($menuId);
        } catch (VSException $e) {
            throw new VSException(
                'Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo',
                'menu_chosen_not_exist'
            );
        }

        // Loading category model
        $categoryModel = VSModel::getInstance()->load('VSCategoryModel');
        // Adding category to menu
        foreach ($categoryIds as $id) {
            $category = $categoryModel->getItem($id);
            $data     = array(
                $this->_fieldPrefix . 'title'       => $category->getTitle(),
                $this->_fieldPrefix . 'object_type' => 'Category',
                $this->_fieldPrefix . 'item_id'     => $category->getId(),
            );
            $this->appendChild($menuId, $data);
        }
    }

    public function addCustomLink($menuId = 0, $data = array())
    {
        // Checking if chosen menu exist
        try {
            $menu = $this->getNode($menuId);
        } catch (VSException $e) {
            throw new VSException(
                'Bạn chưa chọn menu hoặc chưa menu nào được khởi tạo',
                'menu_chosen_not_exist'
            );
        }

        // Begin transaction
        $this->start();

        try {
            // Insert custom link
            $customLinkModel = VSModel::getInstance()->load($this, 'VSMenuCustomLinkModel');
            $customLinkId    = $customLinkModel->add($data);
            // Setting data
            $menuData['title']       = $data['title'];
            $menuData['object_type'] = $this->_customLinkObjectName;
            $menuData['item_id']     = $customLinkId;
            $menuData['parent_id']   = $menuId;

            $id = $this->appendChild($menuId, $menuData);

            if (!$id) {
                throw new VSException('Có lỗi xảy ra trong quá trình thêm dữ liệu menu', 'menu_add_customlink_error');
            }

            $this->_entity->setId($id);
        } catch (VSException $e) {
            $this->back();
            throw $e;
        }

        $this->end();
        return $id;
    }

    /**
     * Getting items of a menu.
     * @return array - VSMenuEntity objects.
     */
    public function getMenuItems($menuId)
    {
        try {
            $menuItems = $this->getLevels($menuId);
            VSArray::shift($menuItems);
            return $menuItems;
        } catch (VSException $e) {return array();}
    }

    public function getFirstMenu()
    {
        $root       = $this->getRoot();
        $firstChild = $this->getFirstChild($root->getId());

        return $firstChild;
    }

    /**
     * Getting top level menus under language root
     * @return array - top level menus
     * @author BabyWolf (Tony Nguyen)
     */
    public function getMenus()
    {
        try {
            $root  = $this->getRoot();
            $menus = $this->getChildren($root->getId());

            return $menus;
        } catch (VSException $e) {return array();}
    }

    /**
     * Overwrite add method of VSModel.
     */
    public function add($data = array())
    {
        if (empty($data['parent_id'])) {
            throw new VSException(__METHOD__ . ' - Parent id is empty');
        }

        $id = $this->appendChild($data['parent_id'], $data);

        if (!$id) {
            throw new VSException('Có lỗi xảy ra trong quá trình thêm dữ liệu menu', 'menus_insert_error');
        }

        $this->_entity->setId($id);

        return $id;
    }

    /**
     * Overwrite edit method of VSModel.
     */
    public function edit($id = 0, $data = array())
    {
        $item = clone $this->_entity->init($data, $this->_fieldPrefix);

        try
        {
            $result = parent::updateNode($id, $item->getMappingData());
            if ($result === false) {
                throw new VSException('Có lỗi xảy ra trong quá trình cập nhật dữ liệu menu', 'menu_update_error');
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
        $node = $this->getNode($id);
        if ($node->isRoot()) {
            throw new VSException(
                'Bạn không được phép xoá menu root', 'menu_delete_root_error'
            );
        }

        $nodeSize = $node->size();
        // Begin transaction
        $this->start();

        // Delete menu custom link
        $sqlCustomLink = 'SELECT * FROM ' . $this->_tableName . ' WHERE ' .
        $this->_fieldPrefix . 'left >= ' . $node->getLeft() . ' AND ' .
        $this->_fieldPrefix . 'right <= ' . $node->getRight() . ' AND ' .
        $this->_fieldPrefix . 'object_type = ' . $this->doQuote($this->_customLinkObjectName);
        $customLinkData = $this->query($sqlCustomLink);

        if (!empty($customLinkData)) {
            try {
                $customLinkModel = VSModel::getInstance()->load($this, 'VSMenuCustomLinkModel');
                foreach ($customLinkData as $data) {
                    $menu = clone $this->_entity->init($data);
                    $customLinkModel->delete($menu->getItemId());
                }
            } catch (VSException $e) {
                $this->back();
                throw $e;
            }
        }

        $result = $this->massDelete(array(
            $this->_fieldPrefix . 'left >='           => $node->getLeft(),
            'AND ' . $this->_fieldPrefix . 'right <=' => $node->getRight(),
        ));
        if ($result === false) {
            $this->back();
            throw new VSException('Có lỗi xảy ra trong quá trình xoá menu', 'menu_delete_error');
        }

        $updateNumber = $nodeSize * 2;

        // Update left & right of neccessary nodes
        $updateLeftQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'left=' . $this->_fieldPrefix . 'left-' . $updateNumber . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'left > ?';
        $updateRightQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'right=' . $this->_fieldPrefix . 'right-' . $updateNumber . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'right > ?';

        $result = $this->query($updateLeftQuery, array($node->getLeft()));
        if ($result === false) {
            $this->back();
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật cấu trúc menu', 'menu_update_structure_error');
        }

        $result = $this->query($updateRightQuery, array($node->getRight()));
        if ($result === false) {
            $this->back();
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật cấu trúc menu', 'menu_update_structure_error');
        }

        $this->end();
        return true;
    }

    public function reset($menuId = 0)
    {
        if (empty($menuId)) {
            throw new VSException(__METHOD__ . 'Could not identify module name or it\'s empty');
        }

        $this->_resetTree($menuId);
    }
}
