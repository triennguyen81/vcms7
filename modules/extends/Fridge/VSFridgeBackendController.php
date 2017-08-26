<?php
/**
 * Class VSFridgeBackendController
 */

class VSFridgeBackendController extends VSControllerBackend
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
        $this->modelDetail = VSModel::getInstance()->load($this->model, 'Detail');
        $this->modelProduct = VSModel::getInstance()->load('VSProductModel');
        $this->modelStore = VSModel::getInstance()->load('VSStoreModel');
        $this->modelFile     = VSFile::getInstance();
        $this->modelAttribute      = VSModel::getInstance()->load('Attribute');
    }

    public function index() {
        $list_product = $this->modelProduct->getAll();
        $list_store = $this->modelStore->getStoreUser();

        $fridgeType = 2;
        $list_order = $this->model->getFridgeUser($fridgeType);

        $this->view->renderWithFile('Fridge/inventory', 
                    array('list_order'=>$list_order,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }

    public function input(){
        $dataFilter['type'] = array(VSProductType::VIRTUAL);
        $list_product = $this->modelProduct->getAll($dataFilter);
        $list_store = $this->modelStore->getStoreUser();

        $purchaseType = 1;
        $list_order = $this->model->getFridgeUser($purchaseType);

        $this->view->renderWithFile('Fridge/input', 
                    array('list_order'=>$list_order,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }

    public function inventory(){
        
        $dataFilter['type'] = array(VSProductType::VIRTUAL);
        $list_product = $this->modelProduct->getAll($dataFilter);
        $list_store = $this->modelStore->getStoreUser();

        $fridgeType = 2;
        $list_order = $this->model->getFridgeUser($fridgeType);

        $this->view->renderWithFile('Fridge/inventory', 
                    array('list_order'=>$list_order,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }

    public function Postorder(){
        if($this->request->post('fridges_type')){
            $data['fridges_type'] = $this->request->post('fridges_type');
        }else{
            $data['fridges_type'] = 1;
        }
        
        $data['fridges_stores_id'] = $this->request->post('stores_id');
        $data['fridges_admin_id'] = VSSession::get('admin_id');
        $data['fridges_status'] = 1;
        try {
        
            $fridges_id = $this->model->add($data);  
            foreach($this->request->post('product_id') as $key=>$val){
                $data_detail['fridges_details_fridge_id'] = $fridges_id;
                $data_detail['fridges_details_product_id'] = $val;
                $data_detail['fridges_details_quantity'] = $this->request->post('quantity')["$key"];
                $data_detail['fridges_details_status'] = 1;
                $fridges_detail_id = $this->modelDetail->add($data_detail);            
            }

            if($fridges_detail_id && is_numeric($fridges_detail_id)){
                    $msg = $this->lang->t('fridge_add_success', "Nhập hàng thành công!");
                    VSAlert::setSuccess($msg);    
                }else{
                    $msg = $this->lang->t('purchase_add_error', "Nhập hàng không thành công!");
                    VSAlert::setSuccess($msg);    
                }

            if($data['fridges_type'] ==2){
                VSRedirect::to('fridge/inventory');
            }else{
                VSRedirect::to('fridge/input');  
            }
             
        }
        catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('purchase/order');
        }
    }

    public function detail($id =null){
        
        if(empty($id) || !isset($id)){
            $id = $this->request->get('id');
        }
        $type = $this->request->get('type');

        if(empty($id) || $id == null){
            return false;
        }

        $list_product = $this->modelProduct->getAll();

        $this->modelAttribute->loadForObjects($list_product);

        $OrderInfo = $this->model->getFridgeInfo($id);
        $OrderInfo = reset($OrderInfo);

        $OrderDetail = $this->modelDetail->getDetail($id);

        $storeId = $OrderInfo->getStoresId();
        $store = $this->modelStore->getItem($storeId);

        $managerId = $OrderInfo->getAdminId();
        $managerInfo = array();
        if($managerId > 0){
            $adminModel = VSModel::getInstance()->load('VSAdminModel');
            $managerInfo = $adminModel->getAdmin($managerId);    
        }
       
        $this->view->make(array('order_detail'=> $OrderDetail,
                            'order_info'=> $OrderInfo,
                            'store'=> $store,
                            'product' => $list_product,
                            'userorder' => $managerInfo,
                            'type' => $type
                            ));
    }

    public function info(){

        $filters   = array();
        $date = $this->request->get('date');
        if(empty($date) || !isset($date)){
            //$date = date('d/m/Y',strtotime ("-1 day"));
            $date = date('d/m/Y');
        }
        
        $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $date . " 00:00:00");
        $filters['date_from'] = $from->toDateTimeString();

        $to = VSDateTime::createFromFormat('d/m/Y H:i:s', $date . " 23:59:59");
        $filters['date_to'] = $to->toDateTimeString();
        $type_input = 1;
        $FridgeInput = $this->model->getFridgeType($type_input ,$filters);
       
        $type_inventory = 2;
        $FridgeInventory = $this->model->getFridgeType($type_inventory ,$filters);
        $Fridge = array();
        $index = 0;
        $listProduct =array();
        if($FridgeInventory == NULL && $FridgeInput != NULL){

            foreach($FridgeInput as $key=>$val){
                $Fridge[$index]["id"] =  $val["fridges_details_id"];
                $Fridge[$index]["fridge_info"] =  $this->model->getItem($val["fridges_details_fridge_id"]);
                $listProduct[]  = $val["fridges_details_product_id"];
                $Fridge[$index]["product_detai"] =  $this->modelProduct->getItem($val["fridges_details_product_id"]);
                $Fridge[$index]["quantity_input"] =  $val["quantity"];
                $Fridge[$index]["quantity_inventory"] =  0;
                $index++;
            }
        }

        if($FridgeInput == NULL && $FridgeInventory != NULL){
            foreach($FridgeInventory as $key=>$val){
                $Fridge[$index]["id"] =  $val["fridges_details_id"];
                $Fridge[$index]["fridge_info"] =  $this->model->getItem($val["fridges_details_fridge_id"]);
                $Fridge[$index]["product_detai"] =  $this->modelProduct->getItem($val["fridges_details_product_id"]);
                $listProduct[]  = $val["fridges_details_product_id"];
                $Fridge[$index]["quantity_input"] =  0;
                $Fridge[$index]["quantity_inventory"] =  $val["quantity"];
                $index++;
            }
        }

        if($FridgeInput != NULL && $FridgeInventory != NULL){
            
            foreach($FridgeInput as $key=>$val){
                $Fridge[$index]["id"] =  $val["fridges_details_id"];
                $Fridge[$index]["fridge_info"] =  $this->model->getItem($val["fridges_details_fridge_id"]);
                $Fridge[$index]["product_detai"] =  $this->modelProduct->getItem($val["fridges_details_product_id"]);
                $listProduct[]  = $val["fridges_details_product_id"];
                $Fridge[$index]["quantity_input"] =  $val["quantity"];
                foreach($FridgeInventory as $k=>$v){
                    $Fridge[$index]["quantity_inventory"] = 'quantity';
                    if($v["fridges_details_product_id"] == $val["fridges_details_product_id"]){
                        $Fridge[$index]["quantity_inventory"] =  $v["quantity"];
                        unset($FridgeInventory[$k]);
                        break;
                    }
                }

                if($Fridge[$index]["quantity_inventory"] == 'quantity'){
                    $Fridge[$index]["quantity_inventory"]  = 0;
                }
                $index++;
            }

            if(count($FridgeInventory)){

                foreach($FridgeInventory as $key=>$val){
                    $Fridge[$index]["id"] =  $val["fridges_details_id"];
                    $Fridge[$index]["fridge_info"] =  $this->model->getItem($val["fridges_details_fridge_id"]);
                    $Fridge[$index]["product_detai"] =  $this->modelProduct->getItem($val["fridges_details_product_id"]);
                    $listProduct[]  = $val["fridges_details_product_id"];
                    $Fridge[$index]["quantity_input"] =  0;
                    $Fridge[$index]["quantity_inventory"] =  $val["quantity"];
                    $index++;
                }

            }
        }
        $this->view->renderWithFile('Fridge/fridge_filters', 
                    array('fridge'=>$Fridge,
                        'date' => $date,
                        'listFiles'  => $this->modelFile->getRepresentative('product', $listProduct),
        ));
    }
    
    public function add_product(){
        
        $id = $this->request->get('id');
        
        $item_product = $this->modelProduct->getItem($id);
        $this->modelAttribute->loadForObjects(array($item_product->getId()=>$item_product));

        if(!empty($item_product->attribute('donvi'))){
            $dvt = $item_product->attribute('donvi')->name();
        }else{
            $dvt =""; 
        }
        $arr_item_product = array('id'=>$item_product->getId(),'title' =>$item_product->getTitle(), 'price'=>$item_product->getPrice(), 'dvt'=>$dvt);
        
        echo json_encode($arr_item_product);
    }
}
