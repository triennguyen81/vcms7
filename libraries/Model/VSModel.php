<?php
/**
 * Class VSModel
 */

error_reporting(E_ALL ^ E_STRICT);

class VSModel
{
    private $db;
    protected $table;
    protected $primaryKey;
    protected $variables;
    public static $loadPath = '';

    public function __construct($data = array())
    {
        $vs       = new VSDatabase();
        $this->db = $vs->getConnection();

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
     * @param  string $strSql
     * @param  array  $arrayBindWhereParam
     * @return array
     */
    public function query($strSql, $arrayBindWhereParam = array())
    {
        return $this->db->pdoQuery($strSql, $arrayBindWhereParam)->results();
    }

    /**
     * All method
     * @return array
     */
    public function all()
    {
        return $this->db->select($this->table)->results();
    }

    /**
     * Get method
     * @return array
     */
    public function get($columns = array(), $where = array(), $sqlOther = '')
    {
        return $this->db->select($this->table, $columns, $where, $sqlOther)->results();
    }

    /**
     * Get Last Insert id by Insert query
     *
     * @return integer
     */
    public function getLastRowId()
    {
        $results = $this->db->pdoQuery("SELECT MAX(" . $this->primaryKey . ") as max" . " FROM " . $this->table)->results();
        return !empty($results[0]['max']) ? (int) $results[0]['max'] : '';
    }

    /**
     * Get Last Insert id by Insert query
     *
     * @return integer
     */
    public function getLastInsertId()
    {
        return $this->db->getLastInsertId();
    }

    /**
     * Get all last insert id by insert batch query
     *
     * @return array
     */
    public function getAllLastInsertId()
    {
        return $this->db->getAllLastInsertId();
    }

    /**
     * First method
     * @return array
     */
    public function first($columns = array(), $where = array())
    {
        return $this->db->select($this->table, $columns, $where, 'ORDER BY ' . $this->primaryKey . ' DESC LIMIT 1')->result();
    }

    /**
     * Find method
     * @param  integer $id
     * @return array
     */
    public function find($id = "")
    {
        $id    = (empty($this->variables[$this->primaryKey])) ? $id : $this->variables[$this->primaryKey];
        $where = array($this->primaryKey => $id);

        return $this->db->select($this->table, '', $where, 'LIMIT 1')->results();
    }

    /**
     * Min method
     * @param  string $field
     * @return array
     */
    public function min($field)
    {
        if ($field) {
            return $this->db->pdoQuery("SELECT MIN(" . $field . ")" . " FROM " . $this->table)->results();
        }
    }

    /**
     * Max method
     * @param  string $field
     * @return array
     */
    public function max($field)
    {
        if ($field) {
            return $this->db->pdoQuery("SELECT MAX(" . $field . ")" . " FROM " . $this->table)->results();
        }
    }

    /**
     * AVG method
     * @param  string $field
     * @return array
     */
    public function avg($field)
    {
        if ($field) {
            return $this->db->pdoQuery("SELECT AVG(" . $field . ")" . " FROM " . $this->table)->results();
        }
    }

    /**
     * Sum method
     * @param  string $field
     * @return array
     */
    public function sum($field)
    {
        if ($field) {
            return $this->db->pdoQuery("SELECT SUM(" . $field . ")" . " FROM " . $this->table)->results();
        }
    }

    /**
     * Count method
     * @param  string $field
     * @return array
     */
    public function count($field)
    {
        if ($field) {
            return $this->db->pdoQuery("SELECT COUNT(" . $field . ")" . " FROM " . $this->table)->results();
        }
    }

    /**
     * Insert method
     * @param  array $data
     * @return integer
     */
    public function insert($data)
    {
        return $this->db->insert($this->table, $data)->getLastInsertId();
    }

    /**
     * Create method
     * @return getLastInsertId
     */
    public function create()
    {
        $data = $this->variables;
        unset($data[$this->primaryKey]);
        return $this->db->insert($this->table, $data)->getLastInsertId();
    }

    /**
     * Update method
     * @param  array $data
     * @param  array  $where
     * @param  string $sqlOther
     * @return array
     */
    public function update($data, $where = array(), $sqlOther = '')
    {
        return $this->db->update($this->table, $data, $where, $sqlOther)->affectedRows();
    }

    /**
     * Save method
     * @param  integer $id
     * @return affectedRows
     */
    public function save($id = "0")
    {
        $data = $this->variables;
        unset($data[$this->primaryKey]);
        $where = array($this->primaryKey => $id);

        return $this->db->update($this->table, $data, $where)->affectedRows();
    }

    /**
     * Delete method
     * @param  integer $id
     * @return affectedRows
     */
    public function delete($id = "")
    {
        $id    = (empty($this->variables[$this->primaryKey])) ? $id : $this->variables[$this->primaryKey];
        $where = array($this->primaryKey => $id);

        return $this->db->delete($this->table, $where)->affectedRows();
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

    public static function load($controlName = '', $funcName = 'index')
    {
        $arr = array('Model');
        foreach ($arr as $key => $value) {
            if (strpos($controlName, $value) !== false) {
                $length     = strlen(substr($controlName, -strlen($value)));
                $moduleName = substr($controlName, 2, -$length);
                $path       = array(
                    VS_CORE_PATH . $moduleName . DS . $controlName . PHP_EXT,
                    VS_EXTEND_PATH . $moduleName . DS . $controlName . PHP_EXT,
                );
                foreach ($path as $value) {
                    if (file_exists($value)) {
                        include $value;
                        $load = new $controlName();
                        if (method_exists($load, $funcName)) {
                            $load->$funcName();
                        }
                    }
                }
            }
        }
    }
}
