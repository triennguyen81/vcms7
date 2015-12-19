<?php
/**
 * Class VSArray
 */

require_once UTILITIES_LIBS_PATH;
use utilphp\util as util;

class VSArray
{
    public function __construct()
    {
    }

    public static function getModulePaths($moduleName, $controlName = '')
    {
        $paths = array(
            VS_CORE_PATH . $moduleName . DS . (!empty($controlName) ? $controlName . PHP_EXT : ''),
            VS_EXTEND_PATH . $moduleName . DS . (!empty($controlName) ? $controlName . PHP_EXT : ''),
        );
        return $paths;
    }

    public static function getViewPaths($moduleName, $viewName = '')
    {
        $paths = array(
            VS_CORE_PATH . $moduleName . DS . 'views' . DS . (!empty($viewName) ? $viewName . PHP_EXT : ''),
            VS_EXTEND_PATH . $moduleName . DS . 'views' . DS . (!empty($viewName) ? $viewName . PHP_EXT : ''),
        );
        return $paths;
    }

    /**
     * Flatten a multi-dimensional array into a one dimensional array.
     *
     * Contributed by Theodore R. Smith of PHP Experts, Inc. <http://www.phpexperts.pro/>
     *
     * @param  array   $array         The array to flatten
     * @param  boolean $preserve_keys Whether or not to preserve array keys.
     *                                Keys from deeply nested arrays will
     *                                overwrite keys from shallowy nested arrays
     * @return array
     */
    public static function arrayFlatten(array $array, $preserve_keys = true)
    {
        util::array_flatten($array, $preserve_keys);
    }

}
