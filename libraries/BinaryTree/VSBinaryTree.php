<?php
/**
 * Class VSBinaryTreeItem
 */
 require_once VS_LIBS_PATH."BinaryTree/VSBinaryTreeItem.php";

 class VSBinaryTree extends VSModel {
    //  protected $_tableName      = TABLE_PREFIX;
     protected $_primaryKey = '';
     protected $_keyField   = '';
     protected $_fieldPrefix = '';
     protected $_currentLang = 'vi'; // just for testing can delete later
     protected $_tree = array();

     public function __construct() {
         parent::__construct();
     }

    protected function _setPrimaryKey($primaryKey = "") {
            $this->_primaryKey = $primaryKey;
    }

    protected function _setKeyField($keyField = "") {
        $this->_keyField = $keyField;
    }

    protected function _setFieldPrefix($fieldPrefix = "") {
        $this->_fieldPrefix = $fieldPrefix;
    }

    /**
     * Get all menus from current language as root node
     * @return structured array of BinaryTreeItem objects
     */
    protected function _getAll()
    {
        // Getting root menu. In VCMS, root considered the language node
        $root = $this->_getRoot();
        // Now getting all children of root
        $treeItemsData = $this->get(array(),array(
            $this->_fieldPrefix."left >" => $root->getLeft(),
            "AND ".$this->_fieldPrefix."right <" => $root->getRight()
            ),
            "ORDER BY ".$this->_fieldPrefix."left"
        );

        foreach($treeItemsData as $key=>$value) {
                $treeItem = $this->_makeTreeItem($value);
                $this->_tree[$treeItem->getId()] = $treeItem;
        }

        return $this->_tree;
    }

    /**
     * Get root item in Binary Tree, considered as language node.
     * @return BinaryTreeItem object
     */
    protected function _getRoot() {
        // Check if root is already added in tree, just get from tree
        if(!empty($this->_tree)) {
            reset($this->_tree); // Make sure pointer at the first element
            return current($this->_tree);
        }

        // Getting root from database
        $rootData = $this->get(array(),array($this->_keyField => "@".$this->_currentLang));
        // There is no root?
        if(empty($rootData)) {
            // Get super root
            $superRoot = $this->__getSuperRoot();
            $rootId = $this->_appendChild($superRoot->getId());
            return $this->_tree[$rootId];
        }

        $root = $this->_makeTreeItem(current($rootData));
        $this->_tree[$root->getId()] = $root;

        return $this->_tree[$root->getId()];
    }

    /**
     * Get super root item, this is the only one in VCMS and hidden
     * @return BinaryTreeItem object
     */
    private function __getSuperRoot() {
        $superRootData = $this->get(array(),array($this->_fieldPrefix."parent_id" => 0));

        // If super root menu is not existed, just creating it
        if(empty($superRootData)) {
            $superRootId = $this->_appendChild();
            $superRoot = $this->_tree[$superRootId];
            unset($this->_tree[$superRootId]); // Super root should not be in tree array
            return $superRoot;
        }

        $superRoot = $this->_makeTreeItem(current($superRootData));

        return $superRoot;
    }

    /**
     * Create and append a node as last child of a parent node. If no parent is given, the new node will become the root node.
     * @param $parent_id (int or NULL) - id of parent node
     * @param $data array
     * @return id (int) of new nodenode
     */
    protected function _appendChild($parentId=NULL,$data=array()) {
         // If no parent id given
         if(is_null($parentId)) {
            // Creating super root
            // But, in VCMS, super root is the only one
            // Get super root in database to make sure
            $superRootData = $this->get(array(),array($this->_fieldPrefix."parent_id" => 0));
            if(!empty($superRootData)) {
                $superRoot = $this->_makeTreeItem(current($superRootData));
                $this->_tree[$superRoot->getId()] = $superRoot;
                return $superRoot->getId();
            }

            $parentRight = 1; // This one is super root, so parent right default to 1
            // No root existed in database? Set super root key field value
            $data[$this->_keyField] = '@root';
            $parentId = 0;
         }
         else {
             // Parent Id not null, create last child of parent node
             // First get parent
             // If parent already in tree, just get it
             $parentItem = new VSBinaryTreeItem();
             if(in_array($parentId,array_keys($this->_tree)))
                 $parentItem = $this->_tree[$parentId];
             else {
                 $parentData = $this->get(array(),array($this->_fieldPrefix."id" => $parentId));
                 // Oops, something wrong? Even no parent in database.
                 if(empty($parentData)) {
                     VSDebug::log("BinaryTree::_appendChild(), but no parent data in database: ".__LINE__);
                     return;
                 }

                 $parentItem = $this->_makeTreeItem(current($parentData));
             }
             $parentRight = $parentItem->getRight();

             // Parent is super root? Then this one should be language node
             if($parentItem->getParentId()==0) {
                $data[$this->_keyField] = "@".$this->_currentLang;
             }
         }

         // Enough parent info, now just start creating node
         $treeItemData = array(
             $this->_fieldPrefix."parent_id"    => $parentId,
             $this->_fieldPrefix."left"         => $parentRight,
             $this->_fieldPrefix."right"        => $parentRight+1,
         );

        $treeItemData = array_merge($treeItemData,$data);
        $itemId = $this->insert($treeItemData);
        // Build item with full data to tree
        $treeItemData = $this->get(array(),array($this->_primaryKey => $itemId));
        $this->_tree[$itemId] = $this->_makeTreeItem(current($treeItemData));

        // Update left & right of neccessary nodes
        $updateLeftQuery = "UPDATE `".$this->_tableName."` SET `".
                        $this->_fieldPrefix."left`=`".$this->_fieldPrefix."left`+2 ".
                        "WHERE `".$this->_fieldPrefix."left` > ? AND menus_id <> ".$itemId;
        $updateRightQuery = "UPDATE `".$this->_tableName."` SET `".
                        $this->_fieldPrefix."right`=`".$this->_fieldPrefix."right`+2 ".
                        "WHERE `".$this->_fieldPrefix."right` >= ? AND menus_id <> ".$itemId;

        $this->query($updateLeftQuery,array($parentRight));
        $this->query($updateRightQuery,array($parentRight));

        return $itemId;
     }

     /**
      * Update data associeted to a node.
      * @param $nodeId int
      * @param $nodeData array
      */
     protected function _updateNode($nodeId=0,$nodeData=array()) {
         if(intval($nodeId) <=0 ) {
             VSDebug::log("BinaryTree::_updateNode() with invalid id, id value must be greater than 0: ".__LINE__);
             return;
         }
         // Make sure this function having safe update, data pass to array from outside won't damage the Binary tree
        //  $protectedFields = array(  $this->_primaryKey,
        //                             $this->_fieldPrefix.'left',
        //                             $this->_fieldPrefix.'right'
        //                         );
        //  foreach ($protectedFields as $key => $value)
        //      unset($nodeData[$value]);
         //
        //  return $this->update($nodeData,array($this->_primaryKey => $nodeId));
     }

     /**
      * Move a node as nth child of another node.
      * @param $nodeId int - Id of node to move.
      * @param $parentId int - Id of new parent node.
      * @param $index int - new child position between his siblings (0 is first). Negative indexes are allowed (-1 is the position before the last sibling).
      */
     protected function _moveNodeAtIndex($nodeId = 0, $parentId = 0, $index = 0) {
         $pushingDistance = 10;

         // Get node size
         $nodeSize = $this->_getSize($nodeId);
         if(!$nodeSize) { // size = 0, mean node does not exist
             VSDebug::log("VSBinaryTree::_moveNodeAtIndex() - Node with specified id does not exist: "__LINE__);
             return;
         }
         // Get new parent node size
         $parentSize = $this->_getSize($parentId);
         if(!$parentSize) { // size = 0, mean node does not exist
             VSDebug::log("VSBinaryTree::_moveNodeAtIndex() - New parent with specified id to move to does not exist: ".__LINE__);
             return;
         }

         // Getting node
         $node = $this->_getNode($nodeId);
         $parentNode = $this->getNode($parentId);

         // First take all branch from node want to move out of tree
         // Getting super root to know the
         $treeSize = $this->_getSize();
         $pushingNumber = ($treeSize*2)+$pushingDistance;
         // Start moving out
         // Update left & right of all nodes in branch
         $updateQuery = "UPDATE ".$this->_tableName." SET ".
                        $this->_fieldPrefix."left=".$this->_fieldPrefix."left+".$pushingNumber.",".
                        $this->_fieldPrefix."right=".$this->_fieldPrefix."right+".$pushingNumber." ".
                        "WHERE ".$this->_fieldPrefix."left >= ? ".
                        "AND ".$this->_fieldPrefix."right <= ?";
         $this->query($updateQuery,array($node->getLeft(),$node->getRight()));

         // Check and adjust index
         // First count new parent's number of children
         $numberOfChildren = $parentSize-1; // New parent size exclude parent
         // If index is negative number and outside of range
         if($index < 0 && abs($index) >= $numberOfChildren) $index = 0;
         // Revert the index if it's negative number
         if($index < 0) $index = $numberOfChildren+$index-1;
         // Make sure index won't be bigger than volume
         if($index > $numberOfChildren)  $index = $numberOfChildren;

         // Moving to right/down
         if($node->getLeft() < $parentNode->getLeft()) {
             // Determine the new left after moving
             $newLeft = 1;
             // New parent has no children
             if($numberOfChildren == 0) $newLeft = $parentNode->getLeft()-$nodeSize+1;
             else { // New parent got children
                 $childAtIndexId = $this->_getChildAtIndex($parentId,$index);
                 $childAtIndex = $this->_tree[$childAtIndexId];

                 if($index == $numberOfChildren) $newLeft = $childAtIndex->getRight()-$nodeSize+1;
                 else
                     $newLeft = $childAtIndex->getLeft()-$nodeSize;
             }
             // Start updating all neccessary left & right
             // Update left & right of neccessary nodes
             $updateNumber = $nodeSize*2;
             $operator = "-";
             $whereLeft = "WHERE ".$this->_fieldPrefix."left < ? AND ".$this->_fieldPrefix."left > ?"; // < new left and > node left
             $whereRight = "WHERE ".$THIS->_fieldPrefix."right < ? AND ".$THIS->_fieldPrefix."right > ?"; // < new left and > node left

             $updateLeftQuery = "UPDATE ".$this->_tableName." SET ".
                             $this->_fieldPrefix."left=".$this->_fieldPrefix."left".$operator.$updateNumber." ".$whereLeft;
             $updateRightQuery = "UPDATE ".$this->_tableName." SET ".
                             $this->_fieldPrefix."right=".$this->_fieldPrefix."right".$operator.$updateNumber." ".$whereRight;

             $this->query($updateLeftQuery,array($newLeft, $node->getLeft()));
             $this->query($updateRightQuery,array($newLeft, $node->getLeft()));
         }
         // Moving left/up
         else {
             // Determine the new left after moving
             $newLeft = 1;
             // New parent has no children
             if($numberOfChildren == 0) $newLeft = $parentNode->getLeft()+1;
             else { // New parent got children
                 $childAtIndexId = $this->_getChildAtIndex($parentId,$index);
                 $childAtIndex = $this->_tree[$childAtIndexId];

                 if($index == $numberOfChildren) $newLeft = $childAtIndex->getRight()+1;
                 else
                     $newLeft = $childAtIndex->getLeft();
             }

             // Start updating all neccessary left & right
             // Update left & right of neccessary nodes
             $updateNumber = $nodeSize*2;
             $operator = "+";
             $whereLeft = "WHERE ".$this->_fieldPrefix."left >= ?"; // >= new left
             $whereRight = "WHERE ".$this->_fieldPrefix."right >= ?"; // >= new left

             $updateLeftQuery = "UPDATE ".$this->_tableName." SET ".
                             $this->_fieldPrefix."left=".$this->_fieldPrefix."left".$operator.$updateNumber." ".$whereLeft;
             $updateRightQuery = "UPDATE ".$this->_tableName." SET ".
                             $this->_fieldPrefix."right=".$this->_fieldPrefix."right".$operator.$updateNumber." ".$whereRight;

             $this->query($updateLeftQuery,array($newLeft));
             $this->query($updateRightQuery,array($newLeft));
         }

         // Starting push back the node branch
         $pushingBackNumber = $treeSize*2+$node->getLeft());
         $pushingBackNumber =

     }

     /**
      * Retrieve the number of nodes of the subtree starting at $nodeId (or at tree root if $nodeId is NULL).
      * @param $nodeId (int or NULL) – id of the node to count from (or NULL to count from root)
      * @return int - the number of nodes in subtree
      */
      protected function _getSize($nodeId = NULL) {
            // If no node Id is given
            // Get size of super root
            if(is_null($nodeId))
                $node = $this->__getSuperRoot();

            // Get size of specified node
            if(isset($this->_tree[$nodeId]))
                $node = $this->_tree[$nodeId];

            // Still no node?
            if(gettype($node)!='VSBinaryTreeItem') {
                $nodeId = $this->_getNode($nodeId);
                $node = $this->_tree[$nodeId];
                if(!$node) {
                    VSDebug::log("VSBinaryTree:_getSize() - no node existed with specified id: ".__LINE__);
                    return 0;
                }
            }

            return ($node->getRight()-$node->getLeft()+1)/2;
      }

     /**
      * Get an binary tree item by id.
      * @param $itemId (int) - id of item want to get
      */
     protected function _getNode($nodeId=0) {
         // If this not is already in tree, just get it from here
         if(isset($this->_tree[$nodeId])) return $this->_tree[$nodeId];

         $nodeData = $this->get(array(),array($this->_primaryKey => $nodeId));
         // This node does not exist in the database
         if(empty($nodeData)) return;

         $node = $this->_makeTreeItem(current($nodeData));
         // Is this one super root node?
         if($this->getParentId()==0) return; // does not allow to get super root nodenode

         $this->_tree[$nodeId] = $node;

         return $node;
     }

     /**
      * Find the nth child of a parent node
      * @param $parentId (int) - id of parent node
      * @param $index (int) - position between his siblings (0 is first). Negative indexes are allowed (-1 is the last sibling). If index is greater than number of children, it will be adjusted to first or last child.
      * @return (int) - id of nth child node
      */
     protected function _getChildAtIndex($parentId=0, $index=0) {
         // Check and adjust index
         // First count number of children
         $numberOfChildren = $this->_getSize($parentId)-1; // Size of parent exclude parent
         if($numberOfChildren <= 0) return; // No child to get

         // Adjust the index
         // If index is negative number and outside of parent size
         if($index < 0 && abs($index) >= ($numberOfChildren-1)) $index = 0;
         // Revert the index if it's negative number
         if($index < 0) $index = $numberOfChildren+$index-1;
         // Make sure index won't be bigger than volume
         if($index >= $numberOfChildren)  $index = $numberOfChildren-1;

         // Get child from tree first
         $count=0;
         if(count($this->_tree) > 0)
             foreach($this->_tree as $k => $v) {
                 if($count > $numberOfChildren) break;
                 if($v->getParentId() == $parentId) {
                     if($count == $index) return $v->getId();
                     $count++;
                }
            }

        // End of array but no return? It's absolutely this child is not set to binary tree
        // Getting it from database
        // First pull all children of parent from database
        $treeItemsData = $this->get(
            array(),
            array($this->_fieldPrefix.'parent_id' => $parentId),
            "ORDER BY ".$this->_fieldPrefix.'left'
        );

        if(empty($treeItemsData)) {
            VSDebug::log("VSBinaryTree::_getChildAtIndex() this parent have no children: ".__LINE__);
            return;
        }

        $childId = 0;
        $count = 0;
        foreach($treeItemsData as $k => $v) {
            $treeItem = $this->_makeTreeItem($v);
            $this->_tree[$treeItem->getId()] = $treeItem;

            if($count == $index) $childId = $treeItem->getId();
            $count++;
        }

        return $childId;
     }

     /**
      * Make tree item as BinaryTreeItem object
      * @param $data (array) Data pull from database
      * @return BinaryTreeItem object
      */
     protected function _makeTreeItem($data=array()) {
         $treeItem = new VSBinaryTreeItem();
         $treeItem->setId($data[$this->_fieldPrefix."id"]);
         $treeItem->setParentId($data[$this->_fieldPrefix."parent_id"]);
         $treeItem->setLeft($data[$this->_fieldPrefix."left"]);
         $treeItem->setRight($data[$this->_fieldPrefix."right"]);
         $treeItem->setData($data);

         return $treeItem;
     }
 }
