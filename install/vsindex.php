<?php
/**
 * Main routing of VCMS installer.
 * @category VCMS Installer
 * @package Install
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

// Define Admin & Install
define('VS_ADMIN', true);
define('VS_INSTALL', true);
// Load main file
require '../vsmain.php';
// If VCMS is already installed, redirect to home to prevent refresh data
if (file_exists('install.lock')) {
	VSRedirect::home();
}
define('VS_INSTALL_PATH', VS_ROOT_PATH . 'install' . DS);
define('INSTALL_URL', BASE_URL . 'install/vsindex.php?vs=');

require './VCMSInstallController.php';
// Load default action of controller
VCMSInstallController::getInstance()->start();
