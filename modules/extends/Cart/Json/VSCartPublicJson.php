<?php
/**
 * Class VSCartPublicJson
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 */

class VSCartPublicJson extends VSControllerPublic
{
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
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
        parent::__construct();
        $this->model         = VSModel::load('Cart');
    }

    /**
     * Return the logged in user data.
     * @return array
     */
    public function info() {
        $cart = $this->model->get();
        $data['html'] = $this->view->render('Cart/Json/info', ['cart' => $cart], false);

        return $data;
    }
}
