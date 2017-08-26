<?php
/**
 * Class VSPurchaseBackendController
 */

class VSPurchaseBackendController extends VSControllerBackend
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
        $this->modelPropose = VSModel::getInstance()->load($this->model, 'Propose');
        $this->modelStore = VSModel::getInstance()->load('Store');
        $this->modelStoreProduct = VSModel::getInstance()->load($this->modelStore, 'StoreProduct');
        $this->modelProduct = VSModel::getInstance()->load('VSProductModel');
        $this->modelAttribute      = VSModel::getInstance()->load('Attribute');
    }

    public function order(){

        $dataFilter['type'] = array(VSProductType::SIMPLE);
        $list_product = $this->modelProduct->getAll($dataFilter);
        $list_store = $this->modelStore->getStoreUser();
        $purchaseType = 1;
        $list_order = $this->model->getPurchaseUser($purchaseType);

        $this->view->renderWithFile('Purchase/order', 
                    array('list_order'=>$list_order,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }

    public function Postorder(){
        if($this->request->post('purchases_type')){
            $data['purchases_type'] = $this->request->post('purchases_type');
        }else{
            $data['purchases_type'] = 1;
        }
        
        $data['purchases_stores_id'] = $this->request->post('stores_id');
        $data['purchases_admin_id'] = VSSession::get('admin_id');
        $data['purchases_status'] = 1;
        try {
        
            $purchases_id = $this->model->add($data);  
            foreach($this->request->post('product_id') as $key=>$val){
                $data_detail['purchases_details_purchase_id'] = $purchases_id;
                $data_detail['purchases_details_product_id'] = $val;
                $data_detail['purchases_details_quantity'] = $this->request->post('quantity')["$key"];
                $data_detail['purchases_details_price'] = $this->request->post('price')["$key"];
                $data_detail['purchases_details_status'] = 1;
                $purchases_detail_id = $this->modelDetail->add($data_detail);            
            }

            if($purchases_detail_id && is_numeric($purchases_detail_id)){
                    $msg = $this->lang->t('purchase_add_success', "Đặt hàng thành công!");
                    VSAlert::setSuccess($msg);    
                }else{
                    $msg = $this->lang->t('purchase_add_error', "Đặt hàng không thành công!");
                    VSAlert::setSuccess($msg);    
                }

            if($data['purchases_type'] ==2){
                VSRedirect::to('purchase/inventory');
            }
            else if($data['purchases_type'] ==3){
                VSRedirect::to('purchase/input');
            }
            else if($data['purchases_type'] ==4){
                VSRedirect::to('purchase/inputwater');
            }
            else if($data['purchases_type'] ==5){
                VSRedirect::to('purchase/inventorywater');
            }else{
                VSRedirect::to('purchase/order');  
            }
        }
        catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('purchase/order');
        }
        
    }
    /**
    **this function use Reporeveryday
    */
    public function orderauto($storeId){

        $storeItem = $this->modelStore->getItem($storeId);
        if($storeItem){
        }
        
        $date = strtotime("+1 day");
        $weekday = 'get' .ucfirst(date('l',$date));
        $quanlity_weekday = $storeItem->$weekday();

        $list_product = $this->modelProduct->getAll();
        
        $purchaseType = 1;
        $filters = array();
        $date=VSDateTime::create();
        $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $date->format('d/m/Y') . " 00:00:00");
        $filters['from'] = $from->toDateTimeString();
        $to  = VSDateTime::createFromFormat('d/m/Y H:i:s', $date->format('d/m/Y') . " 23:59:59");
        $filters['to'] = $to->toDateTimeString();
        $filters['type'] = 1;//Purchase inventory
        $filters['store_id'] = $storeId;

        $purchaseInventoryStore = $this->modelDetail->getPurchaseDetail($filters);
        $productOrder = array();
        foreach(unserialize(STRUCTURE_PRODUCT)as $kt=>$vt){
            $flag = 0;
            foreach($purchaseInventoryStore as $k=>$v){
                if($kt == $v->getProductId()){
                    $productOrder[$kt] = $vt * $quanlity_weekday - $v->getQuantity();
                    $flag = 1;
                    break;
                }
            }
            if(!$flag){
                $productOrder[$kt] = $vt * $quanlity_weekday;
            }
        }

        $data['purchases_status'] = 1;
        $data['purchases_admin_id'] = VSSession::get('admin_id');
        $data['purchases_type'] = 2;
        $data['purchases_stores_id'] = $storeId;

        $purchases_id = $this->model->add($data);
        foreach($productOrder as $ko=>$vo){
            $data_detail['purchases_details_purchase_id'] = $purchases_id;
            $data_detail['purchases_details_product_id'] = $ko;
            $data_detail['purchases_details_quantity'] = $vo;
            $data_detail['purchases_details_price'] = $list_product[$ko]->getPrice();
            $data_detail['purchases_details_status'] = 1;
            $purchases_detail_id = $this->modelDetail->add($data_detail);            
        }            
    }


    public function order_detail($id =null){
        
        if(empty($id) || !isset($id)){
            $id = $this->request->get('id');
        }

        if(empty($option) || !isset($option)){
            $option = $this->request->get('option');
        }

        $type = $this->request->get('type');

        if(empty($id) || $id == null){
            return false;
        }

        $dataFilter['type'] = array(VSProductType::SIMPLE);
        $list_product = $this->modelProduct->getAll();
        $this->modelAttribute->loadForObjects($list_product);
        
        $OrderInfo = $this->model->gePurchaseInfo($id);
        $OrderInfo = reset($OrderInfo);

        $OrderDetail = $this->modelDetail->getOrderDetail($id);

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
                            'type' => $type,
                            'edit' => $option
                            ));
    }

    public function inventory(){
        
        $dataFilter['type'] = array(VSProductType::SIMPLE);
        $list_product = $this->modelProduct->getAll($dataFilter);
        
        $list_store = $this->modelStore->getStoreUser();

        $purchaseType = 2;
        $list_order = $this->model->getPurchaseUser($purchaseType);

        $this->view->renderWithFile('Purchase/inventory', 
                    array('list_order'=>$list_order,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }

    public function input(){

        $dataFilter['type'] = array(VSProductType::SIMPLE);
        $list_product = $this->modelProduct->getAll($dataFilter);
        $list_store = $this->modelStore->getStoreUser();

        $purchaseType = 3;
        $list_order = $this->model->getPurchaseUser($purchaseType);

        $this->view->renderWithFile('Purchase/input', 
                    array('list_order'=>$list_order,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }

    public function propose(){

        $date = date('d/m/Y') ;
        $store = $this->modelStore->getStoreUser();
        $propose = $this->modelPropose->getTotalProposes($store);

        $this->view->renderWithFile('Purchase/propose', 
                    array('purchasePropose'=>$propose,
                        'list_store' => $store,
                        'date' => $date,
        ));
    }

    public function Postpropose(){
        $data['stores_id'] = $this->request->post('stores_id');
        $data['date_at'] = $this->request->post('date_at');
        $listStore = $this->modelStore->getStoreUser();
        $postData = $this->validate->run($data, array(
            'stores_id' => 'required',
            'date_at' => 'required',
        ), false);

        if ($postData === false) {
            VSAlert::setError($this->validate->getErrors($this));
            return $this->view->renderWithFile('Purchase/propose', array(
                'list_store'  => $listStore
            ));
        }

        try {
            if (!empty($data['date_at'])) {
                $Datetime = $data['date_at'] . " " . date("H:i:s");
                $datetime      = VSDateTime::getDateTimeString(
                    VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $Datetime);
                $data['date_at'] = $datetime;
            }

            
            foreach($this->request->post('product') as $key=>$val){
                if($this->request->post('quantity' . $val)){
                    $data['product_id'] = $val;
                    $data['quantity'] = $this->request->post('quantity' . $val);
                    $data['price'] = $this->request->post('price'. $val);
                    $data['status'] = 1;
                    $purchasesPropose = $this->modelPropose->add($data);
                }        
            }

            if($purchasesPropose && is_numeric($purchasesPropose)){
                    $msg = $this->lang->t('purchase_propose_add_success', "Đề xuất thêm hàng thành công!");
                    VSAlert::setSuccess($msg);    
            }else{
                $msg = $this->lang->t('purchase_propose_add_error', "Đề xuất thêm hàng không thành công!");
                VSAlert::setSuccess($msg);    
            }

            VSRedirect::to('purchase/propose');  
        }
        catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('purchase/propose');
        }

    }

    public function proposeDetail(){
        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $purchaseProducts = $this->modelProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($purchaseProducts);

        $storeId = $this->request->get('store');
        $store = $this->modelStore->getItem($storeId);
        $date = $this->request->get("date");

        $filters['store'] = array($storeId);
        $filters['from'] = VSDateTime::getDateTimeString(
                    VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $date . ' 00:00:00');
        $filters['to']  = VSDateTime::getDateTimeString(
                    VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $date . ' 23:59:59');
        $proposeDetail = $this->modelPropose->getProposesByProduct($filters);
        $this->view->renderWithFile('Purchase/propose.detail',
         array( 'store'=>$store,
                'date' => $date,
                'proposeDetail'=> $proposeDetail, 
                'purchaseProducts'=>$purchaseProducts));
    }
    public function getListPurchasePropose(){

        $storeId = $this->request->get('store');
        $date = $this->request->get("date");

        if(empty($storeId)){
            return;
        }

        if($date =="" || $date == NULL || empty($date)){
            $date = time();
        }
        $date = str_replace('/', '-', $date);
        $date= strtotime($date) . "\n";
        $weekday = 'get' . ucfirst(date('l',$date));

        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $purchaseProducts = $this->modelProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($purchaseProducts);

        $storeProducts = $this->modelStoreProduct->getStoreProduct($storeId);
        $purchaseProposeInfor = array();
        $index =0;
        foreach($purchaseProducts as $key=>$val){
            $purchaseProposeInfor[$index]['id'] = $key;
            $purchaseProposeInfor[$index]['title'] = $val->getTitle();
            $purchaseProposeInfor[$index]['price'] = $val->getPrice();
            if(isset($storeProducts[$key])){
                $purchaseProposeInfor[$index]['quanity_require'] = $storeProducts[$key]->$weekday();
            } else{
                $purchaseProposeInfor[$index]['quanity_require']  = 0;
            }
            if(!empty($val->attribute('donvi'))){
                $purchaseProposeInfor[$index]['dvt'] = $val->attribute('donvi')->name();
            }else{
                $purchaseProposeInfor[$index]['dvt'] =""; 
            }
            $index++;
        }
        echo json_encode($purchaseProposeInfor);
    }

    /**
    this is function edit input purchases
    */
    public function doedit(){
        $data =  $this->request->get();
        foreach($data as $key=>$val){
            if(is_numeric($key) && is_numeric($val)){
            $id = $key;
            $dataSave['purchases_details_quantity'] = $val;
                $this->modelDetail->edit($id, $dataSave);
            }
        }
    }
    /**
    * @return string json of orderauto or input purchase
    */

    public function getPurchaseInputOrderAuto(){
        $storeId = $this->request->get('storeId');
        $purchaseId = $this->request->get('purchaseId');

        $purchaseOrderInput = $this->model->getPurchaseInputOrderAuto($purchaseId, $storeId);
        $purchaseDetailInfor = array();
        foreach($purchaseOrderInput as $key=>$val){
            $purchaseDetailInfor[$key]['id']   = $val['purchases_details_id'];
            $purchaseDetailInfor[$key]['purchase_id']   = $val['purchases_details_purchase_id'];
            $purchaseDetailInfor[$key]['product_id']   = $val['purchases_details_product_id'];
            $purchaseDetailInfor[$key]['quantity']   = $val['purchases_details_quantity'];
            $purchaseDetailInfor[$key]['price']   = $val['purchases_details_price'];
            $item_product = $this->modelProduct->getItem($val['purchases_details_product_id']);
            $purchaseDetailInfor[$key]['title'] = $item_product->getTitle();
            $this->modelAttribute->loadForObjects(array($val['purchases_details_product_id']=>$item_product));
            if(!empty($item_product->attribute('donvi'))){
                $purchaseDetailInfor[$key]['dvt'] = $item_product->attribute('donvi')->name();
            }else{
                $purchaseDetailInfor[$key]['dvt'] =""; 
            }
        }
        echo json_encode($purchaseDetailInfor);
    }

    /**
    * @return string json of purchase
    */
    public function getPurchaseEdit(){
        $purchaseId = $this->request->get('id');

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

    public function detelePurchasesDetail(){
        $id = $this->request->get('id');
        $itemPurchasesDetail = $this->modelDetail->getItem($id);
        $purchasesId = $itemPurchasesDetail->getPurchaseId();

        if(!$this->modelDetail->remove($id)){
            echo "noDelete";
            return;
        }
        $countPurchasesDetail = $this->modelDetail->countRow($purchasesId);
        
        if(!$countPurchasesDetail){
            if($this->model->remove($purchasesId)){
                echo "deleteAll";
                return;
            };
        }
        echo "deleteOne";
        return;
    }

    //code Manager Water
    public function inputWater(){

        $dataFilter['type'] = array(VSProductType::VIRTUAL);
        $list_product = $this->modelProduct->getAll($dataFilter);
        $list_store = $this->modelStore->getStoreUser();

        $purchaseType = 4;
        $list_input = $this->model->getPurchaseUser($purchaseType);

        $this->view->renderWithFile('Purchase/input.water', 
                    array('list_order'=>$list_input,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }

    public function inventoryWater(){
        
        $dataFilter['type'] = array(VSProductType::VIRTUAL);
        $list_product = $this->modelProduct->getAll($dataFilter);
        
        $list_store = $this->modelStore->getStoreUser();

        $purchaseType = 5;
        $list_order = $this->model->getPurchaseUser($purchaseType);

        $this->view->renderWithFile('Purchase/inventory.water', 
                    array('list_order'=>$list_order,
                        'list_store' => $list_store,
                        'list_product'=>$list_product
        ));
    }
}
