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
}
