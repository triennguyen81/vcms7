<?php
/**
 * Admin index file.
 * Control Admin application.
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group.
 * @since 7.0
 */

// Define admin application constant
define('VS_ADMIN', true);
// Load main
require_once 'vsmain.php';

// Initialize event listener
VSEvent::init();
// Set sytem default timezone
$timeZone = VSSetting::s('global_default_time_zone', 'Asia/Ho_Chi_Minh');
VSDateTimeZone::setDefault($timeZone);
// Get controller & action
$controllerName = VSRequest::getInstance()->getControllerName();
$actionName     = VSRequest::getInstance()->getActionName();

// If null, set them to default controller & action
$defaultModule = ucfirst(VSSetting::s('admin_default_module', 'Frontpage'));
$defaultAction = VSSetting::s('admin_default_action', 'index');
// Identify controller and action
$controllerName = $controllerName ? $controllerName : $defaultModule;
$actionName     = $actionName ? $actionName : $defaultAction;

// Check admin login
$admin            = VSAdmin::getInstance();
$adminLoginStatus = $admin->authenticate();
// if(empty(VSRequest::get('vs'))) ddd('here');
// If admin does not logged in or session is invalid, redirect to the login page
$noLoginRequired = array('captcha', 'login', 'postLogin', 'forgotpassword', 'postExisted', 'postForgotpassword', 'resetpassword', 'postChangepassword');
if ($adminLoginStatus === false && !in_array($actionName, $noLoginRequired)) {
    VSSession::set('current_url', VSRequest::vs());
    VSRedirect::to('admin/login');
}

if ($adminLoginStatus === true) {
    $loggedAdmin = $admin->getAuthenticated();
    // If admin object is null, also redirect to login page
    if (empty($loggedAdmin)) {
        VSSession::set('current_url', VSRequest::vs());
        VSRedirect::to('admin/login');
    }
    // If admin is root, just init with default language
    if (is_null(VSSession::get('admin_language_id'))) {
        $languageId = $loggedAdmin->isRoot() ? 0 : $loggedAdmin->getLanguagesId();
        VSSession::set('admin_language_id', $languageId);
    }
    // Initalize content language
    if (is_null(VSSession::get('content_language_code'))) {
        $languageCode = VSSetting::s('global_language_default_public', 'vi');
        VSSession::set('content_language_code', $languageCode);
    }

    if ($loggedAdmin->getId() > 0 && $loggedAdmin->getForceChangePassword() == 1
        && $controllerName != 'Admin' && $actionName != 'forceChangePassword') {
        VSRedirect::to('admin/forcechangepassword');
    }

    // Check if module is installed
    $moduleName = VSRequest::vs(0);
    if (!VSModule::getInstance()->checkInstall($moduleName)
        && $controllerName != $defaultModule
        && $controllerName != 'Module') {
        // If requested module is not installed
        // Check if module is virtual
        if (VSVirtual::getInstance()->hasModule($moduleName)) {
            $controllerName = "Virtual";
            $actionName     = $moduleName;
        } else {
            VSAlert::setError(sprintf(VSLanguageBackend::getInstance()->t('global_module_not_installed', "Module %s mà bạn gọi chưa được cài đặt, vui lòng tìm trong danh sách và cài đặt module này"), $moduleName));
            if ($loggedAdmin->hasPermission('module/install')) {
                VSRedirect::to('module/install');
            } else {
                VSRedirect::to('admin');
            }
        }
    }

    $requestPath = VSRequest::getInstance()->vs();
    if (!$loggedAdmin->hasPermission($requestPath)) {
        $controllerName = "Permission";
        $actionName     = "denied";
    }
}
// Some system setting
if(!empty(VSSetting::s('system_admin_memory_limit', 0))) {
    VSSystem::setMemoryLimit(VSSetting::s('system_admin_memory_limit', 0));
}

if(!empty(VSSetting::s('system_admin_post_max_size', 0))) {
    VSSystem::iniSet('post_max_size', VSSetting::s('system_admin_post_max_size', 0));
}

VSController::getInstance()->load($controllerName, $actionName);
