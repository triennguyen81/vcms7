<?php
/**
 * Class VSStoreBackendController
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
        $this->modelStoreProduct = VSModel::getInstance()->load($this->model, "StoreProduct");
        $this->modeProduct = VSModel::getInstance()->load('product');
        $this->modelAttribute      = VSModel::getInstance()->load('Attribute');
    }

    public function index() {
        $modelAdmin = VSModel::getInstance()->load('VSAdminModel');
        //ddd($modelAdmin->getAdmin(1));
        $filters['status'] = true;
        $listStore = $this->model->getAll($filters);
        $storeUser = array();
        
        foreach($listStore as $k=>$v){
                $listManagerId = explode('|', $v->getManagerId());
                foreach($listManagerId as $km => $vm){
                    try{
                       $storeUser[$k]['manager'][$km] = $modelAdmin->getAdmin($vm);
                    }catch(VSException $e){
                        
                    }
                }
            $listCasherId = explode('|', $v->getCasherId());                       
            foreach($listCasherId as $kc => $vc){
                try{
                       $storeUser[$k]['cashier'][$kc] = $modelAdmin->getAdmin($vc);
                }catch(VSException $e){
                    
                }
            }
            
            $listStaffId = explode('|', $v->getStaffId());            
            foreach($listStaffId as $ks => $vs){
                try{
                       $storeUser[$k]['staff'][$ks] = $modelAdmin->getAdmin($vs);
                }catch(VSException $e){
                    
                }
            }            
        }

        $outputData = array(
            'list' => $listStore,
            'user' => $storeUser,
            'listFiles' => VSFile::getInstance()->getRepresentative('store', array_keys($listStore)),
        );
        $this->view->make($outputData);    
    }

    public function create(){
        $adminModel = VSModel::getInstance()->load('VSAdminModel');
        $list_user = $adminModel->getListUserByGroup();

        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $products = $this->modeProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($products);

        $this->view->renderWithFile('Store/form', 
                array('products'=>$products,
                    'list_user'=>$list_user
        ));
    }

    public function postNew(){
        $data = $this->request->post();

        $postData = $this->validate->run($data, array(
            'name' => 'required',
            'address' => 'required',
            'manager' =>'required',
            'casher' =>'required',
            'staff' =>'required',
        ), false);


        $adminModel = VSModel::getInstance()->load('VSAdminModel');
        $list_user = $adminModel->getListUserByGroup();

        if ($postData === false) {

            $dataFilter['type'] = array(VSProductType::BUNDLE);
            $products = $this->modeProduct->getAll($dataFilter);
            $this->modelAttribute->loadForObjects($products);

            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Store/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
                'products' => $products,
                'list_user'=>$list_user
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
            $storeId = $this->model->add($data);   

            if ($storeId) {
                if ($listFileIds = $this->request->post('hd_file_store_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'store', $storeId);
                }

                if ($listFileIds = $this->request->post('hd_file_store_docs_ids')) {
                    VSFile::getInstance()->addData($listFileIds, 'store_docs', $storeId);
                }
            }

            
            $msg = $this->lang->t('store_add_success', "Thêm cửa hàng mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('store' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('store/form', array(
                'data'       => $this->model->parseEntity($data),
                'list'       => $list,
            ));
        }
    }

    
    public function edit()
    {
        $id = intval($this->request->vs(2));

        $adminModel = VSModel::getInstance()->load('VSAdminModel');
        $list_user = $adminModel->getListUserByGroup();

        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $products = $this->modeProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($products);

        try {
            $data       = $this->model->getItem($id);
            $arrData    = array(
                'data'       => $data,
                'products' => $products,
                'list_user' => $list_user,
                'edit'       => true,
                'listFiles'  => VSFile::getInstance()->getDataByListIds('store', $id),
            );           

            $this->view->renderWithFile('Store/form', $arrData, $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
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
