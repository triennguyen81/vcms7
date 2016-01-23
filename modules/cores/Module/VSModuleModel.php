<?php
/**
 * Class VSModuleModel
 */

class VSModuleModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'modules';
    protected $_primaryKey = 'modules_id';
    protected $_fieldPrefix = 'modules_';

    protected $_modules = array();

    private $__templateSource = VS_CORE_PATH.'Module'.DS.'Template';
    private $__rootPath = VS_ROOT_PATH;
    private $__extendPath = VS_EXTEND_PATH;
    private $__lang;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSModuleEntity');

        if(VS_ADMIN) $this->__lang = VSLanguageBackend::getInstance();
        else $this->__lang = VSLanguagePublic::getInstance();
    }

    public function installModule($moduleClass="") {
        if(empty($moduleClass))
            throw new Exception(__CLASS__."::".__FUNCTION__." - Could not identify module class to install");

        $installerClass = $this->__getInstallerClass($moduleClass);
        $installerPath = $this->__getInstallerPath($moduleClass);
        if(!file_exists($installerPath))
            throw new Exception(__CLASS__."::".__FUNCTION__." - Installer not found: ".$installerPath);

        $installer = VSInstaller::getInstance()->load($installerClass);
        if(!$installer instanceof VSInstallerInterface)
            throw new Exception(__CLASS__."::".__FUNCTION__." - Installer must implement VSInstallerInterface");

        $result = array();
        // Check if this module is compatible to VCMS version
        if($installer->isCompatible() === FALSE) {
            return array(
                'type'  => FALSE,
                'msg'   => array(sprintf($this->__lang->t('module_install_not_compatible',"Module %s không tương thích với version của VCMS"),$installer->getTitle()))
            );
        }

        $installer->init();
        if(!$installer->validateInstall()) {
            return array(
                'type'  => FALSE,
                'msg'   => $installer->getErrors()
            );
        }

        if(!$installer->installModule()) {
            return array(
                'type'  => FALSE,
                'msg'   => $installer->getErrors()
            );
        }

        return array(
            'type' => TRUE,
            'msg'  => sprintf($this->__lang->t('module_install_success',"Module %s đã được cài đặt thành công"),$installer->getTitle())
        );
    }

    private function __getInstallerPath($moduleName="") {
        $moduleName = ucfirst($moduleName);
        return $this->__extendPath.$moduleName.DS.VS.$moduleName.INSTALL.PHP_EXT;
    }

    private function __getInstallerClass($moduleName="") {
        return VS.ucfirst($moduleName).INSTALL;
    }

    public function getUninstalledModules() {
        // Get all installed module
        $this->getAll();
        // Set array of installed class
        $installedClass = array();
        foreach($this->_modules as $module) {
            $installedClass[] = $module->getClass();
        }
        $moduleDirs = VSDir::all($this->__extendPath);

        $uninstalledModules = array();
        foreach($moduleDirs as $dir) {
            $path = $this->__extendPath.DS.$dir;
            if($dir == '.' || $dir == '..' || !is_dir($path)) continue;

            $installerPath = $this->__getInstallerPath($dir);
            $installerClass = $this->__getInstallerClass($dir);
            if(!in_array($dir,$installedClass) && file_exists($installerPath))
                $uninstalledModules[] = VSInstaller::getInstance()->load($installerClass);
        }

        return $uninstalledModules;
    }

    public function updateModule($moduleId=0,$data = array()) {
        $moduleItem = $this->getModule($moduleId);
        if(!$moduleItem) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - Module with specified id does not exist: ".__LINE__);
            return;
        }
        $moduleUpdateData = $this->_entity->init($data)->getMappingData();

        // Not allow update class and parent id
        unset($moduleUpdateData['modules_class']);
        unset($moduleUpdateData['modules_parent_class']);

        $result = $this->update($moduleUpdateData,array($this->_primaryKey => $moduleItem->getId()));
        if($result === false) return;

        if(!$moduleItem->setTitle($data['modules_title'])
        || !$moduleItem->setDescription($data['modules_description'])) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while set module title and description: ".__LINE__);
            return;
        }

        return true;
    }

    public function createModule($data = array()) {
        // Initalize module version
        $data['modules_version'] = "1.0.0";
        $this->_entity->init($data);

        if(!$this->_entity->setTitle($data['modules_title'])) return;
        if(!$this->_entity->setDescription($data['modules_description'])) {
            $this->_entity->removeTitle();
            return;
        }

        $moduleId = $this->insert($this->_entity->getMappingData());

        if(!$moduleId) {
            $this->_entity->removeTitle();
            $this->_entity->removeDescription();
            return;
        }

        $this->_entity->setId($moduleId);
        if(!$this->__createTemplate()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while creating template for module: ".$this->_entity->getClass());
        }

        if(!$this->__createMenu()) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while creating template for module: ".$this->_entity->getClass());
        }

        return $moduleId;
    }

    /**
     * Creating menu for module
     */
    private function __createMenu() {
        $menuTitle = $this->_entity->getTitle();
        $menuPath = strtolower($this->_entity->getClass());
        $menuOrder = $this->_entity->getId();

        $menuModel = VSModel::getInstance()->load('VSAdminmenuModel');
        // First checking if there is parent menu
        $parentMenu = $menuModel->getMenuByPath('vcmsothers');
        if(empty($parentMenu)) {
            // Creating it
            $parentMenuData = array(
                'admin_menus_title'     => $this->__lang->t('adminmenu_vcmsother',"Chức năng khác"),
                'admin_menus_parent_id' => 0,
                'admin_menus_path'      => 'vcmsothers',
                'admin_menus_icon'      => 'fa-chevron-circle-down',
                'admin_menus_order'     => 1000,
                'admin_menus_status'    => 1
            );

            if(!$parentMenuId = $menuModel->insertMenu($parentMenuData)) {
                VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while creating VCMS Other menu: ".__LINE__);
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
            'admin_menus_status'    => 1
        );

        if(!$menuModel->insertMenu($menuData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - There was an error while creating menu for module: ".__LINE__);
            return;
        }

        return true;
    }

    /**
     * Creating module template.
     */
    private function __createTemplate() {
        $moduleName = $this->_entity->getClass();
        $moduleTitle = $this->_entity->getTitle();

        if(empty($moduleName)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module's class name to create its template: ".__LINE__);
            return;
        }

        $this->__copy($moduleName,$moduleTitle,$this->__templateSource,$this->__rootPath);

        return true;
    }

    /**
     * Copy template folder & file for module
     * @param $moduleName (string) - Name of module or its class.
     * @param $moduleTitle (string) - Title of module.
     * @param $src (string) - path of template folder.
     * @param $dest (string) - path to copy to.
     */
    private function __copy($moduleName,$moduleTitle,$src,$dest) {
        $dir_handle = opendir($src);
        while ($file = readdir($dir_handle)) {
            if($file == "." || $file == ".." || $file == "readme.txt") continue;

            $srcFile = $file;
            $destFile = $file;
            if(strpos($file,"MN")!==false) $destFile = str_replace("MN",$moduleName,$destFile);

            if (is_dir($src . "/" . $srcFile)) {
                if (!is_dir($dest . "/" . $destFile))
                    mkdir($dest . "/" . $destFile);
                self::__copy($moduleName,$moduleTitle,$src . "/" . $srcFile, $dest . "/" . $destFile);
            } else {
                $fileContent = file_get_contents($src . "/" . $srcFile);
                $fileContent = str_replace('mnk',strtolower($moduleName),$fileContent);
                $fileContent = str_replace('Mnt',ucwords($moduleTitle),$fileContent);
                $fileContent = str_replace('MN',$moduleName,$fileContent);

                file_put_contents($dest. "/" . $destFile,$fileContent);
            }
        }
        closedir($dir_handle);
    }

    public function getModule($moduleId=0) {
        $moduleId = intval($moduleId);
        if(!$moduleId) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module with specified id: ".__LINE__);
            return;
        }

        $moduleData = $this->get(array(),array($this->_primaryKey => $moduleId));
        if(empty($moduleData)) {
            VSDebug::log(__CLASS__."::".__FUNCTION__." - No module with specified id: ".__LINE__);
            return;
        }

        $module = clone $this->_entity->init(current($moduleData));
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
    public function updateStatus($field="",$status=false,$moduleId=0) {
        $moduleId = intval($moduleId);
        $result = $this->update(array($this->_fieldPrefix.$field => $status),array($this->_primaryKey => $moduleId));
        if($result === false) return;

        return true;
    }

    public function getAll() {
        $modulesData = $this->get(array(),array(),"ORDER BY modules_class");
        foreach($modulesData as $k => $v) {
            $moduleItem = clone $this->_entity->init($v);
            $moduleItem->checkUpdate();
            $this->_modules[$moduleItem->getId()] = $moduleItem;
        }

        return $this->_modules;
    }
}
