<?php
/**
 * Class VSPosBackendController
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

require_once VS_EXTEND_PATH.'Product'.DS.'Type'.DS.'VSLoader'.PHP_EXT;

class VSPosBackendController extends VSControllerBackend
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
        $this->modelTarget = VSModel::getInstance()->load($this->model,'Target');
        $this->modelTargetWeekdays = VSModel::getInstance()->load($this->model, 'TargetWeekdays');
        $this->modelSale = VSModel::getInstance()->load($this->model, 'Sale');
    }

    public function postSale() {
        $data = $this->request->post();

        try {
            $pos = $this->model->getItem($data['pos_id']);
            $order = $this->modelSale->addToPos($pos, $data);

            if(VSModule::checkInstall('Accounting')) {
                // In case default account of this POS not existed yet
                $accounting = $this->model->getDefaultAccounting($pos->getId());
                $modelAccounting = VSModel::getInstance()->load('Accounting');
                $modelAccounting->addOrder($accounting, $order);
            }

            $this->setMessage($this->lang->t('pos_add_sale_success','Ghi nhận bán hàng thành công'));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            // Redirect to main page if ware house id is empty
            if(empty($data['pos_id'])) VSRedirect::to('pos');
        }

        VSRedirect::to('pos/sale/'.$data['pos_id']);
    }

    public function sale() {
        $posId = $this->request->vs(2);

        try {
            $pos = $this->model->getItem($posId);
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('pos');
        }

        $this->view->render('pos/sale.form', array(
            'pos' => $pos
        ));
    }

    public function index() {
        $poss = $this->model->getAll();
        $this->view->make(array(
            'poss' => $poss
        ));
    }

    private function __getGroups()
    {
        $groups = array();

        $modelPermission = VSModel::getInstance()->load('Permission');
        $modelGroup      = VSModel::getInstance()->load($modelPermission, 'Group');
        $groups          = $modelGroup->getAll();

        return $groups;
    }

    public function create(){
        $groups = $this->__getGroups();
        $this->view->render('Pos/form', array(
            'groups' => $groups,
        ));
    }

    public function postSave(){
        $pos = $this->_checkRequestId();

        $data = $this->request->post();

        $postData = $this->validate->run($data, array(
            'title' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                if(false === $pos) {
                    $posId = $this->model->add($data);
                    $msg = $this->lang->t('pos_add_success', "Thêm cửa hàng mới thành công!");
                }
                else {
                    $this->model->edit($pos->getId(), $data);
                    $msg = sprintf(
                        $this->lang->t('pos_edit_success', "Chỉnh sửa cửa hàng %s (#%d) thành công!"),
                        $pos->getTitle(), $pos->getId()
                    );
                }

                $this->setMessage($msg);
                VSRedirect::to('pos');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $groups = $this->__getGroups();
            $this->setErrors($errors);
            $this->view->render('pos/form', array(
                'pos'      => $this->model->parseEntity($data),
                'groups'   => $groups
            ));
        }
    }

    public function postChangeTarget() {
        $weekdaysTargetId = $this->request->post('weekdays_target_id');
        $day = $this->request->post('day');
        $target = $this->request->post('target');
        $result = array('status' => true, 'message' => '');

        try {
            $this->modelTargetWeekdays->edit($weekdaysTargetId, array(
                $day => $target
            ));
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postChangeProduct() {
        $targetId = $this->request->post('target_id');
        $productId = $this->request->post('product_id');
        $result = array('status' => true, 'message' => '');

        try {
            $modelProduct = VSModel::getInstance()->load('Product');
            $product = $modelProduct->getItem($productId);
            $this->modelTargetWeekdays->edit($targetId, array(
                'product_id' => $product->getId(),
                'product_title' => $product->getTitle(),
                'product_sku' => $product->getSku()
            ));
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postRemoveTarget() {
        $targetId = $this->request->post('target_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->modelTarget->remove($targetId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postRemoveRole() {
        $posId = $this->request->post('pos_id');
        $userId = $this->request->post('user_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->model->removeRole($posId, $userId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postChangeGroup() {
        $posId = $this->request->post('pos_id');
        $userId = $this->request->post('user_id');
        $groupId = $this->request->post('group_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->model->changeGroup($posId, $userId, $groupId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postChangeUser() {
        $posId = $this->request->post('pos_id');
        $userId = $this->request->post('user_id');
        $newUserId = $this->request->post('new_user_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->model->changeUser($posId, $userId, $newUserId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function edit()
    {
        $pos = $this->_checkRequestId();
        $groups = $this->__getGroups();

        if(VSModule::checkInstall('Warehouse')) {
            $warehouse = $this->model->hasWarehouse($pos->getId());
            if(false !== $warehouse) {
                $modelWarehouse = VSModel::getInstance()->load('Warehouse');
                $modelWarehouseTracking = VSModel::getInstance()->load($modelWarehouse,'Tracking');
                // Load trackings of warehouse
                $trackings = $modelWarehouseTracking->loadByWarehouse($warehouse);
                // Load warehouse tracking items
                $modelTrackingItem = VSModel::getInstance()->load($modelWarehouse,'TrackingItem');
                // Load last deposit tracking by list of product trackings
                $modelTrackingItem->loadLastDeposit($trackings);
                // Load last quantity tracking by list of product trackings
                $modelTrackingItem->loadLastQuantity($trackings);

                $pos->setWarehouse($warehouse);
            }
        }

        $this->view->render('pos/form', array(
            'pos' => $pos,
            'groups' => $groups
        ));
    }

    public function removepos(){
        $posId = intval($this->request->vs(2));
        $pos = $this->model->getItem($posId);
        $status =1;
        if($pos->getStatus()){
            $status =0;
        }
        $this->model->setStatus($posId, $status);
        VSRedirect::to(VSRequest::vs(0));
    }
}
