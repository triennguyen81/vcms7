<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

if (version_compare(PHP_VERSION, '5.6.0', '<')) {
    header('Content-Type: text/html; charset=utf-8');
    echo 'Host đang sử dụng phiên bản PHP không tương thích, vui lòng nâng cấp lên phiên bản PHP từ 5.6.0 trở lên.</br>';
    echo 'Please update php version 5.6.0 or later.';
    exit;
}

// Set default timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Define DIRECTORY_SEPARATOR constant
define('DS', DIRECTORY_SEPARATOR);

// Define root path folder
define('VS_ROOT_PATH', dirname(__FILE__) . DS);
// Define Config path folder
define('VS_CONFIG_PATH', VS_ROOT_PATH . 'config' . DS);

// Load constants, config file
require_once VS_CONFIG_PATH . 'constants.php';

// Prevent access direct to this file
if (!defined('VS_VCMS') and !defined('VS_ADMIN')) {
    Header('Location: vsindex' . PHP_EXT);
    exit();
}

//Load library var dump
require_once VS_VENDOR_PATH . 'kint' . DS . 'Kint.class' . PHP_EXT;

//Autoload files class
spl_autoload_register(function ($className) {
    // $object       = 'vs' . substr($className, 2, strlen($className));
    $libraryName  = substr($className, 2, strlen($className));
    $libraryNames = array($libraryName);
    $arr          = preg_split('/(?=[A-Z])/', $libraryName);
    foreach ($arr as $key => $value) {
        if (!empty($value)) {
            $libraryNames[] = $value;
        }
    }
    $libraryNames = array_unique($libraryNames);
    //var_dump($libraryNames);exit;
    foreach ($libraryNames as $key => $libraryName) {
        if (strpos($className, $libraryName)) {
            $path = VS_LIBS_PATH . $libraryName . DS . $className . PHP_EXT;
            if (file_exists($path)) {
                include_once $path;
                return;
            }
        }
    }
});

if (ERROR_LOG) {
    $vsDebug = new VSDebug();
} else {
    // Turn off all error reporting
    error_reporting(0);
}

VSSession::init();
