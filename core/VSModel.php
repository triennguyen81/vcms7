<?php
/**
 * Class VSAdminModel
 */

require_once MYSQL_OBJECT_PATH;

class VSModel extends dbObject
{
    /**
     * Working instance of MysqliDb created earlier
     *
     * @var MysqliDb
     */
    private $db;
    /**
     * Models path
     *
     * @var modelPath
     */
    protected static $modelPath;
    /**
     * An array that holds object data
     *
     * @var array
     */
    public $data;
    /**
     * Flag to define is object is new or loaded from database
     *
     * @var boolean
     */
    public $isNew = true;
    /**
     * Return type: 'Array' to return results as array, 'Object' as object
     * 'Json' as json string
     *
     * @var string
     */
    public $returnType = 'Object';
    /**
     * An array that holds has* objects which should be loaded togeather with main
     * object togeather with main object
     *
     * @var string
     */
    private $_with = array();
    /**
     * Per page limit for pagination
     *
     * @var int
     */
    public static $pageLimit = 20;
    /**
     * Variable that holds total pages count of last paginate() query
     *
     * @var int
     */
    public static $totalPages = 0;
    /**
     * An array that holds insert/update/select errors
     *
     * @var array
     */
    public $errors = null;
    /**
     * Primary key for an object. 'id' is a default value.
     *
     * @var stating
     */
    protected $primaryKey = 'id';
    /**
     * Table name for an object. Class name will be used by default
     *
     * @var stating
     */
    protected $dbTable;

    /**
     * @param array $data Data to preload on object creation
     */
    public function __construct()
    {
        return parent::__construct();
    }

    /**
     * Magic setter function
     *
     * @return mixed
     */
    public function __set($name, $value)
    {
        return parent::__set($name, $value);
    }

    /**
     * Magic getter function
     *
     * @param $name Variable name
     *
     * @return mixed
     */
    public function __get($name)
    {
        return parent::__get($name);
    }

    public function __isset($name)
    {
        return parent::__isset($name);
    }

    public function __unset($name)
    {
        return parent::__unset($name);
    }

    /**
     * Helper function to create dbObject with Json return type
     *
     * @return dbObject
     */
    public function JsonBuilder()
    {
        return parent::JsonBuilder();
    }

    /**
     * Helper function to create dbObject with Array return type
     *
     * @return dbObject
     */
    public function ArrayBuilder()
    {
        return parent::ArrayBuilder();
    }

    /**
     * Helper function to create dbObject with Object return type.
     * Added for consistency. Works same way as new $objname ()
     *
     * @return dbObject
     */
    public function ObjectBuilder()
    {
        return parent::ObjectBuilder();
    }

    /**
     * Helper function to create a virtual table class
     *
     * @param string tableName Table name
     * @return dbObject
     */
    public static function table($tableName)
    {
        return parent::table($tableName);
    }

    /**
     * @return mixed insert id or false in case of failure
     */
    public function insert()
    {
        return parent::insert();
    }

    /**
     * @param array $data Optional update data to apply to the object
     */
    public function update($data = null)
    {
        return parent::update($data);
    }

    /**
     * Save or Update object
     *
     * @return mixed insert id or false in case of failure
     */
    public function save($data = null)
    {
        return parent::save($data);
    }

    /**
     * Delete method. Works only if object primaryKey is defined
     *
     * @return boolean Indicates success. 0 or 1.
     */
    public function delete()
    {
        return parent::delete();
    }

    /**
     * Get object by primary key.
     *
     * @access public
     * @param $id Primary Key
     * @param array|string $fields Array or coma separated list of fields to fetch
     *
     * @return dbObject|array
     */
    protected function byId($id, $fields = null)
    {
        return parent::byId($id, $fields);
    }

    /**
     * Convinient function to fetch one object. Mostly will be togeather with where()
     *
     * @access public
     * @param array|string $fields Array or coma separated list of fields to fetch
     *
     * @return dbObject
     */
    protected function getOne($fields = null)
    {
        return parent::getOne($fields);
    }

    /**
     * Fetch all objects
     *
     * @access public
     * @param integer|array $limit Array to define SQL limit in format Array ($count, $offset)
     *                             or only $count
     * @param array|string $fields Array or coma separated list of fields to fetch
     *
     * @return array Array of dbObjects
     */
    protected function get($limit = null, $fields = null)
    {
        return parent::get($limit, $fields);
    }

    /**
     * Function to set witch hasOne or hasMany objects should be loaded togeather with a main object
     *
     * @access public
     * @param string $objectName Object Name
     *
     * @return dbObject
     */
    public function with($objectName)
    {
        return parent::with($objectName);
    }

    /**
     * Function to join object with another object.
     *
     * @access public
     * @param string $objectName Object Name
     * @param string $key Key for a join from primary object
     * @param string $joinType SQL join type: LEFT, RIGHT,  INNER, OUTER
     *
     * @return dbObject
     */
    public function join($objectName, $key = null, $joinType = 'LEFT')
    {
        return parent::join($objectName, $key, $joinType);
    }

    /**
     * Function to get a total records count
     *
     * @return int
     */
    protected function count()
    {
        return parent::count();
    }

    /**
     * Pagination wraper to get()
     *
     * @access public
     * @param int $page Page number
     * @param array|string $fields Array or coma separated list of fields to fetch
     * @return array
     */
    public function paginate($page, $fields = null)
    {
        return parent::paginate($page, $fields);
    }

    /**
     * Catches calls to undefined methods.
     *
     * Provides magic access to private functions of the class and native public mysqlidb functions
     *
     * @param string $method
     * @param mixed $arg
     *
     * @return mixed
     */
    public function __call($method, $arg)
    {
        return parent::__call($method, $arg);
    }

    /**
     * Catches calls to undefined static methods.
     *
     * Transparently creating dbObject class to provide smooth API like name::get() name::orderBy()->get()
     *
     * @param string $method
     * @param mixed $arg
     *
     * @return mixed
     */
    public static function __callStatic($method, $arg)
    {
        return parent::__callStatic($method, $arg);
    }

    /**
     * Converts object data to an associative array.
     *
     * @return array Converted data
     */
    public function toArray()
    {
        return parent::toArray();
    }

    /**
     * Converts object data to a JSON string.
     *
     * @return string Converted data
     */
    public function toJson()
    {
        return parent::toJson();
    }

    /**
     * Converts object data to a JSON string.
     *
     * @return string Converted data
     */
    public function __toString()
    {
        return parent::__toString();
    }

    /**
     * Function queries hasMany relations if needed and also converts hasOne object names
     *
     * @param array $data
     */
    public function processAllWith(&$data, $shouldReset = true)
    {
        return parent::processAllWith($data, $shouldReset);
    }

    /*
     * Function building hasOne joins for get/getOne method
     */
    public function processHasOneWith()
    {
        return parent::processHasOneWith();
    }

    /**
     * @param array $data
     */
    public function processArrays(&$data)
    {
        return parent::processArrays($data);
    }

    /**
     * @param array $data
     */
    public function validate($data)
    {
        return parent::validate($data);
    }

    public function prepareData()
    {
        return parent::prepareData();
    }

    public static function dbObjectAutoload($classname)
    {
        return parent::dbObjectAutoload($classname);
    }

    /*
     * Enable models autoload from a specified path
     *
     * Calling autoload() without path will set path to dbObjectPath/models/ directory
     *
     * @param string $path
     */
    public static function autoload($path = null)
    {
        return parent::autoload($path);
    }
}
