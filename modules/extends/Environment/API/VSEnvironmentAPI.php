<?php

class VSEnvironmentAPI {
    public static function getController() {
        $apiName = VSSetting::s('environment_api', 'Scada');
        $className = 'VS'.$apiName.'Controller';

        require_once __DIR__.DS.$apiName.DS.$className.PHP_EXT;
        $controller = new $className;

        return $controller;
    }
}
