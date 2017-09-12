<?php
/**
 * Class VSEvent
 * A VCMS event handler class.
 * @category Library
 * @package Event
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since 7.4
 */

class VSEvent {
    /**
     * Store listened event.
     * @var array
     */
    private static $__events = array();
    private static $__loadedEvents = array();

    /**
     * Initialize system event listener.
     */
    public static function init() {
        // For event handler, just temporary hard code and place here,
        // later will manage from database
        if(VSModule::checkInstall('Pos')) {
            VSEvent::load('Pos');
        }

        if(VSModule::checkInstall('Warehouse')) {
            VSEvent::load('Warehouse');
        }
    }

    /**
     * Listen an event and store callback method.
     * @param  string $name     - Name of event to listen.
     * @param  string $callback - Callback method for event triggering later.
     */
    public static function listen($name, $callback) {
        self::$__events[$name][] = $callback;
    }

    /**
     * Trigger an event.
     * @param  string $name - Name of event to trigger.
     */
    public static function trigger($name) {
        if(!isset(self::$__events[$name])) return;

        $results = array();
        foreach (self::$__events[$name] as $event => $callback) {
            $arguments = func_get_args();
            // Shift first arguments to remove trigger key
            VSArray::shift($arguments);
            $results[$name] = call_user_func_array($callback, $arguments);
        }

        return $results;
    }

    /**
     * Get controller path.
     * @param  string $className - Class name to get its path.
     * @return string
     */
    private static function __getPath($className = "")
    {
        $modulePath = VSModule::getPath($className);
        if ($modulePath === false) {
            return false;
        }

        return $modulePath . "EventHandler".DS;
    }

    /**
     * Load module event
     * @param  string $moduleName
     * @param  string $eventClass - If empty, load all event of module.
     */
    public static function load($moduleName, $eventClass = "") {
        $path = self::__getPath($moduleName);
        // Load all event if empty event class specified
        if(empty($eventClass)) {
            $files = VSDir::all($path);
            foreach($files as $file) {
                // Get class
                $className = VSString::replace($file->name(),PHP_EXT);
                if(isset(self::$__loadedEvents[$className])) continue;
                // Load event
                self::__loadEvent($file->path(), $className);
            }
        }
        else {
            $eventClassName = VS.$moduleName.$eventClass."EventHandler";
            $filePath = $path.$eventClassName.PHP_EXT;
            self::__loadEvent($filePath, $eventClassName);
        }
    }

    /**
     * Load an event by path and class name.
     * @param  string $path
     * @param  string $className
     */
    private static function __loadEvent($path, $className) {
        // Require file
        require_once($path);
        // Initialize event
        $eventHandler = new $className;
        if(!$eventHandler instanceof VSEventHandlerInterface) {
            throw new VSException(__METHOD__." - An event handler must be inherited from VSEventHandlerInterface");
        }

        $eventHandler->init();
        self::$__loadedEvents[$className] = true;
    }
}
