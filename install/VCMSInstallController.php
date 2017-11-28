<?php
/**
 * Class VCMSInstallController
 * @category VCMS Installer
 * @package Install
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.0
 * Start: December 2015
 */

class VCMSInstallController
{
    private static $__instance = null;
    private $__pdo             = null;
    private $__modules         = array();
    private $__loadedInstaller = array();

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

    /**
     * Set a message to notify.
     * @param  string $msg - Message wanted to set.
     */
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

    // /**
    //  * Set error message to session.
    //  * @param  mixed $errorMsgs - array or string of message want to set.
    //  */
    // public function setErrors($errorMsgs = null)
    // {
    //     if (empty($errorMsgs)) {
    //         return;
    //     }
    //
    //     $storedMsgs = VSSessionFlash::get('errors');
    //     if (empty($storedMsgs)) {
    //         $storedMsgs = array();
    //     }
    //
    //     if (is_array($errorMsgs)) {
    //         $storedMsgs = array_merge($storedMsgs, $errorMsgs);
    //     } else {
    //         $storedMsgs[] = (string) addslashes($errorMsgs);
    //     }
    //
    //     VSSessionFlash::set('errors', $storedMsgs);
    // }

    public function __construct()
    {
        $this->request = VSRequest::getInstance();
        $this->session = VSSession::getInstance();
        $this->view    = VSView::getInstance($this, VS_INSTALL_PATH, VS_CACHE_PATH . "install");

        $this->view->addGlobal('INSTALL_THEME_URL', BASE_URL . 'install/Themes/');
        $this->view->addGlobal('INSTALL_URL', INSTALL_URL);
        $this->view->addGlobal('VERSION', VERSION);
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
        $adminUrl = VSSetting::s('global_base_url') . BASE_ADMIN;
        // Write install.lock to prevent refresh data by using install functions
        $resource = fopen('install.lock', 'w');
        fclose($resource);

        // Copy file contain constants follow every site
        $siteContants = 'site.constants.php';
        if (!VSFile::copy($siteContants, VS_CONFIG_PATH . $siteContants)) {
            VSAlert::setError('Create file site constants fail');
        }

        $this->view->render('Themes/complete', array('admin_url' => $adminUrl));
    }

    public function registerModule()
    {
        try {
            $coreModules    = VSModule::getCores();
            $checkedModules = $this->session->get('checked_modules');
            $extendModules  = array_diff($checkedModules, $coreModules);

            $moduleModel = VSModel::load('VSModuleModel');
            foreach ($extendModules as $moduleName) {
                $moduleModel->install($moduleName);
                VSAlert::setSuccess("Đăng ký module " . $moduleName . " thành công...");
            }

            // Creating admin user
            $adminData = array(
                'email'      => $this->session->get('admin_email'),
                'password'   => $this->session->get('admin_password'),
                'first_name' => 'Admin',
                'status'     => '1',
            );
            $adminModel = VSModel::load('VSAdminModel');

            $adminModel->add($adminData);

            VSAlert::setSuccess('Tạo tài khoản admin thành công...');

            $this->view->render('Themes/install', array('next' => 'complete'));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Themes/install');
        }
    }

