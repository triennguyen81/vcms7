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

     public function installModule() {
        return $this->_installerData->installModule();
     }

     public function getErrors() {
        return $this->_installerData->getErrors();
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

     protected function __construct()
     {
        $this->_installerData = VSInstallerData::getInstance();
     }

     public function __call($method, $args)
     {
         return $this->processCall($method, $args);
     }

     protected function processCall($method, $args)
     {
         if($method == '_setDependencies') {
             if(is_array($args[0]))
                $this->__dependencies = array_merge($args[0],$this->__dependencies);
             else {
                 foreach($args as $v)
                    $this->__dependencies[] = $v;
             }
         }
     }

     public function isCompatible() {
         $cmsVersion = "1.0"; // Just for testing, this should be get from setting or defined cms version constant

         $aCMSVersion = VSArray::getVersion($cmsVersion);
         $aCompatibleVersion = VSArray::getVersion($this->getCMSVersion());

         if($aCompatibleVersion[0] < $aCMSVersion[0]) return FALSE;

         if($aCompatibleVersion[1] < $aCMSVersion[1]) return FALSE;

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
             throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not identify the entity to load: " . __LINE__);
         }

         $installerPath = VSString::getModulePath($installerClass).$installerClass.PHP_EXT;

         if (file_exists($installerPath)) {
             $installer     = VSLoad::getInstance()->load($installerClass, $installerPath);

             return $installer;
         }

         throw new Exception(__CLASS__."::".__FUNCTION__." - Could not load installer: ".$installerClass);
     }
 }
