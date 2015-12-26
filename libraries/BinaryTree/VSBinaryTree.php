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
            $this->_fieldPrefix."left" => ">".$root->getLeft(),
            $this->_fieldPrefix."right"=> "<".$root->getRight()
        ));

        foreach($treeItemData[0] as $key=>$value) {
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
        $rootData = $this->get(array(),array($this->_keyField => "@".$this->currentLang));
        // There is no root?
        if(empty($rootData)) {
            // Get super root
            $superRoot = $this->__getSuperRoot();
            $rootId = $this->_appendChild($superRoot->getId());
            return $this->_tree[$rootId];
        }

        $root = $this->_makeTreeItem($rootData[0]);
        $this->_tree[$root->getId()] = $root;

        return $this->_tree[$root->getId()];
    }

    private function __getSuperRoot() {
        $superRootData = $this->get(array(),array($this->_fieldPrefix."parent_id" => 0));

        // If super root menu is not existed, just creating it
        if(empty($superRootData)) {
            $superRootId = $this->_appendChild();
            return $this->_tree[$superRootId];
        }

        $superRoot = $this->_makeTreeItem($superRootData[0]);
        $this->_tree[$superRoot->getId()] = $superRoot;

        return $superRoot;
    }

    /**
     * Create and append a node as last child of a parent node. If no parent is given, the new node will become the root node.
     * @param $parent_id (int or NULL) - id of parent node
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
                $superRoot = $this->_makeTreeItem($superRootData[0]);
                $this->_tree[$superRoot->getId()] = $superRoot;
                return $superRoot->getId();
            }

            // No root existed in database? Initialize a super root item
            // Set super root data
            $superRootData = array( $this->_keyField                => '@root',
                                    $this->_fieldPrefix."parent_id" => 0,
                                    $this->_fieldPrefix."left"      => 1,
                                    $this->_fieldPrefix."right"     => 2
                                    );

            $itemId = $this->insert($superRootData);
            $superRootData = $this->get(array(),array($this->_fieldPrefix."parent_id" => 0));
            $superRoot = $this->_makeTreeItem($superRootData[0]);
            $this->_tree[$itemId] = $superRoot;

            return $superRoot->getId();
         }

         // Parent Id not null, create last child of parent node
         // First get parent
         // If parent already in tree, just get it
         $parentItem = new VSBinaryTreeItem();
         if(in_array($parentId,array_keys($this->_tree))) {
             $parentItem = $this->_tree[$parentId];
         }
         else {
             $parentData = $this->get(array(),array($this->_fieldPrefix."id" => $parentId));
             // Oops, something wrong? Even no parent in database.
             if(empty($parentData)) {
                 VSDebug::log("Call BinaryTree::_appendChild(), but no parent data in database.");
                 return;
             }

             $parentItem = $this->_makeTreeItem($parentData[0]);
         }

         $parentRight = $parentItem->getRight();
         // Enough parent info, now just start creating node
         $treeItemData = array(
             $this->_fieldPrefix."parent_id"    => $parentId,
             $this->_fieldPrefix."left"         => $parentRight,
             $this->_fieldPrefix."right"        => $parentRight+1
         );

         // Parent is super root? Then this one should be language node
         if($parentItem->getParentId()==0) {
                $treeItemData[$this->_keyField] = "@".$this->_currentLang;
         }

         $updateLeftQuery = "UPDATE `".$this->_tableName."` SET `".
                         $this->_fieldPrefix."left`=`".$this->_fieldPrefix."left`+2";
         $updateRightQuery = "UPDATE `".$this->_tableName."` SET `".
                         $this->_fieldPrefix."right`=`".$this->_fieldPrefix."right`+2";

         $this->query($updateLeftQuery,array($this->_fieldPrefix."left" => ">".$parentRight));
         $this->query($updateRightQuery,array($this->_fieldPrefix."right" => ">=".$parentRight));

        $treeItemData = array_merge($treeItemData,$data);
        $itemId = $this->insert($treeItemData);
        $this->_tree[$itemId] = $this->_makeTreeItem($treeItemData);

        return $itemId;
     }

     /**
      * Make tree item as BinaryTreeItem object
      * @param $data Data pull from database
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
