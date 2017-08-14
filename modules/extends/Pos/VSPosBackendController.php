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
        $groups          = $modelGroup->getAll(true);

        return $groups;
    }

    public function create(){
        $groups = $this->__getGroups();
        // $lastDayOfMonth = VSDateTime::lastDayOfMonth();

        $this->view->render('Pos/form', array(
            'groups' => $groups,
            // 'lastDayOfMonth' => $lastDayOfMonth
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
                'groups'     => $groups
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
