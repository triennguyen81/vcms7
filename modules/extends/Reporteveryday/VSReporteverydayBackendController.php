<?php
/**
 * Class VSReporteverydayBackendController
 */

class VSReporteverydayBackendController extends VSControllerBackend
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
        $this->modelChangemoney = VSModel::getInstance()->load($this,"Changemoney");

        $this->modelStore = VSModel::getInstance()->load('Store');
        $this->modelStoreProduct = VSModel::getInstance()->load($this->modelStore, 'StoreProduct');

        $this->modelProduct = VSModel::getInstance()->load('VSProductModel');
        $this->modelAttribute      = VSModel::getInstance()->load('Attribute');

        $this->modelPurchase = VSModel::getInstance()->load('Purchase');
        $this->modelPurchaseDetail = VSModel::getInstance()->load($this->modelPurchase,'VSPurchaseDetailModel');
        $this->modelPropose = VSModel::getInstance()->load($this->modelPurchase,'PurchasePropose');

    }
    public function changemoney(){
        $listChangemoney = $this->modelChangemoney->getAll();
        $listStore = $this->modelStore->getStoreUser();
        $this->view->renderWithFile('Reporteveryday/changemoney', 
                    array('listChangemoney'=>$listChangemoney,
                        'listStore' => $listStore,
        ));
    }

    public function deleteChangemoney(){
        $id   = $this->request->get('id');
        try {
            $this->modelChangemoney->delete($id);
            $response['message'] = $this->lang->t('changemoney_delete_success', "Xoá tất cả thành công!");
        } catch (VSException $e) {
            $response['message'] = $e->message();
        }
         VSRedirect::to('Reporteveryday/changemoney');
    }
    public function create(){
        $listStore = $this->modelStore->getStoreUser();
        $this->view->renderWithFile('Purchase/order', 
                    array('list_store'=>$list_store,
        ));
    }
    public function postChangemoney(){
            $data=$this->request->post();
            $listStore = $this->modelStore->getStoreUser();
            $postData = $this->validate->run($data, array(
            'changemoney_papers' => 'required',
            'changemoney_coins' => 'required',
            'changemoney_name' => 'required',
            'changemoney_store_id' => 'required',
            'changemoney_firstday' => 'required', 
        ), false);
        if ($postData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Reporteveryday/changemoney', array(
                'data'       => $this->modelChangemoney->parseEntity($this->request->post()),
                'listStore'  => $listStore
            ));
            return;
        }
        try {
            $changemoneyId = $this->modelChangemoney->add($data);
            $msg = $this->lang->t('Changemoney_success', "Đổi tiền thành công!");
            VSAlert::setSuccess($msg);
            VSRedirect::to('Reporteveryday/changemoney' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->renderWithFile('Reporteveryday/changemoney', array(
                'data'       => $data,
            ));
        }
    }
    public function editChangemoney(){
       $id = intval($this->request->vs(2));
       $listStore = $this->modelStore->getStoreUser();
       $data       = $this->modelChangemoney->getItem($id);
        try {
            
            $arrData    = array(
                'data'       => $data,
                'listStore'  =>$listStore,
                'edit'       => true,
            );           

            return $this->view->renderWithFile('Reporteveryday/Changemoney',$arrData);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
    public function postEditchangemoney(){
         $data=$this->request->post();
        $listStore = $this->modelStore->getStoreUser();
        $postData['changemoney_name']=$data['changemoney_name'];
        $postData['changemoney_store_id']=$data['changemoney_store_id'];
        $postData['changemoney_firstday']=$data['changemoney_firstday'];
        $postData['changemoney_papers']=$data['changemoney_papers'];
        $postData['changemoney_coins']=$data['changemoney_coins'];
        $postData = $this->validate->run($this->request->post(), array(
            'changemoney_name' => 'required',
            'changemoney_store_id' => 'required',
            'changemoney_coins' => 'required',
            'changemoney_papers' => 'required',
            'changemoney_firstday' => 'required',
           
        ), false);
        $id  = $this->request->post('changemoney_id');
        $name  = $this->request->post('changemoney_name');
        if ($postData === false) {
            $this->setErrors($this->validate->getErrors($this));
            
            //VSAlert::setSuccess($msg);
            VSRedirect::to('Reporteveryday/editchangemoney/' . $id);
        }
        
        try {
            $this->modelChangemoney->edit($id, $data); 
            $msg = sprintf($this->lang->t('changemoney_edit_success', "Đổi tiền %s (#%d) được cập nhật thành công!"), $name, $id);
            VSAlert::setSuccess($msg);
            VSRedirect::to('Reporteveryday/changemoney');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->renderWithFile('Reporteveryday/editchangemoney', array(
                'data'       => $this->modelChangemoney->parseEntity($data),
                'edit'       => true,
            ), $id);
        }     
    }


    public function salesresults(){
        
        $report = $this->model->getSalesReportStore();
        $list_store = $this->modelStore->getStoreUser();

        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $products = $this->modelProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($products);

        $date = date('d/m/Y') ;
        $weekday = 'get' . ucfirst(date('l'));
        
        $this->view->renderWithFile('Reporteveryday/salesresults', 
                    array('report'=>$report,
                        'list_store' => $list_store,
                        'date' => $date,
                        'products' => $products
                        ));
    }

    public function postSalesresults(){
        $data = $this->validate->run($this->request->post(), array(          
            'money'  => 'required'
        ), false);

        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $products = $this->modelProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($products);

        if ($data === false) {
            $report = $this->model->getSalesReportStore();
            $list_store = $this->modelStore->getStoreUser();
            $date = date('d/m/Y');
            
            $this->setErrors($this->validate->getErrors($this));
            return $this->view->renderWithFile('Reporteveryday/salesresults',
                        array('report'=>$report,
                            'list_store' => $list_store,
                            'products' => $products,
                            'date' => $date
                        ));
        }

        try {
            if (!empty($data['report_at'])) {
                $reportDatetime = $data['report_at'] . " " . date("H:i:s");
                $datetime      = VSDateTime::getDateTimeString(
                    VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $reportDatetime);
                $data['report_at'] = $datetime;
            }

            $data['quantity'] = 0;
            $data['quantity_require'] = 0;

            if(!empty($data['product']) && is_array($data['product'])){
                foreach($data['product'] as $k=>$v){
                    $data['quantity'] += $data["quantity" . $v];
                    $data['quantity_require'] += $data["quantity_require" . $v];
                }
            }

            $ReporteverydayId = $this->model->add($data);
            $msg = $this->lang->t('reporteveryday_add_success', "Thêm mới thành công!");
            VSAlert::setSuccess($msg);

            VSRedirect::to('reporteveryday/salesresults');
        } catch (VSException $e) {
            
            $report = $this->model->getSalesReportStore();
            $list_store = $this->modelStore->getStoreUser();
            $date = date('d/m/Y') ;

            VSAlert::setError($e->message());
            $this->view->renderWithFile('Reporteveryday/salesresults', 
                        array(  'report'=>$report,
                                'list_store' => $list_store,
                                'products' => $products,
                                'date' => $date
                        ));
        }
    }

    public function getQuanlityRequire(){
        $storeId = $this->request->get("id");
        $date = $this->request->get("date");

        if($date =="" || $date == NULL || empty($date)){
            $date = time();
        }

        $date = str_replace('/', '-', $date);
        $date= strtotime($date) . "\n";
        $storeProduct = $this->modelStoreProduct->getStoreProduct($storeId);
        $weekday = 'get' . ucfirst(date('l',$date));

        $productQuanityRequire = array();
        $index =0;
        foreach($storeProduct as $k=>$v){
            $productQuanityRequire[$index]['product_id'] = $k;
            $productQuanityRequire[$index]['quanity'] = $v->$weekday();
            $index++;
        }
        VSJson::response($productQuanityRequire);
    }

    public function barchart(){

        $filters   = array();
        $from = $this->request->get('from');
        $to = $this->request->get('to');

        if(empty($from) || !isset($from) || empty($to) || !isset($to)){
            $from = date('d/m/Y');
            $to = date('d/m/Y');
        }
        $date = array('from'=>$from, 'to'=>$to );
        $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $from . " 00:00:00");
        $filters['from'] = $from->toDateTimeString();

        $to = VSDateTime::createFromFormat('d/m/Y H:i:s', $to . " 23:59:59");
        $filters['to'] = $to->toDateTimeString();

        $companySales = $this->model->getCompanySales($filters);
        $branchStoreSales = $this->model->getBranchStoreSales($filters);

        $barChartStoreSales = array();
        $index = 0;
        foreach($branchStoreSales as $key=>$val){
            $storeInfo = $this->modelStore->getItem($val->getStoresId());
            $barChartStoreSales['name'][$index] = $storeInfo->getName();
            $barChartStoreSales['quantity'][$index] = $val->getQuantity();
            $barChartStoreSales['quantity_require'][$index] = $val->getQuantityRequire();
            $barChartStoreSales['rate'][$index] = round ($val->getQuantity()/$val->getQuantityRequire() * 100,2) . "%";
            $index++;
        }
        
        $this->view->renderWithFile('Reporteveryday/barchart',
                                    array('date' => $date,
                                        'companySales' => $companySales,
                                        'barChartStoreSales' => $barChartStoreSales
                                        )
                                  );

    }

    public function statistical(){
        $filters   = array();
        $from = $this->request->get('from');
        $to = $this->request->get('to');
        $filters['store'] = $this->request->get('store');

        $list_store = $this->modelStore->getStoreUser();

        if(empty($from) || !isset($from) || empty($to) || !isset($to)){
            $date=VSDateTime::create();
            $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $date->format('d/m/Y') . " 00:00:00");
            $filters['from'] = $from->toDateTimeString();
            $to  = VSDateTime::createFromFormat('d/m/Y H:i:s', $date->format('d/m/Y') . " 23:59:59");
            $filters['to'] = $to->toDateTimeString();

        }else{

            $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $from . " 00:00:00");
            $filters['from'] = $from->toDateTimeString();

            $to = VSDateTime::createFromFormat('d/m/Y H:i:s', $to . " 23:59:59");
            $filters['to'] = $to->toDateTimeString();
        }
        
        $statistical = $this->model->getStatisticalSales($filters);

        $this->view->renderWithFile('Reporteveryday/statistical.sales',
                    array('list_store' => $list_store,
                         'filters' => $filters,   
                        'statistical' => $statistical,
                        'storeId' => $storeId
                        )
                );
    }

    /**
    * auto order purchase for store after submit result everyday
    * @return 
    */
    public function orderauto($storeId){

        $storeItem = $this->modelStore->getItem($storeId);
        if(!$storeItem){
            return false;
        }
        
        $date = strtotime("+1 day");
        $weekday = 'get' .ucfirst(date('l',$date));
        $quanlity_weekday = $storeItem->$weekday();
        if(!is_numeric($quanlity_weekday)){
            return false;
        }
        $modelPurchase = VSModel::getInstance()->load('VSPurchaseModel');
        $modelPurchaseDetail = VSModel::getInstance()->load($modelPurchase,'VSPurchaseDetailModel');
            
        $list_product = $this->modelProduct->getAll();
        $purchaseType = 1;
        $filters = array();
        $date=VSDateTime::create();
        $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $date->format('d/m/Y') . " 00:00:00");
        $filters['from'] = $from->toDateTimeString();
        $to  = VSDateTime::createFromFormat('d/m/Y H:i:s', $date->format('d/m/Y') . " 23:59:59");
        $filters['to'] = $to->toDateTimeString();
        $filters['type'] = 2;//Purchase inventory
        $filters['store_id'] = $storeId;

        $purchaseInventoryStore = $modelPurchaseDetail->getPurchaseDetail($filters);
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
        $data['purchases_type'] = 1;
        $data['purchases_stores_id'] = $storeId;

        $purchases_id =$modelPurchase->add($data);
        if(!is_numeric($purchases_id)){
            return false;
        }
        foreach($productOrder as $ko=>$vo){
            $data_detail['purchases_details_purchase_id'] = $purchases_id;
            $data_detail['purchases_details_product_id'] = $ko;
            $data_detail['purchases_details_quantity'] = $vo;
            $data_detail['purchases_details_price'] = $list_product[$ko]->getPrice();
            $data_detail['purchases_details_status'] = 1;
            $purchases_detail_id = $modelPurchaseDetail->add($data_detail);
            
            if(!is_numeric($purchases_detail_id)){
                return false;
            }            
        }            
        return true;
    }

    public function general(){
        
        $data = $this->request->get();

        $currentTime = time();
        $fromTime = $currentTime - 7*86400;
        
        if(!isset($data['from']) || empty($data['from'])){
            $filters['from'] = date("Y-m-d", $fromTime) .' 00:00:00';
        } else {

            $filters['from']  = VSDateTime::createFromFormat('d/m/Y H:i:s', $data['from'] . " 00:00:00");
            $filters['from'] = $filters['from']->toDateTimeString();
        }

        if(!isset($data['to']) || empty($data['to'])){
            $filters['to'] = date("Y-m-d", $currentTime) .' 23:59:59';
        } else {
            $filters['to']  = VSDateTime::createFromFormat('d/m/Y H:i:s', $data['to'] . " 23:59:59");
            $filters['to'] = $filters['to']->toDateTimeString();
        }

        if(isset($data['store']) && !empty($data['store']) && $data['store'] !='all'){
            $filters['store'] = array($data['store']);     
        }
        
        $dataFilter['type'] = array(VSProductType::BUNDLE);
        $products = $this->modelProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($products);

        $Proposes = $this->modelPropose->getProposesByProduct($filters, $total);
        $saleManager = $this->model->getManagerSales($filters, $total);

        $listPriceProduct = $this->modelDetail->getListPriceProduct($filters);
        //ddd($listPriceProduct);
        $parsePriceProduct = array();
        $tmpProductId = 0;
        $tmpPrice = 0;
        
        foreach($listPriceProduct as $k=>$v){            
            if($v['product_id'] != $tmpProductId){
                $index=0;
                $parsePriceProduct[$v['product_id']][$index]['price'] = $v['price'];
                $parsePriceProduct[$v['product_id']][$index]['start_date'] = $v['report_at'];
            };
            if($v['product_id'] == $tmpProductId){
                
                if($v['price'] == $tmpPrice){                    
                    $parsePriceProduct[$v['product_id']][$index]['end_date'] = $v['report_at'];
                } else {
                    if(!isset($parsePriceProduct[$v['product_id']][$index]['end_date'])){
                        $parsePriceProduct[$v['product_id']][$index]['end_date'] = $tmpdate;
                    }
                    $index++;
                    $parsePriceProduct[$v['product_id']][$index]['price'] = $v['price'];
                    $parsePriceProduct[$v['product_id']][$index]['start_date'] = $v['report_at'];
                }
            }
            $tmpdate = $v['report_at'];
            $tmpPrice = $v['price'];
            $tmpProductId = $v['product_id'];
        }
        
        $store = $this->modelStore->getStoreUser();

        //Get info Order Purchase
        $dataFilter['type'] = array(VSProductType::SIMPLE);
        $material = $this->modelProduct->getAll($dataFilter);
        $this->modelAttribute->loadForObjects($material);

        $filters['type'] = 3;
        $listInputPurchase = $this->modelPurchaseDetail->getPurchaseManager($filters);
        $filters['type'] = 1;
        $listOrderPurchase = $this->modelPurchaseDetail->getPurchaseManager($filters);
        //calculator inventory
        

        //Report sales and costs 
        $changeMoneyStore = $this->modelChangemoney->getChangemenyStore($filters);
        //$modelCost
        $modelCost = VSModel::getInstance()->load('cost');
        $costStore = $modelCost->getCostByStore($filters);
        $saleStore = $this->model->getSalesByStores($filters);

        $this->view->renderWithFile('Reporteveryday/general', 
                    array('proposes' => $Proposes,
                        'salemanager' => $saleManager,
                        'parsePriceProduct' => $parsePriceProduct,
                        'products' => $products,
                        'totalSale' => $total,
                        'store' => $store,
                        'storeId' => $data['store'],
                        'material' => $material,
                        'inputPurchase' => $listInputPurchase,
                        'orderPurchase' => $listOrderPurchase,
                        'changeMoneyStore' => $changeMoneyStore,
                        'costStore' => $costStore,
                        'saleStore' => $saleStore,
                        'filters' => $filters
                        ));
    }
    private function caculatorInventory($filters = array()){
        $filters['from_limit'] = 1;
        $filters['type'] = 3;
        $listInputPurchase = $this->modelPurchaseDetail->getPurchaseManager($filters);

        $filters['type'] = 2;
        $listInputPurchase = $this->modelPurchaseDetail->getPurchaseManager($filters);
        
    }

    public function barchartGeneralStore(){

        $filters   = array();
        $from = $this->request->get('from');
        $to = $this->request->get('to');
        $filters['store'] = array($this->request->get('store'));

        $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $from . " 00:00:00");
        $filters['from'] = $from->toDateTimeString();

        $to = VSDateTime::createFromFormat('d/m/Y H:i:s', $to . " 23:59:59");
        $filters['to'] = $to->toDateTimeString();

        $modelCost = VSModel::getInstance()->load('cost');
        $costStore = $modelCost->getCostByStore($filters);

        $saleStore = $this->model->getSalesByStores($filters);
        $storeInfo = $this->modelStore->getItem($this->request->get('store'));
        $barChartStoreSales = array();
        $barChartStoreSales['storeId'] = $storeInfo->getId();
        $barChartStoreSales['name'] = $storeInfo->getName();
        
        if(count($costStore)){
            $barChartStoreSales['cost'] = $costStore[$storeInfo->getId()]->getValue();
        } else {

            $barChartStoreSales['cost'] =0;
        }
        $barChartStoreSales['quantity'] = $saleStore[$storeInfo->getId()]['quantity'];
        $barChartStoreSales['quantity_require'] = $saleStore[$storeInfo->getId()]['quantity_require'];
        $barChartStoreSales['sale'] = $saleStore[$storeInfo->getId()]['sale'];
        $barChartStoreSales['sale_require'] = $saleStore[$storeInfo->getId()]['sale_require'];
        $barChartStoreSales['sale_exceeded'] = $barChartStoreSales['sale'] - $barChartStoreSales['sale_require'];
        $this->view->renderWithFile('Reporteveryday/barchart_general',
                                    array('filters' => $filters,
                                        'barChartStoreSales' => $barChartStoreSales
                                        )
                                  );

    }


}