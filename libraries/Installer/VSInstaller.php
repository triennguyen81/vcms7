<?php
/**
 * Class VSInstaller - Module installation.
 * This class is VCMS Installer library to handle module installation.
 * PHP version 5.6
 * @category Library
 * @package Installer
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.0
 */

class VSInstaller
{
    /**
     * Module title.
     * @var string
     */
    private $__title       = "";

    /**
     * Module description.
     * @var string
     */
    private $__description = "";

    /**
     * Module class.
     * @var string
     */
    private $__class       = "";

    /**
     * Parent class of module.
     * Can be understood that this module is child module of another module.
     * @var string
     */
    private $__parentClass = "";

    /**
     * Module version.
     * @var string
     */
    private $__version     = "";

    /**
     * VCMS version, the version that this module is compatible with.
     * @var string
     */
    private $__cmsVersion  = "";

    /**
     * Dependent modules that this module depend on.
     * @var array
     */
    private $__dependencies = array();

    private static $__instance = null;

    /**
     * Object to control Installer schema.
     * @var VSInstallerData
     */
    protected $_installerData  = null;

    /**
     * List menus of this module.
     * @var array
     */
    private $__menuItems   = array();

    /**
     * Caching array to store loaded class. Just for better performance.
     * @var array
     */
    private $__loadedClass = array();

    /**
     * Get the installer class of module.
     * @param  string $moduleName - Module name to get installer class.
     * @return string             - Installer class name.
     */
    public static function getInstallerClass($moduleName = "")
    {
        return VS . ucfirst($moduleName) . INSTALL;
    }

    /**
     * Init installer data, mainly for pulling schema of dependencies to validate.
     */
    protected function _init()
    {
        // Getting schema of dependencies
        if (count($this->__dependencies)) {
            foreach ($this->__dependencies as $dependency) {
                $installerClass = $this->getInstallerClass($dependency);
                $dep            = VSInstaller::getInstance()->load($installerClass);
                $dep->init();
                $tables  = $dep->_installerData->getTables();
                $columns = $dep->_installerData->getColumns();
                $this->_installerData->addDependentData($tables, $columns);
            }
        }
    }

    /**
     * Start installation processing including transaction.
     */
    public function start()
    {
        $this->_installerData->start();
    }

    /**
     * Rollback the transaction.
     */
    public function back()
    {
        $this->_installerData->back();
    }

    /**
     * Commit the transaction.
     * @return [type] [description]
     */
    public function end()
    {
        $this->_installerData->end();
    }

    /**
     * Get list menus of this module.
     * @return array - List of menu items.
     */
    public function getMenuItems()
    {
        return $this->__menuItems;
    }

    /**
     * Get the first menu title of this module.
     * @return string - Title of menu.
     */
    public function getMenu()
    {
        reset($this->__menuItems);
        return current($this->__menuItems['title']);
    }

    /**
     * Set icon for current menu.
     * @param  string $icon - Icon name.
     */
    public function setIcon($icon)
    {
        $this->__menuItems['icon'][] = $icon;
        return $this;
    }

    /**
     * Add admin menu for this module.
     * @param  string $name - Menu name.
     * @param  string $path - Path of menu.
     */
    public function addMenu($name, $path = "")
    {
        $this->__addMenuItem($name, $path);

        return $this;
    }

    /**
     * Add a menu item.
     * @param  string $name - Name of menu.
     * @param  string $path - Path of menu.
     */
    private function __addMenuItem($name, $path)
    {
        $this->__menuItems['path'][]  = $path;
        $this->__menuItems['title'][] = $name;
    }

    /**
     * Uninstall module.
     * @return boolean - true or false.
     */
    public function uninstall()
    {
        return $this->_installerData->uninstall();
    }

    /**
     * Create a table defined in installer data.
     * @param  string $tableName
     */
    public function createTable($tableName = "", $version = "") {
        $this->_installerData->createTable($tableName, $version);
    }

    /**
     * Upgrade module.
     * @return boolean - true or false.
     */
    public function upgrade()
    {
        return $this->_installerData->runQueries();
    }

    /**
     * Install module.
     * @return boolean - true or false.
     */
    public function install()
    {
        return $this->_installerData->runQueries();
    }

    /**
     * Getting installation errors.
     * @return array - Error messages.
     */
    public function getErrors()
    {
        return $this->_installerData->getErrors();
    }

    /**
     * Validate module for upgrading.
     * @param  string $fromVersion - Module current version.
     * @return boolean             - Installer valid or not.
     */
    public function validateUpgrade($fromVersion)
    {
        return $this->_installerData->validateUpgrade($fromVersion);
    }

