<?php
/**
 * Class VSStoreBackendController
 * @category Module
 * @package Store
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Store 1.0
 */

require_once VS_EXTEND_PATH.'Product'.DS.'Type'.DS.'VSLoader'.PHP_EXT;

class VSStoreBackendController extends VSControllerBackend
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
    }

    public function index() {
        $stores = $this->model->getAll();
        $this->view->make(array(
            'stores' => $stores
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

        $this->view->render('Store/form', array(
            'groups' => $groups
        ));
    }

    public function postSave(){
        $store = $this->_checkRequestId();

        $data = $this->request->post();

        $postData = $this->validate->run($data, array(
            'name' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                if(false === $store) {
                    $storeId = $this->model->add($data);
                    $msg = $this->lang->t('store_add_success', "Thêm cửa hàng mới thành công!");
                }
                else {
                    $this->model->edit($store->getId(), $data);
                    $msg = sprintf(
                        $this->lang->t('store_edit_success', "Chỉnh sửa cửa hàng %s (#%d) thành công!"),
                        $store->getName(), $store->getId()
                    );
                }

                $this->setMessage($msg);
                VSRedirect::to('store');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $groups = $this->__getGroups();
            $this->setErrors($errors);
            $this->view->render('store/form', array(
                'store'      => $this->model->parseEntity($data),
                'groups'     => $groups
            ));
        }
    }

    public function postChangeTarget() {
        $productTargetId = $this->request->post('product_target_id');
        $day = $this->request->post('day');
        $target = $this->request->post('target');
        $result = array('status' => true, 'message' => '');

        try {
            $this->modelTargetWeekdays->edit($productTargetId, array(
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
        $productTargetId = $this->request->post('product_target_id');
        $productId = $this->request->post('product_id');
        $result = array('status' => true, 'message' => '');

        try {
            $modelProduct = VSModel::getInstance()->load('Product');
            $product = $modelProduct->getItem($productId);
            $this->modelTargetWeekdays->edit($productTargetId, array(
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
            $this->modelTargetWeekdays->remove($targetId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postRemoveRole() {
        $storeId = $this->request->post('store_id');
        $userId = $this->request->post('user_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->model->removeRole($storeId, $userId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postChangeGroup() {
        $storeId = $this->request->post('store_id');
        $userId = $this->request->post('user_id');
        $groupId = $this->request->post('group_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->model->changeGroup($storeId, $userId, $groupId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postChangeUser() {
        $storeId = $this->request->post('store_id');
        $userId = $this->request->post('user_id');
        $newUserId = $this->request->post('new_user_id');
        $result = array('status' => true, 'message' => '');

        try {
            $this->model->changeUser($storeId, $userId, $newUserId);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function edit()
    {
        $store = $this->_checkRequestId();
        $groups = $this->__getGroups();

        $this->view->render('store/form', array(
            'store' => $store,
            'groups' => $groups
        ));
    }

    public function removestore(){
        $storeId = intval($this->request->vs(2));
        $store = $this->model->getItem($storeId);
        $status =1;
        if($store->getStatus()){
            $status =0;
        }
        $this->model->setStatus($storeId, $status);
        VSRedirect::to(VSRequest::vs(0));
    }
}
