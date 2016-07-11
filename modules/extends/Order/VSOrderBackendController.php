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
        $list        = $this->model->getAll();
        $ordersUsers = array();
        $users       = array();

        if (VSModule::checkInstall('User')) {
            $userModel   = VSModel::getInstance()->load('User');
            $ordersUsers = $this->model->getObjectId('User', array_keys($list));
            $users       = $userModel->getByIds(array_values($ordersUsers));
        }

        $this->view->make(array(
            'items'           => $list,
            'ordersUsers'     => $ordersUsers,
            'paging'          => $this->model->getPagingElements(),
            'users'           => $users,
            'listOrderStatus' => array(
                VSOrderModel::STATUS_NEW       => $this->lang->t('order_status_new', 'Mới đặt'),
                VSOrderModel::STATUS_PROCESSED => $this->lang->t('order_status_processed', 'Đã xử lý'),
                VSOrderModel::STATUS_SUCCESS   => $this->lang->t('order_status_success', 'Thành công'),
                VSOrderModel::STATUS_CANCEL    => $this->lang->t('order_status_cancel', 'Hủy'),
            ),
        ));
    }

    public function detail()
    {
        $orderId = intval(VSRequest::vs(2));

        try {
            $order = $this->model->getItem($orderId);
        } catch (VSException $e) {
            VSDebug::logError("Xem đơn hàng chi tiết [#{$orderId}] lỗi: " . $e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->view->make(array(
            'userOrder' => $order->addObjects($this->model->getObjectById('Product', $orderId)),
        ));
    }

    public function postUpdateStatus()
    {
        $orderId   = intval($this->request->post('pk'));
        $newStatus = intval($this->request->post('value'));

        try {
            $this->model->setStatus($orderId, $newStatus);
            VSJson::response(array('value' => $newStatus));
        } catch (VSException $e) {
            VSDebug::logError('Update order status error: ' . $e->message());
            VSJson::response(array(
                'msg'    => $this->lang->t('order_update_status_fail', 'Cập nhật tình trạng đơn hàng thất bại.'),
                'status' => 'error',
            ));
        }
    }
}
