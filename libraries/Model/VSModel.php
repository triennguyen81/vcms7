<?php
/**
 * Class VSModel
 */
error_reporting(E_ALL ^ E_STRICT);

<<<<<<< HEAD
class VSModel {
	private static $__instance = null;
	private $__db;
	protected $_tableName;
	protected $_primaryKey;
	protected $_variables;
	public static $loadPath = '';
	public $entity;

	/**
	 * GetInstance
	 * @return $instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

	public function __construct($db = null) {
		$this->__db = $db;
	}

	public function getTableName() {
			return $this->_tableName;
	}

	public function __set($name, $value) {
		if (strtolower($name) === $this->_primaryKey) {
			$this->_variables[$this->_primaryKey] = $value;
		} else {
			$this->_variables[$name] = $value;
		}
	}

	public function __get($name) {
		if (is_array($this->_variables)) {
			if (array_key_exists($name, $this->_variables)) {
				return $this->_variables[$name];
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
	 * Start transaction
	 */
	public function start() {
		$this->__db->start();
	}

	/**
	 * Commit the transaction
	 */
	public function end() {
		$this->__db->end();
	}

	/**
     * Start PDO Rollback
     */
	 public function back() {
		 $this->__db->back();
	 }

	/**
	 * Query method
	 * @param  string $sql
	 * @param  array  $arrayBindWhere
	 * @return array
	 */
	public function query($sql, $arrayBindWhere = array()) {
		return $this->__db->query($sql, $arrayBindWhere);
	}

	/**
	 * All method
	 * @param  string $_tableName
	 * @return array
	 */
	public function all() {
		return $this->__db->all($this->_tableName);
	}

	/**
	 * Get method
	 * @param  array  $columns
	 * @param  array  $where
	 * @param  string $sql
	 * @return array
	 */
	public function get($columns = array(), $where = array(), $sql = '') {
		return $this->__db->get($this->_tableName, $columns, $where, $sql);
	}

	/**
	 * Get Last Insert id by Insert query
	 * @param  string $_primaryKey
	 * @return integer
	 */
	public function getLastRowId() {
		return $this->__db->getLastRowId($this->_tableName, $this->_primaryKey);
	}

	/**
	 * Get Last Insert id by Insert query
	 * @return integer
	 */
	public function getLastInsertId() {
		return $this->__db->getLastInsertId();
	}

	/**
	 * Get all last insert id by insert batch query
	 * @return array
	 */
	public function getAllLastInsertId() {
		return $this->__db->getAllLastInsertId();
	}

	/**
	 * First method
	 * @param  array  $columns
	 * @param  array  $where
	 * @return array
	 */
	public function first($columns = array(), $where = array()) {
		return $this->__db->first($this->_tableName, $this->_primaryKey, $columns, $where);
	}

	/**
	 * Find method
	 * @param  integer $id
	 * @return array
	 */
	public function find($id = 0) {
		$id = (empty($this->_variables[$this->_primaryKey])) ? $id : $this->_variables[$this->_primaryKey];

		return $this->__db->find($this->_tableName, $this->_primaryKey, $id);
	}

	/**
	 * Min method
	 * @param  string $field
	 * @return array
	 */
	public function min($field) {
		return $this->__db->min($this->_tableName, $field);
	}

	/**
	 * Max method
	 * @param  string $field
	 * @return array
	 */
	public function max($field) {
		return $this->__db->max($this->_tableName, $field);
	}

	/**
	 * AVG method
	 * @param  string $field
	 * @return array
	 */
	public function avg($field) {
		return $this->__db->avg($this->_tableName, $field);
	}

	/**
	 * Sum method
	 * @param  string $field
	 * @return array
	 */
	public function sum($field) {
		return $this->__db->sum($this->_tableName, $field);
	}

	/**
	 * Count method
	 * @param  string $where
	 * @return array
	 */
	public function count($where) {
		return $this->__db->count($this->_tableName, $where);
	}

	/**
	 * Insert method
	 * @param  array $data
	 * @return integer
	 */
	public function insert($data = array()) {
		return $this->__db->insert($this->_tableName, $data);
	}

	/**
	 * Update method
	 * @param  array $data
	 * @param  array  $where
	 * @param  string $sql
	 * @return integer
	 */
	public function update($data = array(), $where = array(), $sql = '') {
		return $this->__db->update($this->_tableName, $data, $where, $sql);
	}

	/**
	 * Create method
	 * @param  array  $data
	 * @return integer
	 */
	public function create() {
		return $this->__db->create($this->_tableName, $this->_variables, $this->_primaryKey);
	}

	/**
	 * Save method
	 * @param  array   $data
	 * @param  integer $id
	 * @param  array   $where
	 * @return integer
	 */
	public function save($id = 0) {
		$id = (empty($this->_variables[$this->_primaryKey])) ? $id : $this->_variables[$this->_primaryKey];

		return $this->__db->save($this->_tableName, $this->_variables, $this->_primaryKey, $id);
	}

