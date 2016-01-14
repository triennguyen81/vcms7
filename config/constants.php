<?php
/**
 * File constants, cau hinh
 */

//VietSol prefix
define('VS', 'VS');
//PHP extension constant
define('PHP_EXT', '.php');
//Ini extension constant
define('INI_EXT', '.ini');
//Json extension constant
define('JSON_EXT', '.json');
//View extension constant
define('VIEW_EXT', '.tpl');
//Devide constant
define('SLASH', '/');
//Table prefix
define('TABLE_PREFIX', 'vcms_');
//Controller constant
define('CONTROLLER', 'Controller');
//Model constant
define('MODEL', 'Model');
//Entity constant
define('ENTITY', 'Entity');
//View constant
define('VIEW', 'View');
//Module Classes
define('MODULE_CLASSES', json_encode(array(CONTROLLER, MODEL, ENTITY, VIEW)));
//Public constant
define('PUBLIC', 'Public');
//Backend constant
define('BACKEND', 'Backend');
//Get constant
define('GET', 'GET');
//Post constant
define('POST', 'POST');
//Default Admin Action
define('DEFAULT_ADMIN_ACTION', 'index');
//Local dir
define('LOCAL_DIR', 'vietsol/vcms/');
//Base URL
define('BASE_URL', 'http://' . $_SERVER['SERVER_NAME'] . '/' . LOCAL_DIR);
//Base Admin
define('BASE_ADMIN', 'vsadmin.php');
//Core Modules
define('CORE_MODULES', json_encode(array('Admin', 'Adminmenu', 'Setting')));
//Base Admin Url
define('BASE_ADMIN_URL', BASE_URL . BASE_ADMIN);
//Vendor path constant
define('VS_VENDOR_PATH', VS_ROOT_PATH . 'vendor' . DS);
//CMS path constant
define('VS_LIBS_PATH', VS_ROOT_PATH . 'libraries' . DS);
//Module path constant
define('VS_MODULES_PATH', VS_ROOT_PATH . 'modules' . DS);
//Core path constant
define('VS_CORE_PATH', VS_MODULES_PATH . 'cores' . DS);
//Extend path constant
define('VS_EXTEND_PATH', VS_MODULES_PATH . 'extends' . DS);
//Log path constant
define('VS_LOGS_PATH', VS_ROOT_PATH . 'logs' . DS);
//Language path constant
define('VS_LANG_PATH', VS_ROOT_PATH . 'languages' . DS);
//Cache path constant
define('VS_CACHE_PATH', VS_ROOT_PATH . 'cache' . DS);
//View Cache path constant
define('VS_VIEWS_CACHE_PATH', VS_CACHE_PATH . 'views' . DS);
//Theme path constant
define('VS_THEME_PATH', VS_ROOT_PATH . 'themes' . SLASH);
//Admin theme path constant
define('VS_ADMIN_THEME_PATH', VS_THEME_PATH . 'admin' . SLASH);
//Public theme path constant
define('VS_PUBLIC_THEME_PATH', VS_THEME_PATH . 'public' . SLASH);
//Vendor theme path constant
define('VS_VENDOR_THEME_PATH', VS_THEME_PATH . 'vendor' . SLASH);
//Please do not change this value
define('VS_REST_URL', 'http://rest.vietsol.net/');
//Config library file
define('CONFIG_LIBS_PATH', VS_VENDOR_PATH . 'Config_Lite' . DS . 'Config' . DS . 'Lite' . PHP_EXT);
//Debug library file
define('DEBUG_LIBS_PATH', VS_VENDOR_PATH . 'tracy' . DS . 'src' . DS . 'tracy' . PHP_EXT);
//Vardump library file
define('VARDUMP_LIBS_PATH', VS_VENDOR_PATH . 'kint' . DS . 'Kint.class' . PHP_EXT);
//Database driver library file
define('DB_DRIVER_PATH', VS_VENDOR_PATH . 'PDO_Class_Wrapper' . DS . 'class' . DS . 'class.pdowrapper' . PHP_EXT);
//ORM driver library file
define('ORM_DRIVER_PATH', VS_VENDOR_PATH . 'PDOx' . DS . 'src' . DS . 'pdox.class' . PHP_EXT);
//String library file
define('STRING_LIBS_PATH', VS_VENDOR_PATH . 'Stringy' . DS . 'src' . DS . 'StaticStringy' . PHP_EXT);
//Datetime library file
define('DATETIME_LIBS_PATH', VS_VENDOR_PATH . 'Carbon' . DS . 'src' . DS . 'Carbon' . DS . 'Carbon' . PHP_EXT);
//Validate library file
define('VALIDATE_LIBS_PATH', VS_VENDOR_PATH . 'GUMP' . DS . 'gump.class' . PHP_EXT);
//Utilities library file
define('UTILITIES_LIBS_PATH', VS_VENDOR_PATH . 'utilphp' . DS . 'src' . DS . 'utilphp' . DS . 'util' . PHP_EXT);
//Template engine library file
define('TEMPLATE_ENGINE_LIBS_PATH', VS_VENDOR_PATH . 'Twig' . DS . 'lib' . DS . 'Twig' . DS . 'Autoloader' . PHP_EXT);
//Curl library file
define('CURL_LIBS_PATH', VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'Curl' . PHP_EXT);
define('MULTI_CURL_LIBS_PATH', VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'MultiCurl' . PHP_EXT);
define('CI_ARRAY_LIBS_PATH', VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'CaseInsensitiveArray' . PHP_EXT);
define('REQUEST_LIBS_PATH', VS_VENDOR_PATH . 'Requests' . DS . 'library' . DS . 'Requests' . PHP_EXT);
//FCRUD library file
define('FRUD_LIBS_PATH', VS_VENDOR_PATH . 'fcrud' . DS . 'fcrud' . DS . 'fcrud-class' . PHP_EXT);
//Error log
/*
 * E_ALL - All errors and warnings (doesn't include E_STRICT) E_ERROR - fatal run-time errors E_WARNING - run-time warnings (non-fatal errors) E_PARSE - compile-time parse errors E_NOTICE - run-time notices (these are warnings which often result from a bug in your code, but it's possible that it was intentional (e.g., using an uninitialized variable and relying on the fact it's automatically initialized to an empty string) E_STRICT            - run-time notices, enable to have PHP suggest changes to your code which will ensure the best interoperability and forward compatibility of your code E_CORE_ERROR - fatal errors that occur during PHP's initial startup E_CORE_WARNING - warnings (non-fatal errors) that occur during PHP's initial startup E_COMPILE_ERROR - fatal compile-time errors E_COMPILE_WARNING - compile-time warnings (non-fatal errors) E_USER_ERROR - user-generated error message E_USER_WARNING - user-generated warning message E_USER_NOTICE - user-generated notice message Examples: -
 * Show all errors, except for notices and coding standards warnings error_reporting = E_ALL & ~E_NOTICE - Show all errors, except for notices error_reporting = E_ALL & ~E_NOTICE | E_STRICT - Show only errors error_reporting = E_COMPILE_ERROR|E_ERROR|E_CORE_ERROR
 */
define('VS_DISPLAY_ERRORS_LIST', E_ALL);
//Danh sach cac loi se hien thi
//define( 'VS_DISPLAY_ERRORS_LIST', 0); //tat thong bao loi
define('VS_LOG_ERRORS_LIST', E_ALL | E_STRICT);
//Danh sach cac loi se ghi log
define('VS_SEND_ERRORS_LIST', E_USER_ERROR);
