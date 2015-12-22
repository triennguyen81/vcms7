<?php
/**
 * Class VSBinaryTreeItem
 */

class VSBinaryTreeItem {
    private $parentId;
    private $left;
    private $right;
    private $displayLevel;
    private $children;
    private $data;

    public function __construct()  {
        // Initialize as root item
        $this->setParentId();
        $this->setLeft();
        $this->setRight();
        $this->setDisplayLevel();
        $this->setChildren();
        $this->setData();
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

    public function setDisplayLevel($displayLevel = 1) {
        $this->displayLevel = intval($displayLevel);
    }

    public function setChildren($children=array()) {
        $this->children = $children;
    }

    public function setData($data = array()) {
        $this->data = $data;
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

    public function getDisplayLevel() {
        return $this->displayLevel;
    }

    public function getChildren() {
        return $this->children;
    }

    public function getData() {
        return $this->data;
    }
}
