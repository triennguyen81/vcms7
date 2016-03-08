<?php
/**
 * Class VSArticleCategoryModel
 */

class VSArticleCategoryModel extends VSBinaryTree
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'categories';
    protected $_primaryKey     = 'categories_id';
    protected $_fieldPrefix    = 'categories_';
    private $__data            = array();
    private $__key             = "article";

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
        self::_setPrimaryKey($this->_primaryKey);
        self::_setKeyField($this->_fieldPrefix . "key");
        self::_setFieldPrefix($this->_fieldPrefix);

        $this->_entity = VSEntity::getInstance()->load($this);
    }

    /**
     * Get root item in Binary Tree, considered as language node.
     * @return int - id of root
     */
    protected function _getRoot()
    {
        // Check if root is already added in tree, just get from tree
        if (!empty($this->_items)) {
            reset($this->_items); // Make sure pointer at the first element
            $root = current($this->_items);
            if (strstr($root->getData($this->_keyField), "@" . $this->__key)) {
                return $root->getId();
            }

        }
        // Getting root from database
        $rootData = $this->get(array(), array($this->_keyField => "@" . $this->__key));

        // There is no root?
        if (empty($rootData)) {
            // Get super root
            $superRoot = $this->__getSuperRoot();
            $rootId    = $this->_appendChild($superRoot->getId());
            return $rootId;
        }

        $root                         = clone $this->_entity->init(current($rootData));
        $this->_items[$root->getId()] = $root;

        return $root->getId();
    }

    /**
     * Create and append a node as last child of a parent node. If no parent is given, the new node will become the root node.
     * @param $parent_id (int or NULL) - id of parent node
     * @param $data array
     * @return id (int) of new nodenode
     */
    protected function _appendChild($parentId = null, $data = array())
    {
        // If no parent id given
        if (is_null($parentId)) {
            // Creating root
            // But, first getting super root
            $superRoot   = $this->__getSuperRoot();
            $parentRight = $superRoot->getRight(); // This one is super root, so parent right default to 1
            // No root existed in database? Set root key field value
            $data[$this->_keyField]              = '@' . $this->__key;
            $data[$this->_fieldPrefix . "title"] = "Root";
            $parentId                            = $superRoot->getParentId();
        } else {
            // Parent Id not null, create last child of parent node
            // First get parent
            // If parent already in tree, just get it
            $parentNode = $this->_getNode($parentId);
            if (!$parentNode) {
                throw new VSException(__METHOD__ . " - parent node with specified id does not exist");
            }
            $parentRight = $parentNode->getRight();

            // Parent is super root? Then this one should be language node
            if ($parentNode->isSuperRoot()) {
                $data[$this->_keyField]              = "@" . $this->__key;
                $data[$this->_fieldPrefix . "title"] = "Root";
            }
        }

        // Enough parent info, now just start creating node
        $treeItemData = array(
            $this->_fieldPrefix . "parent_id" => $parentId,
            $this->_fieldPrefix . "left"      => $parentRight,
            $this->_fieldPrefix . "right"     => $parentRight + 1,
        );

        // Make sure $data doesn't have protect fields to damage the tree structure
        $data         = $this->__protectFields($data);
        $treeItemData = array_merge($treeItemData, $data);
        $itemId       = $this->insert($treeItemData);
        if (!$itemId) {
            throw new VSException(__METHOD__ . " - there were an error while inserting new node");
        }

        // Build item with full data to tree
        $treeItemData          = $this->get(array(), array($this->_primaryKey => $itemId));
        $this->_items[$itemId] = clone $this->_entity->init(current($treeItemData));

        // Update left & right of neccessary nodes
        $this->__updateLeftRightForNewNode($parentRight, $itemId);

        return $itemId;
    }

    public function getTree()
    {
        $this->_menuTree = $this->_getTree();
        return $this->_menuTree;
    }

    public function getLevels()
    {
        return $this->_getLevels();
    }

    public function insertArticleCategory($data = array())
    {
        $id = $this->add($data);

        return $id;
    }

    public function updateArticleCategory($id = 0, $data = array())
    {
        return $this->edit($id, $data);
    }

    public function deleteArticleCategory($id = 0)
    {
        // Error deleting?
        if (!$this->delete($id)) {
            throw new VSException("Có lỗi xảy ra trong quá trình xoá dữ liệu Danh mục", 'categories_delete_error');
        }

        unset($this->__data[$id]);

        return true;
    }
}
