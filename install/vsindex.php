<?php
/**
 * @Project VCMS
 * @CreatedDate 2015-11
 */

//Define Admin & Install
define('VS_ADMIN', true);
define('VS_INSTALL', true);
//Load main file
require '../main.php';
// If VCMS is already installed, redirect to home to prevent refresh data
if(file_exists('install.lock')) VSRedirect::home();

define('VS_INSTALL_PATH',VS_ROOT_PATH.'install'.DS);
define('INSTALL_URL',BASE_URL.'install/vsindex.php?vs=');

require './VCMSInstallController.php';
//Backend
VCMSInstallController::getInstance()->start();
