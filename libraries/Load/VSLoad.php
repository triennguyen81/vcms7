<?php
/**
 * @author Simon Holywell <treffynnon@php.net>
 */
class VSLoad
{
    /**
     * Where the instance of the actual class is stored.
     * @var $__instance object
     */
    private $__instance = null;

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
    public function __construct($__className = null, $__classPath = null)
    {
        if (empty($__className) && empty($__classPath)) {
            return false;
        }
        $this->setClassName($__className);
        $this->setClassPath($__classPath);
    }

    public function setClassName($__className)
    {
        if (null !== $__className) {
            $this->__className = $__className;
        }
    }

    public function getClassName()
    {
        return $this->__className;
    }

    public function setClassPath($__classPath)
    {
        if (null !== $__classPath) {
            $this->__classPath = $__classPath;
        }
    }

    public function getClassPath()
    {
        return $this->__classPath;
    }

    /**
     * Get the instance of the class this LazyLoader is proxying.
     * If the instance does not already exist then it is initialised.
     * @return object An instance of the class this LazyLoader is proxying
     */
    public function getInstance()
    {
        if (null === $this->__instance) {
            $this->__instance = $this->initInstance();
        }
        return $this->__instance;
    }

    /**
     * Load an instance of the class that is being proxied.
     * @return object An instance of the class this LazyLoader is proxying
     */
    private function initInstance()
    {
        VSDebug::log('Loaded: ' . $this->__className);
        require_once $this->__classPath;
        $class_name = $this->__className;
        return new $class_name();
    }

    /**
     * Magic Method to call functions on the class that is being proxied.
     * @return mixed Whatever the requested method would normally return
     */
    public function __call($name, $arguments)
    {
        $this->__instance = $this->getInstance();
        VSDebug::log('Called: ' . $this->__className . '->' . $name . '(' . print_r($arguments, true) . ');');
        return call_user_func_array(
            array($this->__instance, $name),
            $arguments
        );
    }

    /**
     * These are the standard PHP Magic Methods to access
     * the class properties of the class that is being proxied.
     */
    public function __get($name)
    {
        VSDebug::log('Getting property: ' . $this->__className . '->' . $name);
        return $this->getInstance()->$name;
    }

    public function __set($name, $value)
    {
        VSDebug::log('Setting property: ' . $this->__className . '->' . $name);
        $this->getInstance()->$name = $value;
    }

    public function __isset($name)
    {
        VSDebug::log('Checking isset for property: ' . $this->__className . '->' . $name);
        return isset($this->getInstance()->$name);
    }

    public function __unset($name)
    {
        VSDebug::log('Unsetting property: ' . $this->__className . '->' . $name);
        unset($this->getInstance()->$name);
    }
}
