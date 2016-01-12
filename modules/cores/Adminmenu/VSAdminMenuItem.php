<?php
/**
 * Class VSMenuItem
 */
require_once VS_LIBS_PATH."BinaryTree/VSBinaryTreeItem.php";

class VSAdminMenuItem {
    private $__lang;
    private $__id;
    private $__parentId;
    private $__title;
    private $__path;
    private $__icon;
    private $__order;
    private $__status;
    private $__createdAt;
    private $__updatedAt;
    private $__children;

    public function __construct()  {
        if(VS_ADMIN) $this->__lang = VSLanguageBackend::getInstance();
        else $this->__lang = VSLanguagePublic::getInstance();
    }

    public function removeTitle() {
        return $this->__lang->remove('adminmenu_item_'.$this->__id);
    }

    public function hasChild() {
        if(count($this->__children)) return true;
        return false;
    }

    public function getChildren() {
        return $this->__children;
    }

    public function addChild($child) {
        if(get_class($child)!="VSAdminMenuItem") {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - child must be VSAdminMenuItem object: ".__LINE__);
            return;
        }
        $this->__children[$child->getId()] = $child;
    }

    public function setId($id=0) {
        $this->__id = intval($id);
    }

    public function setTitle($title = "") {
        if(!$title) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Title can not be set to null: ".__LINE__);
            return;
        }

        if(!$this->__id) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Id must be set before setting title: ".__LINE__);
            return;
        }

        $this->__lang->set('adminmenu_item_'.$this->__id,$title);
        $this->__title = $title;

        return true;
    }

    public function setParentId($parentId=0) {
        $this->__parentId = intval($parentId);
    }

    public function setPath($path = "") {
        $this->__path = strtolower($path);
    }

    public function setIcon($icon = "") {
        $this->__icon = $icon;
    }

    public function setOrder($order = 0) {
        $this->__order = intval($order);
    }

    public function setStatus($status = false) {
        if($status) $status = true;
        else $status = false;
        $this->__status = $status;
    }

    public function setCreatedAt($createdAt=0) {
        if(!$createdAt) {
            $createdAt = time();
            VSDebug::log(__CLASS__."::".__LINE__." - Invalid type for CreatedAt: ".__LINE__);
        }
        $this->__createdAt = $createdAt;
    }

    public function setUpdatedAt($updatedAt=0) {
        if(!$updatedAt) {
            $updatedAt = time();
            VSDebug::log(__CLASS__."::".__LINE__." - Invalid type for CreatedAt: ".__LINE__);
        }
        $this->__updatedAt = $updatedAt;
    }

    /**
     * Get mapping data to insert or update to database.
     * Object should be set all properties if you want to map all data
     * @return array of data and columns from table schema
     */
    public function getMappingData() {
        $this->__dataMapping = array();

        //if($this->__id)         $this->__dataMapping['admin_menus_id'] = $this->__id;
        if($this->__parentId)   $this->__dataMapping['admin_menus_parent_id'] = $this->__parentId;
        if($this->__path)       $this->__dataMapping['admin_menus_path'] = $this->__path;
        if($this->__icon)       $this->__dataMapping['admin_menus_icon'] = $this->__icon;
        if($this->__order)      $this->__dataMapping['admin_menus_order'] = $this->__order;
        if($this->__status)     $this->__dataMapping['admin_menus_status'] = $this->__status;
        if($this->__createdAt)  $this->__dataMapping['admin_menus_created_at'] = $this->__createdAt;
        if($this->__updatedAt)  $this->__dataMapping['admin_menus_updated_at'] = $this->__updatedAt;

        return $this->__dataMapping;
    }

    public function getId() {
        return $this->__id;
    }

    public function getTitle($shiftChar='') {
        $level = 1;
        if($this->__parentId) $level = 2;
        $title = $this->__lang->get('adminmenu_item_'.$this->__id);

        if($shiftChar) return str_repeat($shiftChar,$level).$title;

        return $title;
    }

    public function getParentId() {
        return $this->__parentId;
    }

    public function getPath() {
        return $this->__path;
    }

    public function getIcon() {
        return $this->__icon;
    }

    public function getOrder() {
        return $this->__order;
    }

    public function getStatus() {
        return $this->__status;
    }

    public function getCreatedAt() {
        $this->__createdAt;
    }

    public function getUpdatedAt() {
        $this->__updatedAt;
    }
}
