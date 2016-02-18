<?php
/**
 * Class VSMenuItem
 */
require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSMenuItem extends VSBinaryTreeEntity
{
    private $__key;
    private $__objectType;
    private $__itemId;
    private $__displayLevel;
    private $__title;
    private $__url;
    private $__target;
    private $__status;
    private $__createdAt;
    private $__updatedAt;
    private $__dataMapping;

    public function __construct()
    {
        // Initialize as root item
        parent::__construct();
    }

    public function init($data = array(), $fieldPrefix = "menus_")
    {
        $this->setId($data[$fieldPrefix . "id"]);
        $this->setParentId($data[$fieldPrefix . "parent_id"]);
        $this->setLeft($data[$fieldPrefix . "left"]);
        $this->setRight($data[$fieldPrefix . "right"]);
        $this->setKey($data[$fieldPrefix . "key"]);
        $this->setObjectType($data[$fieldPrefix . "object_type"]);
        $this->setItemId($data[$fieldPrefix . "item_id"]);
        $this->setDisplayLevel($data[$fieldPrefix . "display_level"]);
        $this->setTitle($data[$fieldPrefix . "title"]);
        $this->setUrl($data[$fieldPrefix . "url"]);
        $this->setTarget($data[$fieldPrefix . "target"]);
        $this->setStatus($data[$fieldPrefix . "status"]);
        $this->setCreatedAt($data[$fieldPrefix . "created_at"]);
        $this->setUpdatedAt($data[$fieldPrefix . "updated_at"]);
    }

    public function setKey($key = "menu_key")
    {
        $this->__key = $key;
    }

    public function setObjectType($objectType = "menus")
    {
        $this->__objectType = $objectType;
    }

    public function setItemId($itemId = 0)
    {
        if ($itemId <= 0) {
            VSDebug::log("VSMenuItem::setItemId() - Item ID must be equal or greater than 1: " . __LINE__);
            return;
        }
        $this->__itemId = intval($itemId);
    }

    public function setDisplayLevel($displayLevel = 0)
    {
        $this->__displayLevel = $displayLevel;
    }

    public function setTitle($title = "")
    {
        if (!$title) {
            VSDebug::log("VSMenuItem::setTitle() - Title cannot be blank: " . __LINE__);
            return;
        }
        $this->__title = $title;
    }

    public function setUrl($url = "#")
    {
        if (!$url) {
            $url = "#";
        }
        $this->__url = $url;
    }

    public function setTarget($target = "")
    {
        $validTarget = array("blank", "self", "parent", "top");
        if ($target && in_array($target, $validTarget)) {
            VSDebug::log("VSMenuItem::setTarget() - Invalid target type: " . __LINE__);
            $target = "";
        }
        $this->__target = $target;
    }

    public function setStatus($status = false)
    {
        if (!is_bool($status)) {
            $status = false;
            VSDebug::log("VSMenuItem::setStatus() - Status must be boolean type: " . __LINE__);
        }
        $this->__status = $status;
    }

    public function setCreatedAt($createdAt = 0)
    {
        if (!$createdAt) {
            $createdAt = time();
            VSDebug::log("VSMenuItem::setCreatedAt() - Invalid type for CreatedAt: " . __LINE__);
        }
        $this->__createdAt = $createdAt;
    }

    public function setUpdatedAt($updatedAt = 0)
    {
        if (!$updatedAt) {
            $updatedAt = time();
            VSDebug::log("VSMenuItem::setUpdatedAt() - Invalid type for CreatedAt: " . __LINE__);
        }
        $this->__updatedAt = $updatedAt;
    }

    /**
     * Get mapping data to insert or update to database.
     * Object should be set all properties if you want to map all data
     * @return array of data and columns from table schema
     */
    public function getMappingData()
    {
        $this->__dataMapping = array();

        if ($this->_parentId) {
            $this->__dataMapping['menus_parent_id'] = $this->_parentId;
        }

        if ($this->__key) {
            $this->__dataMapping['menus_key'] = $this->__key;
        }

        if ($this->__objectType) {
            $this->__dataMapping['menus_object_type'] = $this->__objectType;
        }

        if ($this->__itemId) {
            $this->__dataMapping['menus_item_id'] = $this->__itemId;
        }

        if ($this->__displayLevel) {
            $this->__dataMapping['menus_display_level'] = $this->__displayLevel;
        }

        if ($this->__title) {
            $this->__dataMapping['menus_title'] = $this->__title;
        }

        if ($this->__url) {
            $this->__dataMapping['menus_url'] = $this->__url;
        }

        if ($this->__target) {
            $this->__dataMapping['menus_target'] = $this->__target;
        }

        if ($this->__status) {
            $this->__dataMapping['menus_status'] = $this->__status;
        }

        if ($this->__createdAt) {
            $this->__dataMapping['menus_created_at'] = $this->__createdAt;
        }

        if ($this->__updatedAt) {
            $this->__dataMapping['menus_updated_at'] = $this->__updatedAt;
        }

        return $this->__dataMapping;
    }

    public function getKey()
    {
        return $this->__key;
    }

    public function getObjectType()
    {
        return $this->__objectType;
    }

    public function getItemId()
    {
        return $this->__itemId;
    }

    public function getDisplayLevel()
    {
        return $this->__displayLevel;
    }

    public function getTitle($displayLevel = 0, $levelShiftChar = "---")
    {
        if (strstr($this->__key, "@")) {
            return "Root";
        }

        return str_repeat($levelShiftChar, $displayLevel) . $this->__title;
    }

    public function getUrl()
    {
        return $this->__url;
    }

    public function getTarget()
    {
        return $this->__target;
    }

    public function getStatus()
    {
        return $this->__status;
    }

    public function getCreatedAt()
    {
        $this->__createdAt;
    }

    public function getUpdatedAt()
    {
        $this->__updatedAt;
    }
}
