<?php
/**
 * Class VSModelPublic
 */

class VSModelPublic extends VSModel
{
    private static $__instance = null;
    private $__db;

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
        if (!$this->__db) {
            $host       = VSConfig::getDatabase('host', 'public');
            $database   = VSConfig::getDatabase('database', 'public');
            $username   = VSConfig::getDatabase('username', 'public');
            $password   = VSConfig::getDatabase('password', 'public');
            $this->__db = VSDatabase::getInstance($this, $host, $database, $username, $password);
        }
        parent::__construct($this->__db);
    }

}
