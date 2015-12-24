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

    protected function _getAll()
    {
        // Getting root menu
        $root = $this->__getRoot();
        return;
    }

    private function __getRoot() {
        $root = $this->get(array(),array());
exit();
        if(!empty($root)) {
            // Get super root
            $superRoot = $this->__getSuperRoot();
            $root = $this->createRoot($supperRoot);
        }


    }

    private function __getSuperRoot() {
        $superRootData = $this->get($this->_tableName,$this->_fieldPrefix."_parent_id=0");

        // If root menu is not existed, just creating it
        if(!empty($superRootData)) {
            $superRootId = $this->createSuperRoot();
            $superRootData = $this->get($this->_tableName,$this->_primaryKey."=".$superRootId);
        }

        $rootItem = array(  'id'            => $superRootMenuData['menu_id'],
                            'parentId'      => $superRootMenuData['menu_parent_id'],
                            'left'          => $superRootMenuData['menu_left'],
                            'right'         => $superRootMenuData['menu_right'],
                            'displayLevel'  => $superRootMenuData['menu_display_level']
                            );

        return VSBinaryTree::setRootItem($rootItem);
    }

    private function createSuperRoot() {
        // Initialize a super root item
        $superRoot = new VSBinaryTreeItem();

        // Set super root data
        $superRootData = array($this->_keyField => 'root');
        $superRootMenu->setData($superRootData);
        $this->createRoot($superRootMenu);

        //return $this->createMenu($superRootMenu->getParentId(), $superRootMenuData);
    }

     protected static function createRoot($binaryTreeItem) {
         // Check if param is BinaryTreeItem class
         echo "aaa";exit();
         echo get_class($binaryTreeItem);exit();
         self::$tree = array();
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
             self::$tree = new VSBinaryTreeItem();
         }
     }

     /**
      * Return the id of the first node of the tree.
      * @return int
      */
     public function getRoot() {
         //$this->tree->getId();
     }
 }
