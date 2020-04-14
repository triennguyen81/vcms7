<?php
/**
 * Initialize main process of VCMS.
 * This file contain process that both admin and public application using.
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group.
 * @since 7.0
 */

// Prevent access direct to this file
if (!defined('VS_VCMS') && !defined('VS_ADMIN')) {
    echo 'Restricted access!';
    exit;
}

// Define DIRECTORY_SEPARATOR constant
define('DS', DIRECTORY_SEPARATOR);
// Define root path folder
define('VS_ROOT_PATH', dirname(__FILE__) . DS);
// Define Config path folder
define('VS_CONFIG_PATH', VS_ROOT_PATH . 'config' . DS);
// Load constants, config file
require_once VS_CONFIG_PATH . 'constants.php';
// Vendor autoload
require_once VS_VENDOR_PATH.'autoload.php';
// Load library var dump
if (false === DEBUG) {
    Kint::$enabled_mode = false;
}

// Autoload files class
spl_autoload_register(function ($className) {
    $libraryName   = substr($className, 2, strlen($className));
    $libraryNames  = array($libraryName);
    $splittedNames = preg_split('/(?=[A-Z])/', $libraryName);

    $mergedName = '';
    foreach ($splittedNames as $key => $value) {
        if (empty($value)) {
            continue;
        }

        $mergedName .= $value;
        $libraryNames[] = $mergedName;
    }

    $libraryNames = array_unique($libraryNames);
    // if($className=='VSDateTimeZone')ddd($libraryNames);
    //var_dump($libraryNames);exit;
    foreach ($libraryNames as $key => $libraryName) {
        $path = VS_LIBS_PATH . $libraryName;
        if (!file_exists($path)) {
            continue;
        }

        $filePath = $path . DS . $className . PHP_EXT;
        if (!file_exists($filePath)) {
            continue;
        }

        include_once $filePath;
        return;
    }
});

if(!defined('VS_INSTALL') && VSRequest::isPost()) {
    if(empty(VSRequest::post()) && empty(VSRequest::files())) VSRedirect::to(VSRequest::referrer());
}

require_once VS_LIBS_PATH . 'System' . DS . 'VSSystem' . PHP_EXT;
// PHP version checking
$currentPHPVersion = VSVersion::create(PHP_VERSION);

$requiredVersion = '7.3';
$comparePHPVersion = VSVersion::create($requiredVersion);
if ($currentPHPVersion->isEarlier($comparePHPVersion)) {
    header('Content-Type: text/html; charset=utf-8');
    echo 'Host đang sử dụng phiên bản PHP không tương thích, vui lòng nâng cấp lên phiên bản PHP từ '.$requiredVersion.' trở lên.</br>';
    echo 'Please update PHP version '.$requiredVersion.' or later to run VCMS.';
    exit;
}

VSSystem::init();
