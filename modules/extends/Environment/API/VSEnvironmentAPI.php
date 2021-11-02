<?php

require_once __DIR__.DS.'VSEnvironmentAPIController'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentObject'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentObjectRecord'.PHP_EXT;

require_once __DIR__.DS.'VSEnvironmentGroundWaterFactor'.PHP_EXT;
// require_once __DIR__.DS.'VSEnvironmentGroundWaterFactorRecord'.PHP_EXT;

require_once __DIR__.DS.'VSEnvironmentAirQualityFactor'.PHP_EXT;
// require_once __DIR__.DS.'VSEnvironmentAirQualityFactorRecord'.PHP_EXT;

require_once __DIR__.DS.'VSEnvironmentSupplyWaterFactor'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentSupplyWaterFactorRecord'.PHP_EXT;

require_once __DIR__.DS.'VSEnvironmentWasteWaterFactor'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentWasteWaterFactorRecord'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentStatistic'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentObjectStatistic'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentHistory'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentHistoryRecord'.PHP_EXT;

require_once __DIR__.DS.'VSEnvironmentLighteningCabinet'.PHP_EXT;

class VSEnvironmentAPI {
    public static function getController($apiName = '', VSController $mainController = null) {
        if(empty($apiName)) {
            throw new VSException(__METHOD__.' - API name is empty to get controller');
        }

        $className = 'VS'.$apiName.'Controller';

        require_once __DIR__.DS.$apiName.DS.$className.PHP_EXT;
        $controller = new $className($mainController);

        return $controller;
    }
}