	/**
	 * Delete method
	 * @param  integer $id
	 * @return integer
	 */
	public function delete($id = 0) {
		$id = (empty($this->_variables[$this->_primaryKey])) ? $id : $this->_variables[$this->_primaryKey];

		return $this->__db->delete($this->_tableName, $this->_primaryKey, $id);
	}

	public static function setPath($path) {
		$path = !isset($path[2]) ? MODELS_PATH : $path;

		self::$loadPath = $path;
	}

	public static function resetPath() {
		self::$loadPath = MODELS_PATH;
	}

	public static function getPath() {
		$path = !isset(self::$loadPath[2]) ? MODELS_PATH : self::$loadPath;

		self::$loadPath = $path;

		return $path;
	}
	public static function loadWithPath($modelName = '', $path) {
		self::setPath($path);

		self::load($modelName);

		self::resetPath();
	}

	public function load($object = null, $className = '', $functionName = 'index') {
		if (empty($className)) {
			$className = VSString::getModelName(get_class($object));
		}
		if (!empty($object)) {
			$calledClass = get_class($object);
			$vsController = VS . CONTROLLER;
			$vsModel = VS . MODEL;
			if (!empty($calledClass) && ($object instanceof $vsController == false) && ($object instanceof $vsModel == false)) {
				$error = 'The Entity should access from the Controller or Model';
				VSDebug::log(__CLASS__ . "::" . __FUNCTION__ . " - " . $error . ": " . __LINE__);
				die($error);
			}
		}
		$moduleName = VSString::getModuleName($className);
		$paths = VSArray::getModulePaths($moduleName, $className);
		foreach ($paths as $value) {
			if (file_exists($value)) {
				//s($value);exit;
				$vs = new VSLoad($className, $value);
				$model = $vs->getInstance();
				if (method_exists($model, $functionName)) {
					//s($functionName);exit;
					$model->$functionName();
					//s($model);exit;
				}
				return $model;
			}
		}
		return null;
	}
=======
class VSModel
{
    private static $__instance = null;
    private $__db;
    protected $_tableName;
    protected $_primaryKey;
    protected $_variables;
    public static $loadPath = '';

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

    public function __set($name, $value)
    {
        if (strtolower($name) === $this->_primaryKey) {
            $this->_variables[$this->_primaryKey] = $value;
        } else {
            $this->_variables[$name] = $value;
        }
    }

    public function __get($name)
    {
        if (is_array($this->_variables)) {
            if (array_key_exists($name, $this->_variables)) {
                return $this->_variables[$name];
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
        $id = (empty($this->_variables[$this->_primaryKey])) ? $id : $this->_variables[$this->_primaryKey];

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
     * Insert method
     * @param  array $data
     * @return integer
     */
    public function insert($data = array())
    {
        return $this->__db->insert($this->_tableName, $data);
    }

    /**
     * Update method
     * @param  array $data
     * @param  array  $where
     * @param  string $sql
     * @return integer
     */
    public function update($data = array(), $where = array(), $sql = '')
    {
        return $this->__db->update($this->_tableName, $data, $where, $sql);
    }

    /**
     * Create method
     * @param  array  $data
     * @return integer
     */
    public function create()
    {
        return $this->__db->create($this->_tableName, $this->_variables, $this->_primaryKey);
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
        $id = (empty($this->_variables[$this->_primaryKey])) ? $id : $this->_variables[$this->_primaryKey];

        return $this->__db->save($this->_tableName, $this->_variables, $this->_primaryKey, $id);
    }

    /**
     * Delete method
     * @param  integer $id
     * @return integer
     */
    public function delete($id = 0)
    {
        $id = (empty($this->_variables[$this->_primaryKey])) ? $id : $this->_variables[$this->_primaryKey];

        return $this->__db->delete($this->_tableName, $this->_primaryKey, $id);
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

    public function load($object = null, $className = '', $functionName = 'index')
    {
        if (empty($className)) {
            $className = VSString::getModelName(get_class($object));
        }
        if (!empty($object)) {
            $calledClass  = get_class($object);
            $vsController = VS . CONTROLLER;
            $vsModel      = VS . MODEL;
            if (!empty($calledClass) && ($object instanceof $vsController == false) && ($object instanceof $vsModel == false)) {
                die('The Model should access from the Controller');
            }
        }
        $moduleName = VSString::getModuleName($className);
        $paths      = VSArray::getModulePaths($moduleName, $className);
        foreach ($paths as $value) {
            if (file_exists($value)) {
                //s($value);exit;
                $vs    = new VSLoad($className, $value);
                $model = $vs->getInstance();
                if (method_exists($model, $functionName)) {
                    //s($functionName);exit;
                    $model->$functionName();
                    //s($model);exit;
                }
                return $model;
            }
        }
        return null;
    }
>>>>>>> c656c6a420708289d2600e38fc4fd8686e6df9a7
}
