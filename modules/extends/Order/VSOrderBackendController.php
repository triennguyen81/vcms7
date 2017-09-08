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
        $this->model     = VSModel::getInstance()->load($this);
        $this->modelItem = VSModel::getInstance()->load($this->model, "Item");
    }

    public function postExport()
    {
        $fromDate = $this->request->post('export_from');
        $toDate   = $this->request->post('export_to');

        try {
            $dtFrom = VSDateTime::createFromFormat("d/m/Y", $fromDate);
            $dtTo   = VSDateTime::createFromFormat("d/m/Y", $toDate);
            // Switch date if from is later than to
            if ($dtFrom->isLater($dtTo)) {
                $dtTmp  = $dtFrom;
                $dtFrom = $dtTo;
                $dtTo   = $dtTmp;
            }

            $data = $this->model->export($dtFrom, $dtTo);
            // Rename column name
            $maps = array(
                'orders_code'                 => "Mã ĐH",
                'orders_name'                 => "Tên KH",
                'orders_phone'                => "Phone",
                'orders_email'                => "Email",
                'orders_address'              => "Địa chỉ",
                'orders_total'                => "Giá trị đơn hàng",
                'orders_shipping_fee'         => "Phí vận chuyển",
                'orders_created_at'           => "Thời gian đặt hàng",
                'orders_status'               => "Trạng thái",
                'orders_payment_type'         => "Hình thức thanh toán",
                'users_email'                 => "Tài khoản sử dụng",
                'coins_amount'                => "Điểm hiện có",
                'coin_used'                   => "Đã sử dụng",
                'promotion_coupon_codes_code' => "Mã khuyến mãi",
            );

            $fieldNames  = VSArray::keys(current($data));
            $columnNames = array();
            foreach ($fieldNames as $fieldName) {
                $columnNames[] = isset($maps[$fieldName]) ? $maps[$fieldName] : $fieldName;
            }

            VSFile::getInstance()->exportExcel($data, $columnNames);
        } catch (VSException $e) {
            $errors[] = $e->message();
        } catch (InvalidArgumentException $e) {
            $errors[] = $e->getMessage();
        }
    }

    /**
     * Get last update of order list
     */
    public function last()
    {
        $result = array('status' => true, 'message' => '');

        $filters = array(
            'sort'  => $this->request->get('sort'),
            'order' => $this->request->get('order'),
        );

        $orders = array();
        try {
            $orders = $this->model->getAll($filters);
            $html   = $this->view->render('Order/list', array(
                'orders' => $orders,
                // 'ordersUsers'     => $ordersUsers,
                // 'users'           => $users,
            ), false);

            $result['html'] = $html;
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        // $ordersUsers = array();
        // $users       = array();

        // if (VSModule::checkInstall('User')) {
        //     $userModel   = VSModel::getInstance()->load('User');
        //     $ordersUsers = $this->model->getObjectId('User', array_keys($list));
        //     $users       = $userModel->getByIds(array_values($ordersUsers));
        // }

        VSJson::response($result);
    }

    /**
     * Instant payment notification response to payment gateway.
     */
    public function queryDr()
    {
        // $user = $this->checkLogin();

        try {
            // Payment gateway
            $gatewayName = $this->request->vs(2);
            $gateway     = $this->__getGateway($gatewayName);
            $order       = $gateway->queryDR($this);

        } catch (VSException $e) {
        }
    }

    /**
     * Order listing action.
     */
    public function index()
    {
        $filters = array(
            'sort'  => $this->request->get('sort'),
            'order' => $this->request->get('order'),
        );

        $orders = $this->model->getAll($filters);

        $this->view->make(array(
            'orders' => $orders,
        ));
    }

    public function detail()
    {
        $orderId = intval($this->request->vs(2));

        try {
            $order = $this->model->getItem($orderId);

            // Get order items
            $items        = $this->modelItem->getByOrderId($order->getId());
            $modelSubItem = VSModel::getInstance()->load($this->model, 'SubItem');
            $modelSubItem->loadSubItems($items);
            $order->addItems($items);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->make(array(
            'order' => $order,
        ));

    }

    // public function ecounttest() {
    //     $order = $this->model->getItem('192');
    //     // Get order items
    //     $items = $this->modelItem->getByOrderId($order->getId());
    //     $modelSubItem = VSModel::getInstance()->load($this->model,"SubItem");
    //     $modelSubItem->loadSubItems($items);
    //
    //     $stockAPIName = "Ecount";
    //     if($stockAPIName != '') {
    //         $stockAPI = $this->__getStockAPI($stockAPIName);
    //         $stockAPI->postOrder($order, $items);
    //     }
    // }

    public function postUpdateStatus()
    {
        $orderId   = intval($this->request->post('orderId'));
        $newStatus = intval($this->request->post('value'));
        $text      = $this->lang->t('order_status_' . $newStatus, VSOrderStatus::STATUS[$newStatus]);

        $result = array(
            'status'  => true,
            'message' => sprintf($this->lang->t('order_status_change_success', "Bạn đã chuyển đơn hàng thành công sang trạng thái [%s]"), $text),
        );

        try {
            $order = $this->model->getItem($orderId);
            // Some process for finished status
            if ($newStatus == VSOrderStatus::FINISHED) {
                // Coin update
                if (!empty($order->getUserId()) && VSModule::checkInstall('Coin')) {
                    // Get order user
                    $modelUser = VSModel::getInstance()->load('User');
                    $user      = $modelUser->getItem($order->getUserId());
                    // Add coin to user
                    $modelCoin = VSModel::getInstance()->load('Coin');
                    $modelCoin->addByOrder($order, $user);
                }

                // Product bought quantity update
                $modelProduct         = VSModel::getInstance()->load('Product');
                $modelProductTracking = VSModel::getInstance()->load($modelProduct, 'Tracking');
                // Get order items
                $items        = $this->modelItem->getByOrderId($order->getId());
                $modelSubItem = VSModel::getInstance()->load($this->model, 'SubItem');
                $modelSubItem->loadSubItems($items);

                foreach ($items as $item) {
                    if ($item->hasItems()) {
                        $modelProductTracking->increaseBought($item->getProductId(), $item->getQuantity());
                    } else {
                        $modelProduct->updateQuantity($item->getProductId(), $item->getQuantity());
                        continue;
                    }

                    foreach ($item->items() as $subItem) {
                        $modelProduct->updateQuantity($subItem->getProductId(), $subItem->getQuantity());
                    }
                }

                $this->model->processFinishedStatus($order, $items);
            }

            $this->model->setStatus($orderId, $newStatus);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    // for testing
    /*public function testUpdateStatus()
{
$orderId   = intval($this->request->get('orderId'));
$newStatus = intval($this->request->get('value'));
$text      = $this->lang->t('order_status_' . $newStatus, VSOrderStatus::STATUS[$newStatus]);

$result = array(
'status'  => true,
'message' => sprintf($this->lang->t('order_status_change_success', "Bạn đã chuyển đơn hàng thành công sang trạng thái [%s]"), $text),
);

try {
$order = $this->model->getItem($orderId);
// Some process for finished status
if ($newStatus == VSOrderStatus::FINISHED) {
// Coin update
if (!empty($order->getUserId()) && VSModule::checkInstall('Coin')) {
// Get order user
$modelUser = VSModel::getInstance()->load('User');
$user      = $modelUser->getItem($order->getUserId());
// Add coin to user
$modelCoin = VSModel::getInstance()->load('Coin');
$modelCoin->addByOrder($order, $user);
}

// Product bought quantity update
$modelProduct         = VSModel::getInstance()->load('Product');
$modelProductTracking = VSModel::getInstance()->load($modelProduct, 'Tracking');
// Get order items
$items        = $this->modelItem->getByOrderId($order->getId());
$modelSubItem = VSModel::getInstance()->load($this->model, 'SubItem');
$modelSubItem->loadSubItems($items);

foreach ($items as $item) {
if ($item->hasItems()) {
$modelProductTracking->increaseBought($item->getProductId(), $item->getQuantity());
} else {
$modelProduct->updateQuantity($item->getProductId(), $item->getQuantity());
continue;
}

foreach ($item->items() as $subItem) {
$modelProduct->updateQuantity($subItem->getProductId(), $subItem->getQuantity());
}
}

$this->model->processFinishedStatus($order, $items);
}

$this->model->setStatus($orderId, $newStatus);
} catch (VSException $e) {
$result['status']  = false;
$result['message'] = $e->message();
}

VSJson::response($result);
}*/
}
