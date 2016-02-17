<?php
/**
 * Class VSBinaryTreeItem
 */

class VSBinaryTreeItem
{
    protected $_id;
    protected $_parentId;
    protected $_left;
    protected $_right;
    protected $_data;

    public function __construct()
    {
        // Initialize as root item
        $this->setId();
        $this->setParentId();
        $this->setLeft();
        $this->setRight();
        $this->setData();
    }

    public function init($data = array(), $fieldPrefix = "")
    {
        $this->setId($data[$fieldPrefix . "id"]);
        $this->setParentId($data[$fieldPrefix . "parent_id"]);
        $this->setLeft($data[$fieldPrefix . "left"]);
        $this->setRight($data[$fieldPrefix . "right"]);
        $this->setData($data);
    }

    public function setId($id = 0)
    {
        $this->_id = intval($id);
    }

    public function setParentId($parentId = 0)
    {
        $this->_parentId = intval($parentId);
    }

    public function setLeft($left = 1)
    {
        $this->_left = intval($left);
    }

    public function setRight($right = 2)
    {
        $this->_right = intval($right);
    }

    public function setData($data = array())
    {
        $this->_data = $data;
    }

    public function getId()
    {
        return $this->_id;
    }

    public function getParentId()
    {
        return $this->_parentId;
    }

    public function getLeft()
    {
        return $this->_left;
    }

    public function getRight()
    {
        return $this->_right;
    }

    public function getData($key = "")
    {
        if ($key) {
            return $this->_data[$key];
        }

        return $this->_data;
    }
}
