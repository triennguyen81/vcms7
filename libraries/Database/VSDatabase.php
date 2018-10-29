<?php
/**
 * Class VSDatabase
 * This class use PDOWrapper vendor, a library that extends from PHP PDO class.
 * @category Library
 * @package Database
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMs 7.5, Database 1.0
 */

require_once VS_VENDOR_PATH . 'PDO_Class_Wrapper' . DS . 'class' . DS . 'class.pdowrapper' . PHP_EXT;

/**
 * Just constant defined class.
 */
class VSDBSearchType {
    /**
     * Normal search type, this using SQL LIKE syntax
     * @var integer
     */
    const NORMAL = 0;

    /**
     * Fulltext search with binary mode
     * @var integer
     */
    const FT_BINARY = 1;

    /**
     * Fulltext search with natural language mode
     * @var integer
     */
    const FT_NATURAL = 2;
}

class VSDatabase
{
    private static $__instance = null;
    private static $__db;
    private static $__debug = false;

    /**
     * Get database instance.
     * @param  object $object   - Object that call this method, just for verifying valid calling.
     * @param  string $host     - Host name to connect.
     * @param  string $database - Database name to select.
     * @param  string $username - Username for authentication.
     * @param  string $password - Password for authentication.
     * @return $__instance      - PDOWrapper instance.
     */
    public static function getInstance($object, $host, $database, $username, $password)
    {
        if (null === self::$__instance) {
            // Just allow VSModel calling this instance
            if (!$object instanceof VSModel) {
                throw new VSException("Only VSModel can get database instance");
            }

            self::$__instance = new self();
            self::__getConnection($host, $database, $username, $password);
            self::$__db->query("SET time_zone = '+07:00'");
            if (!empty(VSRequest::get('sqldebug'))) {
                self::$__debug = true;
            }

        }
        return self::$__instance;
    }

    public function __construct()
    {
    }

    /**
     * Build normal search string.
     * Using for building search conditions with LIKE syntax.
     * @param  array    $fields  - Fields to search.
     * @param  mixed    $matches - String or array of keywords.
     * @param  boolean  $begin   - Specify if search is begining with or end with. NULL value is for both.
     * @return string
     */
    public static function buildNormalSearchString($fields = [], $matches = [], $begin = null) {
        $keyword = is_array($matches)?VSString::implode($matches,'%'):VSString::replace($matches,' ','%');

        $pattern = '%'.$keyword.'%';
        if(false === $begin) $pattern = '%'.$keyword;
        if(true === $begin) $pattern = $keyword.'%';

        $strings = [];
        foreach($fields as $field) {
            $strings[] = $field.' LIKE '.self::$__db->doQuote($pattern);
        }

        return '('.VSString::implode($strings, ' OR ').')';
    }

    /**
     * Build natural fulltext search string.
     * Using for building search conditions with natural language search mode.
     * @param  array  $fields  - Fields to search.
     * @param  array  $matches - String or array of keywords.
     * @return string
     */
    public static function buildNaturalFulltextSearchString($fields = [], $matches = []) {
        $keyword = is_array($matches)?VSString::implode($matches,' '):$matches;

        return 'MATCH('.VSString::implode($fields, ',').')
            AGAINST('.self::$__db->doQuote($matches).' IN NATURAL LANGUAGE MODE)';
    }

    public static function buildBinaryFulltextSearchString($fileds = [], $matches = []) {
        throw new VSException('This function currently does not implemented yet by VCMS.');
    }

    public static function switchDatabase($object, $host, $database, $username, $password) {
        if (!$object instanceof VSModel) {
            throw new VSException("Only VSModel can get database instance");
        }

        self::__getConnection($host, $database, $username, $password);
        self::$__db->query("SET time_zone = '+07:00'");

        return self::$__instance;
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
     * Getting database connection.
     * @return PdoWrapper
     */
    private static function __getConnection($host, $database, $username, $password)
    {
        // Database connection setings
        $dbConfig   = array("host" => $host, "dbname" => $database, "username" => $username, "password" => $password);
        self::$__db = new PdoWrapper($dbConfig);
        // Setting error logs
        self::$__db->setErrorLog(SQL_DEBUG);

        return self::$__db;
    }

    /**
     * Start a transaction.
     * @return PDO transction
     */
    public static function start()
    {
        return self::$__db->start();
    }

    /**
     * Rollback transaction.
     * @return PDO transction
     */
    public static function back()
    {
        return self::$__db->back();
    }

    /**
     * Commit transaction.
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
     * Get data by an SQL Statement.
     * @param  string $sql - SQL Statement.
     * @param  array  $bindParams - List of parameters to bind.
     * @return mixed
     */
    public function query($sql, $bindParams = array())
    {
        $operation = strtoupper(VSString::getFirst($sql, ' '));

        switch ($operation) {
            case 'SELECT':
                $result = self::$__db->pdoQuery($sql, $bindParams)->results();
                break;
            case 'INSERT':
                $result = self::$__db->pdoQuery($sql, $bindParams)->getLastInsertId();
                break;
            case 'UPDATE':
            case 'DELETE':
                $result = self::$__db->pdoQuery($sql, $bindParams)->affectedRows();
                break;
        }

        if (self::$__debug) {
            self::showDebug();
        }

        return $result;
    }

    /**
     * Get all record of database.
     * @param  string $table
     * @return array
     */
    public function all($table)
    {
        // Limit number of record to prevent big data table
        $limit = 500;
        return self::$__db->select($table, array(), array(), "LIMIT 0," . $limit)->results();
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
        $result = self::$__db->select($table, $columns, $where, $sql)->results();

        if (self::$__debug) {
            self::showDebug();
        }

        return $result;
    }

    public static function showDebug()
    {
        self::showQuery();

        // Trace
        echo "<pre>";
        $count = 1;
        foreach (debug_backtrace() as $k => $v) {
            echo $v['class'] . "::" . $v['function'] . " - " . $v['file'] . ":" . $v['line'] . "<br />";
            $count++;

            if (!empty($trace = VSRequest::get('trace')) && $count > $trace) {
                break;
            }

        }
        echo "</pre>";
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
     * Get latest record by primary key.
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
     * Delete a record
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
     * Mass deleting records by custom conditions.
     * @param  $table (string) - Table name
     * @param  $where (array) - Set of condition to delete
     * @return integer
     */
    public function massDelete($table, $where)
    {
        return self::$__db->delete($table, $where)->affectedRows();
    }

    /**
     * Display the previous query. Just work when SQL_DEBUG is on.
     * @return string
     */
    public static function showQuery()
    {
        // Just process this function when SQL_DEBUG is on
        if (!SQL_DEBUG) {
            return;
        }

        return self::$__db->showQuery();
    }

    /**
     * Quote SQL safe string.
     * @param  string $string
     * @return string
     */
    public function doQuote($string)
    {
        return self::$__db->doQuote($string);
    }

}
