<?php
/**
 * Class VSPosBackendController
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

require_once VS_EXTEND_PATH . 'Product' . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;
require_once __DIR__ . DS . 'Exception' . DS . 'VSPosAuthenticationException' . PHP_EXT;

class VSPosBackendController extends VSControllerERP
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

        $this->view->addNav($this->lang->t('pos_nav', 'Cửa hàng'), 'pos');

        $this->model               = VSModel::load($this);
        $this->modelTarget         = VSModel::load($this->model, 'Target/');
        $this->modelTargetPrice    = VSModel::load($this->model, 'Target/TargetPrice');
        $this->modelTargetWeekdays = VSModel::load($this->model, 'Target/TargetWeekdays');
        $this->modelTargetDay      = VSModel::load($this->model, 'Target/TargetDay');
        $this->modelSale           = VSModel::load($this->model, 'Sale/');
    }

    public function index()
    {
        VSRedirect::to('pos/statistic');
    }

    /**
     * Recover pos from trash.
     */
    public function delete()
    {
        $pos = $this->_checkRequestId();

        try {
            if (false === $pos) {
                throw new VSException('Không tìm thấy cửa hàng mà bạn muốn xoá', 'pos_trash_not_found');
            }

            $this->model->start();
            $this->model->remove($pos->getId());
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('pos_delete_success', 'Cửa hàng <b>%s (#%d)</b> đã bị xoá hoàn toàn khỏi hệ thống.'),
                $pos->getTitle(), $pos->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('pos/all/trash');
    }

    /**
     * Recover pos from trash.
     */
    public function recover()
    {
        $pos = $this->_checkRequestId();

        try {
            if (false === $pos) {
                throw new VSException('Không tìm thấy cửa hàng mà bạn muốn xoá', 'pos_trash_not_found');
            }

            if (!$pos->isDeleted()) {
                throw new VSException('Cửa hàng mà bạn muốn phục hồi hiện không nằm trong thùng rác', 'pos_trash_is_not_deleted');
            }

            $this->model->start();
            $this->model->recover($pos);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('pos_recover_success', 'Cửa hàng <b>%s (#%d)</b> đã được phục hồi thành công từ <a href="%s"><b>thùng rác</b></a>.'),
                $pos->getTitle(), $pos->getId(), VSURL::base() . 'pos/all/trash'
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('pos/all/' . $this->request->vs(3));
    }

    /**
     * Move pos to trash.
     */
    public function trash()
    {
        $pos = $this->_checkRequestId();

        try {
            if (false === $pos) {
                throw new VSException('Không tìm thấy cửa hàng mà bạn muốn xoá', 'pos_trash_not_found');
            }

            if ($pos->isDeleted()) {
                throw new VSException('Cửa hàng mà bạn muốn xoá đã được xoá trước đây', 'pos_trash_is_deleted');
            }

            $this->model->start();
            $this->model->trash($pos);
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('pos_trash_success', 'Cửa hàng <b>%s (#%d)</b> đã được chuyển vào <a href="%s"><b>thùng rác</b></a>.'),
                $pos->getTitle(), $pos->getId(), VSURL::base() . 'pos/all/trash'
            ));
            VSAlert::setInfo(VSString::format(
                $this->lang->t('pos_trash_info', 'Bạn có thể phục hồi lại dữ liệu cửa hàng <b>%s</b> hoặc xoá vĩnh viễn <a href="%s"><b>trong thùng rác</b></a>. Nếu bạn muốn <b>phục hồi dữ liệu cửa hàng này ngay bây giờ</b>, có thể <a href="%s"><b>bấm vào đây</b></a>.'),
                $pos->getTitle(), VSURL::base() . 'pos/all/trash', VSURL::base() . 'pos/recover/' . $pos->getId()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('pos/all/' . $this->request->vs(3));
    }

    public function suggest()
    {
        $keyword   = $this->request->get('keyword');
        $page      = $this->request->get('page');
        $ignoreIds = $this->request->get('ignore_ids');

        $this->model->suggest($keyword, $ignoreIds);
        $this->model->getAll(array(
            'status' => true,
            'limit'  => 30,
        ));

        $poss = $this->model->getItems();

        $result = array(array(
            'id' => 0,
            'text' => $this->lang->t('pos_view_all', 'Tất cả')
        ));
        foreach ($poss as $pos) {
            $a['id']   = $pos->getId();
            $a['text'] = $pos->getTitle();
            $result[]  = $a;
        }

        VSJson::response($result);
    }

    public function postSaveTarget()
    {
        $posId = $this->request->vs(2);
        $data  = $this->request->post();

        try {
            $this->model->start();

            $pos = $this->model->getItem($posId);
            $this->modelTarget->addToPos($pos, $data);

            $this->model->end();

            VSAlert::setSuccess($this->lang->t('pos_target_add_success', 'Cập nhật chỉ tiêu mới thành công!'));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('pos/target/' . $posId);
    }

    public function postTargetDay()
    {
        VSJson::process(function () {
            $data = $this->request->post();
            // Just make sure target record existed
            $target               = $this->modelTarget->getItem($data['target_id']);
            $this->modelTargetDay = VSModel::load($this->modelTarget, 'TargetDay');

            $this->model->start();
            $this->modelTargetDay->add($data);
            $this->model->end();
        });
    }

    public function target()
    {
        $posId = $this->request->vs(2);

        try {
            $dateRange = $this->getDateRange();
            $today     = VSDateTime::create()->setTime(0, 0);

            $poss = $this->model->getAll();
            $pos  = $this->model->getItem($posId, true);
            $this->modelTargetDay->loadByTargets($pos->targets(), $dateRange);

            $this->view->render('Pos/Target/form', array(
                'pos'       => $pos,
                'poss'      => $poss,
                'dateRange' => $dateRange,
                'today'     => $today,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('pos/all');
        }
    }

    /**
     * Action call when select role.
     */
    public function postRole()
    {
        VSJson::process(function () {
            $userId  = $this->request->post('user_id');
            $posId   = $this->request->post('pos_id');
            $groupId = $this->request->post('group_id');

            $this->model->changeGroup($posId, $userId, $groupId);
        });
    }

    /**
     * Assign admin role to list of POS.
     */
    public function role()
    {
        $userId = $this->request->vs(2);

        try {
            $modelAdmin = VSModel::load('Admin');
            $user       = $modelAdmin->getItem($userId);
            $poss       = $this->model->getAll(array('status' => true));
            $this->model->loadRoleByPoss($poss);
            $groups = $this->__getGroups();

            $this->view->render('Pos/Role/form', array(
                'user'   => $user,
                'poss'   => $poss,
                'groups' => $groups,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('admin/list');
        }
    }

    private function __addSale()
    {
        $data = $this->request->post();
        try {
            $this->model->start();

            $pos   = $this->model->getItem($data['pos_id']);
            $order = $this->modelSale->addToPos($pos, $data);

            $this->model->end();

            VSAlert::setSuccess($this->lang->t('pos_add_sale_success', 'Ghi nhận bán hàng thành công'));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if (empty($data['pos_id'])) {
                VSRedirect::to('pos/all');
            }

        }

        VSRedirect::to('pos/sale/add/' . $data['pos_id']);
    }

    private function __viewTargetSaleDetail()
    {
        VSJson::process(function () {
            $targetId = $this->request->post('target_id');

            $dateRange = $this->getDateRange();
            $target = $this->modelTarget->getItem($targetId);
            $this->modelTargetDay->loadByTarget($target, $dateRange);

            // Get saved date range
            $startDate   = $this->getStartDate();
            $endDate     = $this->getEndDate();
            $dateRange   = VSDateTimeRange::createFromFormat('Y-m-d', $startDate, $endDate);
            $saleDetails = $this->modelSale->getByTarget($target, $dateRange);

            if (empty($saleDetails)) {
                throw new VSException(
                    'Không có hoạt động bán hàng nào cho sản phẩm này đối với ngày được chọn',
                    'pos_sale_detail_empty'
                );
            }

            $result['html'] = $this->view->render('Pos/Sale/view.target.items', array(
                'target'      => $target,
                'saleDetails' => $saleDetails,
            ), false);

            return $result;
        });
    }

    private function __viewRecordSaleDetail()
    {
        VSJson::process(function () {
            $recordId = $this->request->post('record_id');
            $showPosColumn = $this->request->post('show_pos_column');

            $sale = $this->modelSale->getByRecordId($recordId);
            if (false === $sale) {
                throw new VSException(
                    'Giao dịch mà bạn yêu cầu không tồn tại',
                    'pos_sale_no_record'
                );
            }

            if (!$sale->order()->hasItems()) {
                throw new VSException(
                    'Giao dịch mà bạn yêu cầu không có sản phẩm nào',
                    'pos_sale_order_empty'
                );
            }

            $result['html'] = $this->view->render('Pos/Sale/view.record.items', array(
                'showPosColumn' => $showPosColumn,
                'sale' => $sale
            ), false);

            return $result;
        });
    }

    /**
     * Quick save for sale item detail.
     */
    private function __saveSaleDetail()
    {
        VSJson::process(function () {
            $itemId   = $this->request->post('item_id');
            $quantity = intval($this->request->post('quantity'));

            $this->modelSale->start();
            $item = $this->modelSale->editDetail($itemId, $quantity);
            $this->modelSale->end();

            // Reload item
            $result['message'] = $this->lang->t('global_saved', 'Đã lưu');
            $result['item']    = $item->toArray();

            return $result;
        });
    }

    public function postSale()
    {
        $action = $this->request->vs(2);

        switch ($action) {
            case 'add':
                $this->__addSale();
                break;
            case 'targetdetail':
                $this->__viewTargetSaleDetail();
                break;
            case 'recorddetail':
                $this->__viewRecordSaleDetail();
                break;
            case 'savedetail':
                $this->__saveSaleDetail();
                break;
        }
    }

    /**
     * Add sale to a POS form.
     */
    private function __addSaleForm()
    {
        $posId = $this->request->vs(3);

        $this->view->addNav($this->lang->t('pos_sale_form_nav', 'Ghi nhận bán hàng'), 'pos/sale/add/' . $posId);

        try {
            $pos = $this->model->getItem($posId);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('pos');
        }

        $this->view->render('Pos/Sale/form', array(
            'pos' => $pos,
        ));
    }

    /**
     * View sale activity.
     */
    private function __viewSale()
    {
        $posId    = $this->request->vs(3);
        $viewType = $this->request->get('view');

        $this->view->addNav($this->lang->t('pos_sale_view_nav', 'Hoạt động bán hàng'), 'pos/sale/view/' . $posId);

        try {
            $poss = $this->model->getAll();

            $pos = null;
            if (!empty($posId)) {
                $pos = $this->model->getItem($posId);
            }

            // Get saved date range
            $dateRange = $this->getDateRange();
            // Get sale record
            $saleStatistic = null;
            if (empty($viewType)) {
                $saleStatistic = $this->modelSale->getRecordsByDateRange($dateRange, $pos);
            } else {
                // Get sale by target
                if (null !== $pos) {
                    $targets = $this->modelTarget->loadByPos($pos, true);
                } else {
                    $targets = $this->modelTarget->getAll(array(
                        'status' => true,
                    ));
                }

                $this->modelTarget->loadTargetDays($targets, $dateRange);
                $this->modelTargetPrice->loadByTargets($targets, $dateRange);
                $saleStatistic = $this->modelSale->getStatisticByPosTargets($pos, $dateRange);
                $saleStatistic->addTargets($targets);
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if (empty($data['pos_id'])) {
                VSRedirect::to('pos/all');
            }
        }

        $this->view->render('Pos/Sale/view', array(
            'poss'          => $poss,
            'pos'           => $pos,
            'saleStatistic' => $saleStatistic,
            'dateRange'     => $dateRange,
        ));
    }

    private function __deleteSale()
    {
        $recordId = $this->request->vs(3);

        try {
            $sale = $this->modelSale->getByRecordId($recordId);

            $this->modelSale->start();
            $this->modelSale->remove($recordId);
            $this->modelSale->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('pos_sale_order_delete_success', 'Ghi nhận bán hàng với mã <b>%s</b> đã được xoá thành công'),
                $sale->order()->getCode()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->get('back'));
    }

    /**
     * Remove a sale detail (item in an order).
     */
    private function __deleteSaleDetail()
    {
        $itemId = $this->request->vs(3);

        try {
            $this->modelSale->start();
            $order = $this->modelSale->removeDetail($itemId);
            $this->modelSale->end();

            $item = VSArray::first($order->items());
            $productTitle = '';
            if(!empty($item)) $productTitle = $item->getProductTitle();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('pos_order_detail_delete_success', 'Sản phẩm <b>%s</b> đã bị xoá khỏi ghi nhận bán hàng với mã <b>%s</b>'),
                $productTitle, $order->getCode()
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to($this->request->get('back'));
    }

    private function __lockSales() {
        $posId = $this->request->vs(3);

        try {
            $pos = null;
            $subText = $this->lang->t('pos_all_pos', 'Tất cả cửa hàng');
            if(!empty($posId)) {
                $pos = $this->model->getItem($posId);
                $subText = $this->lang->t('pos_title','Cửa hàng').' '.$pos->getTitle();
            }

            $this->modelSale->start();
            $this->modelSale->lock($pos);
            $this->modelSale->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('pos_sale_lock_success','Khoá dữ liệu cho <b>%s</b> thành công'),
                $subText
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('pos/sale/view/'.$posId);
    }

    public function sale()
    {
        $this->view->addNav($this->lang->t('pos_all_nav', 'Danh sách cửa hàng'), 'pos/all');

        $action = $this->request->vs(2);

        switch ($action) {
            case 'add':
                $this->__addSaleForm();
                break;
            case 'view':
                $this->__viewSale();
                break;
            case 'delete':
                $this->__deleteSale();
                break;
            case 'deletedetail':
                $this->__deleteSaleDetail();
                break;
            case 'lock':
                $this->__lockSales();
                break;
        }
    }

    public function statistic()
    {
        // Some group may not have permission to view POS statistic
        if(!$this->admin->hasPermission('pos/statistic')) {
            VSAdmin::getInstance()->routeGroup();
        }

        $this->view->addNav($this->lang->t('pos_index_nav', 'Báo cáo tổng quan'), 'pos');

        $posId = $this->request->vs(2);

        try {
            if (!$this->admin->hasPermission('pos/statistic')) {
                VSRedirect::to('pos/all');
            }

            // Get saved date range
            $dateRange = $this->getDateRange();
            $pos       = null;
            // Create POS statistic
            $posStatistic = new VSPosStatistic();
            // Load neccessary models
            $modelAccounting  = VSModel::load('Accounting');
            $modelTransaction = VSModel::load($modelAccounting, 'Transaction/');

            $posAccounting = null;
            if (!empty($posId)) {
                $pos = $this->model->getItem($posId);
                if (!$this->admin->hasPermission('pos/owner')
                    && !$pos->hasUser($this->admin)) {
                    throw new VSPosAuthenticationException(
                        'Bạn không thuộc cửa hàng mà bạn muốn xem thông tin',
                        'pos_has_not_user'
                    );
                }

                // Get POS Targets
                $targets = $this->modelTarget->loadByPos($pos, true);
                $this->modelTarget->loadTargetDays($targets, $dateRange);
                $this->modelTargetPrice->loadByTargets($targets, $dateRange);
                // Get POS' Accounting account
                $posAccounting = $this->model->getDefaultAccounting($pos);
                $posStatistic->addAccounting($posAccounting);
            } else {
                $targets = $this->modelTarget->getAllGroupByProducts(array(
                    'load_product' => true,
                ));
                $this->modelTargetPrice->loadByTargets($targets, $dateRange);

                $filters = array();
                $posIds  = $this->model->getIdsByUser($this->admin);
                if (!empty($posIds)) {
                    $filters['object'] = array(
                        'type' => 'Pos',
                        'ids'  => $posIds,
                    );
                }

                $accountings = $modelAccounting->getAll($filters);
                $posStatistic->addAccountings($accountings);
            }
            // Get sale record
            $saleStatistic = $this->modelSale->getStatisticByDateRange($dateRange, $pos);
            $saleStatistic->addTargets($targets);
            $saleStatistic = $this->modelSale->getStatisticByPosTargets($pos, $dateRange);
            // Get accounting's transactions of POS
            $transactions = $modelTransaction->getOperatingCostByDateRange($dateRange, $posAccounting);
            $posStatistic->addTransactions($transactions);
            // Get warehouse statistic
            // Get warehouse of POS
            $warehouse = null;
            if (!empty($posId)) {
                $warehouse = $this->model->hasWarehouse($posId);
            }

            $modelWarehouse = VSModel::load('Warehouse');
            $modelTracking  = VSModel::load($modelWarehouse, 'Tracking/');
            // Load tracking products by warehouse
            $warehouseStatistic = $modelTracking->getStatisticByDateRange($dateRange, $warehouse);
        } catch (VSPosAuthenticationException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            VSRedirect::to('pos');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            // Redirect to main page if ware house id is empty
            if (empty($data['pos_id'])) {
                VSRedirect::to('pos/all');
            }

        }

        $this->view->make(array(
            'dateRange'          => $dateRange,
            'pos'                => $pos,
            'posStatistic'       => $posStatistic,
            'saleStatistic'      => $saleStatistic,
            'warehouseStatistic' => $warehouseStatistic,
        ));
    }

    public function postTab()
    {
        VSJson::process(function () {
            $type = $this->request->vs(2);

            $filters = array(
                'status'     => 'all',
                'is_deleted' => 'all',
            );

            if ($type !== 'all') {
                if ($type == 'disable') {
                    $filters['status']     = 0;
                    $filters['is_deleted'] = 0;
                }
                if ($type == 'trash') {
                    $filters['is_deleted'] = 1;
                }

                if (empty($type)) {
                    $filters['status']     = 1;
                    $filters['is_deleted'] = 0;
                }
            }

            $poss = $this->model->getAll($filters);

            $result['html'] = $this->view->render('pos/list.poss', array(
                'poss' => $poss,
            ), false);

            return $result;
        });
    }

    public function all()
    {
        $this->view->addNav($this->lang->t('pos_all_nav', 'Danh sách cửa hàng'), 'pos/all');

        $filters = VSArray::removeKeys($this->request->get(), array('vs', 'page'));

        $dateRange = null;
        if (isset($filters['date_range'])) {
            $stringDates           = VSString::explode($filters['date_range'], ' - ');
            $dateRange             = VSDateTimeRange::createFromFormat(VSDateTime::DB_DATE, $stringDates[0], $stringDates[1]);
            $filters['date_range'] = $dateRange;
        }

        if (isset($filters['sort'])) {
            $filters['sort'] = array($filters['sort'] => $this->request->get('order'));
            unset($filters['order']);
        }

        $type = $this->request->vs(2);

        $filters['status']     = 'all';
        $filters['is_deleted'] = 'all';
        if ($type !== 'all') {
            if ($type == 'disable') {
                $filters['status']     = 0;
                $filters['is_deleted'] = 0;
            }
            if ($type == 'trash') {
                $filters['is_deleted'] = 1;
            }

            if (empty($type)) {
                $filters['status']     = 1;
                $filters['is_deleted'] = 0;
            }
        }

        $poss = $this->model->getAll($filters);

        $totalPoss = array(
            'enable'  => $this->model->countByPosType('enable'),
            'disable' => $this->model->countByPosType('disable'),
            'trash'   => $this->model->countByPosType('trash'),
            'all'     => $this->model->countByPosType(),
        );

        $this->view->render('pos/list', array(
            'poss'      => $poss,
            'dateRange' => $dateRange,
            'totalPoss' => $totalPoss,
        ));
    }

    private function __getGroups()
    {
        $groups = array();

        $modelPermission = VSModel::load('Permission');
        $modelGroup      = VSModel::load($modelPermission, 'Group');
        $groups          = $modelGroup->getAll(array(
            'view_in_other' => 1,
        ));

        return $groups;
    }

    public function create()
    {
        $groups = $this->__getGroups();
        $this->view->render('Pos/form', array(
            'groups' => $groups,
        ));
    }

    public function postSave()
    {
        $pos = $this->_checkRequestId();

        $data = $this->request->post();

        $postData = $this->validate->run($data, array(
            'title'   => 'required',
            'address' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                // Begining transaction
                $this->model->start();
                if (false === $pos) {
                    $posId = $this->model->add($data);
                    $pos   = $this->model->getItem($posId);
                    $msg   = VSString::format(
                        $this->lang->t('pos_add_success', 'Cửa hàng %s (#%d) được thiết lập thành công!'),
                        $pos->getTitle(), $pos->getId()
                    );
                } else {
                    $this->model->edit($pos->getId(), $data);
                    $msg = VSString::format(
                        $this->lang->t('pos_edit_success', "Cửa hàng %s (#%d) được cập nhật thành công!"),
                        $pos->getTitle(), $pos->getId()
                    );
                }
                // Commit transaction
                $this->model->end();

                VSAlert::setSuccess($msg);
                VSRedirect::to('pos/all');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $groups = $this->__getGroups();
            VSAlert::setError($errors);
            $this->view->render('pos/form', array(
                'pos'    => $this->model->parseInput($data, $pos),
                'groups' => $groups,
            ));
        }
    }

    public function postChangeTarget()
    {
        VSJson::process(function () {
            $targetId         = $this->request->post('target_id');
            $weekdaysTargetId = $this->request->post('weekdays_target_id');
            $day              = $this->request->post('day');
            $target           = $this->request->post('target');

            if (empty($weekdaysTargetId)) {
                if (empty($targetId)) {
                    throw new VSException('Không xác định được chỉ tiêu để thiết lập số lượng', 'pos_change_target_empty');
                }
                // Weekdays target maybe not existed yet
                $weekdaysTargetId = $this->modelTargetWeekdays->add(array(
                    'target_id' => $targetId,
                    $day        => $target,
                ));

                return true;
            }

            // No error? Just simply edit
            $this->modelTargetWeekdays->edit($weekdaysTargetId, array(
                $day => $target,
            ));
        });
    }

    public function postChangeProduct()
    {
        $targetId  = $this->request->post('target_id');
        $productId = $this->request->post('product_id');
        $result    = array('status' => true, 'message' => '');

        try {
            $modelProduct = VSModel::load('Product');
            $product      = $modelProduct->getItem($productId);
            $this->modelTargetWeekdays->edit($targetId, array(
                'product_id'    => $product->getId(),
                'product_title' => $product->getTitle(),
                'product_sku'   => $product->getSku(),
            ));
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postRemoveTarget()
    {
        $targetId = $this->request->post('target_id');
        $result   = array('status' => true, 'message' => '');

        try {
            $this->modelTarget->remove($targetId);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    /**
     * Remove a user role in a POS.
     */
    public function postRemoveRole()
    {
        VSJson::process(function () {
            $posId  = $this->request->post('pos_id');
            $userId = $this->request->post('user_id');

            $this->model->removeRole($posId, $userId);
        });
    }

    public function postChangeGroup()
    {
        $posId   = $this->request->post('pos_id');
        $userId  = $this->request->post('user_id');
        $groupId = $this->request->post('group_id');
        $result  = array('status' => true, 'message' => '');

        try {
            $this->model->changeGroup($posId, $userId, $groupId);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postChangeUser()
    {
        $posId     = $this->request->post('pos_id');
        $userId    = $this->request->post('user_id');
        $newUserId = $this->request->post('new_user_id');
        $result    = array('status' => true, 'message' => '');

        try {
            $this->model->changeUser($posId, $userId, $newUserId);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function edit()
    {
        $pos    = $this->_checkRequestId();
        $groups = $this->__getGroups();

        if (VSModule::checkInstall('Warehouse')) {
            $warehouse = $this->model->hasWarehouse($pos->getId());
            if (false !== $warehouse) {
                $modelWarehouse         = VSModel::load('Warehouse');
                $modelWarehouseTracking = VSModel::load($modelWarehouse, 'Tracking/');
                // Load trackings of warehouse
                $trackings = $modelWarehouseTracking->loadByWarehouse($warehouse);
                // Load warehouse tracking items
                $modelTrackingItem = VSModel::load($modelWarehouse, 'Tracking/TrackingItem');
                // Load last deposit tracking by list of product trackings
                $modelTrackingItem->loadLastDeposit($trackings);
                // Load last quantity tracking by list of product trackings
                $modelTrackingItem->loadLastQuantity($trackings);

                $pos->setWarehouse($warehouse);
            }
        }

        $this->view->render('pos/form', array(
            'pos'    => $pos,
            'groups' => $groups,
        ));
    }
}
