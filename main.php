<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

// Xac dinh thu muc goc cua site
define('VS_ROOT_PATH', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __file__), PATHINFO_DIRNAME));
//Bien DIRECTORY_SEPARATOR
define('DS', DIRECTORY_SEPARATOR);
//Ten thu muc luu cau hinh
define('VS_CONFIG_PATH', VS_ROOT_PATH . DS . 'config');
// Ket noi voi cac file constants, config
require VS_CONFIG_PATH . DS . 'constants.php';
//Kiem tra
if (!defined('VS_VCMS') and !defined('VS_ADMIN')) {
    Header('Location: index.php');
    exit();
}
// Autoload cac file class
spl_autoload_register(function ($className) {
    $load = false;
    //Kiem tra de load class thu vien
    if (empty($load)) {
        $path = array(
            VS_LIBS_PATH . DS . substr($className, 2) . DS . $className . '.php',
            VS_CORE_PATH . DS . $className . '.php',
        );
        foreach ($path as $value) {
            if (file_exists($value)) {
                include $value;
                $load = true;
                return;
            }
        }
    }
    //Kiem tra de load class module
    $arr = array('Controller', 'Model', 'View');
    foreach ($arr as $key => $value) {
        if (empty($load) && strpos($className, $value) !== false) {
            $length = strlen(substr($className, -strlen($value)));
            $moduleName = substr($className, 2, -$length);
            include VS_MODULES_PATH . DS . $moduleName . DS . $className . '.php';
            $load = true;
        }
    }
});
$debug           = new VSDebug();
$db              = new VSDatabase(VSConfig::getDatabase('host'), VSConfig::getDatabase('username'), VSConfig::getDatabase('password'), VSConfig::getDatabase('database'));
$model           = new VSModel();
$controller      = new VSController();
$adminController = new VSAdminController();
$adminModel      = new VSAdminModel();
$arr             = $adminModel::ArrayBuilder()->get();
foreach ($arr as $key => $value) {
    s($value);
}
$route = new VSRoute();
