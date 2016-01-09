<?php
/**
 * Class VSModelPublic
 */

class VSModelPublic extends VSModel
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
            $host       = VSConfig::getDatabase('host', 'public');
            $database   = VSConfig::getDatabase('database', 'public');
            $username   = VSConfig::getDatabase('username', 'public');
            $password   = VSConfig::getDatabase('password', 'public');
            self::$__db = VSDatabase::getInstance($host, $database, $username, $password);
        }
        parent::__construct(self::$__db);
    }
}
