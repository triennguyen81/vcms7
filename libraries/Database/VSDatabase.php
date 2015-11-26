<?php
/**
 * @Name VSDatabase
 */

require_once MYSQL_PATH;
require_once MYSQL_OBJECT_PATH;

class VSDatabase
{
    private static $instance;

    public static function getInstance($host = null, $username = null, $password = null, $db = null, $port = 3306, $charset = 'utf8')
    {

        if (!isset(self::$instance)) {
            self::$instance = new Mysqlidb($host, $username, $password, $db, $port, $charset);
        }

        return self::$instance;
    }

    public function __construct()
    {
    }
}
