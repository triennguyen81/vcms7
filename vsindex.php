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
//Public
$controllerName = VSRequest::getInstance()->getControllerName();
$actionName     = VSRequest::getInstance()->getActionName();

$controllerName = $controllerName ? $controllerName : 'VSFrontpagePublicController';
$actionName     = $actionName ? $actionName : 'home';
//echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();
VSController::getInstance()->load($controllerName, $actionName);
