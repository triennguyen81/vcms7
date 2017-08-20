<?php
/**
 * Class VSAccountingBackendController
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Accounting 1.0
 */

require_once __DIR__.DS.'Type'.DS.'VSTransaction'.PHP_EXT;

class VSAccountingBackendController extends VSControllerBackend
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
        $this->modelCategory = VSModel::getInstance()->load($this->model,'TransactionCategory');
    }

    public function suggestCategory() {
        $keyword = $this->request->get('keyword');
        $page = $this->request->get('page');
        $accountingId = $this->request->vs(2);
        $transactionType = $this->request->vs(3);

        if(strlen($keyword) < 3) return VSJson::response(array());

        $accounting = $this->model->getItem($accountingId);
        $categories = $this->modelCategory->suggestByAccounting($accounting, $transactionType);
        $result = array();

        foreach($categories as $category) {
            $a['id'] = $category->getId();
            $a['text'] = $category->getTitle();

            $result[] = $a;
        }

        VSJson::response($result);
    }

    public function postQuantity() {
        $data = $this->request->post();
        try {
            $warehouse = $this->model->getItem($data['warehouse_id']);
            $this->modelTracking->updateQuantity($warehouse, $data);
            // Set success message
            $this->setMessage(sprintf(
                $this->lang->t('warehouse_quantity_success','Kho hàng %s (#%d) đã được nhập ghi nhận tồn kho thành công'),
                $warehouse->getTitle(), $warehouse->getId()
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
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
            $this->setErrors($e->message());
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

    public function postTransaction() {
        $data = $this->request->post();

        try {
            $accounting = $this->model->getItem($data['accounting_id']);
            $transaction = $this->model->addTransaction($accounting, $data);
            // Set success message
            $this->setMessage(sprintf(
                $this->lang->t('accounting_add_transaction_success','Thêm giao dịch %s (#%d) vào tài khoản %s (#%d) thành công'),
                $transaction->category()->getTitle(), $transaction->getId(), $accounting->getTitle(), $accounting->getId()
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            // Redirect to main page if ware house id is empty
            if(empty($data['accounting_id'])) VSRedirect::to('accounting');
        }

        VSRedirect::to('accounting/transaction/'.$data['accounting_id']);
    }

    public function transaction() {
        $accountingId = $this->request->vs(2);

        try {
            $accounting = $this->model->getItem($accountingId);
            $this->view->render('accounting/transaction.form', array(
                'accounting' => $accounting
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('accounting');
        }
    }

    public function index() {
        $accountings = $this->model->getAll();
        $this->view->make(array(
            'accountings' => $accountings
        ));
    }

    private function __getGroups()
    {
        $groups = array();

        $modelPermission = VSModel::getInstance()->load('Permission');
        $modelGroup      = VSModel::getInstance()->load($modelPermission, 'Group');
        $groups          = $modelGroup->getAll(true);

        return $groups;
    }

    public function create(){
        $groups = $this->__getGroups();
        // $lastDayOfMonth = VSDateTime::lastDayOfMonth();

        $this->view->render('Pos/form', array(
            'groups' => $groups,
            'lastDayOfMonth' => $lastDayOfMonth
        ));
    }

    public function postSave(){
        $pos = $this->_checkRequestId();

        $data = $this->request->post();

        $postData = $this->validate->run($data, array(
            'name' => 'required',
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
                        $pos->getName(), $pos->getId()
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
                'groups'     => $groups
            ));
        }
    }
}
