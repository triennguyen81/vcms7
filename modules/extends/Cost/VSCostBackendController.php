<?php
/**
 * Class VSCostBackendController
 */

class VSCostBackendController extends VSControllerBackend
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
        $this->modelStore = VSModel::getInstance()->load('Store');
        $this->modelLabel = VSModel::getInstance()->load('Label');
        $this->__type=array(
                    1 => $this->lang->t('cost_salary ', "Lương"),
                    5 => $this->lang->t('cost_mobilemoney', "Điện"),
                    10 => $this->lang->t('cost_watermoney', "Nước"),
                    15 => $this->lang->t('cost_groundrent', "Thuê mặt bằng"),
                    20 => $this->lang->t('cost_incurred', "Chi phí phát sinh"),  
        );
   
    }
     public function index() {
        $listStore = $this->modelStore->getStoreUser();
        $listLabel=$this->modelLabel->getByKey('cost');
        $outputData = array(
            'list' => $listCost,
            'listStore'=>$listStore,
            'listLabel'=>$listLabel,
            'listFiles' => VSFile::getInstance()->getRepresentative('cost', array_keys($listCost)),
        );
        $this->view->make($outputData);
    }
    public function create(){
        $listStore = $this->modelStore->getStoreUser();
        $type=$this->__type;
        $this->view->renderWithFile('Cost/form', array(
            'listStore'=>$listStore,
            'type'     =>$type
        ));
    }
    public function postNew(){
        $data=$this->request->post();
        $type=$this->__type;
        $postDatalabel['labels_title']=$data['labels_title'];
        $postDatalabel['dataCost']=$data['value'];
        $postDatalabel['labels_key']='cost';
        $postDatalabel['labels_intro']=$data['labels_intro'];
        $postDatalabel = $this->validate->run($postDatalabel, array(
            'labels_title' => 'required', 
            'labels_intro' => 'required',                 
            'dataCost' => 'required',                   
        ), false);

        $listStore = $this->modelStore->getStoreUser();
        if ($postDatalabel === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Cost/form', array(
                'data'       => $data, 
                'listStore'=>$listStore,
                'type'     =>$type,
            ));
            return;        
        }
        try {
            $idLabel=$this->modelLabel->add($postDatalabel);
            $idCost=array();
            $datainsert = array();
            $datainsert['stores_id'] = $data['costs_stores_id'];

            foreach ($data['value'] as $key => $value) {
                $datainsert['name'] =$this->__type[$key];
                $datainsert['status'] = 1;
                $datainsert['type']= $key;
                $datainsert['value'] = $value;
                    $idCost[] = $this->model->add($datainsert); 
            }
            //add store to label
            $this->modelLabel->addObjects($idLabel,'Store',array($datainsert['stores_id']));
            //add cost to label
            $this->modelLabel->addObjects($idLabel,'Cost',$idCost);
            $msg = $this->lang->t('Cost_add_success', "Thêm chi phí mới thành công!");
            VSAlert::setSuccess($msg);
            VSRedirect::to('cost' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->renderWithFile('cost/form', array(
                'data'       => $data,
                'listStore'       => $listStore,
                'type'       => $type,
            ));
        }
    }
    public function edit()
    {  
           $type=$this->__type;
        $id = intval($this->request->vs(2));
        $label=$this->modelLabel->getItem($id);
        $idCosts=$this->modelLabel->getObjectIds('Cost',array($id ));
        $idStore=reset($this->modelLabel->getObjectIds('Store',array($id )));
        $costs=$this->model->getByIds($idCosts);
        $listStore = $this->modelStore->getStoreUser();
        $this->view->renderWithFile('cost/form', array(
                'datacosts'       => $costs,
                'listStore'       => $listStore,
                'label'       => $label,
                'edit'       => true,
                'idStore'       => $idStore,
                'type'       => $type,

            ));
    }
     public function postEdit()
    {
        $type=$this->__type;
        $label=$this->request->post();
       $idLabel  = $this->request->post('label_id');
        $listStore = $this->modelStore->getStoreUser();

       $postDatalabel['costs_stores_id']=$label['costs_stores_id'];
        $postDatalabel['labels_title']=$label['labels_title'];
        $postDatalabel['labels_intro']=$label['labels_intro'];
        $postDatalabel['labels_key']='cost';

        $postDatalabel['labels_parent_id']=$label['labels_parent_id'];
        $postDatalabel = $this->validate->run($postDatalabel, array(
            'labels_title' => 'required',
            'labels_intro' => 'required',
            'costs_stores_id' => 'required',
        ), false);
        if ($postDatalabel === false) {
            $this->setErrors($this->validate->getErrors($this));
            //VSAlert::setSuccess($msg);
            VSRedirect::to('cost/edit/'. $idLabel);      
        }
        try{
            $idLabelParent  = $this->request->post('labels_parent_id');
            $this->modelLabel->edit($idLabel, $postDatalabel);
            $dataedit = array();
            $dataedit['stores_id'] = $label['costs_stores_id'];
            foreach ($label['value_old'] as $key => $value) {
                $dataedit['value'] = $value;
                    $idCosts=$key;
                     $this->model->edit($key,$dataedit);
                     
            }
            //add new store to label
            $this->modelLabel->addObject($idLabel,'Store',array($dataedit['stores_id']));
            $idCost = array();
            $datainsert = array();
            $datainsert['stores_id'] = $label['costs_stores_id'];
            foreach ($label['value']as $key => $value) {
                $datainsert['name'] =$this->__type[$key];
                $datainsert['status'] = 1;
                $datainsert['type']= $key;
                $datainsert['value'] = $value;
                    $idCost[] = $this->model->add($datainsert);  
            }

            if(!empty($idCost)){
            $this->modelLabel->addObjects($idLabel,'Cost',$idCost);
            }   
            $msg = $this->lang->t('Cost_edit_success', "Sửa chi phí mới thành công!");
            VSAlert::setSuccess($msg);
            VSRedirect::to('cost' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            $this->view->renderWithFile('cost/form');
        }catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->renderWithFile('cost/form', array(
                'label'       => $label,
                'listStore'       => $listStore,
                'type'       => $type,
            ));
        }
        
    }
    /**
     * Check if requested of object id for editing existed.
     * @return mixed - false if item not found, child instance of VSEntity.
     */
    protected function _checkRequestId() {
        $id = intval($this->request->vs(2));
        if (empty($id)) {
            return false;
        }
        try {
            $item = $this->modelLabel->getItem($id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to($this->request->vs(0));
        }
        return $item;
    }
    public function postRemove(){
        $idLabel=intval($this->request->post('id_label'));
        $idCost=intval($this->request->post('id_cost'));
        try{
            $this->modelLabel->removeObjects($idLabel,'Cost',array($idCost));
            $response = array('result' => true, 'message' => 'Xoa thanh cong');
        }catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }
            VSJson::response($response);
    }
    public function postSearch(){
        $idStore  = $this->request->post('costs_stores_id');
        $store      = $this->modelStore->getItem($idStore);
        $searchStore=$this->modelLabel->getItemLabels('Store',$idStore);
        $listStore = $this->modelStore->getStoreUser();
        if(empty($searchStore)){
            $err[]=$this->lang->t('store_search_none', "Không tìm thấy cửa hàng theo yêu cầu");

            $this->view->renderWithFile('Cost/index', array(
                'err'=> $err,
                'listStore'=>$listStore
            ));
       
        }
        else{
            $this->view->renderWithFile('Cost/index',array(
                'listLabel'=>$searchStore,
                'listStore'=>$listStore,
                'store'=>$store,
                'search'=>1,
            ));
        }
    }
     public function postView(){
        $id = intval($this->request->vs(2));
        $label=$this->modelLabel->getItem($id);
        $idCosts=$this->modelLabel->getObjectIds('Cost',array($id ));
        $idStore=reset($this->modelLabel->getObjectIds('Store',array($id )));
         try {
                $store      = $this->modelStore->getItem($idStore);
                $costs=$this->model->getByIds($idCosts);
                $this->view->renderWithFile('Cost/view', array(
                'datacosts'       => $costs,
                'label'       => $label,
                'store'       => $store,
            ));
        } catch (VSException $e) {
            $error=$this->lang->t('store_search_none', "Không tìm thấy cửa hàng theo yêu cầu");
           $this->view->renderWithFile('Cost/view', array(
                'error'       => $error,
                ));
       
        }
    }
    public function info(){
        $filters   = array();
        $from = $this->request->get('from');
        $to = $this->request->get('to');
        $filters['store'] = $this->request->get('store');
        $filters['type'] = $this->request->get('costs_type');
        $type= $this->__type;
         $listStore = $this->modelStore->getAll();
        if(empty($from)){
            $dtNow=VSDateTime::create();
            $dtFrom=VSDateTime::createFromFormat('d/m/Y H:i:s', "01/".$dtNow->format('m/Y') . " 00:00:00");
            $filters['from']=$dtFrom->toDateTimeString();
        } else{
            $from  = VSDateTime::createFromFormat('d/m/Y H:i:s', $from . " 00:00:00");
            $filters['from'] = $from->toDateTimeString();
        }
        if(!empty($to)){
            $to  = VSDateTime::createFromFormat('d/m/Y H:i:s', $to . " 23:59:59");
            $filters['to'] = $to->toDateTimeString();
        }
        $costs=$this->model->getStatistics($filters);
        $this->view->renderWithFile('Cost/info', array(
                'type'       => $type,
                'listStore'       => $listStore,
                'costs'    =>$costs,
            ));
    }
}
