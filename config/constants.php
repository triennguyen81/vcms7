<?php
/**
 * File constants
 */

define('VERSION', '7.0');
//VietSol prefix
define('VS', 'VS');
define('DEBUG_BAR', true);
define('ERROR_LOG', false);
define('SQL_DEBUG', true);
define('TEMPLATE_DEBUG', true);
//PHP extension constant
define('PHP_EXT', '.php');
//Ini extension constant
define('INI_EXT', '.ini');
//Json extension constant
define('JSON_EXT', '.json');
//View extension constant
define('VIEW_EXT', '.tpl');
//Email template extension constant
define('EMAIL_TPL_EXT', '.html');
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
//Frontend constant
define('FRONTEND', 'Public');
//Backend constant
define('BACKEND', 'Backend');
//Install constant
define('INSTALL', 'Install');
// Permission type
define('PERMISSION_TYPE', 'Allow');
//Get constant
define('GET', 'GET');
//Post constant
define('POST', 'POST');
//Default Admin Action
define('DEFAULT_ADMIN_ACTION', 'index');
// Image thumbnails
define('IMAGE_THUMBS', 'thumbs');
//Base Public
define('BASE_INDEX', 'vsindex.php');
//Base Admin
define('BASE_ADMIN', 'vsadmin.php');

//Localhost url
if (defined('VS_INSTALL')) {
    define('LOCAL_URL', str_replace('install/' . BASE_INDEX, '', $_SERVER['SCRIPT_NAME']));
} else {
    define('LOCAL_URL', (defined('VS_ADMIN') ? str_replace(BASE_ADMIN, '', $_SERVER['SCRIPT_NAME']) : str_replace(BASE_INDEX, '', $_SERVER['SCRIPT_NAME'])));
}

//Base URL
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . LOCAL_URL);
//VS URI
define('VS_URI', '?vs=');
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
define('VS_THEMES_CACHE_PATH', VS_CACHE_PATH . 'themes' . DS);
define('VS_ADMIN_CACHE_PATH', VS_THEMES_CACHE_PATH . 'admin' . DS);
//View Settings path constant
define('VS_SETTINGS_CACHE_PATH', VS_CACHE_PATH . 'settings' . DS);
//Theme path constant
define('VS_THEME_PATH', VS_ROOT_PATH . 'themes' . DS);
//Admin theme path constant
define('VS_ADMIN_THEME_PATH', VS_THEME_PATH . 'admin' . DS);
//Vendor theme path constant
define('VS_VENDOR_THEME_PATH', VS_THEME_PATH . 'vendor' . DS);
//Upload path constant
define('VS_UPLOAD_PATH', VS_ROOT_PATH . 'uploads' . DS);
//Upload url
define('VS_UPLOAD_URL', BASE_URL . 'uploads/');
//Upload files path constant
define('VS_UPLOAD_FILES_PATH', VS_UPLOAD_PATH . 'files' . DS);
//Upload files url
define('VS_UPLOAD_FILES_URL', VS_UPLOAD_URL . 'files/');
//Please do not change this value
define('VS_REST_URL', 'http://rest.vietsol.net/');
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
