<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

if (version_compare(PHP_VERSION, '5.5.0', '<')) {
    echo 'Host đang sử dụng phiên bản PHP không tương thích, vui lòng nâng cấp lên phiên bản PHP từ 5.5 trở lên.</br>';
    echo 'Please update php verion 5.5 or later.';
    exit;
}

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

    /*if ($className == 'VSBackendController') {
    var_dump($libraryName2);exit;
    }*/
    $loaded = false;
    //Check to load library class
    if (empty($loaded)) {
        $libraryName = substr($className, 2, strlen($className));
        $libraryNames = array($libraryName);
        $arr = preg_split('/(?=[A-Z])/', $libraryName);
        foreach ($arr as $key => $value) {
            if (!empty($value)) {
                $libraryNames[] = $value;
            }
        }
        foreach ($libraryNames as $key => $libraryName) {
            $paths = array(
                VS_LIBS_PATH . $libraryName . DS . $className . PHP_EXT,
            );
            foreach ($paths as $value) {
                if (file_exists($value)) {
                    include $value;
                    $load = new $className();
                    if (method_exists($className, 'init')) {
                        $className::init();
                    }
                    if (method_exists($className, 'index')) {
                        $load->index();
                    }
                    $loaded = true;
                    return;
                }
            }
        }

    }
    //Check to load module class
    $arr = array('Controller', 'Model', 'View');
    foreach ($arr as $key => $value) {
        if (empty($loaded) && strpos($className, $value) !== false) {
            $length = strlen(substr($className, -strlen($value)));
            $moduleName = substr($className, 2, -$length);
            $moduleNames = array($moduleName);
            $arr = preg_split('/(?=[A-Z])/', $moduleName);
            foreach ($arr as $key => $value) {
                if (!empty($value)) {
                    $moduleNames[] = $value;
                }
            }
            foreach ($moduleNames as $key => $moduleName) {
                $paths = array(
                    VS_CORE_PATH . $moduleName . DS . (!empty($className) ? $className . PHP_EXT : ''),
                    VS_EXTEND_PATH . $moduleName . DS . (!empty($className) ? $className . PHP_EXT : ''),
                );
                foreach ($paths as $value) {
                    if (file_exists($value)) {
                        include $value;
                        $loaded = true;
                        return;
                    }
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