<?php
/**
 * Class VSBinaryTreeItem
 */

class VSBinaryTreeItem {
    private $id;
    private $parentId;
    private $left;
    private $right;
    //private $displayLevel;
    private $children;
    private $data;

    public function __construct()  {
        // Initialize as root item
        $this->setId();
        $this->setParentId();
        $this->setLeft();
        $this->setRight();
        //$this->setDisplayLevel();
        $this->setChildren();
        $this->setData();
    }

    public function buildPureTree($id=0, $parentId=0, $left=1, $right=2, $displayLevel=1) {
        $this->setId($id);
        $this->setParentId($parentId);
        $this->setLeft($left);
        $this->setRight($right);
        $this->setDisplayLevel($displayLevel);

        return self;
    }

    public function setId($id=0) {
        $this->id = intval($id);
    }

    public function setParentId($parentId = 0) {
        $this->parentId = intval($parentId);
    }

    public function setLeft($left = 1) {
        $this->left = intval($left);
    }

    public function setRight($right = 2) {
        $this->right = intval($right);
    }

    public function setDisplayLevel($displayLevel = 0) {
        $this->displayLevel = intval($displayLevel);
    }

    // public function setChildren($children=array()) {
    //     $this->children = $children;
    // }

    public function setData($data = array()) {
        $this->data = $data;
    }

    public function getId() {
        return $this->id;
    }

    public function getParentId() {
        return $this->parentId;
    }

    public function getLeft() {
        return $this->left;
    }

    public function getRight() {
        return $this->right;
    }

    // public function getDisplayLevel() {
    //     return $this->displayLevel;
    // }

    public function getChildren() {
        return $this->children;
    }

    public function getData() {
        return $this->data;
    }
}
