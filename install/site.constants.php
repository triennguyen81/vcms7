<?php
/**
 * Debuging flags
 */
define('TEMPLATE_DEBUG', true); // Template debug
define('DEBUG', true); // Kint debugging helper
define('DEBUG_BAR', true); // Enable tracy debug bar
define('DEBUG_TRACE', true); // Display trace of exception
define('ERROR_LOG', true); // Error logging of VSException
define('SQL_DEBUG', true); // SQL Debuging
define('CAPTCHA', false); // Display captcha when login admin
define('TRACY_USE_PHAR', true); // Enable tracy debug bar
define('VS_REST_URL', 'http://rest.vietsol.net/'); // Please do not change this value
define('VS_UPLOAD_PATH', VS_ROOT_PATH . 'uploads' . DS); // Upload path constant
define('VS_UPLOAD_URL', BASE_URL . 'uploads/'); // Upload url
define('VS_UPLOAD_FILE_PATH', VS_UPLOAD_PATH . 'files' . DS); // Upload files path constant
define('VS_UPLOAD_FILE_URL', VS_UPLOAD_URL . 'files/'); // Upload files url
