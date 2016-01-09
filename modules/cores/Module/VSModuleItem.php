<?php
/**
 * Class VSModuleItem
 */

class VSModuleItem {
    private $__id;
    private $__title;
    private $__description;
    private $__class;
    private $__parentClass;
    private $__isAdmin;
    private $__isPublic;
    private $__status;
    private $__createdAt;
    private $__updatedAt;

    public function __construct()  {
    }

    public function setId($id=0) {
        $this->__id = intval($id);
    }

    public function setClass($class="") {
        $this->__parentId = intval($parentId);
    }

    public function setPath($path = "") {
        $this->__path = $path;
    }

    public function setIcon($icon = "") {
        $this->__icon = $icon;
    }

    public function setOrder($order = 0) {
        $this->__order = intval($order);
    }

    public function setStatus($status = false) {
        if(!is_bool($status)) {
            $status = false;
            VSDebug::log("VSMenuItem::setStatus() - Status must be boolean type: ".__LINE__);
        }
        $this->__status = $status;
    }

    public function setCreatedAt($createdAt=0) {
        if(!$createdAt) {
            $createdAt = time();
            VSDebug::log("VSMenuItem::setCreatedAt() - Invalid type for CreatedAt: ".__LINE__);
        }
        $this->__createdAt = $createdAt;
    }

    public function setUpdatedAt($updatedAt=0) {
        if(!$updatedAt) {
            $updatedAt = time();
            VSDebug::log("VSMenuItem::setUpdatedAt() - Invalid type for CreatedAt: ".__LINE__);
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

        if($this->__id)         $this->__dataMapping['admin_menus_id'] = $this->__id;
        if($this->__parentId)   $this->__dataMapping['admin_menus_parent_id'] = $this->__parentId;
        if($this->__path)       $this->__dataMapping['admin_menus_path'] = $this->__path;
        if($this->__icon)       $this->__dataMapping['admin_menus_icon'] = $this->__icon;
        if($this->__order)      $this->__dataMapping['admin_menus_order'] = $this->__order;
        if($this->__status)     $this->__dataMapping['menus_status'] = $this->__status;
        if($this->__createdAt)  $this->__dataMapping['menus_created_at'] = $this->__createdAt;
        if($this->__updatedAt)  $this->__dataMapping['menus_updated_at'] = $this->__updatedAt;

        return $this->__dataMapping;
    }

    public function getId() {
        return $this->__id;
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
