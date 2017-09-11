<?php
/**
 * Class VSWarehouseBackendController
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Warehouse 1.0
 */

require_once VS_EXTEND_PATH.'Product'.DS.'Type'.DS.'VSLoader'.PHP_EXT;

class VSWarehouseBackendController extends VSControllerERP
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
        $this->modelTracking = VSModel::getInstance()->load($this->model,'Tracking/');
        $this->modelTrackingTime = VSModel::getInstance()->load($this->model,'Tracking/TrackingTime');
        $this->modelTrackingItem = VSModel::getInstance()->load($this->model,'Tracking/TrackingItem');
    }

    public function suggest() {
        $keyword = $this->request->get('keyword');
        $page = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        $this->model->suggest($keyword, $ignoreIds);
        $this->model->getAll(array(
            'status' => true,
            'limit' => 30
        ));

        $warehouses = $this->model->getItems();

        $result = array();
        foreach($warehouses as $warehouse) {
            $a['id'] = $warehouse->getId();
            $a['text'] = $warehouse->getTitle();
            $result[] = $a;
        }

        VSJson::response($result);
    }

    public function postTrackingDetail() {
        VSJson::process(function(){
            $trackingId = $this->request->post('tracking_id');

            $tracking = $this->modelTracking->getItem($trackingId);
            // Get saved date range
            $dateRange = $this->getDateRange();
            $trackingTimes = $this->modelTrackingTime->loadByTracking($tracking, $dateRange);

            if(empty($trackingTimes)) {
                throw new VSException(
                    'Không có hoạt động bán hàng nào cho sản phẩm này đối với ngày được chọn',
                    'pos_sale_detail_empty'
                );
            }

            $result['html'] = $this->view->render('Warehouse/tracking.detail.times', array(
                'tracking' => $tracking,
                'trackingTimes' => $trackingTimes
            ), false);

            return $result;
        });
    }

    public function tracking() {
        $warehouseId = $this->request->vs(2);
        $viewType = $this->request->get('view');

        $this->view->addNav($this->lang->t('warehouse_tracking_view_nav', 'Thống kê kho hàng'), 'warehouse/tracking/'.$warehouseId);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            // Get saved date range
            $dateRange = $this->getDateRange();
            // Load tracking products by warehouse
            if(empty($viewType)) $warehouseStatistic = $this->modelTrackingTime->getStatisticByDateRange($dateRange, $warehouse);
            else $warehouseStatistic = $this->modelTracking->getStatisticByDateRange($dateRange, $warehouse);

            $this->view->render('warehouse/tracking', array(
                'warehouse' => $warehouse,
                'dateRange' => $dateRange,
                'warehouseStatistic' => $warehouseStatistic
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function postQuantity() {
        $data = $this->request->post();
        try {
            $warehouse = $this->model->getItem($data['warehouse_id']);
            $this->modelTracking->updateQuantity($warehouse, $data);
            // Set success message
            VSAlert::setSuccess(sprintf(
                $this->lang->t('warehouse_quantity_success','Kho hàng %s (#%d) đã được nhập ghi nhận tồn kho thành công'),
                $warehouse->getTitle(), $warehouse->getId()
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if(empty($data['warehouse_id'])) VSRedirect::to('warehouse');
        }

        // Otherwise redirect to deposit page
        VSRedirect::to('warehouse/quantity/'.$data['warehouse_id']);
    }

    public function quantity() {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            // Load trackings of warehouse
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);
            // Load last deposit tracking by list of product trackings
            $this->modelTrackingItem->loadLastDeposit($trackings);
            // Load last quantity tracking by list of product trackings
            $this->modelTrackingItem->loadLastQuantity($trackings);

            $this->view->render('warehouse/form.quantity', array(
                'warehouse' => $warehouse
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function postDeleteTracking() {
        $trackingId = $this->request->post('tracking_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->modelTracking->remove($trackingId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postDeposit() {
        $data = $this->request->post();
        try {
            $warehouse = $this->model->getItem($data['warehouse_id']);
            $this->modelTracking->deposit($warehouse, $data);
            // Set success message
            VSAlert::setSuccess(sprintf(
                $this->lang->t('warehouse_deposit_success','Kho hàng %s (#%d) đã được nhập hàng thành công'),
                $warehouse->getTitle(), $warehouse->getId()
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if(empty($data['warehouse_id'])) VSRedirect::to('warehouse');
        }

        VSRedirect::to('warehouse/deposit/'.$data['warehouse_id']);
    }

    public function deposit() {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            // Load trackings of warehouse
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);
            // Load last deposit tracking by list of product trackings
            $this->modelTrackingItem->loadLastDeposit($trackings);
            // Load last quantity tracking by list of product trackings
            $this->modelTrackingItem->loadLastQuantity($trackings);

            $this->view->render('warehouse/form.deposit', array(
                'warehouse' => $warehouse
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function index() {

        $dataEvent = VSEvent::trigger('admin/warehouse/list');
        $filters = array();
        foreach($dataEvent as $data) {
            $filters = VSArray::merge($data, $filters);
        }

        $warehouses = $this->model->getAll($filters);
        $this->view->make(array(
            'warehouses' => $warehouses
        ));
    }

    // private function __getGroups()
    // {
    //     $groups = array();
    //
    //     $modelPermission = VSModel::getInstance()->load('Permission');
    //     $modelGroup      = VSModel::getInstance()->load($modelPermission, 'Group');
    //     $groups          = $modelGroup->getAll(true);
    //
    //     return $groups;
    // }

    // public function create(){
    //     $groups = $this->__getGroups();
    //     // $lastDayOfMonth = VSDateTime::lastDayOfMonth();
    //
    //     $this->view->render('Pos/form', array(
    //         'groups' => $groups,
    //         'lastDayOfMonth' => $lastDayOfMonth
    //     ));
    // }

    // public function postSave(){
    //     $pos = $this->_checkRequestId();
    //
    //     $data = $this->request->post();
    //
    //     $postData = $this->validate->run($data, array(
    //         'name' => 'required',
    //     ), false);
    //
    //     $errors = $this->validate->getErrors($this);
    //
    //     if(empty($errors)) {
    //         try {
    //             if(false === $pos) {
    //                 $posId = $this->model->add($data);
    //                 $msg = $this->lang->t('pos_add_success', "Thêm cửa hàng mới thành công!");
    //             }
    //             else {
    //                 $this->model->edit($pos->getId(), $data);
    //                 $msg = sprintf(
    //                     $this->lang->t('pos_edit_success', "Chỉnh sửa cửa hàng %s (#%d) thành công!"),
    //                     $pos->getName(), $pos->getId()
    //                 );
    //             }
    //
    //             VSAlert::setSuccess($msg);
    //             VSRedirect::to('pos');
    //         }
    //         catch(VSException $e) {
    //             $errors[] = $e->message();
    //         }
    //     }
    //
    //     if(!empty($errors)) {
    //         $groups = $this->__getGroups();
    //         VSAlert::setError($errors);
    //         $this->view->render('pos/form', array(
    //             'pos'      => $this->model->parseEntity($data),
    //             'groups'     => $groups
    //         ));
    //     }
    // }
}
