<?php
/**
 * @Name VSDatabase
 */

require_once MYSQL_PATH;
require_once MYSQL_OBJECT_PATH;

class VSDatabase extends MysqliDb
{
    private static $instance;

    public static function getInstance($host = null, $username = null, $password = null, $db = null)
    {
        if (!isset(self::$instance)) {
            self::$instance = new MysqliDb($host, $username, $password, $db);
            if (!self::$instance) {
                die("Database error");
            }
        }

        return self::$instance;
    }
}
