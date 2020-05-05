<?php
/**
 * Class VSEvent
 * A VCMS event handler class.
 * @category Library
 * @package Event
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.4
 */

class VSEvent
{
    /**
     * Store listened event.
     * @var array
     */
    private static $__events            = [];
    private static $__loadedEvents      = [];
    private static $__depreacatedEvents = [];

    /**
     * Add an old name that need to deprecated. The system will cause error with instruction message to help developer know to change name.
     * @param  string $eventName - Name of event to dreprecated.
     * @param  array $extra - Extra information.
     */
    public static function deprecated($eventName = '', $extra = [])
    {
        $message = 'The event [' . $eventName . '] has been deprecated.';
        if (!empty($extra['alternate'])) {
            $message .= ' Please use [' . $extra['alternate'] . '] instead.';
        }

        if (!empty($extra['method'])) {
            $message .= ' Triggered in method: ' . $extra['method'] . '.';
        }

        if (!empty($extra['line'])) {
            $message .= ' Triggered at: ' . $extra['line'];
        }

        self::$__depreacatedEvents[$eventName] = $message;
    }

    /**
     * Initialize system event listener.
     */
    public static function init()
    {
        // For event handler, just temporary hard code and place here,
        // later will manage from database
        if (VSModule::checkInstall('Pos')) {
            VSEvent::load('Pos');
        }

        if (VSModule::checkInstall('Warehouse')) {
            VSEvent::load('Warehouse');
        }
    }

    /**
     * Listen an event and store callback method.
     * @param  string $name     - Name of event to listen.
     * @param  string $callback - Callback method for event triggering later.
     */
    public static function listen($name, $callback)
    {
        self::$__events[$name][] = $callback;
    }

    /**
     * Trigger an event.
     * @param  string $name - Name of event to trigger.
     * @return mixed - Return the triggered function that's called.
     */
    public static function trigger($name, ...$params)
    {
        // If event name does not registered, nothing to do
        if (!isset(self::$__events[$name])) {
            return;
        }

        // If event deprecated, throw exception or show warning
        if (isset(self::$__depreacatedEvents[$name])) {
            if (!DEBUG) {
                throw new VSException(self::$__depreacatedEvents[$name]);
            }

            VSAlert::setWarning(self::$__depreacatedEvents[$name]);
            return;
        }

        $results = [];
        foreach (self::$__events[$name] as $event => $callback) {
            $results[$name] = call_user_func_array($callback, $params);
        }

        return $results;
    }

    /**
     * Get controller path.
     * @param  string $className - Class name to get its path.
     * @return string
     */
    private static function __getPath($className = '')
    {
        $modulePath = VSModule::getPath($className);
        if ($modulePath === false) {
            return false;
        }

        return $modulePath . 'EventHandler' . DS;
    }

    /**
     * Load module event
     * @param  string $moduleName
     * @param  string $eventClass - If empty, load all event of module.
     */
    public static function load($moduleName, $eventClass = '')
    {
        $path = self::__getPath($moduleName);
        // Load all event if empty event class specified
        if (empty($eventClass)) {
            $files = VSDir::all($path);
            foreach ($files as $file) {
                // Get class
                $className = VSString::replace($file->name(), PHP_EXT);
                if (isset(self::$__loadedEvents[$className])) {
                    continue;
                }

                // Load event
                self::__loadEvent($file->path(), $className);
            }
        } else {
            $eventClassName = VS . $moduleName . $eventClass . 'EventHandler';

            if (isset(self::$__loadedEvents[$eventClassName])) {
                return;
            }

            $filePath = $path . $eventClassName . PHP_EXT;
            self::__loadEvent($filePath, $eventClassName);
        }
    }

    /**
     * Load an event by path and class name.
     * @param  string $path
     * @param  string $className
     */
    private static function __loadEvent($path, $className)
    {
        // Require file
        require_once $path;
        // Initialize event
        $eventHandler = new $className;
        if (!$eventHandler instanceof VSEventHandlerInterface) {
            throw new VSException(__METHOD__ . ' - An event handler must be inherited from VSEventHandlerInterface');
        }

        $eventHandler->init();
        self::$__loadedEvents[$className] = true;
    }
}
