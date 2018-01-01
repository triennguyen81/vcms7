<?php
/**
 * Class VSLoad
 * @category Library
 * @package Load
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */
class VSLoad
{
    /**
     * Where the instance of the actual class is stored.
     * @var $__instance object
     */
    private static $__instance = null;
    /**
     * Store loaded class for later load.
     * @var array
     */
    private $__loadedClasses = array();

    /**
     * The name of the class to load
     * @var $__className string
     */
    private $__className = null;

    /**
     * The path to the class to load
     * @var $__classPath string
     */
    private $__classPath = null;

    /**
     * Set the name of the class this LazyLoader should proxy
     * at the time of instantiation
     * @param $this->__className string
     */
    protected function __construct()
    {
    }

    /**
     * Get a loaded class.
     * @return object - an instance of loaded class.
     */
    public function get($className = "") {
        if (isset($this->__loadedClasses[$className])) {
            return $this->__loadedClasses[$className];
        }

        return false;
    }

    /**
     * Set class name.
     * @param  string $__className
     */
    public function setClassName($__className)
    {
        if (null !== $__className) {
            $this->__className = $__className;
        }
    }

    /**
     * Get class name.
     * @return string
     */
    public function getClassName()
    {
        return $this->__className;
    }

    /**
     * Set class path.
     * @param  string $__classPath
     */
    public function setClassPath($__classPath)
    {
        if (null !== $__classPath) {
            $this->__classPath = $__classPath;
        }
    }

    /**
     * Get class path.
     * @return string
     */
    public function getClassPath()
    {
        return $this->__classPath;
    }

    /**
     * Get the instance of the class this LazyLoader is proxying.
     * If the instance does not already exist then it is initialised.
     * @return object An instance of the class this LazyLoader is proxying
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Load a class with specified class name and path.
     * @param  string $className
     * @param  string $classPath
     * @return Instance of loaded class
     */
    public function load($className = null, $classPath = null)
    {
        if (empty($className) && empty($classPath)) {
            throw new VSException(__METHOD__ . " - Class name or path not found");
        }

        $this->setClassName($className);
        $this->setClassPath($classPath);
        if (!isset($this->__loadedClasses[$className])) {
            $this->__loadedClasses[$className] = $this->__initInstance();
        }

        return $this->__loadedClasses[$className];
    }

    /**
     * Load an instance of the class that is being proxied.
     * @return object An instance of the class this LazyLoader is proxying
     */
    private function __initInstance()
    {
        // VSDebug::log('Loaded: ' . $this->__className);
        require_once $this->__classPath;
        $className = $this->__className;

        return new $className();
    }
}
