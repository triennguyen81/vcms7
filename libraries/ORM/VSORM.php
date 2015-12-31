<?php
/**
 * Class VSORM
 */

require_once ORM_DRIVER_PATH;

class VSORM
{
    private static $instance;
    private $database;

    public function __construct()
    {
    }

    /**
     * GetInstance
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
            $config = [
                'host'      => VSConfig::getDatabase('host'),
                'driver'    => 'mysql',
                'database'  => VSConfig::getDatabase('database'),
                'username'  => VSConfig::getDatabase('username'),
                'password'  => VSConfig::getDatabase('password'),
                'charset'   => 'utf8',
                'collation' => 'utf8_unicode_ci',
                'prefix'    => '',
            ];
            $this->database = new \buki\PDOx($config);
            //d($this->database);exit;
        }
        return $this->database;
    }
}
