<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

//Define CMS
define('VS_VCMS', true);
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
<<<<<<< HEAD
$moduleName = VSRequest::vs(0);
=======
$moduleName  = VSRequest::vs(0);

>>>>>>> 95eb6c1455c96251fedb2c30f74f1b0be21fb820
if (!VSModule::publicCheck($moduleName) && !empty($moduleName)) {
    // If requested module is not valid for public
    // Check if module is virtual
    if (VSVirtual::getInstance()->publicCheck($moduleName)) {
        $controllerName = "VSVirtualPublicController";
        $actionName     = $moduleName;
    } else {
        // Should be page not found
        echo "Page not found!";
        exit();
    }
}
VSController::getInstance()->load($controllerName, $actionName);
