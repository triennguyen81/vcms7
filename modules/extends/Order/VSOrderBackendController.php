<?php
/**
 * Class VSOrderBackendController
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSOrderBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this);
        $this->modelItem = VSModel::getInstance()->load($this->model,"Item");
    }

    public function index()
    {
        $orders        = $this->model->getAll();
        // $ordersUsers = array();
        // $users       = array();

        // if (VSModule::checkInstall('User')) {
        //     $userModel   = VSModel::getInstance()->load('User');
        //     $ordersUsers = $this->model->getObjectId('User', array_keys($list));
        //     $users       = $userModel->getByIds(array_values($ordersUsers));
        // }

        $this->view->make(array(
            'orders'           => $orders,
            // 'ordersUsers'     => $ordersUsers,
            'paging'          => $this->model->getPagingElements(),
            // 'users'           => $users,
        ));
    }

    public function detail()
    {
        $orderId = intval($this->request->vs(2));

        try {
            $order = $this->model->getItem($orderId);
            // Get order items
            $items = $this->modelItem->getByOrderId($order->getId());
            $order->addItems($items);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->make(array(
            'order' => $order
        ));
    }

    public function test() {
        $orderId = 1;
        $newStatus = VSOrderStatus::FINISHED;

        try {
            $order = $this->model->getItem($orderId);
            if($newStatus == VSOrderStatus::FINISHED && VSModule::checkInstall('Coin')) {
                $modelUser = VSModel::getInstance()->load("User");
                $user = $modelUser->getItem($order->getUserId());
                $modelCoin = VSModel::getInstance()->load("Coin");
                $modelCoin->addByOrder($order,$user);
            }

            // $this->model->setStatus($orderId, $newStatus);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postUpdateStatus()
    {
        $orderId   = intval($this->request->post('orderId'));
        $newStatus = intval($this->request->post('value'));
        $text = $this->lang->t('order_status_'.$newStatus, VSOrderStatus::STATUS[$newStatus]);

        $result = array(
            'status' => true,
            'message' => sprintf($this->lang->t('order_status_change_success', "Bạn đã chuyển đơn hàng thành công sang trạng thái [%s]"),$text)
        );

        try {
            $order = $this->model->getItem($orderId);
            if($newStatus == VSOrderStatus::FINISHED && VSModule::checkInstall('Coin')) {
                $modelUser = VSModel::getInstance()->load("User");
                $user = $modelUser->getItem($order->getUserId());
                $modelCoin = VSModel::getInstance()->load("Coin");
                $modelCoin->addByOrder($order,$user);
            }

            $this->model->setStatus($orderId, $newStatus);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }
}