    /**
     * Validate module for installing.
     * @return boolean - Installer valid or not.
     */
    public function validateInstall()
    {
        return $this->_installerData->validateInstall();
    }

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        $this->_installerData = new VSInstallerData();
    }

    /**
     * Check if this module has denpendencies.
     * @return boolean - true or false.
     */
    public function hasDependencies()
    {
        if (count($this->__dependencies) > 0) {
            return true;
        }

        return false;
    }

    /**
     * Check if this module is compatible with current VCMS version.
     * @return boolean - true or false.
     */
    public function isCompatible()
    {
        return VSVersion::create($this->getCMSVersion())->isEarlier(
            VSVersion::create(VERSION)
        );
    }

    /**
     * Get VCMS version that this module compatible with.
     * @return string - VCMS version.
     */
    public function getCMSVersion()
    {
        return $this->__cmsVersion;
    }

    /**
     * Get dependencies property.
     * @return array - List of dependent modules.
     */
    public function getDependencies()
    {
        return $this->__dependencies;
    }

    /**
     * Get parent class property.
     * @return string - Name of parent class.
     */
    public function getParentClass()
    {
        return $this->__parentClass;
    }

    /**
     * Get module's version property.
     * @return string - Version.
     */
    public function getVersion()
    {
        return $this->__version;
    }

    /**
     * Get description of module.
     * @return string - Module description.
     */
    public function getDescription()
    {
        return $this->__description;
    }

    /**
     * Get title property.
     * @return string - Module title.
     */
    public function getTitle()
    {
        return $this->__title;
    }

    /**
     * Get class property.
     * @return string - Class name.
     */
    public function getClass()
    {
        return $this->__class;
    }

    /**
     * Checking if this installer is for a core module.
     * @return boolean.
     */
    public function isCore()
    {
        $coreModules = VSModule::getCores();

        if (in_array($this->getClass(), $coreModules)) {
            return true;
        }

        return false;
    }

    /**
     * Set dependent modules of this module.
     * @param mixed - (String, [string]) or array of modules' name.
     */
    protected function _setDependencies()
    {
        $args = func_get_args();
        foreach ($args as $k => $arg) {
            if (is_array($arg)) {
                $this->__dependencies = array_merge($arg, $this->__dependencies);
            } else {
                if (in_array($arg, $this->__dependencies)) {
                    return;
                }

                $this->__dependencies[] = $arg;
            }
        }
    }

    /**
     * Set version of VCMS that the module is compatible with.
     * @param  string $version - Version of VCMS.
     */
    protected function _setCMSVersion($version)
    {
        $this->__cmsVersion = $version;
    }

    /**
     * Set class for module.
     * @param $moduleClass (mixed) - instant of object or class name string.
     */
    protected function _setClass($argument)
    {
        if (is_object($argument)) {
            $moduleClass = get_class($argument);
        } else {
            $moduleClass = strval($argument);
        }

        $this->__class = VSModule::parse($moduleClass);
    }

    /**
     * Set parent class of module. For dependencies and inheritances checking.
     * @param  string $parentClass - Parent class of module.
     */
    protected function _setParentClass($parentClass)
    {
        $parentClass = VSModule::parse($parentClass);

        $this->__dependencies[] = $parentClass;
        $this->__parentClass    = $parentClass;
    }

    /**
     * Set module description.
     * @param  string $description - Module description.
     */
    protected function _setDescription($description)
    {
        $this->__description = $description;
    }

    /**
     * Set module title.
     * @param  string $title - Module title.
     */
    protected function _setTitle($title)
    {
        $this->__title = $title;
    }

    /**
     * Module set the module version for version checking to notify module update.
     * @param  string $version - Verstion tring
     */
    protected function _setVersion($version)
    {
        $versionNum = floatval($version);
        if ($versionNum < 1) {
            throw new VSException("Version is in invalid format, please set it with format: x.x");
        }

        $this->__version = $version;
    }

    /**
     * Get installer file name from specified class.
     * @param $className - Specified class name to get installer filename.
     * @return string - File name of installer.
     */
    public static function getFileName($className = "")
    {
        return self::parse($className) . PHP_EXT;
    }

    /**
     * Parse a class to installer class.
     * @param $className (string) - Specified class to identify its installer.
     * @return string - Installer class with format VS[Name]Installer.
     */
    public static function parse($className = "")
    {
        $moduleName = VSModule::parse($className);

        return VS . $moduleName . INSTALL;
    }

    /**
     * Get installer path from a class name.
     * @param $className (string) - Specified class name to get installer path.
     * @return string - path to installer, false if installer not exists.
     */
    public static function getPath($className = "")
    {
        $modulePath = VSModule::getPath($className);
        if ($modulePath === false) {
            return false;
        }

        $path = $modulePath . self::getFileName($className);

        if (file_exists($path)) {
            return $path;
        }

        return false;
    }

    /**
     * Load installer class.
     * @param $className (string) - Installer class name.
     * @return installer return instant of this object
     */
    public function load($className = "")
    {
        if (empty($className)) {
            throw new VSException(__METHOD__ . " - Could not identify the entity to load");
        }

        $installerPath  = $this->getPath($className);
        $installerClass = $this->parse($className);
        if ($installerPath === false) {
            throw new VSException(__METHOD__ . " - Could not locate installer: " . $installerPath);
        }

        if (isset($this->__loadedClass[$installerClass])) {
            return $this->__loadedClass[$installerClass];
        }

        require_once $installerPath;
        $installer                                   = new $installerClass();
        $this->__loadedClass[$installer->getClass()] = $installer;

        return $installer;
    }
}
