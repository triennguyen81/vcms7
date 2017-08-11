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
        // $this->modelStoreProduct = VSModel::getInstance()->load($this->model, "StoreProduct");
        // $this->modeProduct = VSModel::getInstance()->load('product');
        // $this->modelAttribute      = VSModel::getInstance()->load('Attribute');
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
        require_once VS_EXTEND_PATH.'Product'.DS.'Type'.DS.'VSLoader'.PHP_EXT;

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

ddd($data);
        $errors = $this->validate->getErrors($this);

        if(empty($errors)) {
            try {
                if(false === $store) {
                    $storeId = $this->model->add($data);
                    $msg = $this->lang->t('store_add_success', "Thêm cửa hàng mới thành công!");
                }

                $this->setMessage($msg);
                VSRedirect::to('store');
            }
            catch(VSException $e) {
                $errors[] = $e->message();
            }

        }

        if(!empty($errors)) {
            $this->setErrors($errors);
            $stores = $this->model->getAll();
            $this->view->render('store/index', array(
                'store'       => $this->model->parseEntity($data),
                'stores'       => $stores,
            ));
        }
    }


    public function edit()
    {
        $store = $this->_checkRequestId();
        $stores = $this->model->getAll();

        $this->view->render('store/index', array(
            'store' => $store,
            'stores' => $stores
        ));
    }

    public function postEdit()
    {
        $adminModel = VSModel::getInstance()->load('VSAdminModel');
        $list_user = $adminModel->getListUserByGroup();

        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $products = $this->modeProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($products);

        $data = $this->validate->run($this->request->post(), array(
            'name' => 'required',
            'address' => 'required',
            'manager' =>'required',
            'casher' =>'required',
            'staff' =>'required',
        ), false);

        $id  = $this->request->post('id');
        $name  = $this->request->post('name');

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $data       = $this->model->getItem($id);
            $this->view->renderWithFile('Store/form', array(
                'data'       => $data,
                'products' => $products,
                'list_user' => $list_user,
                'edit'       => true,
            ));
            return;
        }

        $data['manager_id'] ='';
        foreach($data['manager'] as $k=>$v ){
            if($data['manager_id'] ==''){
                $data['manager_id'] = $v;
            }else{
                $data['manager_id'] .= '|' . $v;
            }
        }

        $data['casher_id'] ='';
        foreach($data['casher'] as $k=>$v ){
            if($data['casher_id'] ==''){
                $data['casher_id'] = $v;
            }else{
                $data['casher_id'] .= '|' . $v;
            }
        }

        $data['staff_id'] ='';
        foreach($data['staff'] as $k=>$v ){
            if($data['staff_id'] ==''){
                $data['staff_id'] = $v;
            }else{
                $data['staff_id'] .= '|' . $v;
            }
        }

        try {
            $this->model->edit($id, $data);

            $msg = sprintf($this->lang->t('store_edit_success', "Cửa hàng %s (#%d) được cập nhật thành công!"), $name, $id);
            $this->setMessage($msg);
            VSRedirect::to('store' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('Store/form', array(
                'data'       => $this->model->parseEntity($data),
                'edit'       => true,
            ), $id);
        }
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
