<?php
/**
 * Class VSBinaryTreeItem
 */
 require_once VS_LIBS_PATH."BinaryTree/VSBinaryTreeItem.php";

 class VSBinaryTree extends VSModel {
     protected $tableName      = TABLE_PREFIX;
     protected $primaryKey = '';
     protected $currentLang = 'vi'; // just for testing can delete later
     protected $tree = array();

     public function __construct() {
         //self::$tree = new VSBinaryTreeItem();
     }

     protected function _setTable($table="") {
            if($table) {
                VSDebug::log(Table cannot be empty);
                return; // don't do anything
            }
            self::$table = TABLE_PREFIX.$table;
     }

     protected function _setPrimaryKey($primaryKey = "") {
            self::$primaryKey = $primaryKey;
    }

     public static function createRoot() {
         self::$tree = new VSBinaryTreeItem();
         return self::$tree;
     }
     public function setRootItem($treeData) {
         self::$tree = VSBinaryTreeItem::buildPureItem($treeData['id'],$treeData['parentId'],$treeData['left'],$treeData['right'],$treeData['displayLevel']);

         return self::$tree;
     }

     /**
      * Create and append a node as last child of a parent node. If no parent is given, the new node will become the root node.
      * @param $parent_id (int or NULL) - id of parent node
      * @return id (int) of new nodenode
      */
     public function appendChild($parent_id) {
         // If parent id is null, make it become root
         if(is_null($parent_id)) {
             self::tree = new VSBinaryTreeItem();
         }
     }

     public function setTreeItem()
     /**
      * Return the id of the first node of the tree.
      * @return int
      */
     public function getRoot() {
         self::$tree->getId();
     }
 }
