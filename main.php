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
// Cai dat autoload file thu vien
spl_autoload_register(function ($className) {
    $load = false;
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
    //Kiem tra de load class thu vien
    if (empty($load)) {
        include VS_LIBS_PATH . DS . substr($className, 2) . DS . $className . '.php';
    }

});
$debug = new VSDebug();
$db    = new VSDatabase('localhost', 'root', '', 'vcms');
$db->connect();

/*$db     = new Mysqlidb('localhost', 'root', '', 'vcms');
$prefix = 'DB_PREFIX';
$db->setPrefix($prefix);
 *///d(MysqliDb::getInstance());exit;
$admin = new VSAdminController();
$model = new VSAdminModel();
$arr   = $model::ArrayBuilder()->get();
foreach ($arr as $key => $value) {
    d($value);
}
