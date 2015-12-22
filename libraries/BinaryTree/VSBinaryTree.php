<?php
/**
 * Class VSBinaryTreeItem
 */
 require_once VS_LIBS_PATH."BinaryTree/VSBinaryTreeItem.php";

 class VSBinaryTree {
     private static $tree;

     public function __construct() {
     }

     public static function createRoot() {
         self::$tree = new VSBinaryTreeItem();
         return self::$tree;
     }
 }
