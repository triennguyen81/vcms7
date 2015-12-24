<?php
/**
 * Class VSModel
 */
error_reporting(E_ALL ^ E_STRICT);

class VSModel
{
    private $db;
    protected $tableName;
    protected $primaryKey;
    protected $variables;
    public static $loadPath = '';

    public function __construct($data = array())
    {
        $this->db        = new VSDatabase();
        $this->variables = $data;
    }

    public function __set($name, $value)
    {
        if (strtolower($name) === $this->primaryKey) {
            $this->variables[$this->primaryKey] = $value;
        } else {
            $this->variables[$name] = $value;
        }
    }

    public function __get($name)
    {
        if (is_array($this->variables)) {
            if (array_key_exists($name, $this->variables)) {
                return $this->variables[$name];
            }
        }

        $trace = debug_backtrace();
        trigger_error(
            'Undefined property via __get(): ' . $name .
            ' in ' . $trace[0]['file'] .
            ' on line ' . $trace[0]['line'],
            E_USER_NOTICE);
        return null;
    }

    /**
     * Query method
     * @param  string $sql
     * @param  array  $arrayBindWhere
     * @return array
     */
    public function query($sql, $arrayBindWhere = array())
    {
        return $this->db->query($sql, $arrayBindWhere);
    }

    /**
     * All method
     * @param  string $tableName
     * @return array
     */
    public function all()
    {
        return $this->db->all($this->tableName);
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
        return $this->db->get($this->tableName, $columns, $where, $sql);
    }

    /**
     * Get Last Insert id by Insert query
     * @param  string $primaryKey
     * @return integer
     */
    public function getLastRowId()
    {
        return $this->db->getLastRowId($this->tableName, $this->primaryKey);
    }

    /**
     * Get Last Insert id by Insert query
     * @return integer
     */
    public function getLastInsertId()
    {
        return $this->db->getLastInsertId();
    }

    /**
     * Get all last insert id by insert batch query
     * @return array
     */
    public function getAllLastInsertId()
    {
        return $this->db->getAllLastInsertId();
    }

    /**
     * First method
     * @param  array  $columns
     * @param  array  $where
     * @return array
     */
    public function first($columns = array(), $where = array())
    {
        return $this->db->first($this->tableName, $this->primaryKey, $columns, $where);
    }

    /**
     * Find method
     * @param  integer $id
     * @return array
     */
    public function find($id = 0)
    {
        $id = (empty($this->variables[$this->primaryKey])) ? $id : $this->variables[$this->primaryKey];

        return $this->db->find($this->tableName, $this->primaryKey, $id);
    }

    /**
     * Min method
     * @param  string $field
     * @return array
     */
    public function min($field)
    {
        return $this->db->min($this->tableName, $field);
    }

    /**
     * Max method
     * @param  string $field
     * @return array
     */
    public function max($field)
    {
        return $this->db->max($this->tableName, $field);
    }

    /**
     * AVG method
     * @param  string $field
     * @return array
     */
    public function avg($field)
    {
        return $this->db->avg($this->tableName, $field);
    }

    /**
     * Sum method
     * @param  string $field
     * @return array
     */
    public function sum($field)
    {
        return $this->db->sum($this->tableName, $field);
    }

    /**
     * Count method
     * @param  string $field
     * @return array
     */
    public function count($field)
    {
        return $this->db->count($this->tableName, $field);
    }

    /**
     * Insert method
     * @param  array $data
     * @return integer
     */
    public function insert($tableName, $data = array())
    {
        return $this->db->insert($this->tableName, $data);
    }

    /**
     * Update method
     * @param  array $data
     * @param  array  $where
     * @param  string $sql
     * @return integer
     */
    public function update($tableName, $data = array(), $where = array(), $sql = '')
    {
        return $this->db->update($this->tableName, $data, $where, $sql);
    }

    /**
     * Create method
     * @param  array  $data
     * @return integer
     */
    public function create()
    {
        return $this->db->create($this->tableName, $this->variables, $this->primaryKey);
    }

    /**
     * Save method
     * @param  array   $data
     * @param  integer $id
     * @param  array   $where
     * @return integer
     */
    public function save($id = 0)
    {
        $id = (empty($this->variables[$this->primaryKey])) ? $id : $this->variables[$this->primaryKey];

        return $this->db->save($this->tableName, $this->variables, $this->primaryKey, $id);
    }

    /**
     * Delete method
     * @param  integer $id
     * @return integer
     */
    public function delete($id = 0)
    {
        $id = (empty($this->variables[$this->primaryKey])) ? $id : $this->variables[$this->primaryKey];

        return $this->db->delete($this->tableName, $this->primaryKey, $id);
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

    public static function load($className = '', $funcName = 'index')
    {
        if (empty($className)) {
            return;
        }
        $object = VSString::getObjectName($className);
        /*if (empty(VSHelper::existClass($className))) {
        return;
        }*/
        $moduleName = VSString::getModuleName($className);
        $paths      = VSArray::getModulePaths($moduleName, $className);
        foreach ($paths as $value) {
            if (file_exists($value)) {
                include_once $value;
                $GLOBALS[$object] = new VSLoad($className, $value);
                if (method_exists($className, $funcName)) {
                    $GLOBALS[$object]->$funcName();
                }
                return $GLOBALS[$object];
            }
        }
        return null;
    }
}
