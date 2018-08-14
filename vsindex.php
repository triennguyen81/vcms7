<?php
/**
 * Public application routing process.
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group.
 * @since 7.0
 */

// Define CMS public application constant
define('VS_VCMS', true);
// Load main file
require_once 'vsmain.php';
// Initialize event listener
VSEvent::init();
// Set sytem default timezone
$timeZone = VSSetting::s('global_default_time_zone', 'Asia/Ho_Chi_Minh');
VSDateTimeZone::setDefault($timeZone);
// Just for time debugging
$startTime = microtime();
function td()
{
    if(empty($_GET['test'])) return;

    global $startTime;
    echo ((microtime() - $startTime) * 1000);
    exit();
}

VSCookie::start();
// Redirection checking, we put checking here to save process & resource
VSPath::getInstance()->check();

// Log access
if (VSModule::checkInstall('Log') && VSSetting::s('log_count_visitors', 0)) {
    VSLog::getInstance()->logAccess();
}

// Get controller & action
$controllerName = VSRequest::getInstance()->getControllerName();
$actionName     = VSRequest::getInstance()->getActionName();
// If null, set them to default controller & action
// If null, set them to default controller & action
$defaultModule  = ucfirst(VSSetting::s('global_public_default_module', 'Frontpage'));
$defaultAction  = VSSetting::s('global_public_default_action', 'home');
$controllerName = $controllerName ? $controllerName : $defaultModule;
$actionName     = $actionName ? $actionName : $defaultAction;

// Check admin login
VSAdmin::getInstance()->authenticate();
$admin = VSAdmin::getInstance()->getAuthenticated();
if (VSSetting::s('global_site_maintenance_mode', 0) == 1
    && null === $admin && VSFile::exists('maintenance.php')) {
    include 'maintenance.php';
    exit();
}

// Check if module is installed
$moduleName = VSRequest::vs(0);
// If module name is not empty, check if it's installed
if (!empty($moduleName)) {
    if (!VSModule::publicCheck($moduleName)) {
        // If requested module is not valid for public
        // Check if module is virtual
        if (VSVirtual::publicCheck($moduleName)) {
            $controllerName = 'Virtual';
            $actionName     = $moduleName;
        } else {
            // Should be page not found
            VSControllerPublic::getInstance()->error404();
        }
    }
}

$cache = VSCache::getInstance();
$cache->load();
// Add this so the 404 won't do stupid process
VSController::getInstance()->load($controllerName, $actionName);
$cache->save();
