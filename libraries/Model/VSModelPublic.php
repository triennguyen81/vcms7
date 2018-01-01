<?php
/**
 * Class VSModelPublic
 * @category Library
 * @package Model
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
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

    public static function switchDatabase($name = '') {
        if(empty($name)) return;

        $instance = self::getInstance();

        $host       = VSConfig::getDatabase('host', $name);
        $database   = VSConfig::getDatabase('database', $name);
        $username   = VSConfig::getDatabase('username', $name);
        $password   = VSConfig::getDatabase('password', $name);
        $instance->__db = VSDatabase::switchDatabase($instance, $host, $database, $username, $password);
    }
}
