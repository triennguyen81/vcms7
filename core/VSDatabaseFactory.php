<?php

/**
 * Class VSDatabaseFactory
 *
 * Use it like this:
 * $database = VSDatabaseFactory::getFactory()->getConnection();
 *
 * That's my personal favourite when creating a database connection.
 * It's a slightly modified version of Jon Raphaelson's excellent answer on StackOverflow:
 * http://stackoverflow.com/questions/130878/global-or-singleton-for-database-connection
 *
 * Full quote from the answer:
 *
 * "Then, in 6 months when your app is super famous and getting dugg and slashdotted and you decide you need more than
 * a single connection, all you have to do is implement some pooling in the getConnection() method. Or if you decide
 * that you want a wrapper that implements SQL logging, you can pass a PDO subclass. Or if you decide you want a new
 * connection on every invocation, you can do do that. It's flexible, instead of rigid."
 *
 * Thanks! Big up, mate!
 */
class VSDatabaseFactory
{
    private static $factory;
    private $database;

    public static function getFactory()
    {
        if (!self::$factory) {
            self::$factory = new VSDatabaseFactory();
        }
        return self::$factory;
    }

    public function getConnection()
    {
        if (!$this->database) {
            $options        = array(PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ, PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING);
            $this->database = new PDO(
                VSConfig::get('DB_TYPE') . ':host=' . VSConfig::get('DB_HOST') . ';dbname=' .
                VSConfig::get('DB_NAME') . ';port=' . VSConfig::get('DB_PORT') . ';charset=' . VSConfig::get('DB_CHARSET'),
                VSConfig::get('DB_USER'), VSConfig::get('DB_PASS'), $options
            );
        }
        return $this->database;
    }
}
