<?php

require_once __DIR__.DS.'VSEnvironmentAPIController'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentObjectFactor'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentObjectFactorRecord'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentWasteWaterFactor'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentWasteWaterFactorRecord'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentStatistic'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentFactorStatistic'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentHistory'.PHP_EXT;
require_once __DIR__.DS.'VSEnvironmentHistoryRecord'.PHP_EXT;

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
