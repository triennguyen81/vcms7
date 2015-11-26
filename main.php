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
    $arr = array('Controller', 'Model', 'View');
    foreach ($arr as $key => $value) {
        if (strpos($className, $value) !== false) {

        }
    }
    include VS_LIBS_PATH . DS . substr($className, 2) . DS . $className . '.php';
});
$db = new VSDatabase();
