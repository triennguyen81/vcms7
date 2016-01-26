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
        $this->_entity = VSEntity::getInstance()->load($this, 'VSModuleEntity');

        if (VS_ADMIN) {
            $this->__lang = VSLanguageBackend::getInstance();
        } else {
            $this->__lang = VSLanguagePublic::getInstance();
        }

    }

    public function uninstall($moduleId=0) {
        $moduleId = intval($moduleId);
        if (empty($moduleId)) {
            return array(
                'type'  => FALSE,
                'msg'   => array($this->__lang->t('module_uninstall_no_id',"Hệ thống không thể xác định được id của module để gỡ bỏ"))
            );
        }

        $moduleItem = $this->getModule($moduleId);
        if (!$moduleItem) {
            return array(
                'type'  => FALSE,
                'msg'   => array($this->__lang->t('module_uninstall_no_module',"Hệ thống không thể xác định module với id được cung cấp để gỡ bỏ"))
            );
        }

        $moduleClass    = ucfirst($moduleItem->getClass());
        $modulePath     = VSString::getModulePath($moduleClass);
        $installerClass = $this->__getInstallerClass($moduleClass);
        $installerPath  = $modulePath . $installerClass . PHP_EXT;

        if (!file_exists($installerPath)) {
            return array(
                'type'  => FALSE,
                'msg'   => array($this->__lang->t('module_uninstall_no_installer',"Hệ thống không tìm thấy installer để gỡ bỏ cài đặt"))
            );
        }

        $installer = VSInstaller::getInstance()->load($installerClass);
        $result = $this->__validateInstaller($installer);
        if($result['type'] === FALSE) return $result;

        // Start installing module
        // Start installer data transaction
        $installer->start();
        if (!$installer->uninstall()) {
            // Rollback
            $installer->back();
            return array(
                'type' => false,
                'msg'  => $installer->getErrors(),
            );
        }

        // Start deleting menus
        $menuModel = VSModel::getInstance()->load('VSAdminmenuModel');
        $menuPath  = strtolower($installer->getClass());
        $menuIds = $menuModel->get(array('admin_menus_id'),array('admin_menus_path LIKE' => $menuPath."%"));

        foreach($menuIds as $menuId) {
            $menuModel->deleteMenu($menuId['admin_menus_id']);
        }

        // Deleting module
        $this->delete($moduleId);

        $installer->end();
        return array(
            'type' => true,
            'msg'  => sprintf($this->__lang->t('module_uninstall_success', "Module %s đã được gỡ bỏ thành công"), $installer->getTitle()),
        );
    }

    public function upgrade($moduleId = 0)
    {
        $moduleId = intval($moduleId);
        if (empty($moduleId)) {
            return array(
                'type'  => FALSE,
                'msg'   => array($this->__lang->t('module_upgrade_no_id',"Hệ thống không thể xác định được id của module"))
            );
        }

        $moduleItem = $this->getModule($moduleId);
        if (!$moduleItem) {
            return array(
                'type'  => FALSE,
                'msg'   => array($this->__lang->t('module_upgrade_no_module',"Hệ thống không thể xác định module với id được cung cấp"))
            );
        }

        $moduleClass    = ucfirst($moduleItem->getClass());
        $modulePath     = VSString::getModulePath($moduleClass);
        $installerClass = $this->__getInstallerClass($moduleClass);
        $installerPath  = $modulePath . $installerClass . PHP_EXT;

        if (!file_exists($installerPath)) {
            return array(
                'type'  => FALSE,
                'msg'   => array($this->__lang->t('module_upgrade_no_installer',"Hệ thống không tìm thấy installer"))
            );
        }

        $installer = VSInstaller::getInstance()->load($installerClass);
        $result = $this->__validateInstaller($installer);
        if($result['type'] === FALSE) return $result;

        if (!$installer->validateUpgrade($moduleItem->getVersion())) {
            return array(
                'type' => false,
                'msg'  => $installer->getErrors(),
            );
        }

        // Start installing module
        // Start installer data transaction
        $installer->start();
        if (!$installer->upgrade()) {
            // Rollback
            $installer->back();
            return array(
                'type' => false,
                'msg'  => $installer->getErrors(),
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

        $menuResult = $menuModel->count("admin_menus_path='".$menuPath."'");
        if($menuResult < 1) {
            $menuId = $menuModel->insertMenu($menuData);
            if (!$menuId) {
                $installer->back();
                return array(
                    'type' => false,
                    'msg'  => $this->__lang->t('module_upgrade_insert_menu_fail', "Có lỗi xảy ra trong quá trình thêm menu"),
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

            $menuResult = $menuModel->count("admin_menus_path='".$menuData['admin_menus_path']."'");
            if($menuResult < 1) {
                if (!$menuModel->insertMenu($menuData)) {
                    $installer->back();
                    return array(
                        'type' => false,
                        'msg'  => $this->__lang->t('module_upgrade_insert_submenu_fail', "Có lỗi xảy ra trong quá trình thêm menu item"),
                    );
                }
            }
        }

        // Insert module data
        $moduleData = array(
            'modules_version'      => $installer->getVersion()
        );

        $updateModuleResult = $this->update($moduleData,array($this->_fieldPrefix."class" => $installer->getClass()));

        if (empty($updateModuleResult)) {
            $installer->back();
            return array(
                'type' => false,
                'msg'  => $this->__lang->t('module_upgrade_update_err', "Có lỗi xảy ra trong quá trình cập nhật dữ liệu module"),
            );
        }

        $installer->end();
        return array(
            'type' => true,
            'msg'  => sprintf($this->__lang->t('module_upgrade_success', "Module %s đã được nâng cấp thành công"), $installer->getTitle()),
        );
    }

    private function __validateInstaller($installer) {
        if (!$installer instanceof VSInstallerInterface) {
            return array(
                'type' => false,
                'msg'  => array($this->__lang->t('module_installer_interface', "Installer phải là class thừa kế VSIntallerInterface")),
            );
        }

        // Check if this module is compatible to VCMS version
        if ($installer->isCompatible() === false) {
            return array(
                'type' => false,
                'msg'  => array(sprintf($this->__lang->t('module_installer_not_compatible', "Module %s không tương thích với version của VCMS"), $installer->getTitle())),
            );
        }

        // Checking dependences
        $dependences     = $installer->getDependences();
        $uninstalledDeps = array();
        foreach ($dependences as $dependency) {
            $depInstalled = $this->isInstalled($dependency);
            if ($depInstalled == false) {
                $uninstalledDeps[] = $dependency;
            }

        }

        if (count($uninstalledDeps) > 0) {
            return array(
                'type' => false,
                'msg'  => array(sprintf($this->__lang->t('module_dependences_not_installed', "Module %s cần được cài đặt trước khi install %s"), implode(", ", $uninstalledDeps), $installer->getTitle())),
            );
        }

        // Init for installation
        $installer->init();

        return TRUE;
    }

    public function install($moduleClass = "")
    {
        if (empty($moduleClass)) {
            return array(
                'type' => false,
                'msg'  => array($this->__lang->t('module_install_no_class', "Không thể xác định module class để tiến hành cài đặt")),
            );
        }

        $moduleClass    = ucfirst($moduleClass);
        $modulePath     = VSString::getModulePath($moduleClass);
        $installerClass = $this->__getInstallerClass($moduleClass);
        $installerPath  = $modulePath . $installerClass . PHP_EXT;

        if (!file_exists($installerPath)) {
            return array(
                'type' => false,
                'msg'  => array($this->__lang->t('module_install_no_installer', "Không tìm thấy installer")),
            );
        }

        $installer = VSInstaller::getInstance()->load($installerClass);
        $result = $this->__validateInstaller($installer);
        if($result['type'] === FALSE) return $result;

        // // Init for installation
        // $installer->init();
        // Validate for installation
        if (!$installer->validateInstall()) {
            return array(
                'type' => false,
                'msg'  => $installer->getErrors(),
            );
        }

        // Start installing module
        // Start installer data transaction
        $installer->start();
        if (!$installer->install()) {
            // Rollback
            $installer->back();
            return array(
                'type' => false,
                'msg'  => $installer->getErrors(),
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

        $menuId = $menuModel->insertMenu($menuData);
        if (!$menuId) {
            $installer->back();
            return array(
                'type' => false,
                'msg'  => $this->__lang->t('module_install_insert_menu_fail', "Có lỗi xảy ra trong quá trình thêm menu"),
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
                return array(
                    'type' => false,
                    'msg'  => $this->__lang->t('module_install_insert_submenu_fail', "Có lỗi xảy ra trong quá trình thêm menu item"),
                );
            }
        }

        // Insert module data
        $moduleData = array(
            'modules_class'        => $installer->getClass(),
            'modules_parent_class' => $installer->getParentClass(),
            'modules_version'      => $installer->getVersion(),
        );

        $this->_entity->init($moduleData);

        if (!$this->_entity->setTitle($installer->getTitle())) {
            $installer->back();
            return array(
                'type' => false,
                'msg'  => $this->__lang->t('module_install_set_title_err', "Có lỗi xảy ra trong quá trình thiết lập tiêu đề cho module"),
            );
        }

        if (!$this->_entity->setDescription($installer->getDescription())) {
            $this->_entity->removeTitle();
            $installer->back();
            return array(
                'type' => false,
                'msg'  => $this->__lang->t('module_install_set_desc_err', "Có lỗi xảy ra trong quá trình thiết lập mô tả cho module"),
            );
        }

        $moduleId = $this->insert($this->_entity->getMappingData());

        if (!$moduleId) {
            $this->_entity->removeTitle();
            $this->_entity->removeDescription();
            $installer->back();
            $this->back();
            return array(
                'type' => false,
                'msg'  => $this->__lang->t('module_install_insert_err', "Có lỗi xảy ra trong quá trình cập nhật dữ liệu module"),
            );
        }

        $this->_entity->setId($moduleId);

        $installer->end();
        return array(
            'type' => true,
            'msg'  => sprintf($this->__lang->t('module_install_success', "Module %s đã được cài đặt thành công"), $installer->getTitle()),
        );
    }

    private function __getInstallerClass($moduleName = "")
    {
        return VS . ucfirst($moduleName) . INSTALL;
    }

    public function getUninstalledModules()
    {
        // Get all installed module
        $this->getAll();
        // Set array of installed class
        $installedClass = array();
        foreach ($this->_modules as $module) {
            $installedClass[] = $module->getClass();
        }

        // Getting core modules
        $moduleJsonPath = VS_CONFIG_PATH . 'constants' . JSON_EXT;
        $coreModules    = VSJson::decode($moduleJsonPath)['modules_cores'];
        // Getting extends modules
        $moduleDirs = VSDir::all($this->__extendPath);
        $modules    = array_merge($coreModules, $moduleDirs);

        $uninstalledModules = array();
        foreach ($modules as $moduleName) {
            $path = VSString::getModulePath($moduleName);
            if ($moduleName == '.' || $moduleName == '..' || !is_dir($path)) {
                continue;
            }

            $installerClass = $this->__getInstallerClass($moduleName);
            $installerPath  = $path . $installerClass . PHP_EXT;
            if (!in_array($moduleName, $installedClass) && file_exists($installerPath)) {
                $uninstalledModules[] = VSInstaller::getInstance()->load($installerClass);
            }

        }

        return $uninstalledModules;
    }

    public function updateModule($moduleId = 0, $data = array())
    {
        $moduleItem = $this->getModule($moduleId);
        if (!$moduleItem) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - Module with specified id does not exist: " . __LINE__);
            return;
        }
        $moduleUpdateData = $this->_entity->init($data)->getMappingData();

        // Not allow update class and parent id
        unset($moduleUpdateData['modules_class']);
        unset($moduleUpdateData['modules_parent_class']);

        $result = $this->update($moduleUpdateData, array($this->_primaryKey => $moduleItem->getId()));
        if ($result === false) {
            return;
        }

        if (!$moduleItem->setTitle($data['modules_title'])
            || !$moduleItem->setDescription($data['modules_description'])) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - There was an error while set module title and description: " . __LINE__);
            return;
        }

        return true;
    }

    public function createModule($data = array())
    {
        // Initalize module version
        $data['modules_version'] = "1.0.0";
        $this->_entity->init($data);

        if (!$this->_entity->setTitle($data['modules_title'])) {
            return;
        }

        if (!$this->_entity->setDescription($data['modules_description'])) {
            $this->_entity->removeTitle();
            return;
        }

        $moduleId = $this->insert($this->_entity->getMappingData());

        if (!$moduleId) {
            $this->_entity->removeTitle();
            $this->_entity->removeDescription();
            return;
        }

        $this->_entity->setId($moduleId);
        if (!$this->__createTemplate()) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - There was an error while creating template for module: " . $this->_entity->getClass());
        }

        if (!$this->__createMenu()) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - There was an error while creating template for module: " . $this->_entity->getClass());
        }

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
                VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - There was an error while creating VCMS Other menu: " . __LINE__);
                return;
            }

            $parentMenu = $menuModel->getMenu($parentMenuId);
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
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - There was an error while creating menu for module: " . __LINE__);
            return;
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
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No module's class name to create its template: " . __LINE__);
            return;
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

    public function isInstalled($moduleClass = "")
    {
        if (empty($moduleClass)) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No module with specified class: " . $moduleClass . __LINE__);
            return;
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
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No module with specified id: " . __LINE__);
            return;
        }

        $moduleData = $this->get(array(), array($this->_primaryKey => $moduleId));
        if (empty($moduleData)) {
            VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - No module with specified id: " . __LINE__);
            return;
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
            return;
        }

        return true;
    }

    public function getAll()
    {
        $modulesData = $this->get(array(), array(), "ORDER BY modules_class");
        foreach ($modulesData as $k => $v) {
            $moduleItem = clone $this->_entity->init($v);
            $moduleItem->checkUpdate();
            $this->_modules[$moduleItem->getId()] = $moduleItem;
        }

        return $this->_modules;
    }
}
