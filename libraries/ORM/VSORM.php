<?php
/**
 * Class VSORM
 */

require_once VS_VENDOR_PATH . 'PDOx' . DS . 'src' . DS . 'pdox.class' . PHP_EXT;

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
                'host'      => BACKEND_HOST,
                'driver'    => 'mysql',
                'database'  => BACKEND_DATABASE,
                'username'  => BACKEND_USERNAME,
                'password'  => BACKEND_PASSWORD,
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
