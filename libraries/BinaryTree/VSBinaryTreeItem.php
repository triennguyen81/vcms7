<?php
/**
 * Class VSBinaryTreeItem
 */

class VSBinaryTreeItem {
    private $id;
    private $parentId;
    private $left;
    private $right;
    private $data;

    public function __construct()  {
        // Initialize as root item
        $this->setId();
        $this->setParentId();
        $this->setLeft();
        $this->setRight();
        $this->setData();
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

    public function getData() {
        return $this->data;
    }
}
