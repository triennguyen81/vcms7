<?php
/**
 * Class VSInstallController
 */

class VCMSInstallController
{
    private static $__instance = null;
    private $__pdo             = null;
    private $__version         = "8.0";
    private $__modules         = array();

    /**
     * GetInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function setMessage($msg = "")
    {
        if (empty($msg)) {
            return;
        }

        $storedMsgs = VSSessionFlash::get('message');
        if (empty($storedMsgs)) {
            $storedMsgs = array();
        }
        $storedMsgs[] = (string) $msg;

        VSSessionFlash::set('message', $storedMsgs);
    }

    public function setErrors($errorMsgs = null)
    {
        if (empty($errorMsgs)) {
            return;
        }

        $storedMsgs = VSSessionFlash::get('errors');
        if (empty($storedMsgs)) {
            $storedMsgs = array();
        }

        if (is_array($errorMsgs)) {
            $storedMsgs = array_merge($storedMsgs, $errorMsgs);
        } else {
            $storedMsgs[] = (string) $errorMsgs;
        }

        VSSessionFlash::set('errors', $storedMsgs);
    }

    public function __construct()
    {
        $this->request = VSRequest::getInstance();
        $this->session = VSSession::getInstance();
        $this->view    = VSView::getInstance($this, VS_INSTALL_PATH);

        $this->view->addGlobal('INSTALL_THEME_URL', BASE_URL . 'install/Themes/');
        $this->view->addGlobal('INSTALL_URL', INSTALL_URL);
        $this->view->addGlobal('VERSION', $this->__version);
    }

    public function start()
    {
        $installMenu = array(
            'index'    => 'Cấu hình chung',
            'database' => 'Thiết lập database',
            'module'   => 'Chọn module',
            'install'  => "Tiến hành cài đặt",
            'complete' => 'Hoàn tất',
        );

        $installSteps = array(
            'index'    => 1,
            'database' => 2,
            'module'   => 3,
            'install'  => 4,
            'complete' => 5,
        );

        $this->view->addGlobal('MENU', $installMenu);

        $action     = $this->getActionName();
        $mainAction = strtolower(str_replace('post', '', $action));
        if (!isset($installMenu[$mainAction])) {
            $action = 'index';
        }

        $this->view->addGlobal('action', $mainAction);
        $this->view->addGlobal('step', $installSteps[$mainAction]);

        $this->$action();
    }

    public function complete()
    {
        $adminUrl = VSSettingBackend::s('global_base_url') . BASE_ADMIN;

        $this->view->render('Themes/complete', array('admin_url' => $adminUrl));
    }

    private function __loadInstaller($className="") {
        if (empty($className)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not identify the entity to load: " . __LINE__);
        }

        $installerPath = VSString::getModulePath($className).$className.PHP_EXT;

        if (file_exists($installerPath)) {
            require_once $installerPath;
            $installer     = new $className;

            return $installer;
        }
    }

    private function __validateInstaller($moduleName = "")
    {
        if (empty($moduleName)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Module name must be specified to validate");
        }

        $installerClass  = $this->__getInstallerClass($moduleName);
        $moduleInstaller = $this->__loadInstaller($installerClass);

        if (!$moduleInstaller instanceof VSInstallerInterface) {
            $this->setErrors("Installer phải là class thừa kế VSIntallerInterface");
            return false;
        }

        // Check if this module is compatible to VCMS version
        if ($moduleInstaller->isCompatible() === false) {
            $this->setErrors(sprintf("Module %s không tương thích với version của VCMS", $moduleInstaller->getTitle()));
            return false;
        }

        if ($moduleInstaller->getClass() == 'Module') {
            $moduleInstaller->init();
            if (!$moduleInstaller->validateInstall()) {
                $this->setErrors("LỖI " . strtoupper($moduleName) . " INSTALLER:");
                $this->setErrors($moduleInstaller->getErrors());
                return false;
            }
            return $moduleInstaller;
        }

        // Checking dependencies
        $dependencies    = $moduleInstaller->getDependencies();
        $uninstalledDeps = array();
        foreach ($dependencies as $dependency) {
            if (!isset($this->__modules[$dependency])) {
                $uninstalledDeps[] = $dependency;
            }

        }

        if (count($uninstalledDeps) > 0) {
            $this->setErrors(sprintf("Module %s cần được cài đặt trước khi install %s", implode(", ", $uninstalledDeps), $moduleInstaller->getTitle()));
            return false;
        }

        // Init for installation
        $moduleInstaller->init();

        if (!$moduleInstaller->validateInstall()) {
            $this->setErrors("LỖI " . strtoupper($moduleName) . " INSTALLER:");
            $this->setErrors($moduleInstaller->getErrors());
            return false;
        }

        return $moduleInstaller;
    }

    private function __createTableSchema($installer)
    {
        $installer->start();
        if (!$installer->install()) {
            $installer->back();
            $this->setErrors($installer->getErrors());
            $this->redirect('install');
            return false;
        }

        if (method_exists($installer, 'createData')) {
            try {
                $installer->createData();
            } catch (Exception $e) {
                $installer->back();
                $this->setErrors($e->getMessage());
                $this->redirect('install');
                return false;
            }
        }

        $installer->end();
        $this->setMessage("Tạo schema và data cho module " . $installer->getClass() . " thành công...");
        $installer = null;
    }

    public function registerModule()
    {
        try {

            $checkedModules = $this->session->get('checked_modules');
            $moduleModel    = VSModel::getInstance()->load('VSModuleModel');
            foreach ($checkedModules as $moduleName) {
                $moduleModel->install($moduleName);

                $this->setMessage($result['msg']);
            }

            // Creating admin user
            $adminData = array(
                'admin_email'      => $this->session->get('admin_email'),
                'admin_password'   => $this->session->get('admin_password'),
                'admin_first_name' => 'Admin',
                'admin_status'     => '1',
            );
            $adminModel = VSModel::getInstance()->load('VSAdminModel');

            $adminModel->insertAdmin($adminData);

            $this->setMessage('Tạo tài khoản admin thành công...');

            $this->view->render('Themes/install', array('next' => 'complete'));
        } catch (VSException $e) {
            $this->setErrors($result['msg']);
            $this->redirect('install/registermodule');
        }
    }

    public function setting()
    {
        $webName    = $this->session->get('website_name');
        $webAddress = $this->session->get('website_address');

        VSSettingBackend::s('global_vcms_key', 'smtp');
        VSSettingBackend::s('global_website_name', $webName);
        VSSettingBackend::s('global_base_url', $webAddress);
        VSSettingBackend::s('global_admin_lang', 'vi');
        VSSettingBackend::s('global_public_lang', 'vi');
        VSSettingBackend::s('global_public_email_driver', 'smtp');
        VSSettingBackend::s('global_public_email_host', 'smtp.gmail.com');
        VSSettingBackend::s('global_public_email_port', '587');
        VSSettingBackend::s('global_public_email_from_address', 'cms@vietsol.net');
        VSSettingBackend::s('global_public_email_from_name', 'Admin');
        VSSettingBackend::s('global_public_email_encryption', 'tls');
        VSSettingBackend::s('global_public_email_username', 'cms@vietsol.net');
        VSSettingBackend::s('global_public_email_password', 'csm@kt2015');
        VSSettingBackend::s('global_public_email_sendmail', '/usr/sbin/sendmail -bs');
        VSSettingBackend::s('global_public_email_pretend', 'false');
        $this->setMessage("Cài đặt setting thành công...");

        $this->view->render('Themes/install', array('next' => 'registermodule'));
    }

    public function install()
    {
        $installPart = $this->request->vs(1);

        if ($installPart == 'index') {
            $this->view->render('Themes/install', array('next' => 'setting'));
        } else {
            $this->$installPart();
        }

    }

    public function postModule()
    {
        $coreModules    = $this->__getCores();
        $checkedModules = $this->request->post('modules');
        $this->session->set('checked_modules', $checkedModules);

        // Check if all core modules have been checked
        $intersectCores = array_intersect($coreModules, $checkedModules);
        if (count($intersectCores) != count($coreModules)) {
            $diffCores = array_diff($coreModules, $intersectCores);
            $this->setErrors("NHỮNG MODULE SAU BẮT BUỘC PHẢI ĐƯỢC CHỌN ĐỂ TIẾN HÀNH CÀI ĐẶT");
            $this->setErrors(implode(", ", $diffCores));
            $this->redirect('module');
            return;
        }

        // First validate some necessary modules
        $validCore = true;
        $coreInstaller = array();
        foreach ($coreModules as $moduleName) {
            $result = $this->__validateInstaller($moduleName);
            if ($result === false) {
                $validCore = false;
            } else {
                $this->__modules[$moduleName] = $result;
                $coreInstaller[$moduleName] = $result;
            }
        }

        if ($validCore === false) {
            $this->redirect('module');
            return;
        }

        // No neccessary core invalid? Start installing
        // Installing all schema first
        foreach ($coreModules as $moduleName) {
            $result = $this->__createTableSchema($coreInstaller[$moduleName]);
            if ($result === false) {
                $this->redirect('install');
                return;
            }
        }

        $this->redirect('install');
    }

    private function __getInstallerClass($moduleName = "")
    {
        return VS . ucfirst($moduleName) . INSTALL;
    }

    private function __getCores()
    {
        $moduleJsonPath = VS_CONFIG_PATH . 'constants' . JSON_EXT;
        $coreModules    = VSJson::decode($moduleJsonPath)['modules_cores'];

        return $coreModules;
    }

    public function module()
    {
        // Getting core modules
        $coreModules = $this->__getCores();

        // Checking installers of core modules
        $coreValid = true;
        $nextStep  = true;
        $modules   = array();

        $installer = VSInstaller::getInstance();

        $noInstaller = array();
        foreach ($coreModules as $moduleName) {
            $path           = VSString::getModulePath($moduleName);
            $installerClass = $this->__getInstallerClass($moduleName);
            $installerPath  = $path . $installerClass . PHP_EXT;

            if (!file_exists($installerPath)) {
                $coreValid     = false;
                $noInstaller[] = $moduleName;
            } else {
                $modules[] = $installer->load($installerClass);
            }
        }

        if ($coreValid === false) {
            $nextStep = false;
            $this->setErrors("MODULE CORE HOẶC INSTALLER SAU KHÔNG TỒN TẠI:");
            $this->setErrors(implode(", ", $noInstaller));
            $this->setErrors("Vui lòng kiểm tra lại để tiến hành bước tiếp theo hoặc liên hệ nhà phát triển để khắc phục.");
        }

        // Getting extends modules
        $moduleDirs = VSDir::all(VS_EXTEND_PATH);
        foreach ($moduleDirs as $moduleName) {
            $path = VSString::getModulePath($moduleName);
            if ($moduleName == '.' || $moduleName == '..' || !is_dir($path)) {
                continue;
            }

            $installerClass = $this->__getInstallerClass($moduleName);
            $installerPath  = $path . $installerClass . PHP_EXT;
            if (file_exists($installerPath)) {
                $modules[] = $installer->load($installerClass);
            }

        }

        $this->view->render('themes/module', array('modules' => $modules, 'nextstep' => $nextStep));
    }

    private function __testConnection($host, $name, $user, $pass)
    {
        if (empty($host) || empty($name) || empty($user)) {
            throw new Exception("Các thông số kết nối database host, name, user cần được điền đầy đủ");
        }

        // try catch block start
        try {
            // use native pdo class and connect
            $this->__pdo = new PDO("mysql:host=$host; dbname=$name", $user, $pass, array(
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
            ));
            // set pdo error mode silent
            $this->__pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_SILENT);
            /** If you want to Show Class exceptions on Screen, Uncomment below code **/
            $this->__pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            /** Use this setting to force PDO to either always emulate prepared statements (if TRUE),
            or to try to use native prepared statements (if FALSE). **/
            $this->__pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, true);
            // set default pdo fetch mode as fetch assoc
            $this->__pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // get pdo error and pass on error method
            throw new Exception($e->getMessage());
        }

        return true;
    }

    public function postDatabase()
    {
        $dbbHost = $this->request->post('dbb_host');
        $dbbName = $this->request->post('dbb_name');
        $dbbUser = $this->request->post('dbb_user');
        $dbbPass = $this->request->post('dbb_pass');

        $dbpUser = $this->request->post('dbp_user');
        $dbpPass = $this->request->post('dbp_pass');

        $testDB = true;
        // Test database for backend
        try {
            $this->__testConnection($dbbHost, $dbbName, $dbbUser, $dbbPass);
        } catch (Exception $e) {
            $testDB = false;
            $this->setErrors("LỖI KẾT NỐI DATABASE BACKEND:");
            $this->setErrors($e->getMessage());
        }

        if (!empty($dbpUser) || !empty($dbpPass)) {
            // Test database for public
            try {
                $this->__testConnection($dbbHost, $dbbName, $dbpUser, $dbbPass);
            } catch (Exception $e) {
                $testDB = false;
                $this->setErrors("LỖI KẾT NỐI DATABASE PUBLIC:");
                $this->setErrors($e->getMessage());
            }
        }

        $this->session->set('dbb_host', $dbbHost);
        $this->session->set('dbb_name', $dbbName);
        $this->session->set('dbb_user', $dbbUser);
        $this->session->set('dbb_pass', $dbbPass);
        $this->session->set('dbp_user', $dbpUser);
        $this->session->set('dbp_pass', $dbpPass);

        if ($testDB === false) {
            $this->redirect('database');
            return;
        }

        // Database information validated
        $config = VSConfig::getInstance();
        $config->setDatabase('host', $dbbHost, 'backend');
        $config->setDatabase('database', $dbbName, 'backend');
        $config->setDatabase('username', $dbbUser, 'backend');
        $config->setDatabase('password', $dbbPass, 'backend');

        if (empty($dbpUser) && empty($dbpPass)) {
            $dbpUser = $dbbUser;
            $dbpPass = $dbbPass;
        }
        $config->setDatabase('host', $dbbHost, 'public');
        $config->setDatabase('database', $dbbName, 'public');
        $config->setDatabase('username', $dbpUser, 'public');
        $config->setDatabase('password', $dbpPass, 'public');

        $this->redirect('module');
    }

    public function database()
    {
        // Backend database
        $dbbHost = $this->session->get('dbb_host');
        $dbbName = $this->session->get('dbb_name');
        $dbbUser = $this->session->get('dbb_user');
        $dbbPass = $this->session->get('dbb_pass');
        // Check if data is in session
        if (!empty($dbbName)) {
            $data['dbb_name'] = $dbbName;
        }

        if (!empty($dbbUser)) {
            $data['dbb_user'] = $dbbUser;
        }

        if (!empty($dbbPass)) {
            $data['dbb_pass'] = $dbbPass;
        }

        // Public database
        $dbpUser = $this->session->get('dbp_user');
        $dbpPass = $this->session->get('dbp_pass');
        // Check if data is in session
        if (!empty($dbpUser)) {
            $data['dbp_user'] = $dbpUser;
        }

        if (!empty($dbpPass)) {
            $data['dbp_pass'] = $dbpPass;
        }

        if (empty($dbbHost)) {
            $dbbHost = 'localhost';
        }

        $data['dbb_host'] = $dbbHost;

        $this->view->render('themes/database', array('data' => $data));
    }

    public function postIndex()
    {
        $webName       = $this->request->post('website_name');
        $webAddress    = $this->request->post('website_address');
        $adminEmail    = $this->request->post('admin_email');
        $adminPassword = $this->request->post('admin_password');

        $valid = true;
        if (strlen($webName) < 3) {
            $valid = false;
            $this->setErrors("Tên website phải có tối thiểu 3 ký tự");
        }
        if (empty($webAddress)) {
            $valid = false;
            $this->setErrors("Bạn phải nhập vào địa chỉ website");
        }
        if (!filter_var($webAddress, FILTER_VALIDATE_URL)) {
            $valid = false;
            $this->setErrors("Địa chỉ website không hợp lệ");
        }
        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $valid = false;
            $this->setErrors("Địa chỉ email không hợp lệ");
        }

        // All valid? Just store to session for using later
        $this->session->set('website_name', $webName);
        $this->session->set('website_address', $webAddress);
        $this->session->set('admin_email', $adminEmail);
        $this->session->set('admin_password', $adminPassword);

        if ($valid === false) {
            $this->redirect();
        }

        $this->redirect('database');
    }

    public function index()
    {
        $webName       = $this->session->get('website_name');
        $adminEmail    = $this->session->get('admin_email');
        $adminPassword = $this->session->get('admin_password');

        if (!empty($webName)) {
            $data['website_name'] = $webName;
        }

        if (!empty($adminEmail)) {
            $data['admin_email'] = $adminEmail;
        }

        if (!empty($adminPassword)) {
            $data['admin_password'] = $adminPassword;
        }

        $webAddress = $this->session->get('website_address');

        if (empty($webAddress)) {
            $webAddress = 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['PHP_SELF'];
            $webAddress = str_replace('install/vsindex.php', '', $webAddress);
        }
        $data['website_address'] = $webAddress;

        $this->view->render('themes/index', array('data' => $data));
    }

    public function redirect($action = 'index')
    {
        header("location: " . INSTALL_URL . $action);
    }

    /**
     * GetActionName
     * @return string
     */
    public function getActionName()
    {
        $actionName = $this->request->vs(0);
        if (!empty($actionName)) {
            if ($this->request->method() == POST) {
                $actionName = 'post' . ucfirst($actionName);
            }
            //echo $actionName;exit;
            return $actionName;
        }
        return 'index';
    }
}
