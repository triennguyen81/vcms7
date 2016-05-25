<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

//Define CMS
define('VS_VCMS', true);
$startTime = microtime();
function td()
{
    global $startTime;
    echo ((microtime() - $startTime) * 1000);exit();
}
//Load main file
require 'main.php';
VSPath::getInstance()->check();

// Get controller & action
$controllerName = VSRequest::getInstance()->getControllerName();
$actionName     = VSRequest::getInstance()->getActionName();
// If null, set them to default controller & action
$controllerName = $controllerName ? $controllerName : 'VSFrontpagePublicController';
$actionName     = $actionName ? $actionName : 'home';

// Check admin login
$admin            = VSAdmin::getInstance();
$adminLoginStatus = $admin->authenticate();

// Check if module is installed
$moduleName = VSRequest::vs(0);
if (!VSModule::publicCheck($moduleName) && !empty($moduleName)) {
    // If requested module is not valid for public
    // Check if module is virtual
    if (VSVirtual::getInstance()->publicCheck($moduleName)) {
        $controllerName = "VSVirtualPublicController";
        $actionName     = $moduleName;
    } else {
        // Should be page not found
        VSController::getInstance()->error404();
        exit;
    }
}
//echo password_hash("zaracos123", PASSWORD_DEFAULT) . "\n";
//echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();
VSController::getInstance()->load($controllerName, $actionName);
