<?php
/**
 * Class VSPermission
 */

class VSPermission {
    private $__id;
    private $__title;
    private $__description;
    private $__path;
    private $__status;
    private $__createdat;
    private $__updatedat;


    public function __construct()  {
    }

    public function setId($id=0) {
        $this->__id = intval($key);
    }

    public function setTitle($title = "") {
        $this->__title = $title;
    }

    public function setDescription($description = "") {
        $this->__description = $description;
    }

    public function setPath($path = "") {
        $this->__path = $path;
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

        if($this->__id)             $this->__dataMapping['permissions_id'] = $this->__id;
        if($this->__title)          $this->__dataMapping['permissions_title'] = $this->__title;
        if($this->__description)    $this->__dataMapping['permissions_description'] = $this->__description;
        if($this->__path)           $this->__dataMapping['permissions_path'] = $this->__path;
        if($this->__status)         $this->__dataMapping['permissions_status'] = $this->__status;
        if($this->__createdAt)      $this->__dataMapping['permissions_created_at'] = $this->__createdAt;
        if($this->__updatedAt)      $this->__dataMapping['permissions_updated_at'] = $this->__updatedAt;

        return $this->__dataMapping;
    }

    public function getId() {
        return $this->__id;
    }

    public function getTitle() {
        return $this->__title;
    }

    public function getDescription() {
        return $this->__description;
    }

    public function getPath() {
        return $this->__path;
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
