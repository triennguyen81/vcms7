<?php
/**
 * Class VSInstaller
 */

 class VSInstaller {
     private $__title = "";
     private $__description = "";
     private $__class = "";
     private $__parentClass = "";
     private $__version = "";
     private $__cmsVersion = "";

     private $__dependencies = array();

     private static $__instance = null;
     protected $_installerData = null;

     private $__menuName = "";
     private $__menuItems = array();
     private $__loadedClass = array();

     public static function getInstallerClass($moduleName = "") {
        return VS . ucfirst($moduleName) . INSTALL;
     }

     protected function _init() {
         // Getting schema of dependencies
         if(count($this->__dependencies)) {
             foreach($this->__dependencies as $dependency) {
                 $installerClass = $this->getInstallerClass($dependency);
                 $dep = $this->load($installerClass);
                 $dep->init();
                 $tables = $dep->_installerData->getTables();
                 $columns = $dep->_installerData->getColumns();
                 $this->_installerData->addDependentData($tables,$columns);
             }
         }
     }

     /**
      * Start installation processing including transaction.
      */
     public function start() {
         $this->_installerData->start();
     }

     public function back() {
         $this->_installerData->back();
     }

     public function end() {
        $this->_installerData->end();
     }

     public function getMenuItems() {
         return $this->__menuItems;
     }

     public function getMenu() {
        reset($this->__menuItems);
        return current($this->__menuItems['title']);
     }

     public function setIcon($icon) {
         $this->__menuItems['icon'][] = $icon;
         return $this;
     }

     public function addMenu($name,$path="") {
        $this->__addMenuItem($name,$path);

        return $this;
     }

     private function __addMenuItem($name,$path) {
         $this->__menuItems['path'][] = $path;
         $this->__menuItems['title'][] = $name;
     }

     private function __setMenu($name = "") {
         if(empty($name)) $menuName = $this->getTitle();
         else $menuName = $name;

         $this->__menuName = $menuName;
     }

     public function uninstall() {
         return $this->_installerData->uninstall();
     }

     public function upgrade() {
        return $this->_installerData->runQueries();
     }

     public function install() {
        return $this->_installerData->runQueries();
     }

     public function getErrors() {
        return $this->_installerData->getErrors();
     }

     public function validateUpgrade($fromVersion) {
        return $this->_installerData->validateUpgrade($fromVersion);
     }

     public function validateInstall() {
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

     public function hasDependencies() {
        if(count($this->__dependencies) > 0) return true;
        return false;
     }

     public function isCompatible() {
         list($cMajor,$cMinor) = VSArray::getVersion(VERSION);
         list($iMajor,$iMinor) = VSArray::getVersion($this->getCMSVersion());

         if($iMajor < $cMajor) return FALSE;

         if($iMajor == $cMajor && $iMinor < $cMinor) return FALSE;

         return TRUE;
     }

     public function getCMSVersion() {
         return $this->__cmsVersion;
     }

     public function getDependencies() {
         return $this->__dependencies;
     }

     public function getParentClass() {
         return $this->__parentClass;
     }

     public function getVersion() {
         return $this->__version;
     }

     public function getDescription() {
         return $this->__description;
     }

     public function getTitle() {
         return $this->__title;
     }

     public function getClass() {
         return $this->__class;
     }

     public function isCore() {
         $moduleJsonPath = VS_CONFIG_PATH . 'constants' . JSON_EXT;
         $coreModules    = VSJson::decode($moduleJsonPath)['modules_cores'];

         if(in_array($this->getClass(),$coreModules)) return true;

         return false;
     }

     protected function _setDependencies() {
         $args = func_get_args();
         foreach($args as $k => $arg) {
             if(is_array($arg))
                $this->__dependencies = array_merge($arg,$this->__dependencies);
             else {
                if(in_array($arg,$this->__dependencies)) return;
                $this->__dependencies[] = $arg;
             }
         }
     }

     protected function _setCMSVersion($version) {
         $this->__cmsVersion = $version;
     }

     /**
      * Set class for module.
      * @param $moduleClass (mixed) - instant of object or class name string.
      */
     protected function _setClass($argument) {
         if(is_object($argument)) {
             $moduleClass = VSString::getModuleName(get_class($argument));
         }
         else $moduleClass = strval($argument);

         $this->__class = $moduleClass;
     }

     protected function _setParentClass($parentClass) {
         $this->__dependencies[] = $parentClass;
         $this->__parentClass = $parentClass;
     }

     protected function _setDescription($description) {
         $this->__description = $description;
     }

     protected function _setTitle($title) {
         $this->__title = $title;
     }

     protected function _setVersion($version) {
         $versionNum = floatval($version);
         if($versionNum < 1)
            throw new Exception("Version is in invalid format, please set it with format: x.x");
        $this->__version = $version;
     }

     /**
      * Load installer class.
      * @param $installerClass (string) - Installer class name.
      * @return installer instant
      */
     public function load($installerClass) {
         if (empty($installerClass)) {
             throw new Exception(__METHOD__." - Could not identify the entity to load");
         }

         $installerPath = VSString::getModulePath($installerClass).$installerClass.PHP_EXT;
         if (!file_exists($installerPath)) {
             throw new VSException(__METHOD__." - Could not load installer: ".$installerClass);
         }

         if(isset($this->__loadedClass[$installerClass])) return $this->__loadedClass[$installerClass];

         require_once $installerPath;
         $installer = new $installerClass();
         $this->__loadedClass[$installer->getClass()] = $installer;

         return $installer;
     }
 }
