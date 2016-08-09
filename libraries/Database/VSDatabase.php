<?php
/**
 * Class VSDatabase
 */

require_once VS_VENDOR_PATH . 'PDO_Class_Wrapper' . DS . 'class' . DS . 'class.pdowrapper' . PHP_EXT;

class VSDatabase
{
    private static $__instance = null;
    private static $__db;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance($host, $database, $username, $password)
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
            self::getConnection($host, $database, $username, $password);
        }
        return self::$__instance;
    }

    public function __construct()
    {
    }

    /**
     * Return string of columns.
     * @param $prefix (string) - field prefix.
     * @param $columns (array) - array of column name.
     * @return string - String of columns as `prefix_field1`, `prefix_field2`,...
     */
    public static function getColumnString($prefix = "", $columns = array())
    {
        $string = VSString::implode(", ", $columns, "`" . $prefix . "%s`");

        return $string;
    }

    /**
     * getConnection
     * @return PdoWrapper
     */
    public static function getConnection($host, $database, $username, $password)
    {
        // database connection setings
        $dbConfig   = array("host" => $host, "dbname" => $database, "username" => $username, "password" => $password);
        self::$__db = new PdoWrapper($dbConfig);
        // Setting error logs
        self::$__db->setErrorLog(SQL_DEBUG);

        return self::$__db;
    }

    /**
     * Start
     * @return PDO transction
     */
    public static function start()
    {
        return self::$__db->start();
    }

    /**
     * Back
     * @return PDO transction
     */
    public static function back()
    {
        return self::$__db->back();
    }

    /**
     * End
     * @return PDO transaction
     */
    public static function end()
    {
        return self::$__db->end();
    }

    /**
     * Get columns of a table.
     * @param $tableName (string) - Name of table want to get columns.
     * @return array - columns with name and data type.
     * @author BabyWolf (Tony Nguyen)
     */
    public function getColumns($tableName = "")
    {
        if (empty($tableName)) {
            return array();
        }

        return self::$__db->describe($tableName);
    }

    /**
     * Adding column to table
     * @param $tableName (string) - Table to add column
     * @param $properties (array) - Column properties: name, type, unsigned, zerofill, notnull, after, index, unique
     * @return boolean - false if error
     * @author BabyWolf (Tony Nguyen)
     */
    public function addColumn($tableName = "", $properties = array())
    {
        $sqlString = "ALTER TABLE " . $tableName . " ADD COLUMN `" . $properties['name'] . "` " . $properties['type'] .
            (!empty($properties['unsigned']) ? " UNSIGNED" : "") .
            (!empty($properties['zerofill']) ? " ZEROFILL" : "") .
            (!empty($properties['notnull']) ? " NOT NULL" : "") .
            (!empty($properties['after']) ? " AFTER `" . $properties['after'] . "`" : "") .
            (!empty($properties['index']) ? ", ADD" . ($properties['unique'] ? " UNIQUE" : "") . " INDEX `" . $properties['index'] . "` (`" . $properties['name'] . "` ASC)" : "");

        return self::$__db->query($sqlString);
    }

    /**
     * Query method
     * @param  string $sql
     * @param  array  $arrayBindWhere
     * @return array
     */
    public function query($sql, $arrayBindWhere = array())
    {
        $operation = strtoupper(VSString::getFirst($sql, ' '));

        switch ($operation) {
            case 'SELECT':
                return self::$__db->pdoQuery($sql, $arrayBindWhere)->results();
                break;
            case 'INSERT':
                return self::$__db->pdoQuery($sql, $arrayBindWhere)->getLastInsertId();
            case 'UPDATE':
            case 'DELETE':
                return self::$__db->pdoQuery($sql, $arrayBindWhere)->affectedRows();
                break;
        }
    }

    /**
     * All method
     * @param  string $table
     * @return array
     */
    public function all($table)
    {
        return self::$__db->select($table)->results();
    }

    /**
     * Get method
     * @param  string $table
     * @param  array  $columns
     * @param  array  $where
     * @param  string $sql
     * @return array
     */
    public function get($table, $columns = array(), $where = array(), $sql = '')
    {
        return self::$__db->select($table, $columns, $where, $sql)->results();
    }

    /**
     * Get Last Insert id by Insert query
     * @param  string $table
     * @param  string $primaryKey
     * @return integer
     */
    public function getLastRowId($table, $primaryKey)
    {
        $results = self::$__db->pdoQuery("SELECT MAX(" . $primaryKey . ") as max" . " FROM " . $table)->results();
        return !empty($results[0]['max']) ? (int) $results[0]['max'] : '';
    }

    /**
     * Get Last Insert id by Insert query
     * @return integer
     */
    public function getLastInsertId()
    {
        return self::$__db->getLastInsertId();
    }

    /**
     * Get all last insert id by insert batch query
     * @return array
     */
    public function getAllLastInsertId()
    {
        return self::$__db->getAllLastInsertId();
    }

    /**
     * First method
     * @param  string $table
     * @param  string $primaryKey
     * @param  array  $columns
     * @param  array  $where
     * @return array
     */
    public function first($table, $primaryKey, $columns = array(), $where = array())
    {
        return self::$__db->select($table, $columns, $where, 'ORDER BY ' . $primaryKey . ' DESC LIMIT 1')->result();
    }

    /**
     * Find method
     * @param  string $table
     * @param  string $primaryKey
     * @param  integer $id
     * @return array
     */
    public function find($table, $primaryKey, $id = 0)
    {
        $where = array($primaryKey => $id);

        return self::$__db->select($table, '', $where, 'LIMIT 1')->results();
    }

    /**
     * Min method
     * @param  string $table
     * @param  string $field
     * @return array
     */
    public function min($table, $field)
    {
        if ($field) {
            return self::$__db->pdoQuery("SELECT MIN(" . $field . ")" . " FROM " . $table)->results();
        }
    }

    /**
     * Max method
     * @param  string $table
     * @param  string $field
     * @param array $where sql where array
     * @return array
     */
    public function max($table, $field, $where = array())
    {
        if ($field) {
            $maxData = self::$__db->select($table, array("MAX(" . $field . ") as maxno"), $where)->results();
            $max     = intval(current($maxData)['maxno']);
            return $max;
        }

        return 0;
    }

    /**
     * AVG method
     * @param  string $table
     * @param  string $field
     * @return array
     */
    public function avg($table, $field)
    {
        if ($field) {
            return self::$__db->pdoQuery("SELECT AVG(" . $field . ")" . " FROM " . $table)->results();
        }
    }

    /**
     * Sum method
     * @param  string $table
     * @param  string $field
     * @return array
     */
    public function sum($table, $field)
    {
        if ($field) {
            return self::$__db->pdoQuery("SELECT SUM(" . $field . ")" . " FROM " . $table)->results();
        }
    }

    /**
     * Count method
     * @param  string $table
     * @param  string $where
     * @return array
     */
    public function count($table = '', $where = '')
    {
        //if ($field) {
        //    return self::$__db->pdoQuery("SELECT COUNT(" . $field . ")" . " FROM " . $table)->results();
        //}
        return self::$__db->count($table, $where);
    }

    /**
     * Insert method
     * @param  string $table
     * @param  array $data
     * @return integer
     */
    public function insert($table, $data = array())
    {
        return self::$__db->insert($table, $data)->getLastInsertId();
    }

    /**
     * Update method
     * @param  string $table
     * @param  array $data
     * @param  array  $where
     * @param  string $sql
     * @return integer
     */
    public function update($table, $data = array(), $where = array(), $sql = '')
    {
        return self::$__db->update($table, $data, $where, $sql)->affectedRows();
    }

    /**
     * Create method
     * @param  string $table
     * @param  array  $data
     * @param  string $primaryKey
     * @return integer
     */
    public function create($table, $data = array(), $primaryKey)
    {
        unset($data[$primaryKey]);
        return self::$__db->insert($table, $data)->getLastInsertId();
    }

    /**
     * Save method
     * @param  string  $table
     * @param  array   $data
     * @param  integer  $primaryKey
     * @param  integer $id
     * @return integer return amount of affected rows
     */
    public function save($table, $data = array(), $primaryKey, $id = 0)
    {
        unset($data[$primaryKey]);
        $where = array($primaryKey => $id);

        return self::$__db->update($table, $data, $where)->affectedRows();
    }

    /**
     * Delete method
     * @param  string $table
     * @param  integer $primaryKey
     * @param  integer $id
     * @return integer
     */
    public function delete($table, $primaryKey, $id = 0)
    {
        $where = array($primaryKey => $id);

        return self::$__db->delete($table, $where)->affectedRows();
    }

    /**
     * Delete by where method
     * @param  $table (string) - Table name
     * @param  $where (array) - Set of condition to delete
     * @return integer
     */
    public function massDelete($table, $where)
    {
        return self::$__db->delete($table, $where)->affectedRows();
    }

    /**
     * Show Query method
     * @return string
     */
    public function showQuery()
    {
        return self::$__db->showQuery();
    }

    /**
     * Quote
     * @param  string $string
     * @return string
     */
    public function doQuote($string)
    {
        return self::$__db->doQuote($string);
    }

}
