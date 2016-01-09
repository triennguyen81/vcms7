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
    private $__lang;
    private $__config;

    public function __construct()  {
        if(VS_ADMIN) $this->__lang = VSLanguageBackend::getInstance();
        else $this->__lang = VSLanguagePublic::getInstance();
    }

    public function setId($id=0) {
        $this->__id = intval($id);
    }

    public function setTitle($title="") {
        $this->__lang->set('module_'.$this->__class.'_title',$title);
        $this->__title = $title;
    }

    public function setDescription($description = "") {
        $this->__lang->set('module_'.$this->__class.'_description',$description);
        $this->__description = $description;
    }

    public function setClass($class="") {
        $this->__class = $class;
    }

    public function setParentClass($class="") {
        $this->__parentClass = $class;
    }

    public function setIsAdmin($path = "") {
        $this->__path = $path;
    }

    public function setIsPublic($icon = "") {
        $this->__icon = $icon;
    }

    public function setStatus($status = false) {
        if(!is_bool($status)) {
            $status = false;
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Status must be boolean type: ".__LINE__);
        }
        $this->__status = $status;
    }

    public function setCreatedAt($createdAt=0) {
        if(!$createdAt) {
            $createdAt = time();
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Invalid type for CreatedAt: ".__LINE__);
        }
        $this->__createdAt = $createdAt;
    }

    public function setUpdatedAt($updatedAt=0) {
        if(!$updatedAt) {
            $updatedAt = time();
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Invalid type for CreatedAt: ".__LINE__);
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

        // if($this->__id)         $this->__dataMapping['admin_menus_id'] = $this->__id;
        // if($this->__parentId)   $this->__dataMapping['admin_menus_parent_id'] = $this->__parentId;
        // if($this->__path)       $this->__dataMapping['admin_menus_path'] = $this->__path;
        // if($this->__icon)       $this->__dataMapping['admin_menus_icon'] = $this->__icon;
        // if($this->__order)      $this->__dataMapping['admin_menus_order'] = $this->__order;
        // if($this->__status)     $this->__dataMapping['menus_status'] = $this->__status;
        // if($this->__createdAt)  $this->__dataMapping['menus_created_at'] = $this->__createdAt;
        // if($this->__updatedAt)  $this->__dataMapping['menus_updated_at'] = $this->__updatedAt;

        return $this->__dataMapping;
    }

    public function getId() {
        return $this->__id;
    }

    public function getTitle() {
        return $this->__lang->get('module_'.$this->__class.'_title',"Module ".$this->__class);
    }

    public function getDescription() {
        return $this->__lang->get('module_'.$this->__class.'_description',"Description of ".$this->__class);
    }

    public function getClass() {
        return $this->__class;
    }

    public function getParentClass() {
        return $this->__parentClass;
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
