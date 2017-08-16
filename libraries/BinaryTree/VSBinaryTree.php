<?php
/**
 * Class VSBinaryTree
 * @category Library
 * @package BinaryTree
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, BinaryTree 1.0
 */
class VSBinaryTree extends VSModelBackend
{
    protected $_primaryKey      = '';
    protected $_fieldPrefix     = '';
    protected $_keyField        = '';
    protected $_currentLang     = 'vi';
    protected $_descendants     = array();
    protected $_mandatoryFields = array('parent_id', 'left', 'right');

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        foreach ($this->_mandatoryFields as $field) {
            if (!$this->_entity->hasField($field)) {
                throw new VSException('Entity object must implemented from table that has fields: parent_id, left, right');
            }
        }

        if (empty($this->_keyField)) {
            throw new VSException('Key field must be specified to use ' . __CLASS__);
        }

        if(defined('VS_ADMIN'))
            $this->_currentLang = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        else
            $this->_currentLang = VSLanguagePublic::getInstance()->getLanguage()->getCode();
    }

    /**
     * Get root item in Binary Tree, considered as language node.
     * @return int - id of root
     */
    public function getRoot()
    {
        // Check if root is already added in tree, just get from tree
        if (!empty($this->_items)) {
            $root = VSArray::first($this->_items);
            if ($root->getKey() == '@' . $this->_currentLang) {
                return $root;
            }

        }

        // Getting root from database
        $rootData = $this->get(array(), array($this->_keyField => '@' . $this->_currentLang));

        // There is no root? Auto creating it
        if (empty($rootData)) {
            // Get super root
            $root    = $this->appendChild();
            return $root;
        }

        $root                         = $this->parseEntity(VSArray::first($rootData));

        return $root;
    }

    /**
     * Get an binary tree item by id.
     * @param $itemId (int or NULL) - Id of item want to get, if id is NULL, get root
     * @return VSBinaryTreeItem object
     */
    public function getNode($nodeId = null)
    {
        // If nodeId is null, then get root
        if (null === $nodeId) {
            return $this->getRoot();
        }

        // Make sure this node is int value
        $nodeId = intval($nodeId);
        if (empty($nodeId)) {
            throw new VSException(__METHOD__ . ' - Node id is empty');
        }

        // If this node is already in tree, just get it from here
        if (isset($this->_items[$nodeId])) {
            return $this->_items[$nodeId];
        }

        $data = $this->get(array(), array($this->_primaryKey => $nodeId));

        // This node does not exist in the database
        if(empty($data)) return false;

        $node = $this->parseEntity(VSArray::first($data));
        // Is this one super root node?
        if ($node->getParentId() == 0) {
            throw new VSException(__METHOD__ . ' - VCMS does not allow to get super root node');
        }

        $this->_items[$nodeId] = $node;

        return $node;
    }

    /**
     * Get id of node's parent
     * @param $nodeId (int)
     * @return (int) - id of the parent, or NULL if node is root
     */
    protected function _getParent($nodeId = 0)
    {
        $node = $this->getNode($nodeId);

        // If node is root?
        if ($node->isRoot()) {
            throw new VSException(__METHOD__ . ' - Cannot get parent of root node');
        }

        $parent                         = $this->getNode($node->getParentId());
        $this->_items[$parent->getId()] = $parent;

        return $parent->getId();
    }

    /**
     * Retrieve the number of nodes of the subtree starting at $nodeId (or at super root if $nodeId is NULL).
     * @param $nodeId (int or NULL) – id of the node to count from (or NULL to count from super root)
     * @return int - the number of nodes in subtree
     */
    public function getSize($node = null)
    {
        // If no node Id is given
        // Get size of super root
        if (is_null($node)) {
            return $this->count();
        }

        return $node->size();
    }

    /**
     * Retrieve all the descendants of a node
     * @param $nodeId (int or NULL) - id of the node whose descendants we’re searching for, or NULL to start from the tree root.
     * @return array -  ids of descendants
     */
    protected function getDescendants($nodeId = null)
    {
        $node = $this->getNode($nodeId);
        // Getting from descendants cache
        if (isset($this->_descendants[$nodeId])) {
            return $this->_descendants[$nodeId];
        }

        // Now getting all children of root
        $data = $this->query('SELECT * FROM '.$this->_tableName.
            ' WHERE '.$this->_fieldPrefix.'left > '.$node->getLeft().
            ' AND '.$this->_fieldPrefix.'left < '.$node->getRight().
            ' ORDER BY '.$this->_fieldPrefix.'left');

        $descendants = $this->parseEntities($data);
        if (count($descendants) > 0) {
            $this->_descendants[$nodeId] = $descendants;
        }

        return $descendants;
    }

    /**
     * Find the leaves of subtree.
     * @param $nodeId (int) - id of a node or NULL to start from the tree root.
     * @return array - ids of all leaves in this subtree.
     */
    public function getLeaves($nodeId = null, $start = 0, $limit = 15, $order = '')
    {
        $node = $this->getNode($nodeId);

        if ($node->isLeaf()) {
            throw new VSException(__METHOD__ . ' - node with specified is a leaf');
        }

        if(empty($order)) $order = 'left DESC, '.$this->_fieldPrefix.'parent_id DESC';
        // Now getting all children of root
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'left > '.$node->getLeft().'
            AND '.$this->_fieldPrefix.'right < '.$node->getRight().'
            AND '.$this->_fieldPrefix.'right = '.$this->_fieldPrefix.'left+1
            ORDER BY '.$this->_fieldPrefix.$order.'
            LIMIT '.intval($start).','.intval($limit);

        $data = $this->query($sql);

        return $this->parseEntities($data);
    }

    /**
     * Find at what level of the tree each node is.
     * @param $nodeId (int or NULL) - id of a node or NULL to start from the tree root
     * @return associative arrays with id => level, the tree root is level 0.
     */
    public function getLevels($nodeId = null)
    {
        $node = $this->getNode($nodeId);

        // First get all of its descendants
        $descendants = $this->getDescendants($node->getId());
        $currentLevel  = 0;
        $currentNode   = $node;
        $currentNode->setLevel(0);
        $levels        = array($currentNode->getId() => $currentNode);
        foreach ($descendants as $descendant) {
            if ($descendant->getRight() < $currentNode->getRight()) {
                $currentLevel++;
            }
            if ($descendant->getRight() > $currentNode->getRight()
                && $descendant->getLeft() > ($currentNode->getRight() + 1)) {
                $levelDiff    = $descendant->getLeft() - $currentNode->getRight() - 1;
                $currentLevel = $currentLevel - $levelDiff;
            }

            $descendant->setLevel($currentLevel);
            $currentNode = $descendant;
        }

        return VSArray::add(array($node->getId() => $node), $descendants);
    }

    /**
     * Find all the nodes between tree root and a node.
     * @param $nodeId (int) - id of node to get path
     * @param $fields (mixed) – if not NULL, a string with a Baobab tree field name or an array of field names
     * @param $squash (boolean) – if TRUE the method will return an array with just the values of the first field in $fields (if $fields is empty it will default to “id” )
     * @return array or NULL - ids of all node in path, or NULL if id specified is id of root node
     */
    public function getPath($nodeId = 0)
    {
        $node = $this->getNode($nodeId);

        if ($node->isRoot()) {
            return array();
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'left <='           => $node->getLeft(),
            'AND ' . $this->_fieldPrefix . 'right >=' => $node->getRight(),
        ),
            'ORDER BY ' . $this->_fieldPrefix . 'left'
        );

        $itemsInPath = array();
        foreach ($data as $row) {
            $item = $this->parseEntity($row);
            if($item->isRoot()) continue;
            $itemsInPath[$item->getId()] = $item;
        }

        return $itemsInPath;
    }

    /**
     * Find the first n node’s children starting from left or right.
     * @param $parentId (int) - id of parent node
     * @param $amount (int or NULL) – maximum number of children to retrieve (NULL means all)
     * @param $fromLeftToRight (boolean) - what order the children must follow
     * @return array - VSBinaryTreeEntity
     */
    public function getFirstNChildren($parentId = null, $amount = null, $fromLeftToRight = true)
    {
        if(is_null($parentId)) $parentNode = $this->getRoot();
        else $parentNode = $this->getNode($parentId);

        // No children just return array
        if ($parentNode->isLeaf()) {
            return array();
        }

        $limit = '';
        $amount = intval($amount);
        if ($amount > 0) {
            $limit = 'LIMIT 0,' . intval($amount);
        }

        $order = 'DESC';
        if ($fromLeftToRight) {
            $order = 'ASC';
        }

        $sOther       = 'ORDER BY ' . $this->_fieldPrefix . 'left ' . $order . ' ' . $limit;
        $childrenData = $this->get(array(), array($this->_fieldPrefix . 'parent_id' => $parentNode->getId()), $sOther);

        $children = $this->parseEntities($childrenData);

        return $children;
    }

    /**
     * Find all node’s children.
     * @param $parentId (int) - id of parent node to get children.
     * @return array - ids of all children nodes
     */
    public function getChildren($parentId = null, $getDisabled = true)
    {
        if(is_null($parentId)) $parentNode = $this->getRoot();
        else $parentNode = $this->getNode($parentId);

        // No children just return array
        if ($parentNode->isLeaf()) {
            return array();
        }

        $conditions = array($this->_fieldPrefix . 'parent_id' => $parentNode->getId());
        if(false === $getDisabled
        && $this->_entity->hasField('status')) $conditions[$this->_fieldPrefix.'status'] = 1;

        $limit = '';
        $amount = intval($amount);
        if ($amount > 0) {
            $limit = 'LIMIT 0,' . intval($amount);
        }

        $order = 'ASC';
        $sOther       = 'ORDER BY ' . $this->_fieldPrefix . 'left ' . $order . ' ' . $limit;
        $childrenData = $this->get(array(), $conditions, $sOther);

        $children = $this->parseEntities($childrenData);

        return $children;
    }

    /**
     * Find the leftmost child of a node.
     * @param $parentId (int) - id of parent node
     * @return id of the leftmost child node, or FALSE if not found
     */
    protected function _getFirstChild($parentId = 0)
    {
        $arrayId = $this->getFirstNChildren($parentId, 1);

        if (count($arrayId) > 0) {
            return current($arrayId);
        }

        return false;
    }

    /**
     * Find the rightmost child of a node.
     * @param $parentId (int) - id of parent node
     * @return id of the rightmost child of a node, or false if not found
     */
    protected function _getLastChild($parentId = 0)
    {
        $arrayId = $this->_getNFirstChildren($parentId, 1, false);

        if (count($arrayId) > 0) {
            return current($arrayId);
        }

        return false;
    }

    /**
     * Find the nth child of a parent node
     * @param $parentId (int) - id of parent node
     * @param $index (int) - position between his siblings (0 is first). Negative indexes are allowed (-1 is the last sibling). If index is greater than number of children, it will be adjusted to first or last child.
     * @return (int) - id of nth child node
     */
    public function getChildAtIndex($parentNode = null, $index = 0)
    {
        if ($parentNode->isLeaf()) {
            return false;
        }

        // Check and adjust index
        // First count number of children
        $numberOfChildren = $this->countChildren($parentNode->getId());

        // Adjust the index
        // If index is negative number and outside of parent size
        if ($index < 0 && abs($index) >= ($numberOfChildren - 1)) {
            $index = 0;
        }

        // Revert the index if it's negative number
        if ($index < 0) {
            $index = $numberOfChildren + $index;
        }

        // Make sure index won't be bigger than volume
        if ($index >= $numberOfChildren) {
            $index = $numberOfChildren - 1;
        }

        $limit = 'LIMIT '.$index.',1';
        $order = 'ASC';

        $sOther       = 'ORDER BY ' . $this->_fieldPrefix . 'left ' . $order . ' ' . $limit;
        $childrenData = $this->get(array(), array($this->_fieldPrefix . 'parent_id' => $parentNode->getId()), $sOther);

        $node                         = clone $this->_entity->init(current($childrenData));
        $this->_items[$node->getId()] = $node;

        return $node;
    }

    /**
     * Get super root item, this is the only one in VCMS and hidden
     * @return BinaryTreeItem object
     */
    private function __getSuperRoot()
    {
        $superRootData = $this->get(array(), array($this->_fieldPrefix . 'parent_id' => 0));

        // If super root menu is not existed, just creating it
        if (empty($superRootData)) {
            $superRootData = array(
                $this->_fieldPrefix . 'parent_id' => 0,
                $this->_fieldPrefix . 'left'      => 1,
                $this->_fieldPrefix . 'right'     => 2,
                $this->_keyField                  => '@root',
            );
            $superRootId   = $this->insert($superRootData);
            $superRootData = $this->get(array(), array($this->_fieldPrefix . 'parent_id' => 0));
        }

        $item = clone $this->_entity->init(current($superRootData));

        return $item;
    }

    /**
     * Create a tree from the database data.
     * @return a tree array sorted by left
     */
    protected function _getTree()
    {
        // Getting root menu if node id is null. In VCMS, root considered the language node
        $rootId = $this->getRoot();
        $root   = $this->_items[$rootId];

        $tree = array();

        // Now getting all children of root
        $treeItemsData = $this->get(array(), array(
            $this->_fieldPrefix . 'left >'           => $root->getLeft(),
            'AND ' . $this->_fieldPrefix . 'right <' => $root->getRight(),
        ),
            'ORDER BY ' . $this->_fieldPrefix . 'left'
        );

        $tree[$rootId] = clone $root;

        foreach ($treeItemsData as $k => $v) {
            $treeItem                 = clone $this->_entity->init($v);
            $tree[$treeItem->getId()] = $treeItem;
        }

        $this->_items = $tree;

        return $tree;
    }

    /**
     * Calculate the height of the tree
     * @return int - the height of the tree
     */
    protected function _getTreeHeight()
    {
        // First, getting all leaves
        $levels = $this->getLevels();
        rsort($levels);
        return current($levels) + 1;
    }

    /**
     * Create and append a node as last child of a parent node.
     * If no parent is given, the new node will become the root node.
     * @param $parent_id (int or NULL) - id of parent node
     * @param $data array
     * @return id (int) of new nodenode
     */
    public function appendChild($parentId = null, $data = array())
    {
        // If no parent id given
        if (is_null($parentId)) {
            // Creating root
            // But, first getting super root
            $superRoot   = $this->__getSuperRoot();
            $parentRight = $superRoot->getRight(); // This one is super root, so parent right default to 2
            // No root existed in database? Set root key field value
            if (empty($data)) {
                $data[$this->_keyField] = '@' . $this->_currentLang;
            }
            $parentId = $superRoot->getId();
        } else {
            // Parent Id not null, create last child of parent node
            // First get parent
            // If parent already in tree, just get it
            $parentNode = $this->getNode($parentId);
            if (!$parentNode) {
                throw new VSException(__METHOD__ . ' - parent node with specified id does not exist');
            }
            $parentRight = $parentNode->getRight();
        }

        // Enough parent info, now just start creating node
        $treeItemData = array(
            $this->_fieldPrefix . 'parent_id' => $parentId,
            $this->_fieldPrefix . 'left'      => $parentRight,
            $this->_fieldPrefix . 'right'     => $parentRight + 1,
        );
        // Make sure $data doesn't have protect fields to damage the tree structure
        $data         = $this->__protectFields($data);
        $treeItemData = array_merge($treeItemData, $data);
        $itemId       = $this->insert($treeItemData);
        if (!$itemId) {
            throw new VSException(__METHOD__ . ' - there were an error while inserting new node');
        }

        // Build item with full data to tree
        $treeItemData          = $this->get(array(), array($this->_primaryKey => $itemId));
        $child = $this->parseEntity(VSArray::first($treeItemData));

        // Update left & right of neccessary nodes
        $this->__updateLeftRightForNewNode($parentRight, $itemId);

        // Updating parent right, just make sure in case there is multiple append childs in one process
        if (!empty($parentId)) {
            try {
                $parentNode = $this->getNode($parentId);
                $parentNode->setRight($parentRight + 2);
            }
            catch(VSException $e) {
                // Nothing to do, just in case parent id is super root.
                // $this->__getSuperRoot();
            }
        }

        return $child;
    }

    /**
     * Update neccessary nodes' left & right after there is one node inserted in tree.
     * @param $greater (int) - left & right must greater than this number.
     * @param $itemId (int) - id of new inserted node, to make sure this one won't be overlap update.
     * @return boolean - TRUE if successful, neither is FALSE
     */
    private function __updateLeftRightForNewNode($greater = 0, $itemId = 0)
    {
        $greater = intval($greater);

        if (empty($greater) || empty($itemId)) {
            throw new VSException(__METHOD__ . ' - Greater and item Id is empty');
        }

        $node = $this->getNode($itemId);

        $updateLeftQuery = 'UPDATE `' . $this->_tableName . '` SET `' .
        $this->_fieldPrefix . 'left`=`' . $this->_fieldPrefix . 'left`+2 ' .
        'WHERE `' . $this->_fieldPrefix . 'left` > ? AND ' . $this->_primaryKey . ' <> ?';
        $updateRightQuery = 'UPDATE `' . $this->_tableName . '` SET `' .
        $this->_fieldPrefix . 'right`=`' . $this->_fieldPrefix . 'right`+2 ' .
        'WHERE `' . $this->_fieldPrefix . 'right` >= ? AND ' . $this->_primaryKey . ' <> ?';

        $result = $this->query($updateLeftQuery, array($greater, $node->getId()));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - There was an error while updating left+2');
        }

        $result = $this->query($updateRightQuery, array($greater, $node->getId()));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - There was an error while updating right+2');
        }

        return true;
    }

    /**
     * Create a new node and insert it as the next sibling of the node chosen (which can not be root).
     * @param $nodeId (int) - id of a node in the tree (cannot be root)
     * @param $data (array or NULL) - mapping fields => values to assign to the new node
     * @return int - id of new node
     */
    protected function _insertAfter($nodeId = 0, $data = array())
    {
        $node = $this->getNode($nodeId);

        if ($node->isRoot()) {
            throw new VSException(__METHOD__ . ' - System does not allow insert after a root');
        }

        $insertData                                    = $this->__protectFields($data);
        $insertData[$this->_fieldPrefix . 'parent_id'] = $node->getParentId();
        $insertData[$this->_fieldPrefix . 'left']      = $node->getRight() + 1;
        $insertData[$this->_fieldPrefix . 'right']     = $node->getRight() + 2;

        $itemId = $this->insert($insertData);
        if (!$itemId) {
            throw new VSException(__METHOD__ . ' - there were an error while inserting new node');
        }

        $treeItemData          = $this->get(array(), array($this->_primaryKey => $itemId));
        $insertedNode          = clone $this->_entity->init(current($treeItemData));
        $this->_items[$itemId] = $insertedNode;

        // Update left & right of neccessary nodes
        $this->__updateLeftRightForNewNode($insertedNode->getLeft(), $itemId);

        return $itemId;
    }

    /**
     * Create a new node and insert it as the previous sibling of the node chosen (which can not be root).
     * @param $nodeId (int) - id of a node in the tree (cannot be root)
     * @param $data (array or NULL) - mapping fields => values to assign to the new node
     * @return int - id of new node
     */
    protected function _insertBefore($nodeId = 0, $data = array())
    {
        $node = $this->getNode($nodeId);

        if ($node->isRoot()) {
            throw new VSException(__METHOD__ . ' - System does not allow insert before a root');
        }

        $insertData                                    = $this->__protectFields($data);
        $insertData[$this->_fieldPrefix . 'parent_id'] = $node->getParentId();
        $insertData[$this->_fieldPrefix . 'left']      = $node->getLeft();
        $insertData[$this->_fieldPrefix . 'right']     = $node->getLeft() + 1;

        $itemId = $this->insert($insertData);
        if (!$itemId) {
            throw new VSException(__METHOD__ . ' - there were an error while inserting new node');
        }

        $treeItemData          = $this->get(array(), array($this->_primaryKey => $itemId));
        $insertedNode          = clone $this->_entity->init(current($treeItemData));
        $this->_items[$itemId] = $insertedNode;

        // Update left & right of neccessary nodes
        $this->__updateLeftRightForNewNode($insertedNode->getLeft(), $itemId);

        return $itemId;
    }

    /**
     * Create a new node and insert it as the nth child of the parent node chosen
     * @param $parentId (int) - id of a node in the tree
     * @param $index (int) - new child position between his siblings (0 is first). You cannot insert a child as last sibling. Negative indexes are allowed (-1 is the position before the last sibling).
     * @param $data (array) - mapping fields => values to assign to the new node
     * @return int - id of the new node
     */
    protected function _insertChildAtIndex($parentId = 0, $index = 0, $data = array())
    {
        $node = $this->getChildAtIndex($parentId, $index);

        if (false === $node) {
            throw new VSException(__METHOD__ . ' - No node with specified id');
        }

        $node = $this->getNode($nodeId);
        if ($node->isRoot()) {
            throw new VSException(__METHOD__ . ' - System does not allow insert node same level as root');
        }

        return $this->_insertBefore($node->getId(), $data);
    }

    /**
     * Update data associeted to a node.
     * @param $nodeId (int) - id of node want to update.
     * @param $nodeData (array) - array of data to update.
     */
    public function updateNode($nodeId = 0, $nodeData = array())
    {
        $node = $this->getNode($nodeId);
        //s($node);exit;
        if ($node->isRoot()) {
            throw new VSException(__METHOD__ . ' - This node is a root, cannot update');
        }

        $updateData = $this->__protectFields($nodeData);

        return $this->update($updateData, array($this->_primaryKey => $nodeId));
    }

    /**
     * Make sure data pass to array from outside won't damage the binary tree
     * @param $data (array) - data to check and remove fields need to protect
     * @return array - safe data
     */
    private function __protectFields($data = array())
    {
        $protectedFields = array($this->_primaryKey,
            $this->_fieldPrefix . 'parent_id',
            $this->_fieldPrefix . 'left',
            $this->_fieldPrefix . 'right',
        );
        foreach ($protectedFields as $v) {
            unset($data[$v]);
        }

        return $data;
    }

    /**
     * Push a branch (subtree) outside of tree. Just use for moving a node or its branch.
     * @param $nodeId (int) - root id of subtree, does not allow to push root branch.
     * @return int - the number of pushed distance, or NULL if there is an error.
     */
    private function __pushBranch($node = null)
    {
        $pushingDistance = 10;
        // Getting tree size
        $treeSize      = $this->getSize();
        $pushingNumber = ($treeSize * 2) + $pushingDistance;

        // Start moving out
        // Update left & right of all nodes in branch
        $updateQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'left=' . $this->_fieldPrefix . 'left+' . $pushingNumber . ',' .
        $this->_fieldPrefix . 'right=' . $this->_fieldPrefix . 'right+' . $pushingNumber . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'left >= ? ' .
        'AND ' . $this->_fieldPrefix . 'right <= ?';
        $result = $this->query($updateQuery, array($node->getLeft(), $node->getRight()));

        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error ooccur while trying to pushing node');
        }
        return $pushingNumber;
    }

    /**
     * Pull a branch (subtree) back by a distance. Just use for moving a node or its branch process.
     * @param $pullDistance (int) - distance to pull back.
     * @return boolean - TRUE if successful, neither is FALSE.
     */
    private function __pullBranch($pullDistance = 0)
    {
        // Update left & right of all nodes in branch
        $updateQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
            $this->_fieldPrefix . 'left=' . $this->_fieldPrefix . 'left-' . $pullDistance . ',' .
            $this->_fieldPrefix . 'right=' . $this->_fieldPrefix . 'right-' . $pullDistance . ' ' .
            'WHERE ' . $this->_fieldPrefix . 'left > ?';

        $greater = $this->getSize() * 2;
        $result  = $this->query($updateQuery, array($greater));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error ooccur while trying to pushing back');
        }

        return true;
    }

    /**
     * Move a node and all of his children as right sibling of another node.
     * @param $nodeId (int) - id of node in the tree
     * @param $referNodeId (int) - id of node become left sibling of $moveNodeId
     * @return boolean - TRUE if successful, neither is FALSE.
     */
    public function moveAfter($node = null, $referNode = null)
    {
        // Get node size
        $nodeSize = $this->getSize($node);
        $referNodeSize = $this->getSize($referNode);
        // First take all branch from node want to move out of tree
        $pushingNumber = $this->__pushBranch($node);

        $newLeft      = $referNode->getRight() + 1;
        $updateNumber = $nodeSize * 2;
        $operator     = '+';
        $greater      = $referNode->getRight() + 1;
        $lesser       = $node->getRight();
        // Moving to right/down
        if ($node->getRight() < $referNode->getRight()) {
            $newLeft = $referNode->getLeft()+($referNodeSize-1)*2-($nodeSize-1)*2;
            $operator = '-';
            $greater  = $node->getLeft();
            $lesser   = $referNode->getRight()+1;
        }
        // Start updating all neccessary left & right
        // Update left & right of neccessary nodes
        $updateLeftQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'left=' . $this->_fieldPrefix . 'left' . $operator . $updateNumber . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'left >= ? AND ' . $this->_fieldPrefix . 'left < ?'; // < new left and > node left
        $updateRightQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'right=' . $this->_fieldPrefix . 'right' . $operator . $updateNumber . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'right >= ? AND ' . $this->_fieldPrefix . 'right < ?'; // < new left and > node left

        $result = $this->query($updateLeftQuery, array($greater, $lesser));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error ooccur while trying shift left');
        }

        $result = $this->query($updateRightQuery, array($greater, $lesser));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error ooccur while trying to shift right');
        }

        // Start moving branch to new position
        $pullingNumber = $pushingNumber - ($newLeft - $node->getLeft());
        $this->__pullBranch($pullingNumber);

        $result = $this->update(
            array($this->_fieldPrefix . 'parent_id' => $referNode->getParentId()),
            array($this->_primaryKey => $node->getId())
        );

        return true;
    }

    /**
     * Move a node and all of his children as right sibling of another node.
     * @param $nodeId (int) - id of node in the tree
     * @param $referNodeId (int) - if of node become left sibling of $moveNodeId
     */
    public function moveBefore($node = null, $referNode = null)
    {
        // Get node size
        $nodeSize = $this->getSize($node);

        // First take all branch from node want to move out of tree
        $pushingNumber = $this->__pushBranch($node);

        $newLeft      = $referNode->getLeft();
        $updateNumber = $nodeSize * 2;
        $operator     = '+';
        $greater      = $referNode->getLeft();
        $lesser       = $node->getRight();
        // Moving to right/down
        if ($node->getLeft() < $referNode->getLeft()) {
            $newLeft = $referNode->getLeft()-$updateNumber;
            $operator = '-';
            $greater  = $node->getLeft();
            $lesser   = $referNode->getLeft();
        }
        // Start updating all neccessary left & right
        // Update left & right of neccessary nodes
        $updateLeftQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'left=' . $this->_fieldPrefix . 'left' . $operator . $updateNumber . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'left >= ? AND ' . $this->_fieldPrefix . 'left < ?'; // < new left and > node left
        $updateRightQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'right=' . $this->_fieldPrefix . 'right' . $operator . $updateNumber . ' ' .
        'WHERE ' . $this->_fieldPrefix . 'right >= ? AND ' . $this->_fieldPrefix . 'right < ?'; // < new left and > node left

        $result = $this->query($updateLeftQuery, array($greater, $lesser));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error occur while trying shift left');
        }

        $result = $this->query($updateRightQuery, array($greater, $lesser));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error occur while trying to shift right');
        }

        // Start moving branch to new position
        $pullingNumber = $pushingNumber - ($newLeft - $node->getLeft());
        $this->__pullBranch($pullingNumber);
        // Update new parent id
        $result = $this->update(
            array($this->_fieldPrefix . 'parent_id' => $referNode->getParentId()),
            array($this->_primaryKey => $node->getId())
        );

        if ($result === false) {
            throw new VSException(__METHOD__ . ' - An error occur while updating parent id');
        }

        return true;
    }

    /**
     * Count number of children of a node.
     * @param  integer $parentId - Id of parent want to count its children.
     * @return integer            - Number of children of parent.
     */
    public function countChildren($parentId=0) {
        return $this->count($this->_fieldPrefix.'parent_id='.intval($parentId));
    }

    /**
     * Move a node as nth child of another node.
     * @param $nodeId int - Id of node to move.
     * @param $parentId int - Id of new parent node.
     * @param $index int - new child position between his siblings (0 is first). Negative indexes are allowed (-1 is the position before the last sibling).
     * @return boolean - TRUE if successful, neither is FALSE
     */
    public function moveNodeAtIndex($node = null, $parentNode = null, $index = 0)
    {
        // If node is leaf
        if ($parentNode->isLeaf()) {
            // Get node size
            $nodeSize = $this->getSize($node);
            // First take all branch from node want to move out of tree
            $pushingNumber = $this->__pushBranch($node);

            $updateNumber = $nodeSize * 2;
            // Moving left/up
            $newLeft      = $parentNode->getLeft() + 1;
            $operator     = '+';
            $greater      = $parentNode->getLeft() + 1;
            $lesser       = $node->getRight();
            // Moving to right/down
            if ($node->getLeft() < $parentNode->getLeft()) {
                $newLeft  = $parentNode->getRight() - $updateNumber;
                $operator = '-';
                $greater  = $node->getLeft();
                $lesser   = $parentNode->getRight();
            }
            // Start updating all neccessary left & right
            // Update left & right of neccessary nodes
            $updateLeftQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
            $this->_fieldPrefix . 'left=' . $this->_fieldPrefix . 'left' . $operator . $updateNumber . ' ' .
            'WHERE ' . $this->_fieldPrefix . 'left >= ? AND ' . $this->_fieldPrefix . 'left < ?'; // < new left and > node left
            $updateRightQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
            $this->_fieldPrefix . 'right=' . $this->_fieldPrefix . 'right' . $operator . $updateNumber . ' ' .
            'WHERE ' . $this->_fieldPrefix . 'right >= ? AND ' . $this->_fieldPrefix . 'right < ?'; // < new left and > node left

            $result = $this->query($updateLeftQuery, array($greater, $lesser));
            if ($result === false) {
                throw new VSException(__METHOD__ . ' - An error occur while trying shift left');
            }

            $result = $this->query($updateRightQuery, array($greater, $lesser));
            if ($result === false) {
                throw new VSException(__METHOD__ . ' - An error occur while trying to shift right');
            }

            // Start moving branch to new position
            $pullingNumber = $pushingNumber - ($newLeft - $node->getLeft());

            $this->__pullBranch($pullingNumber);
            // Update new parent id
            $result = $this->update(
                array($this->_fieldPrefix . 'parent_id' => $parentNode->getId()),
                array($this->_primaryKey => $node->getId())
            );
            if ($result === false) {
                throw new VSException(__METHOD__ . ' - An error occur while updating new parent id');
            }
        } else {
            $childAtIndex = $this->getChildAtIndex($parentNode, $index);
            // If index = 0
            if($index == 0) {
                $this->moveBefore($node, $childAtIndex);
            }
            else {
                if($node->getParentId() != $parentNode->getId()) {
                    $childAtIndex = $this->getChildAtIndex($parentNode, $index-1);
                    $this->moveAfter($node, $childAtIndex);
                }
                else {
                    // Same parent
                    $referNode = $this->getNode($childAtIndex->getId());
                    // Move left/up
                    if($node->getLeft() > $referNode->getLeft()) {
                        $this->moveBefore($node, $childAtIndex);
                    }
                    else {
                        // Move right/down
                        $this->moveAfter($node, $childAtIndex);
                    }
                }
            }
        }

        return true;
    }

    /**
     * Delete a node, node want to delete must be a leaf.
     * @param $nodeId (int) - id of node
     * @return boolean - TRUE if successful, FALSE if there is an error.
     */
    public function deleteNode($nodeId = 0)
    {
        $node = $this->getNode($nodeId);

        if ($node->isRoot()) {
            throw new VSException(__METHOD__ . ' - The node with specfied id are root');
        }

        if ($node->isLeaf() === false) {
            throw new VSException(__METHOD__ . ' - Node wanted to delete must be a leaf');
        }

        $result = $this->delete($node->getId());
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Error while deleting');
        }

        // Update left & right of neccessary nodes
        $updateLeftQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'left=' . $this->_fieldPrefix . 'left-2 ' .
        'WHERE ' . $this->_fieldPrefix . 'left > ?';
        $updateRightQuery = 'UPDATE ' . $this->_tableName . ' SET ' .
        $this->_fieldPrefix . 'right=' . $this->_fieldPrefix . 'right-2 ' .
        'WHERE ' . $this->_fieldPrefix . 'right > ?';

        $result = $this->query($updateLeftQuery, array($node->getLeft()));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Error while updating left');
        }

        $result = $this->query($updateRightQuery, array($node->getRight()));
        if ($result === false) {
            throw new VSException(__METHOD__ . ' - Error while updating right');
        }

        unset($this->_items[$node->getId()]);

        return true;
    }

    /**
     * Update right and left values of each node to ensure there are no gaps in the tree.
     */
    protected function _resetTree()
    {
        $data = $this->get(array(), array(),
            'ORDER BY ' . $this->_fieldPrefix . 'parent_id,'.$this->_fieldPrefix.'left');

        $left = 1;
        $childLeft = $left;

        foreach($data as $row) {
            $childData = $this->get(array(), array(
                $this->_fieldPrefix.'parent_id' => $row[$this->_fieldPrefix.'parent_id']
            ),'ORDER BY '.$this->_fieldPrefix.'parent_id,'.$this->_fieldPrefix.'left');

            foreach($childData as $childRow) {
                $this->update(array(
                    $this->_fieldPrefix.'left' => ++$childLeft,
                    $this->_fieldPrefix.'right' => ++$childLeft
                    ), array(
                        $this->_primaryKey => $childRow[$this->_fieldPrefix.'id']
                ));
            }

            $this->update(array(
                $this->_fieldPrefix.'left' => $parentLeft,
                $this->_fieldPrefix.'right' => ++$left
                ), array(
                    $this->_primaryKey => $row[$this->_fieldPrefix.'id']
            ));
        }
        $currentNode = $mainNode;
        $currentNode->setLeft($mainNode->getLeft()-1);
        foreach ($nodesData as $key => $value) {
            $node      = clone $this->_entity->init($value);
            $node->setLeft($currentNode->getLeft()+2);
            $node->setParentId($mainNode->getId());

            $this->update(array(
                $this->_fieldPrefix . 'left'  => $node->getLeft(),
                $this->_fieldPrefix . 'right' => $node->getLeft()+1,
                $this->_fieldPrefix . 'parent_id' => $node->getParentId()
            ),
                array($this->_primaryKey => $node->getId()));

            $currentNode = $node;
        }
    }

    private function __resetChildren($processedCount = 0) {
        $maxRight = VSSession::get('reset_tree_max_right');
        $maxProcessItemInOneRound = intval(VSRequest::get('max'));

        $sqlChildren = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'left > '.$maxRight.'
            ORDER BY '.$this->_fieldPrefix.'parent_id, '.$this->_fieldPrefix.'left
            LIMIT 0,'.($maxProcessItemInOneRound+1);

        $data = $this->query($sqlChildren);
        if(empty($data)) return false;

        $previousParentId = intval(VSSession::get('reset_tree_previous_parent_id'));

        $left = 1;
        if($previousParentId != 0) {
            if($previousParentId == 1) $parent = $this->__getSuperRoot();
            else $parent = $this->getNode($previousParentId);

            $left = $parent->getLeft()+1;
        }

        $currentProcessingCount = 0;
        foreach($data as $row) {
            $currentProcessingCount++;

            $parentId = $row[$this->_fieldPrefix.'parent_id'];
            if($parentId != $previousParentId) {
                $previousParentId = $parentId;

                if($parentId == 1) $parent = $this->__getSuperRoot();
                else $parent = $this->getNode($parentId);

                if(false === $parent) {
                    // Move to root if parent is lost
                    $this->delete($row[$this->_primaryKey]);
                    continue;
                }

                $left = $parent->getLeft()+1;
            }

            if($currentProcessingCount > $maxProcessItemInOneRound) {
                VSSession::set('reset_tree_previous_parent_id', $parentId);
                return $processedCount;
            }

            $otherLeftSql = 'UPDATE '.$this->_tableName.'
                SET '.$this->_fieldPrefix.'right='.$this->_fieldPrefix.'right+2
                WHERE '.$this->_fieldPrefix.'right >= ?';

            $this->query($otherLeftSql, array($left));

            $otherRightSql = 'UPDATE '.$this->_tableName.'
                SET '.$this->_fieldPrefix.'left='.$this->_fieldPrefix.'left+2
                WHERE '.$this->_fieldPrefix.'left >= ?';
            $this->query($otherRightSql, array($left));

            // Update current row
            $this->update(array(
                $this->_fieldPrefix.'left' => $left,
                $this->_fieldPrefix.'right' => $left+1
            ),array(
                $this->_primaryKey => $row[$this->_primaryKey]
            ));

            $left += 2;
            $processedCount++;
        }

        return false;
    }

    /**
     * Update right and left values of each node to ensure there are no gaps in the tree.
     */
    public function resetTree()
    {
        $processedCount = intval(VSRequest::get('processed'));
        // For first process, pushing whole tree
        if($processedCount < 1) {
            $totalItems = $this->count();
            $maxRight = $totalItems*2;
            $pushLeftRight = $maxRight+1000;
            $pushSql = 'UPDATE '.$this->_tableName.'
                SET '.$this->_fieldPrefix.'left='.$this->_fieldPrefix.'left+?,
                '.$this->_fieldPrefix.'right='.$this->_fieldPrefix.'right+?';
            $this->query($pushSql,array($pushLeftRight,$pushLeftRight));

            VSSession::set('reset_tree_max_right', $maxRight);
            VSSession::set('reset_tree_previous_parent_id', 0);
        }

        $processedCount = $this->__resetChildren($processedCount);

        return $processedCount;
    }
}
