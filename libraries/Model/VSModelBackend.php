<?php
/**
 * Class VSModelBackend
 */

class VSModelBackend extends VSModel
{
    private static $__instance = null;
    private static $__db;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        if (!self::$__db) {
            $host       = VSConfig::getDatabase('host', 'backend');
            $database   = VSConfig::getDatabase('database', 'backend');
            $username   = VSConfig::getDatabase('username', 'backend');
            $password   = VSConfig::getDatabase('password', 'backend');
            self::$__db = VSDatabase::getInstance($host, $database, $username, $password);
        }

        parent::__construct(self::$__db);
    }
}
