<?php
/**
 * Class VSLocationModelTrait
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, VSLocation 1.1
 */

trait VSLocationModelTrait {

    public function loadAreas(VSEntity $location = null) {
        if(null === $location) return array();
        $areas = $this->modelArea->getByLocation($location);
        $location->addParents($areas);

        return $areas;
    }

    public function getByObject($object = null) {
        if(empty($object)) {
            throw new VSException(__METHOD__." - Object is not specified to get location");
        }

        $objectType = VSModule::parseModuleName($object);
        $data = $this->get(array(),array(
            $this->_fieldPrefix.'object_type' => $objectType,
            $this->_fieldPrefix.'object_id' => $object->getId()
        ));

        if(empty($data)) return false;

        $location = $this->parseEntity(VSArray::first($data));

        $this->loadAreas($location);
        $object->setLocation($location);

        return $location;
    }

    /**
     * Get API Controller.
     * @return VSLocationAPI
     */
    public function getAPIController()
    {
        $apiName           = VSString::toTitle(VSSetting::s('location_api', 'Internal'));
        $apiClassName      = "VS" . $apiName . "LocationAPI";
        $apiPath = VS_EXTEND_PATH . "Location".DS . "API" . DS;
        $apiControllerPath = $apiPath. $apiName . DS . $apiClassName . PHP_EXT;

        if (!VSFile::exists($apiControllerPath)) {
            throw new VSException(
                "Hệ thống không hỗ trợ hình thức api mà bạn chọn",
                'location_api_not_supported'
            );
        }

        // Require necessary files
        require_once $apiPath. "VSLocationAPIInterface" . PHP_EXT;
        require_once $apiPath. "VSLocationAPI" . PHP_EXT;
        require_once $apiPath. "VSLocation" . PHP_EXT;
        require_once $apiPath. "VSLocationInterface" . PHP_EXT;
        require_once $apiControllerPath;

        $apiController = new $apiClassName;
        if (!$apiController instanceof VSLocationAPIInterface) {
            throw new VSException("Hình thức api không hợp lệ", 'location_invalid_api');
        }

        return $apiController;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
        $this->modelArea = VSModel::getInstance()->load($this, "Area");
    }
}
