<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

//Define Admin
define('VS_ADMIN', true);
//Load file main
require 'main.php';
//Backend
//VSModel::getInstance()->load('VSSettingModel', null, 'init');
// Load admin menu
$moduleModel = VSModel::getInstance()->load('VSModuleModel');
if ($moduleModel->isInstalled('Adminmenu')) {
    $adminMenus = VSModel::getInstance()->load('VSAdminmenuModel')->getAll(true, true);
    VSView::getInstance()->addGlobal('MENU', $adminMenus);
}

$controllerName = VSRequest::getInstance()->getControllerName();
$actionName     = VSRequest::getInstance()->getActionName();

$controllerName = $controllerName ? $controllerName : 'VSAdminBackendController';
$actionName     = $actionName ? $actionName : 'index';
//echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();

// Check if module is installed
$moduleName = VSString::getModuleName($controllerName);
if (!$moduleModel->isInstalled($moduleName)
    && $controllerName != 'VSAdminBackendController'
    && $controllerName != 'VSModuleBackendController') {
    VSControllerBackend::getInstance()->setErrors(sprintf(VSLanguageBackend::getInstance()->t('global_module_not_installed', "Module %s mà bạn gọi chưa được cài đặt, vui lòng tìm trong danh sách và cài đặt module này"), $moduleName));
    VSRedirect::to('module/install');
}

// Check admin login
$adminModel = VSModel::getInstance()->load('VSAdminModel');
if ($adminModel->authenticate() == false && ($actionName != 'postLogin') && (!in_array($actionName, array('postLogin', 'forgotpass', 'postExisted', 'postForgotpass', 'resetpass', 'postResetpass')))) {
    VSSession::set('current_url', VSRequest::vs());
    $controllerName = 'VSAdminBackendController';
    $actionName     = 'login';
}
//echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();
VSController::getInstance()->load($controllerName, $actionName);
