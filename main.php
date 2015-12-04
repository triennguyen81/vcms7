<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

//Define root path folder
define('VS_ROOT_PATH', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __file__), PATHINFO_DIRNAME));
//Define DIRECTORY_SEPARATOR constant
define('DS', DIRECTORY_SEPARATOR);
//Define Config path folder
define('VS_CONFIG_PATH', VS_ROOT_PATH . DS . 'config');
//Load constants, config file
require VS_CONFIG_PATH . DS . 'constants.php';
//Check
if (!defined('VS_VCMS') and !defined('VS_ADMIN')) {
    Header('Location: index' . PHP_EXT);
    exit();
}
//Autoload files class
spl_autoload_register(function ($className) {
    $load = false;
    //Check to load library class
    if (empty($load)) {
        $path = array(
            VS_LIBS_PATH . DS . substr($className, 2) . DS . $className . PHP_EXT,
            VS_CORE_PATH . DS . $className . PHP_EXT,
        );
        foreach ($path as $value) {
            if (file_exists($value)) {
                include $value;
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
            include VS_MODULES_PATH . DS . $moduleName . DS . $className . PHP_EXT;
            $load = true;
        }
    }
});
$debug = new VSDebug();
