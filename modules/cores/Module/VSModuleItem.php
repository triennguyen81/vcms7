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
    private $__version;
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
        if(!$this->__class) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Class must be set before setting title: ".__LINE__);
            return;
        }

        $this->__lang->set('module_'.$this->__class.'_title',$title);
        $this->__title = $title;
    }

    public function setDescription($description = "") {
        if(!$this->__class) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Class must be set before setting description: ".__LINE__);
            return;
        }

        $this->__lang->set('module_'.$this->__class.'_description',$description);
        $this->__description = $description;
    }

    public function setClass($class="") {
        $this->__class = $class;
    }

    public function setParentClass($class="") {
        $this->__parentClass = $class;
    }

    public function setAdmin($isAdmin = false) {
        $this->__isAdmin = $isAdmin;
    }

    public function setPublic($isPublic = false) {
        $this->__isPublic = $isPublic;
    }

    public function setVersion($version = "") {
        $this->__version = $version;
    }

    public function setStatus($status = false) {
        $this->__status = $status;
    }

    public function setCreatedAt($createdAt=0) {
        $this->__createdAt = $createdAt;
    }

    public function setUpdatedAt($updatedAt=0) {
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
        if(!$this->__class) {
            throw new Exception("Getting title of undefined module's class.");
        }
        return $this->__lang->get('module_'.$this->__class.'_title',"Module ".$this->__class);
    }

    public function getDescription() {
        if(!$this->__class) {
            throw new Exception("Getting description of undefined module's class.");
        }
        return $this->__lang->get('module_'.$this->__class.'_description',"Description of ".$this->__class);
    }

    public function getClass() {
        return $this->__class;
    }

    public function getParentClass() {
        return $this->__parentClass;
    }

    public function isAdmin() {
        return $this->__isAdmin;
    }

    public function isPublic() {
        return $this->__isPublic;
    }

    public function getVersion() {
        return $this->__version;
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
