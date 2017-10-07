<?php
/**
 * Constants file.
 * This file for define all custom constant of VCMS.
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2017 VCMS Group.
 * @since 7.0
 */

define('VERSION', '7.5');
// VS prefix
define('VS', 'VS');
/**
 * Debuging flags
 */
define('DEBUG', true); // Kint debugging helper
define('DEBUG_BAR', true); // Enable tracy debug bar
define('ERROR_LOG', true); // Error logging of VSException
define('SQL_DEBUG', true); // SQL Debuging
define('TEMPLATE_DEBUG', true); // Template debug
define('DEBUG_TRACE', true); // Display trace of exception
define('CAPTCHA', false); // Display trace of exception
// PHP extension constant
define('PHP_EXT', '.php');
// Ini extension constant
define('INI_EXT', '.ini');
// Json extension constant
define('JSON_EXT', '.json');
// View extension constant
define('VIEW_EXT', '.tpl');
// Data table prefix
define('TABLE_PREFIX', 'vcms_');
/**
 * VCMS MVC constant naming.
 */
define('MODEL', 'Model'); // Model constant
define('VIEW', 'View'); // View constant
define('CONTROLLER', 'Controller'); // Controller constant
define('ENTITY', 'Entity'); // Entity constant
/**
 * Application type class constant
 */
define('FRONTEND', 'Public'); // Frontend class constant
define('BACKEND', 'Backend'); // Backend class name constant
define('INSTALL', 'Install'); //Install constant
/**
 * Permission type.
 *  + Allow: Default permission is allow. If permission has not been setup, then it's allow.
 *  + Disallow: Default permission is disallow. If permission has not been setup, then cannot access.
 */
define('PERMISSION_TYPE', 'Allow');
// Get constant
define('GET', 'GET');
// Post constant
define('POST', 'POST');
// Default Admin Action
define('DEFAULT_ADMIN_ACTION', 'index');
// Image thumbnails
define('IMAGE_THUMBS', 'thumbs');
// Base Public
define('BASE_INDEX', 'vsindex.php');
// Base Admin
define('BASE_ADMIN', 'vsadmin.php');

// Localhost url
if (defined('VS_INSTALL')) {
    define('LOCAL_URL', str_replace('install/' . BASE_INDEX, '', $_SERVER['SCRIPT_NAME']));
} else {
    define('LOCAL_URL', (defined('VS_ADMIN') ? str_replace(BASE_ADMIN, '', $_SERVER['SCRIPT_NAME']) : str_replace(BASE_INDEX, '', $_SERVER['SCRIPT_NAME'])));
}

define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . LOCAL_URL); // Base URL
define('VS_URI', '?vs='); // VS URI
/**
 * Flag to disable public application.
 * This flag will be used in case admin application interact with public application functions.
 * @var boolean
 */
define('VS_DISBALE_PUBLIC', false);
define('BASE_ADMIN_URL', BASE_URL . BASE_ADMIN); // Base Admin Url
define('VS_VENDOR_PATH', VS_ROOT_PATH . 'vendor' . DS); // Vendor path constant
define('VS_LIBS_PATH', VS_ROOT_PATH . 'libraries' . DS); // VCMS Library path
define('VS_MODULES_PATH', VS_ROOT_PATH . 'modules' . DS); // Module path constant
define('VS_CORE_PATH', VS_MODULES_PATH . 'cores' . DS); // Core path constant
define('VS_EXTEND_PATH', VS_MODULES_PATH . 'extends' . DS); // Extend path constant
define('VS_LOGS_PATH', VS_ROOT_PATH . 'logs' . DS); // Log path constant
define('VS_LANG_PATH', VS_ROOT_PATH . 'languages' . DS); // Language path constant
define('VS_CACHE_PATH', VS_ROOT_PATH . 'cache' . DS); // Cache path constant
define('VS_THEMES_CACHE_PATH', VS_CACHE_PATH . 'themes' . DS); // View Cache path constant
define('VS_ADMIN_CACHE_PATH', VS_THEMES_CACHE_PATH . 'admin' . DS); // Admin cache path
define('VS_THEME_PATH', VS_ROOT_PATH . 'themes' . DS); // Theme path constant
define('VS_ADMIN_THEME_PATH', VS_THEME_PATH . 'admin' . DS); // Admin theme path constant
define('VS_GLOBAL_THEME_URL', BASE_URL . 'themes/global/'); // Global theme url
define('VS_GLOBAL_THEME_IMG_URL', VS_GLOBAL_THEME_URL . 'img/'); // Global theme assets img url
define('VS_GLOBAL_THEME_CSS_URL', VS_GLOBAL_THEME_URL . 'css/'); // Global theme assets css url
define('VS_GLOBAL_THEME_JS_URL', VS_GLOBAL_THEME_URL . 'js/'); // Global theme assets js url
define('VS_NO_IMG_AVAILABLE', VS_GLOBAL_THEME_IMG_URL . 'no-image-available.gif');
define('VS_VENDOR_THEME_PATH', VS_THEME_PATH . 'vendor' . DS); // Vendor theme path constant
define('VS_UPLOAD_PATH', VS_ROOT_PATH . 'uploads' . DS); // Upload path constant
define('VS_UPLOAD_URL', BASE_URL . 'uploads/'); // Upload url
define('VS_UPLOAD_FILE_PATH', VS_UPLOAD_PATH . 'files' . DS); // Upload files path constant
define('VS_UPLOAD_FILE_URL', VS_UPLOAD_URL . 'files/'); // Upload files url
define('VS_REST_URL', 'http://rest.vietsol.net/'); // Please do not change this value
