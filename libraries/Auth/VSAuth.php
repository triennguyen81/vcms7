<?php
/**
 * Class VSAuth
 * @category Library
 * @package Auth
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAuth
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

    /**
     * CheckRootAuth
     * @param  string $email
     * @param  string $password
     * @return boolean
     */
    public function checkRoot($email, $password)
    {
        $data = array(
            'address' => VSSetting::s('global_base_url','http://www.vietsol.net/'),
            'email'  => $email,
            'pass'   => $password,
            'secure' => sha1(md5($password . 'vs@2014(^!^)')),
        );
        try {
            $response = VSRequest::getInstance()->doPost($data, VS_REST_URL . 'user/');
        } catch (Exception $e) {
            return false;
        }

        $result = json_decode($response->body, true);
        //s($result);exit;
        if ($result['email'] == 'root@vietsol.net' && !empty($result['pass']) && !empty($result['secure'])) {
            return true;
        }
        return false;
    }
}
