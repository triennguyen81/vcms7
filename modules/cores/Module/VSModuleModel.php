<?php
/**
 * Class VSModuleModel
 */

class VSModuleModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'modules';
    protected $_primaryKey  = 'modules_id';
    protected $_fieldPrefix = 'modules_';

    protected $_modules = array();

    private $__templateSource = VS_CORE_PATH . 'Module' . DS . 'Template';
    private $__rootPath       = VS_ROOT_PATH;
    private $__extendPath     = VS_EXTEND_PATH;
    private $__corePath       = VS_CORE_PATH;
    private $__lang;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        if (defined('VS_ADMIN')) {
            $this->__lang = VSLanguageBackend::getInstance();
        } else {
            $this->__lang = VSLanguagePublic::getInstance();
        }
    }

    public function uninstall($moduleId = 0)
    {
        $moduleId = intval($moduleId);
        if (empty($moduleId)) {
            throw new VSException(
                "Hệ thống không thể xác định được id của module để gỡ bỏ",
                'module_uninstall_no_id'
            );
        }

        $moduleItem = $this->getItem($moduleId);

        $moduleClass    = ucfirst($moduleItem->getClass());
        $modulePath     = VSString::getModulePath($moduleClass);
        $installerClass = $this->__getInstallerClass($moduleClass);
        $installerPath  = $modulePath . $installerClass . PHP_EXT;

        if (!file_exists($installerPath)) {
            throw new VSException(
                "Hệ thống không tìm thấy installer để gỡ bỏ cài đặt",
                'module_uninstall_no_installer'
            );
        }

        $installer = VSInstaller::getInstance()->load($installerClass);
        $installer->init();

        // Start installing module
        // Start installer data transaction
        $installer->start();
        if (!$installer->uninstall()) {
            // Rollback
            $installer->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình gỡ bỏ module: %s",
                'module_uninstall_error', implode(".", $installer->getErrors())
            );
        }

        // Start deleting menus
        $menuModel = VSModel::getInstance()->load('VSAdminmenuModel');
        $menuPath  = strtolower($installer->getClass());
        $menuIds   = $menuModel->get(array('admin_menus_id'), array('admin_menus_path LIKE' => $menuPath . "%"));

        foreach ($menuIds as $menuId) {
            $menuModel->deleteMenu($menuId['admin_menus_id']);
        }

        // Deleting module
        $this->delete($moduleId);

        $installer->end();
        return $installer;
    }

    public function upgrade($moduleId = 0)
    {
        $moduleId = intval($moduleId);
        if (empty($moduleId)) {
            throw new VSException(
                "Hệ thống không thể xác định được id của module",
                'module_upgrade_no_id'
            );
        }

        $moduleItem = $this->getItem($moduleId);

        $moduleClass    = ucfirst($moduleItem->getClass());
        $modulePath     = VSString::getModulePath($moduleClass);
        $installerClass = $this->__getInstallerClass($moduleClass);
        $installerPath  = $modulePath . $installerClass . PHP_EXT;

        if (!file_exists($installerPath)) {
            throw new VSException(
                "Hệ thống không tìm thấy installer",
                'module_upgrade_no_installer'
            );
        }

        $installer = VSInstaller::getInstance()->load($installerClass);
        $result    = $this->__validateInstaller($installer);

        if (!$installer->validateUpgrade($moduleItem->getVersion())) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình kiểm tra chức năng upgrade: %s",
                'module_upgrade_invalid', "<br />" . implode("<br />", $installer->getErrors())
            );
        }

        // Start installing module
        // Start installer data transaction
        $installer->start();
        if (!$installer->upgrade()) {
            // Rollback
            $installer->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật module: %s",
                'module_upgrade_error', implode(".", $installer->getErrors())
            );
        }

        // Creating menu for this module
        // Getting menu model
        $menuModel = VSModel::getInstance()->load('VSAdminmenuModel');
        $menuItems = $installer->getMenuItems();
        $menuTitle = $menuItems['title'][0];
        $menuIcon  = 'fa-' . $menuItems['icon'][0];
        $menuPath  = strtolower($installer->getClass());
        $menuOrder = $menuModel->count() + 100;

        $menuData = array(
            'admin_menus_title'     => $menuTitle,
            'admin_menus_parent_id' => 0,
            'admin_menus_path'      => $menuPath,
            'admin_menus_icon'      => $menuIcon,
            'admin_menus_order'     => $menuOrder,
            'admin_menus_status'    => 1,
        );

        $menuResult = $menuModel->count("admin_menus_path='" . $menuPath . "'");
        if ($menuResult < 1) {
            $menuId = $menuModel->insertMenu($menuData);
            if (!$menuId) {
                $installer->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình thêm menu",
                    'module_upgrade_insert_menu_fail'
                );
            }
        }

        $count = 0;
        foreach ($menuItems['title'] as $key => $title) {
            // Ignore the first one because it's the parent and already inserted
            $count++;
            if ($count == 1) {
                continue;
            }

            $menuData = array(
                'admin_menus_title'     => $title,
                'admin_menus_parent_id' => $menuId,
                'admin_menus_path'      => $menuPath . "/" . $menuItems['path'][$key],
                'admin_menus_icon'      => 'fa-' . $menuItems['icon'][$key],
                'admin_menus_order'     => ($count - 1),
                'admin_menus_status'    => 1,
            );

            $menuResult = $menuModel->count("admin_menus_path='" . $menuData['admin_menus_path'] . "'");
            if ($menuResult < 1) {
                if (!$menuModel->insertMenu($menuData)) {
                    $installer->back();
                    throw new VSException(
                        "Có lỗi xảy ra trong quá trình thêm menu item",
                        'module_upgrade_insert_submenu_fail'
                    );
                }
            }
        }

        // Insert module data
        $moduleData = array(
            'modules_version' => $installer->getVersion(),
        );

        $updateModuleResult = $this->update($moduleData, array($this->_fieldPrefix . "class" => $installer->getClass()));

        if ($updateModuleResult === false) {
            $installer->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật dữ liệu module",
                'module_upgrade_update_err'
            );
        }

        $installer->end();
        return $installer;
    }

    private function __validateInstaller($installer)
    {
        if (!$installer instanceof VSInstallerInterface) {
            throw new VSException(
                "Installer phải là class thừa kế VSIntallerInterface",
                'module_installer_interface'
            );
        }

        // Check if this module is compatible to VCMS version
        if ($installer->isCompatible() === false) {
            throw new VSException(
                "Module %s không tương thích với version của VCMS",
                'module_installer_not_compatible', $installer->getTitle()
            );
        }

        // Checking dependencies
        $dependencies    = $installer->getDependencies();
        $uninstalledDeps = array();
        foreach ($dependencies as $dependency) {
            $depInstalled = $this->checkInstall($dependency);
            if ($depInstalled == false) {
                $uninstalledDeps[] = $dependency;
            }

        }

        if (count($uninstalledDeps) > 0) {
            throw new VSException(
                "Module %s cần được cài đặt trước khi install %s",
                'module_dependencies_not_installed',
                implode(", ", $uninstalledDeps), $installer->getTitle()
            );
        }

        // Init for installation
        $installer->init();

        return true;
    }

    private function __addMenus($installer)
    {
        // Creating menu for this module
        // Getting menu model
        $menuModel = VSModel::getInstance()->load('VSAdminmenuModel');
        $menuItems = $installer->getMenuItems();
        $menuTitle = $menuItems['title'][0];
        $menuIcon  = 'fa-' . $menuItems['icon'][0];
        $menuPath  = strtolower($installer->getClass());
        $menuOrder = $menuModel->count() + 100;

        $menuData = array(
            'admin_menus_title'     => $menuTitle,
            'admin_menus_parent_id' => 0,
            'admin_menus_path'      => $menuPath,
            'admin_menus_icon'      => $menuIcon,
            'admin_menus_order'     => $menuOrder,
            'admin_menus_status'    => 1,
        );

        $menuId = $menuModel->insertMenu($menuData);
        if (!$menuId) {
            $installer->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình thêm menu",
                'module_install_insert_menu_fail'
            );
        }

        $count = 0;

        foreach ($menuItems['title'] as $key => $title) {
            // Ignore the first one because it's the parent and already inserted
            $count++;
            if ($count == 1) {
                continue;
            }

            $menuData = array(
                'admin_menus_title'     => $title,
                'admin_menus_parent_id' => $menuId,
                'admin_menus_path'      => $menuPath . "/" . $menuItems['path'][$key],
                'admin_menus_icon'      => 'fa-' . $menuItems['icon'][$key],
                'admin_menus_order'     => ($count - 1),
                'admin_menus_status'    => 1,
            );

            if (!$menuModel->insertMenu($menuData)) {
                $installer->back();
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình thêm menu item",
                    'module_install_insert_submenu_fail'
                );
            }
        }
    }

    public function install($moduleClass = "")
    {
        if (empty($moduleClass)) {
            throw new VSException(
                "Không thể xác định module class để tiến hành cài đặt",
                'module_install_no_class'
            );
        }

        $moduleClass    = ucfirst($moduleClass);
        $modulePath     = VSString::getModulePath($moduleClass);
        $installerClass = VSInstaller::getInstallerClass($moduleClass);
        $installerPath  = $modulePath . $installerClass . PHP_EXT;

        if (!file_exists($installerPath)) {
            throw new VSException(
                "Không tìm thấy installer cho module %s",
                'module_install_no_installer', $moduleClass
            );
        }

        $installer = VSInstaller::getInstance()->load($installerClass);
        $this->__validateInstaller($installer);

        // // Init for installation
        // $installer->init();
        // Validate for installation
        if (!$installer->validateInstall()) {
            throw new VSException(
                "Data schema cho installer không hợp lệ: %s",
                'module_install_schema_invalid', "<br /> " . implode("<br /> ", $installer->getErrors())
            );
        }

        // Start installing module
        // Start installer data transaction
        $installer->start();
        if (!$installer->install()) {
            // Rollback
            $installer->back();
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cài đặt: %s",
                'module_install_error', "<br /> " . implode("<br /> ", $installer->getErrors())
            );
        }

        if (method_exists($installer, 'createData')) {
            try {
                $installer->createData();
            } catch (VSException $e) {
                $installer->back();
                throw $e;
            }
        }

        $this->__addMenus($installer);
        $this->__register($installer);

        return $installer;
    }

    /**
     * For VCMSInstaller
     */
    public function insertModule($data)
    {
        return $this->insert($data);
    }

    private function __register($installer)
    {
        // Insert module data
        $moduleData = array(
            'modules_class'        => $installer->getClass(),
            'modules_parent_class' => $installer->getParentClass(),
            'modules_version'      => $installer->getVersion(),
        );

        $this->_entity->init($moduleData);

        try {
            $this->_entity->setTitle($installer->getTitle());
            $this->_entity->setDescription($installer->getDescription());
            $moduleId = $this->insert($this->_entity->getMappingData());

            if (!$moduleId) {
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình insert module",
                    'module_insert_error'
                );
            }

            $this->_entity->setId($moduleId);
            $installer->end();
        } catch (VSException $e) {
            $installer->back();
            $this->_entity->removeTitle();
            $this->_entity->removeDescription();
            throw $e;
        }
    }

    private function __getInstallerClass($moduleName = "")
    {
        return VS . ucfirst($moduleName) . INSTALL;
    }

    public function getUninstalledModules()
    {
        // Get all installed module
        $installedModules = $this->getAll();
        // Set array of installed class
        $installedClass = array();
        foreach ($installedModules as $module) {
            $installedClass[] = $module->getClass();
        }

        // Getting core modules
        $moduleJsonPath = VS_CONFIG_PATH . 'constants' . JSON_EXT;
        $coreModules    = VSJson::decode($moduleJsonPath)['modules_cores'];
        // Getting extends modules
        $moduleDirs = VSDir::all($this->__extendPath);
        $modules    = array_diff(array_merge($coreModules, $moduleDirs),$installedClass);

        $uninstalledModules = array();
        foreach ($modules as $moduleName) {
            $path = VSString::getModulePath($moduleName);
            if ($moduleName == '.' || $moduleName == '..' || !is_dir($path)) {
                continue;
            }

            $installerClass = $this->__getInstallerClass($moduleName);
            $installerPath  = $path . $installerClass . PHP_EXT;
            if (file_exists($installerPath)) {
                $uninstalledModules[] = VSInstaller::getInstance()->load($installerClass);
            }

        }

        return $uninstalledModules;
    }

    public function updateModule($moduleId = 0, $data = array())
    {
        $moduleItem       = $this->getItem($moduleId);
        $moduleUpdateData = $this->_entity->init($data)->getMappingData();

        // Not allow update class and parent id
        unset($moduleUpdateData['modules_class']);
        unset($moduleUpdateData['modules_parent_class']);

        $result = $this->update($moduleUpdateData, array($this->_primaryKey => $moduleItem->getId()));
        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật dữ liệu module",
                'module_update_error'
            );
        }

        $moduleItem->setTitle($data['modules_title']);
        $moduleItem->setDescription($data['modules_description']);

        return true;
    }

    public function createModule($data = array())
    {
        // Initalize module version
        $data['modules_version'] = "1.0.0";
        $this->_entity->init($data);

        try {
            $this->start();
            $this->_entity->setTitle($data['modules_title']);
            $this->_entity->setDescription($data['modules_description']);
            $moduleId = $this->insert($this->_entity->getMappingData());

            if (!$moduleId) {
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình insert module",
                    'module_insert_error'
                );
            }

            $this->_entity->setId($moduleId);
            $this->__createTemplate();
            $this->__createMenu();
        } catch (VSException $e) {
            $this->back();
            $this->_entity->removeTitle();
            $this->_entity->removeDescription();
            throw $e;
        }
        $this->end();
        return $moduleId;
    }

    /**
     * Creating menu for module
     */
    private function __createMenu()
    {
        $menuTitle = $this->_entity->getTitle();
        $menuPath  = strtolower($this->_entity->getClass());
        $menuOrder = $this->_entity->getId();

        $menuModel = VSModel::getInstance()->load('VSAdminmenuModel');

        // First checking if there is parent menu
        $parentMenu = $menuModel->getMenuByPath('vcmsothers');
        if (empty($parentMenu)) {
            // Creating it
            $parentMenuData = array(
                'admin_menus_title'     => $this->__lang->t('adminmenu_vcmsother', "Chức năng khác"),
                'admin_menus_parent_id' => 0,
                'admin_menus_path'      => 'vcmsothers',
                'admin_menus_icon'      => 'fa-chevron-circle-down',
                'admin_menus_order'     => 1000,
                'admin_menus_status'    => 1,
            );

            if (!$parentMenuId = $menuModel->insertMenu($parentMenuData)) {
                throw new VSException(
                    "Có lỗi xảy ra trong quá trình thêm admin menu gốc cho module",
                    'module_insert_vcmsother_error'
                );
            }

            $parentMenu = $menuModel->getItem($parentMenuId);
        }

        // Creating menu for this module
        $menuData = array(
            'admin_menus_title'     => $menuTitle,
            'admin_menus_parent_id' => $parentMenu->getId(),
            'admin_menus_path'      => $menuPath,
            'admin_menus_icon'      => 'fa-cube',
            'admin_menus_order'     => $menuOrder,
            'admin_menus_status'    => 1,
        );

        if (!$menuModel->insertMenu($menuData)) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình tạo menu cho module",
                'module_insert_menu_error'
            );
        }

        return true;
    }

    /**
     * Creating module template.
     */
    private function __createTemplate()
    {
        $moduleName  = $this->_entity->getClass();
        $moduleTitle = $this->_entity->getTitle();

        if (empty($moduleName)) {
            throw new VSException(
                "Không tìm thấy module class để tạo template",
                'module_create_template_no_class'
            );
        }

        $this->__copy($moduleName, $moduleTitle, $this->__templateSource, $this->__rootPath);

        return true;
    }

    /**
     * Copy template folder & file for module
     * @param $moduleName (string) - Name of module or its class.
     * @param $moduleTitle (string) - Title of module.
     * @param $src (string) - path of template folder.
     * @param $dest (string) - path to copy to.
     */
    private function __copy($moduleName, $moduleTitle, $src, $dest)
    {
        $dir_handle = opendir($src);
        while ($file = readdir($dir_handle)) {
            if ($file == "." || $file == ".." || $file == "readme.txt") {
                continue;
            }

            $srcFile  = $file;
            $destFile = $file;
            if (strpos($file, "MN") !== false) {
                $destFile = str_replace("MN", $moduleName, $destFile);
            }

            if (is_dir($src . "/" . $srcFile)) {
                if (!is_dir($dest . "/" . $destFile)) {
                    mkdir($dest . "/" . $destFile);
                }

                self::__copy($moduleName, $moduleTitle, $src . "/" . $srcFile, $dest . "/" . $destFile);
            } else {
                $fileContent = file_get_contents($src . "/" . $srcFile);
                $fileContent = str_replace('mnk', strtolower($moduleName), $fileContent);
                $fileContent = str_replace('Mnt', ucwords($moduleTitle), $fileContent);
                $fileContent = str_replace('MN', $moduleName, $fileContent);

                file_put_contents($dest . "/" . $destFile, $fileContent);
            }
        }
        closedir($dir_handle);
    }

    public function checkInstall($moduleClass = "")
    {
        if (empty($moduleClass)) {
            VSDebug::log(__METHOD__ . " - Module class cannot be empty: " . $moduleClass . __LINE__);
            return false;
        }

        $result = $this->count($this->_fieldPrefix . "class = '" . $moduleClass . "'");

        if ($result == 1) {
            return true;
        }

        return false;
    }

    public function getModule($moduleId = 0)
    {
        $moduleId = intval($moduleId);
        if (empty($moduleId)) {
            throw new VSException("Module id không hợp lệ", 'module_invalid_id');
        }

        $moduleData = $this->get(array(), array($this->_primaryKey => $moduleId));
        if (empty($moduleData)) {
            throw new VSException(
                "Không tìm thấy module với module id được xác định",
                'module_not_existed'
            );
        }

        $module                           = clone $this->_entity->init(current($moduleData));
        $this->_modules[$module->getId()] = $module;

        return $module;
    }

    /**
     * Update module status.
     * @param $field (string) - Field to update. Ex: is_admin,is_public,status.
     * @param $status (bool) - Status to update.
     * @param $moduleId (int) - Id of module want to update.
     * @return null or true.
     */
    public function updateStatus($field = "", $status = false, $moduleId = 0)
    {
        $moduleId = intval($moduleId);
        $result   = $this->update(array($this->_fieldPrefix . $field => $status), array($this->_primaryKey => $moduleId));
        if ($result === false) {
            throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật trạng thái module",
                'module_update_status_error'
            );
        }

        return true;
    }

    public function getAll($checkUpdate = true)
    {
        $modulesData = $this->get(array(), array(), "ORDER BY modules_class");

        foreach ($modulesData as $k => $v) {
            $moduleItem = clone $this->_entity->init($v);
            if($checkUpdate) $moduleItem->checkUpdate();
            $this->_items[$moduleItem->getId()] = $moduleItem;
        }

        return $this->_items;
    }
}
