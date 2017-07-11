<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

// Define CMS public application constant
define('VS_ADMIN', true);

// Load main file
require_once 'vsmain.php';

try {
    // Check maintenance mode is enabled
    if(VSSetting::s('global_site_maintenance_mode', 0) == 1
    && null === $admin && VSFile::exists('maintenance.php')) {
        throw new VSException('System is under maintenance. Please check again later.');
    }

    // Check if crontask module is installed.
    if(!VSModule::checkInstall('Crontask')) {
        throw new VSException('Crontask module is not installed');
    }
    // Check action path and key
    $path = VSRequest::vs();
    $key = VSRequest::get('k');
    if(empty($path) || empty($key)) {
        throw new VSException('Bad request: action path or key is empty');
    }

    $modelCron = VSModel::getInstance()->load("Crontask");
    $crontask = $modelCron->authorize($path, $key);

    // Get controller & action
    $controllerName = VSRequest::getInstance()->getControllerName();
    $actionName     = VSRequest::getInstance()->getActionName();

    // Check if module is installed
    $moduleName = VSRequest::vs(0);
    if (!VSModule::getInstance()->checkInstall($moduleName)) {
        // If requested module is not installed
        // Check if module is virtual
        if (!VSVirtual::getInstance()->hasModule($moduleName)) {
            die("Cron tasks error: Action not found or module is not installed.");
        }
    }

    // Add this so the 404 won't do stupid process
    VSController::getInstance()->load($controllerName, $actionName);
}
catch(VSException $e) {
    die($e->message());
}
