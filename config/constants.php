<?php
/**
 * File constants, cau hinh
 */

//Tien to VietSol
define('VS', 'VS');
//Tien to Database
define('TABLE_PREFIX', 'vcms_');
//Thu muc chua cac file thu vien cua vendor
define('VS_VENDOR_PATH', VS_ROOT_PATH . DS . 'vendor');
//Thu muc chua cac file thu vien cua VCMS
define('VS_LIBS_PATH', VS_ROOT_PATH . DS . 'libraries');
//Thu muc chua cac file core
define('VS_CORE_PATH', VS_ROOT_PATH . DS . 'core');
//Thu muc chua cac file module
define('VS_MODULES_PATH', VS_ROOT_PATH . DS . 'modules');
//Thu muc chua cac file log
define('VS_LOGS_PATH', VS_ROOT_PATH . DS . 'logs');
// Vui long khong thay doi gia tri nay
define('VS_REST_URL', 'http://rest.vietsol.net/');
//File thu vien cau hinh
define('CONFIG_LITE_PATH', VS_VENDOR_PATH . DS . 'Config_Lite' . DS . 'Config' . DS . 'Lite.php');
//File thu vien debug nette/tracy
define('NETTE_TRACY_PATH', VS_VENDOR_PATH . DS . 'tracy' . DS . 'src' . DS . 'tracy.php');
//File thu vien debug kint
define('KINT_PATH', VS_VENDOR_PATH . DS . 'kint' . DS . 'Kint.class.php');
//File thu vien database
define('MYSQL_PATH', VS_VENDOR_PATH . DS . 'MysqliDb' . DS . 'MysqliDb.php');
define('MYSQL_OBJECT_PATH', VS_VENDOR_PATH . DS . 'MysqliDb' . DS . 'dbObject.php');
define('MYSQL_PDO_PATH', VS_VENDOR_PATH . DS . 'PDO_Class_Wrapper' . DS . 'class' . DS . 'class.pdowrapper.php');
//File thu vien FCRUD
define('FRUD_PATH', VS_VENDOR_PATH . DS . 'fcrud' . DS . 'fcrud' . DS . 'fcrud-class.php');
//Hien thi, ghi loi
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
