<?php
/**
 * Class VSInternalLocationAPI
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Location 1.0
 */
require_once __DIR__ . DS .'VSInternalLocation' . PHP_EXT;

class VSInternalLocationAPI extends VSLocationAPI implements VSLocationAPIInterface {
    public $model = null;

    public function __construct() {
        parent::__construct();
        $this->model = VSModel::load('Location');
        $this->modelArea = VSModel::load($this->model,'Area');
    }

    public function getArea($areaId = 0) {
        if(empty($areaId)) return null;

        return $this->modelArea->getItem($areaId);
    }

    /**
     * Get list of provinces.
     * Currently the data using provinces as first level in country.
     * @param  boolean $getDisabled - Force to get disabled provinces.
     * @return array - List of VSLocationAreaEntity.
     */
    public function getProvinces($getDisabled = false) {
        $provinces = $this->modelArea->getChildren(null, $getDisabled);

        return $provinces;
    }

    /**
     * Get children areas by an area id.
     * @param  integer $areaId
     * @param  string  $customVar - This one just for matching with Shipchung currently.
     * @return array - List of VSLocationAreaEntity
     */
    public function getAreas($areaId = 0, $customVar = null){
        return $this->modelArea->getChildren($areaId);
    }
}
