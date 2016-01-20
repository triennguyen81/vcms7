<?php
/**
 * Class VSPassword
 */

//require_once VS_VENDOR_PATH . 'password_compat' . DS . 'lib' . DS . 'password' . PHP_EXT;
require VS_VENDOR_PATH . 'phpass' . DS . 'src' . DS . 'Phpass' . PHP_EXT;

class VSPassword
{
    private static $__instance = null;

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

    }

    public static function passwordHash($password)
    {
        $phpassHash = new \Phpass\Hash;
        $hash       = $phpassHash->hashPassword($password);
        /*$hash = password_hash($password, PASSWORD_DEFAULT, array("cost" => 10));
        s(password_verify($password, $hash) . ' ' . $hash);exit;*/
        return $hash;
    }

    public static function passwordVerify($password, $hash)
    {
        /*$hash = substr($hash, 0, 60);
        s(password_get_info($hash));
        s(password_verify($password, $hash));exit;
        return password_verify($password, $hash);*/
        $phpassHash = new \Phpass\Hash;
        /*s($password . ' ' . $hash);
        s($phpassHash->checkPassword($password, $hash));exit;*/
        return $phpassHash->checkPassword($password, $hash);
    }
}
