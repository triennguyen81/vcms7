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

require_once VS_EXTEND_PATH . 'Product' . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;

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
        $this->model             = VSModel::load($this);
        $this->modelTracking     = VSModel::load($this->model, 'Tracking/');
        $this->modelTrackingTime = VSModel::load($this->model, 'Tracking/TrackingTime');
        $this->modelTrackingItem = VSModel::load($this->model, 'Tracking/TrackingItem');
    }

    public function postPrintOrder() {
        $data = $this->request->post();
        try {
            $warehouse = $this->model->getItem($data['warehouse_id']);
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);

            $modelTargetWeekdays = VSModel::load($this->model,'Target/TargetWeekdays');
            $modelTargetWeekdays->loadByTrackings($trackings);

            $this->view->render('Warehouse/Order/print', array(
                'warehouse' => $warehouse,
                'trackings' => $trackings,
                'note' => $data['note'],
                'deliver' => $data['deliver'],
                'receiver' => $data['receiver']
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse/orderpreview/'.$data['warehouse_id']);
        }
    }

    public function orderPreview() {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);

            $modelTargetWeekdays = VSModel::load($this->model,'Target/TargetWeekdays');
            $modelTargetWeekdays->loadByTrackings($trackings);

            $this->view->render('Warehouse/Order/preview', array(
                'warehouse' => $warehouse,
                'trackings' => $trackings
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function stock() {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);

            $modelTargetWeekdays = VSModel::load($this->model,'Target/TargetWeekdays');
            $modelTargetWeekdays->loadByTrackings($trackings);

            $this->view->render('Warehouse/Stock/index', array(
                'warehouse' => $warehouse,
                'trackings' => $trackings
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function postSaveField() {
        VSJson::process(function(){
            $warehouseId = $this->request->post('warehouse_id');
            $field = $this->request->post('field');
            $value = $this->request->post('value');

            $warehouse = $this->model->getItem($warehouseId);
            $this->model->updateField($warehouse->getId(), $field, $value);
        });
    }

    /**
     * Saving target of a warehouse,
     * just save target that its tracking not created yet.
     */
    public function postSaveTarget() {
        $warehouseId = $this->request->vs(2);
        $data = $this->request->post();

        try {
            $warehouse = $this->model->getItem($warehouseId);
            $modelTargetWeekdays = VSModel::load($this->model,'Target/TargetWeekdays');
            $modelTargetWeekdays->massSave($warehouse, $data['target_weekdays']);

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('warehouse_save_target_success', 'Lưu chỉ tiêu nguyên vật liệu cho kho hàng <b>%s (#%d)</b> thành công'),
                $warehouse->getTitle(), $warehouse->getId()
            ));
            VSRedirect::to('warehouse');
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse/target/'.$warehouseId);
        }
    }

    public function postChangeTarget()
    {
        VSJson::process(function () {
            $trackingId = $this->request->post('tracking_id');
            $targetId   = $this->request->post('weekdays_target_id');
            $day        = $this->request->post('day');
            $quantity     = $this->request->post('target');

            $tracking = $this->modelTracking->getItem($trackingId);

            $modelTarget = VSModel::load($this->model, 'Target/TargetWeekdays');
            // Target has not been created
            if (empty($targetId)) {
                $target = $modelTarget->getByTracking($tracking);
                if (false !== $target) {
                    $targetId = $target->getId();
                } else {
                    $modelTarget->add(array(
                        'tracking_id' => $tracking->getId(),
                        $day          => $quantity
                    ));

                    return;
                }
            }

            $modelTarget->edit($targetId, array(
                $day => $quantity
            ));
        });
    }

    public function target()
    {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouses = $this->model->getAll();
            $warehouse  = $this->model->getItem($warehouseId);
            // Load trackings of warehouse
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);
            $modelTargetWeekdays = VSModel::load($this->model,'Target/TargetWeekdays');
            $modelTargetWeekdays->loadByTrackings($trackings);

            $this->view->render('Warehouse/Target/form', array(
                'warehouses' => $warehouses,
                'warehouse'  => $warehouse,
                'trackings'  => $trackings,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function lock()
    {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouse = null;
            $subText   = $this->lang->t('warehouse_all_warehouse', 'Tất cả kho hàng');
            if (!empty($warehouseId)) {
                $warehouse = $this->model->getItem($warehouseId);
                $subText   = $this->lang->t('warehouse_title', 'Kho hàng') . ' ' . $warehouse->getTitle();
            }

            $this->modelTrackingTime->start();
            $this->modelTrackingTime->lock($warehouse);
            $this->modelTrackingTime->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('warehouse_lock_success', 'Khoá dữ liệu cho <b>%s</b> thành công'),
                $subText
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('warehouse/tracking/' . $warehouseId);
    }

    private function __deleteTrackingItem()
    {
        $trackingItemId = $this->request->vs(3);

        try {
            $this->modelTrackingItem->start();
            $trackingItem = $this->modelTrackingItem->remove($trackingItemId);
            $trackingTime = $this->modelTrackingTime->getItem($trackingItem->getTrackingTimeId());
            $this->modelTrackingItem->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('warehouse_delete_tracking_item_success', 'Xoá ghi nhận cho nguyên vật liệu <b>%s (#%d)</b> cho lần ghi nhận <b>%s (#%d)</b> thành công!'),
                $trackingItem->tracking()->getProductTitle(), $trackingTime->getId(), $trackingTime->date()->format('d/m/Y'), $trackingTime->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->get('back'));
    }

    public function trackingItem()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'delete':
                $this->__deleteTrackingItem();
                break;
        }
    }

    private function __editTrackingItem()
    {
        VSJson::process(function () {
            $trackingItemId = $this->request->post('item_id');
            $data           = $this->request->post();

            $this->modelTrackingItem->start();
            $trackingItem = $this->modelTrackingItem->edit($trackingItemId, $data);
            $this->modelTrackingItem->end();

            $result['message']      = $this->lang->t('global_saved', 'Đã lưu');
            $result['trackingItem'] = $trackingItem->toArray();
            return $result;
        });
    }

    public function postTrackingItem()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'edit':
                $this->__editTrackingItem();
                break;
        }
    }

    private function __deleteTrackingTime()
    {
        $trackingTimeId = $this->request->vs(3);

        try {
            $this->modelTrackingTime->start();
            $trackingTime = $this->modelTrackingTime->remove($trackingTimeId);
            $this->modelTrackingTime->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('warehouse_delete_tracking_time_success', 'Xoá hoạt động ghi nhận <b>%s (#%d)</b> trong kho hàng thành công!'),
                $trackingTime->date()->format('d/m/Y'), $trackingTime->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->get('back'));
    }

    public function trackingTime()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'delete':
                $this->__deleteTrackingTime();
                break;
        }
    }

    private function __editTrackingTimeNote()
    {
        VSJson::process(function () {
            $trackingTimeId = $this->request->post('tracking_time_id');
            $note           = $this->request->post('note');

            $this->modelTrackingTime->start();
            $this->modelTrackingTime->updateField($trackingTimeId, 'note', $note);
            $this->modelTrackingTime->end();

            $result['message'] = $this->lang->t('global_saved', 'Đã lưu');

            return $result;
        });
    }

    public function postTrackingTime()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'editnote':
                $this->__editTrackingTimeNote();
                break;
        }
    }

    public function suggest()
    {
        $keyword   = $this->request->get('keyword');
        $page      = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        $dataEvent = VSEvent::trigger('admin/warehouse/list');
        $filters   = array();
        foreach ($dataEvent as $data) {
            $filters = VSArray::merge($data, $filters);
        }

        $filters['status']     = true;
        $filters['limit']      = 30;
        $filters['ignore_ids'] = explode(',', $ignoreIds);
        $this->model->suggest($keyword, $filters);

        $this->model->getAll($filters);

        $warehouses = $this->model->getItems();

        $result = array();
        foreach ($warehouses as $warehouse) {
            $a['id']   = $warehouse->getId();
            $a['text'] = $warehouse->getTitle();
            $result[]  = $a;
        }

        VSJson::response($result);
    }

    public function postTrackingDetail()
    {
        VSJson::process(function () {
            $trackingId = $this->request->post('tracking_id');

            $tracking = $this->modelTracking->getItem($trackingId);
            // Get saved date range
            $dateRange     = $this->getDateRange();
            $trackingTimes = $this->modelTrackingTime->loadByTracking($tracking, $dateRange);

            if (empty($trackingTimes)) {
                throw new VSException(
                    'Không có hoạt động bán hàng nào cho sản phẩm này đối với ngày được chọn',
                    'pos_sale_detail_empty'
                );
            }

            $result['html'] = $this->view->render('Warehouse/tracking.detail.times', array(
                'tracking'      => $tracking,
                'trackingTimes' => $trackingTimes,
            ), false);

            return $result;
        });
    }

    public function tracking()
    {
        $warehouseId = $this->request->vs(2);
        $viewType    = $this->request->get('view');

        $this->view->addNav($this->lang->t('warehouse_tracking_view_nav', 'Thống kê kho hàng'), 'warehouse/tracking/' . $warehouseId);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            // Get saved date range
            $dateRange = $this->getDateRange();
            // Load tracking products by warehouse
            if (empty($viewType)) {
                $warehouseStatistic = $this->modelTrackingTime->getStatisticByDateRange($dateRange, $warehouse);
            } else {
                $warehouseStatistic = $this->modelTracking->getStatisticByDateRange($dateRange, $warehouse);
            }

            $this->view->render('warehouse/tracking', array(
                'warehouse'          => $warehouse,
                'dateRange'          => $dateRange,
                'warehouseStatistic' => $warehouseStatistic,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function postQuantity()
    {
        $data = $this->request->post();
        try {
            $warehouse = $this->model->getItem($data['warehouse_id']);
            $this->modelTracking->updateQuantity($warehouse, $data);
            // Set success message
            VSAlert::setSuccess(sprintf(
                $this->lang->t('warehouse_quantity_success', 'Kho hàng %s (#%d) đã được nhập ghi nhận tồn kho thành công'),
                $warehouse->getTitle(), $warehouse->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if (empty($data['warehouse_id'])) {
                VSRedirect::to('warehouse');
            }

        }

        // Otherwise redirect to deposit page
        VSRedirect::to('warehouse/quantity/' . $data['warehouse_id']);
    }

    public function quantity()
    {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            // Load trackings of warehouse
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);
            // Load last deposit tracking by list of product trackings
            $this->modelTrackingItem->loadLastInventory($trackings);
            // Load last quantity tracking by list of product trackings
            $this->modelTrackingItem->loadLastQuantity($trackings);

            $this->view->render('warehouse/form.quantity', array(
                'warehouse' => $warehouse,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function postDeleteTracking()
    {
        $trackingId = $this->request->post('tracking_id');
        $result     = array('status' => true, 'message' => '');

        try {
            $this->modelTracking->start();
            $this->modelTracking->remove($trackingId);
            $this->modelTracking->end();
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postWithdraw()
    {
        $data = $this->request->post();

        try {
            $warehouse = $this->model->getItem($data['warehouse_id']);

            $this->modelTracking->start();
            $this->modelTracking->withdraw($warehouse, $data);
            $this->modelTracking->end();
            // Set success message
            VSAlert::setSuccess(sprintf(
                $this->lang->t('warehouse_withdraw_success', 'Kho hàng <b>%s (#%d)</b> đã được nhập hàng thành công'),
                $warehouse->getTitle(), $warehouse->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if (empty($data['warehouse_id'])) {
                VSRedirect::to('warehouse');
            }

        }

        VSRedirect::to('warehouse/withdraw/' . $data['warehouse_id']);
    }

    public function withdraw()
    {
        $warehouseId = $this->request->vs(2);

        try {
            $warehouse = $this->model->getItem($warehouseId);
            // Load trackings of warehouse
            $trackings = $this->modelTracking->loadByWarehouse($warehouse);
            // Load last deposit tracking by list of product trackings
            $this->modelTrackingItem->loadLastWithdraw($trackings);
            // Load last quantity tracking by list of product trackings
            $this->modelTrackingItem->loadLastQuantity($trackings);

            $this->view->render('warehouse/form.withdraw', array(
                'warehouse' => $warehouse,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function postDeposit()
    {
        $data = $this->request->post();
        try {
            $warehouse = $this->model->getItem($data['warehouse_id']);
            $this->modelTracking->deposit($warehouse, $data);
            // Set success message
            VSAlert::setSuccess(sprintf(
                $this->lang->t('warehouse_deposit_success', 'Kho hàng %s (#%d) đã được nhập hàng thành công'),
                $warehouse->getTitle(), $warehouse->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if (empty($data['warehouse_id'])) {
                VSRedirect::to('warehouse');
            }

        }

        VSRedirect::to('warehouse/deposit/' . $data['warehouse_id']);
    }

    public function deposit()
    {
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
                'warehouse' => $warehouse,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('warehouse');
        }
    }

    public function index()
    {

        $dataEvent = VSEvent::trigger('admin/warehouse/list');
        $filters   = array();
        foreach ($dataEvent as $data) {
            $filters = VSArray::merge($data, $filters);
        }

        $warehouses = $this->model->getAll($filters);
        $this->view->make(array(
            'warehouses' => $warehouses,
        ));
    }

    // private function __getGroups()
    // {
    //     $groups = array();
    //
    //     $modelPermission = VSModel::load('Permission');
    //     $modelGroup      = VSModel::load($modelPermission, 'Group');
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
