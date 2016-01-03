<?php
/**
 * Class VSBinaryTreeItem
 */
 require_once VS_LIBS_PATH."BinaryTree/VSBinaryTreeItem.php";

 class VSBinaryTree extends VSBackendModel {
    //  protected $_tableName      = TABLE_PREFIX;
     protected $_primaryKey = '';
     protected $_keyField   = '';
     protected $_fieldPrefix = '';
     protected $_currentLang = 'vi'; // just for testing can delete later
     protected $_tree = array();

     public function __construct() {
         parent::__construct();
     }

    /**
     * Primary key setting method, this is must call in any inherited class.
     * @param $primaryKey (string) - Ex: menus_id.
     */
    protected function _setPrimaryKey($primaryKey = "") {
            $this->_primaryKey = $primaryKey;
    }

    /**
     * Key field setting method, this is must call in any inherited class.
     * @param $keyField (string) - field name in database you want to use as key. This is for setup root item.
     * Ex: menus_key.
     */
    protected function _setKeyField($keyField = "") {
        $this->_keyField = $keyField;
    }

    /**
     * Field prefix setting method, this is must call in any inherited class.
     * @param $fieldPrefix (string) - prefix of field. This can be null if field have no prefix.
     * Ex: menus_.
     */
    protected function _setFieldPrefix($fieldPrefix = "") {
        $this->_fieldPrefix = $fieldPrefix;
    }

    /**
     * Get root item in Binary Tree, considered as language node.
     * @return int - id of root
     */
    protected function _getRoot() {
        // Check if root is already added in tree, just get from tree
        if(!empty($this->_tree)) {
            reset($this->_tree); // Make sure pointer at the first element
            $root = current($this->_tree);
            return $root->getId();
        }

        // Getting root from database
        $rootData = $this->get(array(),array($this->_keyField => "@".$this->_currentLang));
        // There is no root?
        if(empty($rootData)) {
            // Get super root
            $superRoot = $this->__getSuperRoot();
            $rootId = $this->_appendChild($superRoot->getId());
            return $rootId;
        }

        $root = $this->_makeTreeItem(current($rootData));
        $this->_tree[$root->getId()] = $root;

        return $root->getId();
    }

    /**
     * Get an binary tree item by id.
     * @param $itemId (int or NULL) - id of item want to get, if id is NULL, get root
     * @return VSBinaryTreeItem object
     */
    protected function _getNode($nodeId=NULL) {
        // If nodeId is null, then get root
        if(is_null($nodeId)) {
            $rootId = $this->_getRoot();
            return $this->_tree[$rootId];
        }

        // Make sure this node is int value
        $nodeId = intval($nodeId);
        if(!$nodeId) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Node with specified id does not exist in database: ".__LINE__);
            return;
        }

        // If this node is already in tree, just get it from here
        if(isset($this->_tree[$nodeId])) return $this->_tree[$nodeId];

        $nodeData = $this->get(array(),array($this->_primaryKey => $nodeId));
        // This node does not exist in the database
        if(empty($nodeData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Node with specified id does not exist in database: ".__LINE__);
            return;
        }

        $node = $this->_makeTreeItem(current($nodeData));
        // Is this one super root node?
        if($node->getParentId()==0) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - VCMS does not allow to get super root node: ".__LINE__);
            return; // does not allow to get super root node
        }

        $this->_tree[$nodeId] = $node;

        return $node;
    }

    /**
     * Get id of node's parent
     * @param $nodeId (int)
     * @return (int) - id of the parent, or NULL if node is root
     */
    protected function _getParent($nodeId=0) {
        $node = $this->_getNode($nodeId);
        if(!$node) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Node with specified id does not exist: ".__LINE__);
            return;
        }
        // If node is root?
        if(strstr($node->getData($this->_keyField),"@")) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Cannot get parent of root node: ".__LINE__);
            return;
        }

        $parent = $this->_getNode($node->getParentId());
        $this->_tree[$parent->getId()] = $parent;

        return $parent->getId();
    }

    /**
     * Retrieve the number of nodes of the subtree starting at $nodeId (or at super root if $nodeId is NULL).
     * @param $nodeId (int or NULL) – id of the node to count from (or NULL to count from root)
     * @return int - the number of nodes in subtree
     */
     protected function _getSize($nodeId = NULL) {
           // If no node Id is given
           // Get size of super root
           if(is_null($nodeId)) $node = $this->__getSuperRoot();
           else $node = $this->_getNode($nodeId);

           if(!$node) {
               VSDebug::log(__CLASS__."::".__FUNCTION__." - no node existed with specified id: ".__LINE__);
               return 0;
           }

           return ($node->getRight()-$node->getLeft()+1)/2;
     }

    /**
     * Retrieve all the descendants of a node
     * @param $nodeId (int or NULL) - id of the node whose descendants we’re searching for, or NULL to start from the tree root.
     * @return array -  ids of descendants
     */
    protected function _getDescendants($nodeId=NULL) {
        $node = $this->_getNode($nodeId);

        if(!$node) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - no node with specified id: ".__LINE__);
            return;
        }

        $treeIds = array();

        // Now getting all children of root
        $treeItemsData = $this->get(array(),array(
            $this->_fieldPrefix."left >" => $node->getLeft(),
            "AND ".$this->_fieldPrefix."right <" => $node->getRight()
            ),
            "ORDER BY ".$this->_fieldPrefix."left"
        );

        foreach($treeItemsData as $k => $v) {
                $treeItem = $this->_makeTreeItem($v);
                $treeIds[] = $treeItem->getId();
                $this->_tree[$treeItem->getId()] = $treeItem;
        }

        if(count($treeIds) < 1) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Node with specified id has no descendants: ".__LINE__);
            return;
        }

        return $treeIds;
    }

    /**
     * Find the leaves of subtree.
     * @param $nodeId (int) - id of a node or NULL to start from the tree root.
     * @return array - ids of all leaves in this subtree.
     */
    protected function _getLeaves($nodeId=NULL)
    {
        $node = $this->_getNode($nodeId);
        if(!$node) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - no node with specified id: ".__LINE__);
            return;
        }

        if($node->getRight() == ($node->getLeft()+1)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - node with specified is a leaf: ".__LINE__);
            return;
        }

        // Now getting all children of root
        $treeItemsData = $this->get(array(),array(
            $this->_fieldPrefix."left >" => $node->getLeft(),
            "AND ".$this->_fieldPrefix."right <" => $node->getRight(),
            "AND ".$this->_fieldPrefix."right =".$this->_fieldPrefix."left+1"
            ),
            "ORDER BY ".$this->_fieldPrefix."left"
        );

        $treeIds = array();
        foreach($treeItemsData as $k => $v) {
                $treeItem = $this->_makeTreeItem($v);
                $treeIds[] = $treeItem->getId();
                $this->_tree[$treeItem->getId()] = $treeItem;
        }

        return $treeIds;
    }

    /**
     * Find at what level of the tree each node is.
     * @param $nodeId (int or NULL) - id of a node or NULL to start from the tree root
     * @return associative arrays with id => level, the tree root is level 0.
     */
    protected function _getLevels($nodeId=NULL) {
        $node = $this->_getNode($nodeId);
        if(!$node) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - no node with specified id: ".__LINE__);
            return;
        }

        // First get all of its descendants
        $descendantIds = $this->_getDescendants($node->getId());

        $currentLevel = 0;
        $currentNode = $node;
        $levels = array($currentNode->getId() => $currentLevel);
        foreach($descendantIds as $k => $v) {
            $node = $this->_tree[$v];
            if($node->getRight() < $currentNode->getRight()) {
                $currentLevel++;
            }
            if($node->getRight() > $currentNode->getRight()
            && $node->getLeft() > ($currentNode->getRight()+1)) {
                $levelDiff = $node->getLeft() - $currentNode->getRight() - 1;
                $currentLevel = $currentLevel-$levelDiff;
            }

            $levels[$v] = $currentLevel;
            $currentNode = $node;
        }

        return $levels;
    }

    /**
     * Find all the nodes between tree root and a node.
     * @param $nodeId (int) - id of node to get path
     * @param $fields (mixed) – if not NULL, a string with a Baobab tree field name or an array of field names
     * @param $squash (boolean) – if TRUE the method will return an array with just the values of the first field in $fields (if $fields is empty it will default to “id” )
     * @return array or NULL - ids of all node in path, or NULL if id specified is id of root node
     */
    protected function _getPath($nodeId=0,$fields=NULL,$squash=FALSE) {
        $node = $this->_getNode($nodeId);
        if(!$node) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - no node with specified id: ".__LINE__);
            return;
        }

        if(strstr($node->getData($this->_keyField),"@")) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - node with specified id might be a root: ".__LINE__);
            return;
        }

        $itemsInPathData = $this->get(array(),array(
                $this->_fieldPrefix.'left <=' => $node->getLeft(),
                'AND '.$this->_fieldPrefix.'right >=' => $node->getRight()
            ),
            "ORDER BY ".$this->_fieldPrefix."left"
        );

        $itemsInPath = array();
        foreach($itemsInPathData as $k => $v) {
            $treeItem = $this->_makeTreeItem($v);

            // Just assign value of first field in $fields
            if($squash) {
                // If field is NULL, make it default to assign id
                if(is_null($fields)) {
                    $itemsInPath[] = $treeItem->getId();
                    continue;
                }
                $field = current($fields);
                $itemsInPath[] = $treeItem->getData($field);
                continue;
            }

            $itemData = array();
            $itemData['id'] = $treeItem->getId();

            if(is_null($fields)) {
                $itemsInPath[] = array_merge($itemData, $treeItem->getData());
                continue;
            }


            $data = $treeItem->getData();
            foreach($fields as $key => $value) {
                $itemData[$value] = $data[$value];
            }
            $itemsInPath[] = $itemData;
        }

        return $itemsInPath;
    }

    /**
     * Find the first n node’s children starting from left or right.
     * @param $parentId (int) - id of parent node
     * @param $amount (int or NULL) – maximum number of children to retrieve (NULL means all)
     * @param $fromLeftToRight (boolean) - what order the children must follow
     * @return array - ids of children nodes
     */
    protected function _getFirstNChildren($parentId=0, $amount=NULL, $fromLeftToRight=TRUE) {
        $parentNode = $this->_getNode($parentId);
        if(!$parentNode) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - parent node does not exist: ".__LINE__);
            return;
        }

        // Check and adjust index
        // First count number of children
        $numberOfChildren = $this->_getSize($parentId)-1; // Size of parent exclude parent
        if($numberOfChildren == 0) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - parent node have no children: ".__LINE__);
            return; // No child to get
        }

        $limit = "";
        if($amount) $limit = "LIMIT 0,".intval($amount);

        $order = "DESC";
        if($fromLeftToRight) $order = "ASC";

        $sOther = "ORDER BY ".$this->_fieldPrefix."left ".$order." ".$limit;
        $childrenData = $this->get(array(),array($this->_fieldPrefix.'parent_id' => $parentNode->getId()),$sOther);

        $childrenIds = array();
        foreach($childrenData as $k => $v) {
            $node = $this->_makeTreeItem($v);
            $this->_tree[$node->getId()] = $node;
            $childrenIds[] = $node->getId();
        }

        return $childrenIds;
    }

    /**
     * Find all node’s children.
     * @param $parentId (int) - id of parent node to get children.
     * @return array - ids of all children nodes
     */
    protected function _getChildren($parentId=0) {
        return $this->_getNFirstChildren($parentId);
    }

    /**
     * Find the leftmost child of a node.
     * @param $parentId (int) - id of parent node
     * @return id of the leftmost child node, or 0 if not found
     */
    protected function _getFirstChild($parentId=0) {
        $arrayId = $this->_getNFirstChildren($parentId,1);

        if(count($arrayId) > 0) return current($arrayId);

        VSDebug::log(__CLASS__."::".__FUNCTION__." - First child cannot be found: ".__LINE__);
        return 0;
    }

    /**
     * Find the rightmost child of a node.
     * @param $parentId (int) - id of parent node
     * @return id of the rightmost child of a node
     */
    protected function _getLastChild($parentId=0) {
        $arrayId = $this->_getNFirstChildren($parentId,1,FALSE);

        if(count($arrayId) > 0) return current($arrayId);

        VSDebug::log(__CLASS__."::".__FUNCTION__." - First child cannot be found: ".__LINE__);
        return 0;
    }

    /**
     * Find the nth child of a parent node
     * @param $parentId (int) - id of parent node
     * @param $index (int) - position between his siblings (0 is first). Negative indexes are allowed (-1 is the last sibling). If index is greater than number of children, it will be adjusted to first or last child.
     * @return (int) - id of nth child node
     */
    protected function _getChildAtIndex($parentId=0, $index=0) {
        $parentNode = $this->_getNode($parentId);
        if(!$parentNode) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - parent node does not exist: ".__LINE__);
            return;
        }

        // Check and adjust index
        // First count number of children
        $numberOfChildren = $this->_getSize($parentId)-1; // Size of parent exclude parent
        if($numberOfChildren == 0) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - parent node have no children: ".__LINE__);
            return; // No child to get
        }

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

       $nFirstChildren = $this->_getNFirstChildren($parentId,$index+1);

       return end($nFirstChildren);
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
     * Create a tree from the database data. It’s possible to use a default tree or use custom classes/functions (it must extends the class BinaryTreeItem)
     * @param $className (string) – name of the class holding a node’s information
     * @param $funcName (string) - function name to set data for node item
     * @return a tree array sorted by left
     */
    protected function _getTree($className="VSBinaryTreeItem", $funcName="init") {
        // Getting root menu if node id is null. In VCMS, root considered the language node
        $rootId = $this->_getRoot();
        $root = $this->_tree[$rootId];

        $tree = array();

        // Now getting all children of root
        $treeItemsData = $this->get(array(),array(
            $this->_fieldPrefix."left >" => $root->getLeft(),
            "AND ".$this->_fieldPrefix."right <" => $root->getRight()
            ),
            "ORDER BY ".$this->_fieldPrefix."left"
        );

        $item = new $className;
        call_user_func(array($item,$funcName),$root->getData(),$this->_fieldPrefix);
        $tree[$rootId] = $item;

        foreach($treeItemsData as $k => $v) {
           $item = new $className;
           call_user_func(array($item,$funcName),$v,$this->_fieldPrefix);
           $tree[$v[$this->_fieldPrefix.'id']] = $item;
        }

        $this->_tree = $tree;

        return $tree;
    }

    /**
     * Calculate the height of the tree
     * @return int - the height of the tree
     */
    protected function _getTreeHeight() {
        // First, getting all leaves
        $levels = $this->_getLevels();
        rsort($levels);
        return current($levels)+1;
    }

    /**
     * Retrieve informations about a node.
     * @param $nodeId (int) - id of node want to get data.
     * @param $fields (array) - array of fields name
     * @return array - the informations found
     */
    protected function _getNodeData($nodeId=0,$fields=NULL) {
        $node = $this->getNode($nodeId);

        if(!$node) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No node with specified id: ".__LINE__);
            return;
        }

        if(strstr($node->getData($this->_keyField),"@")) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - This node is a rood, cannot update: ".__LINE__);
            return;
        }

        $nodeData = $node->getData();

        // Return all data if $fields is null
        if(is_null($fields) && count($fields)>0) return $nodeData;

        $returnData = array();
        foreach($fields as $k => $v) {
            $returnData[$v] = $nodeData[$v];
        }

        return $returnData;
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
                        "WHERE `".$this->_fieldPrefix."left` > ? AND ".$this->_primaryKey." <> ?";
        $updateRightQuery = "UPDATE `".$this->_tableName."` SET `".
                        $this->_fieldPrefix."right`=`".$this->_fieldPrefix."right`+2 ".
                        "WHERE `".$this->_fieldPrefix."right` >= ? AND ".$this->_primaryKey." <> ?";

        $this->query($updateLeftQuery,array($parentRight,$itemId));
        $this->query($updateRightQuery,array($parentRight,$itemId));

        return $itemId;
     }

     /**
      * Create a new node and insert it as the next sibling of the node chosen (which can not be root).
      * @param $nodeId (int) - id of a node in the tree (cannot be root)
      * @param $data (array or NULL) - mapping fields => values to assign to the new node
      * @return int - id of new node
      */
     protected function _insertAfter($nodeId=0, $data=array()) {
         $node = $this->_getNode($nodeId);

         if(!$node) {
             VSDebug::log("VSBinaryTree::_insertAfter() - No node with specified id: ".__LINE__);
             return;
         }

         if(strstr($node->getData($this->_keyField),"@")) {
             VSDebug::log("VSBinaryTree::_insertAfter() - System does not allow insert after a root: ".__LINE__);
             return;
         }

         $insertData = $this->__protectFields($data);
         $insertData[$this->_fieldPrefix.'parent_id'] = $node->getParentId();
         $insertData[$this->_fieldPrefix.'left'] = $node->getRight()+1;
         $insertData[$this->_fieldPrefix.'right'] = $node->getRight()+2;

         $itemId = $this->insert($insertData);
         $treeItemData = $this->get(array(),array($this->_primaryKey => $itemId));
         $insertedNode = $this->_makeTreeItem(current($treeItemData));
         $this->_tree[$itemId] = $insertedNode;

         // Update left & right of neccessary nodes
         $updateLeftQuery = "UPDATE ".$this->_tableName." SET ".
                         $this->_fieldPrefix."left=".$this->_fieldPrefix."left+2 ".
                         "WHERE ".$this->_fieldPrefix."left >= ? AND ".$this->_primaryKey." <> ?";
         $updateRightQuery = "UPDATE ".$this->_tableName." SET ".
                         $this->_fieldPrefix."right=".$this->_fieldPrefix."right+2 ".
                         "WHERE ".$this->_fieldPrefix."right >= ? AND ".$this->_primaryKey." <> ?";

         $this->query($updateLeftQuery,array($insertedNode->getLeft(),$itemId));
         $this->query($updateRightQuery,array($insertedNode->getRight(),$itemId));

         return $itemId;
     }

     /**
      * Create a new node and insert it as the previous sibling of the node chosen (which can not be root).
      * @param $nodeId (int) - id of a node in the tree (cannot be root)
      * @param $data (array or NULL) - mapping fields => values to assign to the new node
      * @return int - id of new node
      */
     protected function _insertBefore($nodeId=0, $data=array()) {
         $node = $this->_getNode($nodeId);

         if(!$node) {
             VSDebug::log("VSBinaryTree::_insertBefore() - No node with specified id: ".__LINE__);
             return;
         }

         if(strstr($node->getData($this->_keyField),"@")) {
             VSDebug::log("VSBinaryTree::_insertBefore() - System does not allow insert before a root: ".__LINE__);
             return;
         }

         $insertData = $this->__protectFields($data);
         $insertData[$this->_fieldPrefix.'parent_id'] = $node->getParentId();
         $insertData[$this->_fieldPrefix.'left'] = $node->getLeft();
         $insertData[$this->_fieldPrefix.'right'] = $node->getLeft()+1;

         $itemId = $this->insert($insertData);
         $treeItemData = $this->get(array(),array($this->_primaryKey => $itemId));
         $insertedNode = $this->_makeTreeItem(current($treeItemData));
         $this->_tree[$itemId] = $insertedNode;

         // Update left & right of neccessary nodes
         $updateLeftQuery = "UPDATE ".$this->_tableName." SET ".
                         $this->_fieldPrefix."left=".$this->_fieldPrefix."left+2 ".
                         "WHERE ".$this->_fieldPrefix."left >= ? AND ".$this->_primaryKey." <> ?";
         $updateRightQuery = "UPDATE ".$this->_tableName." SET ".
                         $this->_fieldPrefix."right=".$this->_fieldPrefix."right+2 ".
                         "WHERE ".$this->_fieldPrefix."right >= ? AND ".$this->_primaryKey." <> ?";

         $this->query($updateLeftQuery,array($insertedNode->getLeft(),$itemId));
         $this->query($updateRightQuery,array($insertedNode->getRight(),$itemId));

         return $itemId;
     }

     /**
      * Create a new node and insert it as the nth child of the parent node chosen
      * @param $parentId (int) - id of a node in the tree
      * @param $index (int) - new child position between his siblings (0 is first). You cannot insert a child as last sibling. Negative indexes are allowed (-1 is the position before the last sibling).
      * @param $data (array) - mapping fields => values to assign to the new node
      * @return int - id of the new node
      */
     protected function _insertChildAtIndex($parentId=0, $index=0, $data=array()) {
         $nodeId = $this->_getChildAtIndex($parentId,$index);

         if(!$nodeId) {
             VSDebug::log("VSBinaryTree::_insertChildAtIndex() - No node with specified id: ".__LINE__);
             return;
         }

         $node = $this->_tree[$nodeId];
         if(strstr($node->getData($this->_keyField),"@")) {
             VSDebug::log("VSBinaryTree::_insertChildAtIndex() - System does not allow insert node same level as root: ".__LINE__);
             return;
         }

         return $this->_insertBefore($node->getId(),$data);
     }

     /**
      * Update data associeted to a node.
      * @param $nodeId int
      * @param $nodeData array
      */
     protected function _updateNode($nodeId=0,$nodeData=array()) {
         $node = $this->getNode($nodeId);

         if(!$node) {
             VSDebug::log("VSBinaryTree::_updateNode() - No node with specified id: ".__LINE__);
             return;
         }

         if(strstr($node->getData($this->_keyField),"@")) {
             VSDebug::log("VSBinaryTree::_updateNode() - This node is a root, cannot update: ".__LINE__);
             return;
         }

         $updateData = $this->__protectFields($nodeData);

         return $this->update($updateData,array($this->_primaryKey => $nodeId));
     }

     /**
      * Make sure data pass to array from outside won't damage the binary tree
      * @param $data (array) - data to check and remove fields need to protect
      * @return array - safe data
      */
     private function __protectFields($data = array()) {
         $protectedFields = array(  $this->_primaryKey,
                                    $this->_fieldPrefix.'parent_id',
                                    $this->_fieldPrefix.'left',
                                    $this->_fieldPrefix.'right'
                                );
         foreach ($protectedFields as $k => $v)
             unset($data[$value]);

        return $data;
     }

     /**
      * Move a node and all of his children as right sibling of another node.
      * @param $nodeId (int) - id of node in the tree
      * @param $referNodeId (int) - if of node become left sibling of $moveNodeId
      */
      protected function _moveAfter($nodeId=0, $referNodeId=0) {
          $pushingDistance = 10;

          // Get node size
          $nodeSize = $this->_getSize($nodeId);
          if(!$nodeSize) { // size = 0, mean node does not exist
              VSDebug::log("VSBinaryTree::_moveAfter() - Node with specified id does not exist: ".__LINE__);
              return;
          }
          // Get new parent node size
          $referNode = $this->_getNode($referNodeId);
          if(!$referNode) { // size = 0, mean node does not exist
              VSDebug::log("VSBinaryTree::_moveAfter() - Refer node with specified id to move to does not exist: ".__LINE__);
              return;
          }

          // Getting node
          $node = $this->_getNode($nodeId);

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
          $result = $this->query($updateQuery,array($node->getLeft(),$node->getRight()));

          if(!$result) {
              VSDebug::log("VSBinaryTree::_moveAfter() - An error ooccur while trying to pushing node: ".__LINE__);
              return;
          }

          $newLeft = $referNode->getRight()+1;
          $updateNumber = $nodeSize*2;
          $operator = "+";
          $greater = $referNode->getRight()+1;
          $lesser = $node->getRight();
          // Moving to right/down
          if($node->getLeft() < $referNode->getLeft()) {
              $operator = "-";
              $greater = $node->getLeft();
              $lesser = $referNode->getRight()+1;
          }
          // Start updating all neccessary left & right
          // Update left & right of neccessary nodes
          $updateLeftQuery = "UPDATE ".$this->_tableName." SET ".
                          $this->_fieldPrefix."left=".$this->_fieldPrefix."left".$operator.$updateNumber." ".
                          "WHERE ".$this->_fieldPrefix."left >= ? AND ".$this->_fieldPrefix."left < ?"; // < new left and > node left
          $updateRightQuery = "UPDATE ".$this->_tableName." SET ".
                          $this->_fieldPrefix."right=".$this->_fieldPrefix."right".$operator.$updateNumber." ".
                          "WHERE ".$THIS->_fieldPrefix."right >= ? AND ".$THIS->_fieldPrefix."right < ?"; // < new left and > node left

          $result = $this->query($updateLeftQuery,array($greater,$lesser));
          if(!$result) {
              VSDebug::log("VSBinaryTree::_moveAfter() - An error ooccur while trying shift left: ".__LINE__);
              return;
          }

          $result = $this->query($updateRightQuery,array($greater,$lesser));
          if(!$result) {
              VSDebug::log("VSBinaryTree::_moveAfter() - An error ooccur while trying to shift right: ".__LINE__);
              return;
          }

          // Start moving branch to new position
          $pushingBackNumber = $pushingNumber+$newLeft-$node->getLeft();
          $newParentId = $referNode->getParentId();

          // Update left & right of all nodes in branch
          $updateQuery = "UPDATE ".$this->_tableName." SET ".
                         $this->_fieldPrefix."left=".$this->_fieldPrefix."left-".$pushingBackNumber.",".
                         $this->_fieldPrefix."right=".$this->_fieldPrefix."right-".$pushingBackNumber." ".
                         $this->_fieldPrefix."parent_id=".$newParentId." ".
                         "WHERE ".$this->_fieldPrefix."left > ?";

          $result = $this->query($updateQuery,array($treeSize));
          if(!$result) {
              VSDebug::log("VSBinaryTree::_moveAfter() - An error ooccur while trying to pushing back: ".__LINE__);
              return;
          }

          return $result;
      }

      /**
       * Move a node and all of his children as right sibling of another node.
       * @param $nodeId (int) - id of node in the tree
       * @param $referNodeId (int) - if of node become left sibling of $moveNodeId
       */
       protected function _moveBefore($nodeId=0, $referNodeId=0) {
           $pushingDistance = 10;

           // Get node size
           $nodeSize = $this->_getSize($nodeId);
           if(!$nodeSize) { // size = 0, mean node does not exist
               VSDebug::log("VSBinaryTree::_moveBefore() - Node with specified id does not exist: ".__LINE__);
               return;
           }
           // Get new parent node size
           $referNode = $this->_getNode($referNodeId);
           if(!$referNode) { // size = 0, mean node does not exist
               VSDebug::log("VSBinaryTree::_moveBefore() - Refer node with specified id to move to does not exist: ".__LINE__);
               return;
           }

           // Getting node
           $node = $this->_getNode($nodeId);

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
           $result = $this->query($updateQuery,array($node->getLeft(),$node->getRight()));

           if(!$result) {
               VSDebug::log("VSBinaryTree::_moveBefore() - An error ooccur while trying to pushing node: ".__LINE__);
               return;
           }

           $newLeft = $referNode->getLeft();
           $updateNumber = $nodeSize*2;
           $operator = "+";
           $greater = $referNode->getLeft();
           $lesser = $node->getRight();
           // Moving to right/down
           if($node->getLeft() < $referNode->getLeft()) {
               $operator = "-";
               $greater = $node->getLeft();
               $lesser = $referNode->getRight()+1;
           }
           // Start updating all neccessary left & right
           // Update left & right of neccessary nodes
           $updateLeftQuery = "UPDATE ".$this->_tableName." SET ".
                           $this->_fieldPrefix."left=".$this->_fieldPrefix."left".$operator.$updateNumber." ".
                           "WHERE ".$this->_fieldPrefix."left >= ? AND ".$this->_fieldPrefix."left < ?"; // < new left and > node left
           $updateRightQuery = "UPDATE ".$this->_tableName." SET ".
                           $this->_fieldPrefix."right=".$this->_fieldPrefix."right".$operator.$updateNumber." ".
                           "WHERE ".$THIS->_fieldPrefix."right >= ? AND ".$THIS->_fieldPrefix."right < ?"; // < new left and > node left

           $result = $this->query($updateLeftQuery,array($greater,$lesser));
           if(!$result) {
               VSDebug::log("VSBinaryTree::_moveBefore() - An error ooccur while trying shift left: ".__LINE__);
               return;
           }

           $result = $this->query($updateRightQuery,array($greater,$lesser));
           if(!$result) {
               VSDebug::log("VSBinaryTree::_moveBefore() - An error ooccur while trying to shift right: ".__LINE__);
               return;
           }

           // Start moving branch to new position
           $pushingBackNumber = $pushingNumber+$newLeft-$node->getLeft();
           $newParentId = $referNode->getParentId();

           // Update left & right of all nodes in branch
           $updateQuery = "UPDATE ".$this->_tableName." SET ".
                          $this->_fieldPrefix."left=".$this->_fieldPrefix."left-".$pushingBackNumber.",".
                          $this->_fieldPrefix."right=".$this->_fieldPrefix."right-".$pushingBackNumber." ".
                          $this->_fieldPrefix."parent_id=".$newParentId." ".
                          "WHERE ".$this->_fieldPrefix."left > ?";

           $result = $this->query($updateQuery,array($treeSize));
           if(!$result) {
               VSDebug::log("VSBinaryTree::_moveBefore() - An error ooccur while trying to pushing back: ".__LINE__);
               return;
           }

           return $result;
       }

     /**
      * Move a node as nth child of another node.
      * @param $nodeId int - Id of node to move.
      * @param $parentId int - Id of new parent node.
      * @param $index int - new child position between his siblings (0 is first). Negative indexes are allowed (-1 is the position before the last sibling).
      * @return boolean
      */
     protected function _moveNodeAtIndex($nodeId = 0, $parentId = 0, $index = 0) {
          // First getting child at specified index
          $childAtIndex = $this->_getChildAtIndex($parentId,$index);
          if(!$childAtIndex) {
              VSDebug::log("VSBinaryTree::_moveNodeAtIndex() - There is no child at specified index: ".__LINE__);
              return;
          }

          $result = $this->_moveBefore($nodeId,$childAtIndex->getId());
          if(!$result) {
               VSDebug::log("VSBinaryTree::_moveNodeAtIndex() - An error occure while moving node: ".__LINE__);
               return;
           }

          return $result;
     }

     /**
      * Delete a node and all of his children.
      * @param $nodeId (int) - id of node
      */
     protected function _deleteNode($nodeId=0) {
         $node = $this->_getNode($nodeId);

         if(!$node) {
             VSDebug::log("VSBinaryTree::_deleteNode() - No node with specified id: ".__LINE__);
             return;
         }

         if(strstr($node->getData($this->_keyField),"@")) {
             VSDebug::log("VSBinaryTree::_deleteNode() - The node with specfied id are root: ".__LINE__);
             return;
         }

         $nodeSize = $this->_getSize($node->getId());

         $deleteQuery = "DELETE FROM ".$this->_tableName." WHERE ".
                         $this->_fieldPrefix."left >= ? AND ".$this->_fieldPrefix."right <= ?";
         $result = $this->query($deleteQuery,array($node->getLeft(),$node->getRight()));
         if(!$result) {
                VSDebug::log("VSBinaryTree::_deleteNode() - Error while deleting: ".__LINE__);
                return;
         }

         // Update left & right of neccessary nodes
         $updateLeftQuery = "UPDATE ".$this->_tableName." SET ".
                         $this->_fieldPrefix."left=".$this->_fieldPrefix."left-".($nodeSize*2).
                         " WHERE ".$this->_fieldPrefix."left > ?";
         $updateRightQuery = "UPDATE ".$this->_tableName." SET ".
                         $this->_fieldPrefix."right=".$this->_fieldPrefix."right-".($nodeSize*2).
                         " WHERE ".$this->_fieldPrefix."right >= ?";

         $result = $this->query($updateLeftQuery,array($node->getLeft()));
         if(!$result) {
            VSDebug::log("VSBinaryTree::_deleteNode() - Error while deleting: ".__LINE__);
            return;
         }

         $result = $this->query($updateRightQuery,array($node->getRight()));
         if(!$result) {
            VSDebug::log("VSBinaryTree::_deleteNode() - Error while deleting: ".__LINE__);
            return;
         }

         return TRUE;
     }

     /**
      * Update right and left values of each node to ensure there are no gaps in the tree.
      */
     protected function _closeGaps() {
         $idsNeedToUpdate = array();

         // First count all nodes
         $superRoot = $this->__getSuperRoot();
         $superRoot->setLeft(1);
         $superRoot->setRight(2);
         $this->_tree[$superRoot->getId()] = $superRoot;
         $idsNeedToUpdate[$superRoot->getId()] = $superRoot->getId();
         $levels = array($superRoot->getId() => 0);

         $nodesData = $this->get(array(),array(
             $this->_primaryKey." <>" => $superRoot->getId()),
             "ORDER BY ".$this->_fieldPrefix."left");

        // Append all nodes to tree and set their left
        $currentNode = $superRoot;
        $currentLevel = 0;
        foreach($nodesData as $key => $value) {
            $node = $this->_makeTreeItem($value);
            $nodeLevel = $levels[$node->getParentId()]+1;
            $setLeft = $currentNode->getLeft()+($currentLevel-$nodeLevel)+2;
            if($node->getParentId() == $currentNode->getId()
            && $node->getLeft() != ($currentNode->getLeft()+1)) {
                $node->setLeft($currentNode->getLeft()+1);
                $idsNeedToUpdate[$node->getId()] = $node->getId();
            }
            elseif($node->getParentId() == $currentNode->getParentId()
            && $node->getLeft() != ($currentNode->getLeft()+2)) {
                $node->setLeft($currentNode->getLeft()+2);
                $idsNeedToUpdate[$node->getId()] = $node->getId();
            }
            elseif($node->getParentId() != $currentNode->getId()
            && $node->getLeft() != $setLeft) {
                $node->setLeft($setLeft);
                $idsNeedToUpdate[$node->getId()] = $node->getId();
            }

            if($node->getParentId() == $currentNode->getId())
                $currentLevel++;
            elseif($node->getParentId() != $currentNode->getParentId())
                $currentLevel = $levels[$node->getParentId()]+1;

            $this->_tree[$node->getId()] = $node;
            $this->_tree[$currentNode->getId()] = $currentNode;
            $currentNode = $node;
            $levels[$node->getId()] = $currentLevel;
        }

        $numberOfNodes = $this->count();
        $this->_tree[$superRoot->getId()]->setRight($numberOfNodes*2);

        $nodesData = $this->get(array(),array(
            $this->_primaryKey." <>" => $superRoot->getId()),
            "ORDER BY ".$this->_fieldPrefix."right DESC");
        // Append all nodes to tree and set their left
        $currentNode = $this->_tree[$superRoot->getId()];
        $currentLevel = 0;
        foreach($nodesData as $key => $value) {
            $node = $this->_makeTreeItem($value);
            $nodeLevel = $levels[$node->getParentId()]+1;
            $setRight = $currentNode->getRight()-($currentLevel-$nodeLevel+2);

            if($node->getParentId() == $currentNode->getId()
            && $node->getRight() != ($currentNode->getRight()-1)) {
                $this->_tree[$node->getId()]->setRight($currentNode->getRight()-1);
                $idsNeedToUpdate[$node->getId()] = $node->getId();
            }
            elseif($node->getParentId() == $currentNode->getParentId()
            && $node->getRight() != ($currentNode->getRight()-2)) {
                $this->_tree[$node->getId()]->setRight($currentNode->getRight()-2);
                $idsNeedToUpdate[$node->getId()] = $node->getId();
            }
            elseif($node->getParentId() != $currentNode->getId()
            && $node->getRight() != $setRight) {
                $this->_tree[$node->getId()]->setRight($setRight);
                $idsNeedToUpdate[$node->getId()] = $node->getId();
            }

            if($node->getParentId() == $currentNode->getId())
                $currentLevel++;
            elseif($node->getParentId() != $currentNode->getParentId())
                $currentLevel = $levels[$node->getParentId()]+1;

            $currentNode = $this->_tree[$node->getId()];
        }

         // Start updating
         foreach($idsNeedToUpdate as $k => $v) {
             $this->update(array(
                     $this->_fieldPrefix."left"     => $this->_tree[$v]->getLeft(),
                     $this->_fieldPrefix."right"    => $this->_tree[$v]->getRight()
                 ),
                 array($this->_primaryKey => $v));
         }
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
