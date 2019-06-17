<?php
/**
 * Class VSVirtual
 * @category Library
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.0
 */

class VSVirtual extends VSModelBackend
{
    private static $__instance = null;
    private $__moduleName      = '';

    protected $_tableName   = TABLE_PREFIX . 'virtuals';
    protected $_primaryKey  = 'virtuals_id';
    protected $_fieldPrefix = 'virtuals_';
    public $lang;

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

    /**
     * Check if current path running by a virtual module,
     * then revert path to real module path.
     * @param  string $path - Path to check.
     * @return string       - Path after revert process.
     */
    public function revertPath($path = '')
    {
        if (empty($path)) {
            return $path;
        }

        $parts = explode('/', $path);
        try {
            $module = $this->getByClass(current($parts));
            if ($module === false) {
                return $path;
            }

            $parts[0] = $module->getParentClass();
        } catch (VSException $e) {
            return $path;
        }

        return implode('/', $parts);
    }

    /**
     * Translate path if request is in virtual application.
     * @param  string $path - Path to translate.
     * @return string       - Path after translated.
     */
    public function translatePath($path = '')
    {
        // If path is empty, nothing to translate
        if (empty($path)) {
            return $path;
        }

        // Checking if request is in virtual app
        if ($this->isInVirtualApp()) {
            // Get module name from path
            $modulePath   = VSString::getFirst($path);
            $moduleName   = ucfirst($modulePath);
            $aliasModules = VSModule::getAlias();
            // If path is not module that allow to be alias, don't translate
            if (!in_array($moduleName, $aliasModules)) {
                return $path;
            }

            // Get module from request
            $requestPath = VSRequest::vs(0);
            if ($requestPath != $modulePath && !empty($requestPath)) {
                $path = str_replace($modulePath, $requestPath, $path);
            }
        }

        return $path;
    }
    /**
     * Checking if view file for virtual module is exist.
     * If yes, return virtual module, else return passed module.
     * @param  string $moduleName   - Module name to check.
     * @param  string $functionName - Function name to check.
     * @return string               - Module name after checking.
     */
    public function translateView($moduleName = '', $functionName = '')
    {
        if (empty($moduleName) || empty($functionName)) {
            throw new VSException(__METHOD__ . ' - Module name and function name is empty');
        }

        if (!$this->isInVirtualApp()) {
            return $moduleName;
        }

        if (file_exists($this->__getTemplatePath($functionName))) {
            return $this->getModuleName();
        }

        return $moduleName;
    }

    /**
     * Get theme path of virtual module.
     * @param  string $functionName - Function name to identify path to template.
     * @return string               - Path to template.
     */
    private function __getTemplatePath($functionName = '')
    {
        if (empty($functionName)) {
            throw new VSException(__METHOD__ . ' - Function name is empty');
        }

        $moduleName = $this->getModuleName();
        $themePath  = VSView::getInstance()->getPath();

        return $themePath . $moduleName . DS . $functionName . VIEW_EXT;
    }

    /**
     * Get virtual module that is running.
     * @return string Name of virtual module.
     */
    public function getModuleName()
    {
        if (!empty($this->__moduleName)) {
            return $this->__moduleName;
        }

        $this->__moduleName = ucfirst(VSRequest::vs(0));

        return $this->__moduleName;
    }

    /**
     * Check if a request is in virtual application.
     * @return boolean
     */
    public function isInVirtualApp()
    {
        if (defined('VS_INSTALL')) {
            return false;
        }

        $moduleName = VSRequest::vs(0);
        if ($this->hasModule($moduleName)) {
            $this->__moduleName = ucfirst($moduleName);
            return true;
        }

        return false;
    }

    public static function translateModule($moduleName = '')
    {
        $virtual = self::getInstance();

        $module = $virtual->getByClass($moduleName);
        if (false !== $module) {
            return $module->getParentClass();
        }

        return $moduleName;
    }

    public static function getByClass($className = '')
    {
        if (empty($className)) {
            throw new VSException(__METHOD__ . ' - Class name cannot be empty');
        }

        $virtual = static::getInstance();
        $data = $virtual->get(array(), array($virtual->_fieldPrefix . 'class' => $className));
        if (empty($data)) {
            return false;
        }

        $item = $virtual->parseEntity(current($data));

        return $item;
    }

    /**
     * Check if module is installed and activated.
     * @param $moduleClass (string) - Module name to check.
     * @return boolean - result if module is activated.
     */
    public static function publicCheck($moduleClass = '')
    {
        if (empty($moduleClass)) {
            return false;
        }

        $instance = self::getInstance();

        $result = $instance->count(
            $instance->_fieldPrefix . 'class = ' . $instance->doQuote($moduleClass)
            . ' AND ' . $instance->_fieldPrefix . 'status = 1'
        );

        return $result > 0;
    }

    public function hasModule($moduleName = '')
    {
        $moduleName = strtolower($moduleName);
        $result     = $this->count($this->_fieldPrefix . 'class=' . $this->doQuote($moduleName));
        if ($result > 0) {
            return true;
        }

        return false;
    }
}
