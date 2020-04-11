<?php
/**
 * Class VSModule
 * @category Library
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSModule extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'modules';
    protected $_primaryKey  = 'modules_id';
    protected $_fieldPrefix = 'modules_';

    /**
     * Store the checked install result of modules
     * @var array
     */
    protected static $_installed = [];

    /**
     * Json file name contain list of modules.
     * @var string
     */
    protected static $_jsonName = 'modules';

    /**
     * Decoded json cache.
     * @var array
     */
    private static $__decodedJson;

    private static $__instance = null;

    /**
     * Block process if module version is ealier than specified version.
     *
     * @param string $moduleName - Module name to check version.
     * @param VSVersion $fromVersion - Specified version to block the earlier one.
     * @param function $callback - Specified callback function if version is valid. This usually use anonymous function.
     * @return mixed - Return result from callback function.
     */
    public static function blockVersion($moduleName, VSVersion $fromVersion, $callback) {
        $instance = self::getInstance();
        $module = $instance->getByClass($moduleName);
        if(null === $module) {
            throw new VSException(__METHOD__.' - Specified module does not existed');
        }

        if($module->getVersion()->isEarlier($fromVersion)) return;

        return $callback();
    }

    /**
     * Get a module by specified class name.
     *
     * @param string $className
     * @return VSModuleEntity|null
     */
    public function getByClass($className = ''):?VSModuleEntity
    {
        if (empty($className)) {
            throw new VSException(__METHOD__ . ' - Class name cannot be empty');
        }

        $data = $this->first([], [$this->_fieldPrefix . 'class' => $className]);
        if (empty($data)) {
            return null;
        }

        return $this->parseEntity($data);
    }

    /**
     * Get path of module by a class name.
     * @param $className (string) - class name to identify module path.
     * @return string - path to folder of module, false if path does not exists.
     */
    public static function getPath($className = '')
    {
        $moduleName = self::parse($className);
        if (empty($moduleName)) {
            return false;
        }

        $coreModules = self::getCores();
        if (!empty($coreModules) && is_array($coreModules) && in_array($moduleName, $coreModules)) {
            $path = VS_CORE_PATH . $moduleName . DS;
            if (VSDir::exists($path)) {
                return $path;
            } else {
                return false;
            }
        }

        $path = VS_EXTEND_PATH . $moduleName . DS;
        if (VSDir::exists($path)) {
            return $path;
        }

        return false;
    }

    /**
     * Parse an object or class name to module name.
     * @return string - Module name.
     */
    public static function parseName($object):string
    {
        return self::parse(
            is_object($object)?get_class($object):$object
        );
    }

    /**
     * Parse a class name to module name.
     * @param  string $className - name of class to parse to module name.
     * @return string - Module name.
     */
    public static function parse($className = '', $forceBackend = false):string
    {
        return VSString::ucFirst(VSString::replace($className, [
            VS,
            INSTALL,
            BACKEND,
            FRONTEND,
            CONTROLLER,
            MODEL,
            ENTITY
        ]));
    }

    /**
     * Getting list of modules that allowed to be alias.
     * @return array - list of alias modules.
     */
    public static function getAlias()
    {
        if (!empty(self::$__decodedJson)) {
            return self::$__decodedJson['allow_alias'];
        }

        $modules             = VSJson::decodeFile(self::$_jsonName);
        self::$__decodedJson = $modules;

        return $modules['allow_alias'];
    }

    /**
     * Getting list of core modules.
     * @return array - list of core modules.
     */
    public static function getCores()
    {
        if (!empty(self::$__decodedJson)) {
            return self::$__decodedJson['core_modules'];
        }

        $modules             = VSJson::decodeFile(self::$_jsonName);
        self::$__decodedJson = $modules;

        return $modules['core_modules'];
    }

    /**
     * Check if module is installed and activated for public.
     * @param $moduleClass (string) - Module name to check.
     * @return boolean - result if module is valid for public.
     */
    public static function publicCheck($moduleClass = '')
    {
        if (empty($moduleClass)) {
            return false;
        }

        $result = self::getInstance()->count(
            self::getInstance()->_fieldPrefix . 'class=' .
            self::getInstance()->doQuote(ucfirst($moduleClass)) .
            ' AND ' . self::getInstance()->_fieldPrefix . 'is_public=1' .
            ' AND ' . self::getInstance()->_fieldPrefix . 'status=1'
        );

        if ($result > 0) {
            return true;
        }

        return false;
    }

    /**
     * Checking if a module is installed.
     * @param $moduleClass (string) - Module name to check.
     * @return boolean - result if module is istalled.
     */
    public static function checkInstall($moduleClass = '')
    {
        // Absolutely false if module class is empty
        if (empty($moduleClass)) {
            return false;
        }

        if (isset(self::$_installed[$moduleClass])) {
            return self::$_installed[$moduleClass];
        }

        $result = false;
        $static = self::getInstance();

        $count = $static->count(
            $static->_fieldPrefix . 'class=' . $static->doQuote(ucfirst($moduleClass)));

        if ($count > 0) {
            $result = true;
        }

        self::$_installed[$moduleClass] = $result;

        return $result;
    }

    /**
     * Checking if a module is exist (both real and virtual)
     * @param  string $moduleClass [description]
     * @return [type]              [description]
     */
    public static function checkExist($moduleClass = '')
    {
        $real = self::getInstance()->checkInstall($moduleClass);

        if (!$real) {
            return VSVirtual::getInstance()->hasModule($moduleClass);
        }

        return $real;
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
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}
