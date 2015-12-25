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
     * @var $__class_name string
     */
    private $__class_name = null;

    /**
     * The path to the class to load
     * @var $__class_path string
     */
    private $__class_path = null;

    /**
     * Set the name of the class this LazyLoader should proxy
     * at the time of instantiation
     * @param $this->__class_name string
     */
    public function __construct($__class_name = null, $__class_path = null)
    {
        if (empty($__class_name) && empty($__class_path)) {
            return false;
        }
        $this->setClassName($__class_name);
        $this->setClassPath($__class_path);
    }

    public function setClassName($__class_name)
    {
        if (null !== $__class_name) {
            $this->__class_name = $__class_name;
        }
    }

    public function getClassName()
    {
        return $this->__class_name;
    }

    public function setClassPath($__class_path)
    {
        if (null !== $__class_path) {
            $this->__class_path = $__class_path;
        }
    }

    public function getClassPath()
    {
        return $this->__class_path;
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
        VSDebug::log('Loaded: ' . $this->__class_name);
        require_once $this->__class_path;
        $class_name = $this->__class_name;
        return new $this->__class_name();
    }

    /**
     * Magic Method to call functions on the class that is being proxied.
     * @return mixed Whatever the requested method would normally return
     */
    public function __call($name, $arguments)
    {
        $this->__instance = $this->getInstance();
        VSDebug::log('Called: ' . $this->__class_name . '->' . $name . '(' . print_r($arguments, true) . ');');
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
        //VSDebug::log('Getting property: ' . $this->__class_name . '->' . $name);
        return $this->getInstance()->$name;
    }

    public function __set($name, $value)
    {
        //VSDebug::log('Setting property: ' . $this->__class_name . '->' . $name);
        $this->getInstance()->$name = $value;
    }

    public function __isset($name)
    {
        //VSDebug::log('Checking isset for property: ' . $this->__class_name . '->' . $name);
        return isset($this->getInstance()->$name);
    }

    public function __unset($name)
    {
        //VSDebug::log('Unsetting property: ' . $this->__class_name . '->' . $name);
        unset($this->getInstance()->$name);
    }
}