    public function setting()
    {
        $webName    = $this->session->get('website_name');
        $webAddress = $this->session->get('website_address');

        VSSetting::s('global_website_name', $webName);
        VSSetting::s('global_base_url', $webAddress);

        VSAlert::setSuccess("Cài đặt setting thành công...");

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

    private function __loadInstaller($className = "")
    {
        if (empty($className)) {
            throw new Exception(__METHOD__ . " - Could not identify the entity to load: " . __LINE__);
        }

        if (isset($this->__loadedInstaller[$className])) {
            return $this->__loadedInstaller[$className];
        }

        $installerPath = VSModule::getPath($className) . $className . PHP_EXT;

        if (file_exists($installerPath)) {
            require_once $installerPath;
            $installer                           = new $className;
            $this->__loadedInstaller[$className] = $installer;

            return $installer;
        }
    }

    private function __validateInstaller($installer = null)
    {
        if (!$installer instanceof VSInstallerInterface) {
            VSAlert::setError("Installer phải là class thừa kế VSIntallerInterface");
            return false;
        }

        // Check if this module is compatible to VCMS version
        if ($installer->isCompatible() === false) {
            VSAlert::setError(sprintf("Module %s không tương thích với version của VCMS", $installer->getTitle()));
            return false;
        }

        // Init for installation
        $installer->init();

        if (!$installer->validateInstall()) {
            VSAlert::setError("LỖI " . $installer->getTitle() . " INSTALLER:");
            VSAlert::setError($installer->getErrors());
            return false;
        }

        return $installer;
    }

    private function __createTableSchema($installer)
    {
        $isError = false;
        $installer->start();
        if (!$installer->install()) {
            $installer->back();
            $errors = array_merge(array("MODULE BỊ LỖI: " . $installer->getClass()), $installer->getErrors());
            VSAlert::setError($errors);
            return false;
        }

        if (method_exists($installer, 'initData')) {
            try {
                $installer->initData();
            } catch (Exception $e) {
                $installer->back();
                $errors = array(
                    "MODULE BỊ LỖI: " . $installer->getClass(),
                    $e->getMessage(),
                );
                VSAlert::setError($errors);
                return false;
            }
        }

        $installer->end();
        VSAlert::setSuccess("Tạo schema và data cho module " . $installer->getClass() . " thành công...");
    }

    private function __addModuleDependencies($installer)
    {
        $dependencies = $installer->getDependencies();
        foreach ($dependencies as $moduleName) {
            if (isset($this->__modules[$moduleName])) {
                continue;
            }

            $dep = VSInstaller::getInstance()->load($moduleName);
            if ($dep->hasDependencies()) {
                $this->__addModuleDependencies($dep);
            }

            $this->__modules[$moduleName] = $dep;
        }
    }

    /**
     * Sort module list to priority to module has no dependencies first.
     * Modules with dependecies must be at position after modules it depend on.
     * @param  array $checkedModules - List of checked modules.
     */
    private function __sortModules($checkedModules = array())
    {
        foreach ($checkedModules as $moduleName) {
            $installer = VSInstaller::getInstance()->load($moduleName);
            if ($installer->hasDependencies()) {
                $this->__addModuleDependencies($installer);
            }

            $this->__modules[$moduleName] = $installer;
        }

        $this->session->set('checked_modules', array_keys($this->__modules));
    }

    private function __addMenus($installer)
    {
        // Creating menu for this module
        // Getting menu model
        $menuItems = $installer->getMenuItems();

        if (empty($menuItems)) {
            return;
        }
        // Do nothing

        $menuModel = VSModel::load('VSAdminmenuModel');

        $menuTitle = $menuItems['title'][0];
        $menuIcon  = 'fa-' . $menuItems['icon'][0];
        $menuPath  = $menuItems['path'][0];
        $menuOrder = $menuModel->getLastId() + 1;

        $menuData = array(
            'title'     => $menuTitle,
            'parent_id' => 0,
            'path'      => $menuPath,
            'icon'      => $menuIcon,
            'order'     => $menuOrder,
            'status'    => 1,
        );

        $menuId = $menuModel->add($menuData);
        if (!$menuId) {
            VSAlert::setError("Có lỗi xảy ra trong quá trình thêm menu");
            return false;
        }

        foreach (array_slice($menuItems['title'], 1) as $key => $title) {
            $menuData = array(
                'title'     => $title,
                'parent_id' => $menuId,
                'path'      => $menuItems['path'][$key + 1],
                'icon'      => 'fa-' . $menuItems['icon'][$key + 1],
                'order'     => ($key - 1),
                'status'    => 1,
            );

            if (!$menuModel->add($menuData)) {
                VSAlert::setError("Có lỗi xảy ra trong quá trình thêm menu item");
                return false;
            }
        }

        return true;
    }

    private function __registerModule($installer)
    {
        // Insert module data
        $moduleData = array(
            'modules_class'        => $installer->getClass(),
            'modules_parent_class' => $installer->getParentClass(),
            'modules_version'      => $installer->getVersion(),
        );

        $moduleModel = VSModel::load('VSModuleModel');
        $module      = $moduleModel->parseEntity($moduleData);

        $module->setTitle($installer->getTitle());
        $module->setDescription($installer->getDescription());
        $moduleId = $moduleModel->insertModule($module->getMappingData());

        if (empty($moduleId)) {
            VSAlert::setError("Có lỗi xảy ra trong quá trình insert module");
            $module->removeTitle();
            $module->removeDescription();
            return false;
        }

        return true;
    }

    private function __addModule($installer)
    {
        if ($this->__addMenus($installer) === false) {
            return false;
        }

        if ($this->__registerModule($installer) === false) {
            return false;
        }

        return true;
    }

    /**
     * Action called when user click next after choose module in list.
     */
    public function postModule()
    {
        // Getting core module and merge it with checked extend module
        $coreModules = VSModule::getCores();

        $checkedModules = $this->request->post('modules');
        // Make sure $checkModules is an array
        if (empty($checkedModules)) {
            $checkedModules = array();
        }

        $checkedModules = array_merge($coreModules, $checkedModules);

        // Sorting module to make dependencies valid
        $this->__sortModules($checkedModules);
        // Sorted testing
        // foreach($this->__modules as $module) {
        //     echo $module->getClass()." - Dependencies: ".implode(", ",$module->getDependencies())."<br />";
        // }
        // exit();

        // First validate some necessary modules, validate core first
        $validCore     = true;
        $coreInstaller = array();
        foreach ($this->__modules as $installer) {
            if (!$installer->isCore()) {
                continue;
            }

            $result = $this->__validateInstaller($installer);
            if ($result === false) {
                $validCore = false;
            } else {
                $coreInstaller[$installer->getClass()] = $result;
            }
        }

        if ($validCore === false) {
            $this->redirect('module');
        }

        // No neccessary core invalid? Start installing
        // Installing all schema first
        foreach ($coreInstaller as $installer) {
            $result = $this->__createTableSchema($installer);
            if ($result === false) {
                $this->redirect('module');
            }
        }

        foreach ($coreInstaller as $installer) {
            $result = $this->__addModule($installer);
            if ($result === false) {
                break;
            }
        }

        $this->redirect('install');
    }

    /**
     * Module action, listing core & extends module for users to choose to install.
     * Core modules must be checked to install.
     */
    public function module()
    {
        // Getting core modules
        $coreModules = VSModule::getCores();

        // Checking installers of core modules
        $coreValid = true;
        $nextStep  = true;
        $modules   = array();

        $installer = VSInstaller::getInstance();
        // Checking if core modules is valid and assign it to list
        $noInstaller = array();
        foreach ($coreModules as $moduleName) {
            $installerClass = $installer->parse($moduleName);
            $installerPath  = $installer->getPath($moduleName);

            if (!file_exists($installerPath)) {
                $coreValid     = false;
                $noInstaller[] = $moduleName;
            } else {
                $modules['core'][] = $installer->load($installerClass);
            }
        }

        if ($coreValid === false) {
            $nextStep = false;
            VSAlert::setError("MODULE CORE HOẶC INSTALLER SAU KHÔNG TỒN TẠI:");
            VSAlert::setError(implode(", ", $noInstaller));
            VSAlert::setError("Vui lòng kiểm tra lại để tiến hành bước tiếp theo hoặc liên hệ nhà phát triển để khắc phục.");
        }

        // Getting extends modules
        $moduleDirectories = VSDir::allDir(VS_EXTEND_PATH);
        foreach ($moduleDirectories as $directory) {
            $installerClass = $installer->parse($directory->name());
            $installerPath  = $directory->path();
            if (file_exists($installerPath)) {
                $modules['extend'][] = $installer->load($installerClass);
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
            VSAlert::setError("LỖI KẾT NỐI DATABASE BACKEND:");
            VSAlert::setError($e->getMessage());
        }

        if (!empty($dbpUser) || !empty($dbpPass)) {
            // Test database for public
            try {
                $this->__testConnection($dbbHost, $dbbName, $dbpUser, $dbbPass);
            } catch (Exception $e) {
                $testDB = false;
                VSAlert::setError("LỖI KẾT NỐI DATABASE PUBLIC:");
                VSAlert::setError($e->getMessage());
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
            VSAlert::setError("Tên website phải có tối thiểu 3 ký tự");
        }
        if (empty($webAddress)) {
            $valid = false;
            VSAlert::setError("Bạn phải nhập vào địa chỉ website");
        }
        if (!filter_var($webAddress, FILTER_VALIDATE_URL)) {
            $valid = false;
            VSAlert::setError("Địa chỉ website không hợp lệ");
        }
        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            $valid = false;
            VSAlert::setError("Địa chỉ email không hợp lệ");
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
        exit();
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
