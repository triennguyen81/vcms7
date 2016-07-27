<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

// Define CMS public application constant
define('VS_VCMS', true);
// Just for time debugging
$startTime = microtime();
function td()
{
    global $startTime;
    echo ((microtime() - $startTime) * 1000);exit();
}

// Load main file
require 'main.php';
// Redirection checking, we put checking here to save process & resource
VSPath::getInstance()->check();

// Log access
if (VSModule::checkInstall('Log')) {
    VSLog::getInstance()->logAccess();
}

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
// If module name is not empty, check if it's installed
if(!empty($moduleName)) {
    if (!VSModule::publicCheck($moduleName)) {
        // If requested module is not valid for public
        // Check if module is virtual
        if (VSVirtual::getInstance()->publicCheck($moduleName)) {
            $controllerName = "VSVirtualPublicController";
            $actionName     = $moduleName;
        } else {
            // Should be page not found
            VSControllerPublic::getInstance()->error404();
        }
    }
}
// Add this so the 404 won't do stupid process
VSController::getInstance()->init();
VSController::getInstance()->load($controllerName, $actionName);
