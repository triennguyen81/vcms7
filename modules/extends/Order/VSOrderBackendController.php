<?php
/**
 * Class VSOrderBackendController
 */

class VSOrderBackendController extends VSControllerBackend
{
    private static $__instance = null;
    // private $__labelKey        = 'orderproperties';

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
        $this->model = VSModel::getInstance()->load($this);
        // $this->labelModel = VSModel::getInstance()->load('Label');
    }

    public function index()
    {
        $userModel   = VSModel::getInstance()->load('User');
        $list        = $this->model->getAll();
        $ordersUsers = $this->model->getObjectId('User', array_keys($list));
        $users       = $userModel->getByIds(array_values($ordersUsers));

        $this->view->make(array(
            'items'       => $list,
            'ordersUsers' => $ordersUsers,
            'paging'      => $this->model->getPagingElements(),
            'users'       => $users,
        ));
    }

    public function detail()
    {

    }

}
