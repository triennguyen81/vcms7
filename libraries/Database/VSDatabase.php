<?php
/**
 * Class VSDatabase
 */

require_once DB_DRIVER_PATH;

class VSDatabase
{
    private static $instance;
    private $database;

    public function __construct()
    {
    }

    /**
     * getInstance
     * @return $instance
     */
    public function getInstance()
    {
        if (!isset(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * getConnection
     * @return PdoWrapper
     */
    public function getConnection()
    {
        if (!$this->database) {
            // database connection setings
            $dbConfig       = array("host" => VSConfig::getDatabase('host'), "dbname" => VSConfig::getDatabase('database'), "username" => VSConfig::getDatabase('username'), "password" => VSConfig::getDatabase('password'));
            $this->database = new PdoWrapper($dbConfig);
            //d($this->database);exit;
        }
        return $this->database;
    }
}
