<?php
/**
 * Class VSAuth
 * @category Library
 * @package Auth
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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
        $data = [
            'address' => VSSetting::s('global_base_url','http://www.vietsol.net/'),
            'email'  => $email,
            'password'   => $password,
            'secure' => sha1(md5($password . 'vs@2014(^!^)')),
        ];

        try {
            $response = VSRequest::rest('admin/login',$data);
            
            $result = VSJson::decode($response->body, true);
            if($result['status'] === true) return $result['data'];
        } catch (VSException $e) {
            // ddd($response, $e->message());
        }

        return false;
    }
}
