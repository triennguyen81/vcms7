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
$controllerName = VSRequest::getInstance()->getControllerName();
$actionName     = VSRequest::getInstance()->getActionName();

$controllerName = $controllerName ? $controllerName : 'VSAdminBackendController';
$actionName     = $actionName ? $actionName : 'index';
// echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();

// Check admin login
$adminModel       = VSModel::getInstance()->load('VSAdminModel');
$adminLoginStatus = $adminModel->authenticate();
$noLoginRequired  = array('login', 'postLogin', 'forgotpass', 'postExisted', 'postForgotpass', 'resetpass', 'postResetpass');
if ($adminLoginStatus === false && (!in_array($actionName, $noLoginRequired))) {
    VSSession::set('current_url', VSRequest::vs());
    VSRedirect::to('admin/login');
}

if ($adminLoginStatus === true) {
    $admin = $adminModel->getAuthenticatedAdmin();
    if (empty($admin)) {
        VSSession::set('current_url', VSRequest::vs());
        VSRedirect::to('admin/login');
    }

    if (is_null(VSSession::get('admin_language_id'))) {
        $languageId = $admin->isRoot() ? 0 : $admin->getLanguagesId();
        VSSession::set('admin_language_id', $languageId);
    }

    if (is_null(VSSession::get('content_language_code'))) {
        $languageCode = VSSettingBackend::s('global_public_lang', 'vi');
        VSSession::set('content_language_code', $languageCode);
    }

    // Check if module is installed
    $moduleModel = VSModel::getInstance()->load('VSModuleModel');
    $moduleName  = VSString::getModuleName($controllerName);
    if (!$moduleModel->checkInstall($moduleName)
        && $controllerName != 'VSAdminBackendController'
        && $controllerName != 'VSModuleBackendController') {
        VSControllerBackend::getInstance()->setErrors(sprintf(VSLanguageBackend::getInstance()->t('global_module_not_installed', "Module %s mà bạn gọi chưa được cài đặt, vui lòng tìm trong danh sách và cài đặt module này"), $moduleName));
        if ($admin->hasPermission('module/install')) {
            VSRedirect::to('module/install');
        } else {
            VSRedirect::to('admin');
        }

    }
    // Load admin menu
    if ($moduleModel->checkInstall('Adminmenu')) {
        $adminMenus = VSModel::getInstance()->load('VSAdminmenuModel')->getAll(true, true);
        VSView::getInstance()->addGlobal('MENU', $adminMenus);
    }

    $requestPath = VSRequest::getInstance()->vs();
    $requestPath = implode('/', $requestPath);
    if (!$admin->hasPermission($requestPath)) {
        $controllerName = "VSPermissionBackendController";
        $actionName     = "denied";
    }
}

// echo "Controller: " . $controllerName . " - Action: " . $actionName;exit();
VSController::getInstance()->load($controllerName, $actionName);
