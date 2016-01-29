<?php
/**
 * Class VSModel
 */

class VSModel
{
    private static $__instance = null;
    private $__db;
    protected $_tableName;
    protected $_primaryKey;
    protected $_variables;
    protected static $loadPath = '';
    protected $_entity;

    /**
     * GetInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct($db = null)
    {
        $this->__db = $db;
    }

    public function getTableName()
    {
        return $this->_tableName;
    }

    /**
     * Start transaction
     */
    public function start()
    {
        $this->__db->start();
    }

    /**
     * Commit the transaction
     */
    public function end()
    {
        $this->__db->end();
    }

    /**
     * Start PDO Rollback
     */
    public function back()
    {
        $this->__db->back();
    }

    /**
     * Query method
     * @param  string $sql
     * @param  array  $arrayBindWhere
     * @return array
     */
    public function query($sql, $arrayBindWhere = array())
    {
        s($$this->__db);
        return $this->__db->query($sql, $arrayBindWhere);
    }

    /**
     * All method
     * @param  string $_tableName
     * @return array
     */
    public function all()
    {
        return $this->__db->all($this->_tableName);
    }

    /**
     * Get method
     * @param  array  $columns
     * @param  array  $where
     * @param  string $sql
     * @return array
     */
    public function get($columns = array(), $where = array(), $sql = '')
    {
        return $this->__db->get($this->_tableName, $columns, $where, $sql);
    }

    /**
     * Get Last Insert id by Insert query
     * @param  string $_primaryKey
     * @return integer
     */
    public function getLastRowId()
    {
        return $this->__db->getLastRowId($this->_tableName, $this->_primaryKey);
    }

    /**
     * Get Last Insert id by Insert query
     * @return integer
     */
    public function getLastInsertId()
    {
        return $this->__db->getLastInsertId();
    }

    /**
     * Get all last insert id by insert batch query
     * @return array
     */
    public function getAllLastInsertId()
    {
        return $this->__db->getAllLastInsertId();
    }

    /**
     * First method
     * @param  array  $columns
     * @param  array  $where
     * @return array
     */
    public function first($columns = array(), $where = array())
    {
        return $this->__db->first($this->_tableName, $this->_primaryKey, $columns, $where);
    }

    /**
     * Find method
     * @param  integer $id
     * @return array
     */
    public function find($id = 0)
    {
        return $this->__db->find($this->_tableName, $this->_primaryKey, $id);
    }

    /**
     * Min method
     * @param  string $field
     * @return array
     */
    public function min($field)
    {
        return $this->__db->min($this->_tableName, $field);
    }

    /**
     * Max method
     * @param  string $field
     * @return array
     */
    public function max($field)
    {
        return $this->__db->max($this->_tableName, $field);
    }

    /**
     * AVG method
     * @param  string $field
     * @return array
     */
    public function avg($field)
    {
        return $this->__db->avg($this->_tableName, $field);
    }

    /**
     * Sum method
     * @param  string $field
     * @return array
     */
    public function sum($field)
    {
        return $this->__db->sum($this->_tableName, $field);
    }

    /**
     * Count method
     * @param  string $where
     * @return array
     */
    public function count($where)
    {
        return $this->__db->count($this->_tableName, $where);
    }

    /**
     * Show Query method
     * @return string
     */
    public function showQuery()
    {
        return $this->__db->showQuery();
    }

    public static function setPath($path)
    {
        $path = !isset($path[2]) ? MODELS_PATH : $path;

        self::$loadPath = $path;
    }

    public static function resetPath()
    {
        self::$loadPath = MODELS_PATH;
    }

    public static function getPath()
    {
        $path = !isset(self::$loadPath[2]) ? MODELS_PATH : self::$loadPath;

        self::$loadPath = $path;

        return $path;
    }
    public static function loadWithPath($modelName = '', $path)
    {
        self::setPath($path);

        self::load($modelName);

        self::resetPath();
    }

    /**
     * Load VCMS Model.
     * @param $argument (mixed) - String or object to identify model to load.
     * @param $extendModel (string) - Extend model want to load.
     * @param $functionName (string) - function want to call after loading Model.
     */
    public function load($argument, $className = '', $functionName = 'index')
    {
        // Argument must be pass to this method
        if (empty($argument)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not identify object for loading Model");
        }

        // Argument must be string or object
        if (!is_string($argument) && !is_object($argument)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Argument to load module must be called object or string of model name to identify module path");
        }

        // First identify model path
        $modelPath = "";
        $loadClass = "";
        // Loading extend model
        if (!empty($className)) {
            $callerClass = is_object($argument) ? get_class($argument) : $argument;
            $modulePath  = VSString::getModulePath($callerClass);
            $modelPath   = $modulePath . $className . PHP_EXT;
            $loadClass   = $className;
        } else {
            // Load main model
            if (is_string($argument)) {
                $modelPath = VSString::getModelPath($argument);
                $loadClass = $argument;
            } else {
                $callerClass = get_class($argument);
                $loadClass   = VSString::getModelName($callerClass);
                $modelPath   = VSString::getModelPath($loadClass);
            }
        }

        if (!file_exists($modelPath)) {
            throw new Exception(__CLASS__ . "::" . __FUNCTION__ . " - Could not locate model file: " . $modelPath);
        }

        $model = VSLoad::getInstance()->load($loadClass, $modelPath);
        if (method_exists($model, $functionName)) {
            //s($functionName);exit;
            $model->$functionName();
            //s($model);exit;
        }
        return $model;
    }
}
