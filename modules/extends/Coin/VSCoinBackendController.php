<?php
/**
 * Class VSCoinBackendController
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCoinBackendController extends VSControllerBackend {
    private $__instance = null;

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

        $this->model         = VSModel::getInstance()->load($this);
        // $this->modelLog = VSModel::getInstance()->load($this->model,"CoinLog");
        $this->modelUser     = VSModel::getInstance()->load('User');
    }

    /**
     * Index action.
     */
    public function index() {
        try {
            $coinAccounts = $this->model->getAll(true);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->make(array(
            'coinAccounts' => $coinAccounts
        ));
    }
}
