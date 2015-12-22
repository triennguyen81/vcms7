<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

//Define DIRECTORY_SEPARATOR constant
define('DS', DIRECTORY_SEPARATOR);

//Define root path folder
define('VS_ROOT_PATH', dirname(__FILE__) . DS);

//Define Config path folder
define('VS_CONFIG_PATH', VS_ROOT_PATH . 'config' . DS);

//Load constants, config file
require VS_CONFIG_PATH . 'constants.php';

//Prevent access direct to this file
if (!defined('VS_VCMS') and !defined('VS_ADMIN')) {
    Header('Location: index' . PHP_EXT);
    exit();
}

//Autoload files class
spl_autoload_register(function ($className) {
    $exists = false;
    $cn = strtolower($className);
    foreach (get_declared_classes() as $c) {
        if ($cn === strtolower($c)) {
            $exists = true;
            break;
        }
    }
    if ($exists) {
        return;
    }

    $noVS = substr($className, 2, strlen($className));
    $load = false;
    //Check to load library class
    if (empty($load)) {
        $path = array(
            VS_LIBS_PATH . substr($className, 2) . DS . $className . PHP_EXT,
            VS_CORE_PATH . $noVS . DS . $className . PHP_EXT,
        );
        foreach ($path as $value) {
            if (file_exists($value)) {
                include $value;
                if (method_exists($className, 'init')) {
                    $className::init();
                }
                $load = true;
                return;
            }
        }
    }
    //Check to load module class
    $arr = array('Controller', 'Model', 'View');
    foreach ($arr as $key => $value) {
        if (empty($load) && strpos($className, $value) !== false) {
            $length = strlen(substr($className, -strlen($value)));
            $moduleName = substr($className, 2, -$length);
            $path = array(
                VS_CORE_PATH . $moduleName . DS . $className . PHP_EXT,
                VS_EXTEND_PATH . $moduleName . DS . $className . PHP_EXT,
            );
            foreach ($path as $value) {
                if (file_exists($value)) {
                    include $value;
                    $load = true;
                    return;
                }
            }
        }
    }
});
//Debug
$vsDebug = new VSDebug();
//Setting
VSModel::load('VSSettingModel', 'init');
//Lang
VSModel::load('VSLangItemModel', 'init');
//Path
VSModel::load('VSPathModel');
//Module
VSModel::load('VSModuleModel');
