<?php
/**
 * Class VSFridgeModel
 */

class VSFridgeModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'fridges';
    protected $_primaryKey = 'fridges_id';
    protected $_tableFridgeDetail = TABLE_PREFIX . 'fridges_details';
    protected $_fridges = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSFridgeEntity');
    }

    public function getAll() {
        $fridgesData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($fridgesData as $k => $v) {
            $fridgeItem = clone $this->_entity->init($v);
            $this->_fridges[$fridgeItem->getId()] = $fridgeItem;
        }

        return $this->_fridges;
    }

    public function getFridgeUser($type){

        $adminId = VSSession::get('admin_id');
        
        try{
            $modelAdmin = VSModel::getInstance()->load('VSAdminModel');
            $group = $modelAdmin->getAdmin($adminId)->Groups()->getTitle();
        }catch(VSException $e){
           $group = ''; 
        }
        
        $sql_clause_user = 1;
        if($adminId && $group != 'admin'){
            $sql_clause_user = 'fridges_admin_id=' . $adminId;
        }
       
        $sql =  'SELECT ' . $this->_tableName .'.* FROM ' . $this->_tableName 
                .' WHERE fridges_type =' . $type . ' AND ' . $sql_clause_user . ' ORDER BY fridges_created_at DESC';

        $query = $this->query($sql);
 
        $FridgeInfo = array();
        foreach ($query as $orderData) {
            $item                         = $this->parseEntity($orderData);
            $this->_items[$item->getId()] = $item;
            $FridgeInfo[$item->getId()]       = $item;
        }
        return $FridgeInfo;

    }

    public function getFridgeInfo($orderId){
        if(!is_numeric($orderId) || !isset($orderId) || empty($orderId)){
            return array();
        }

        $sql =  'SELECT ' . $this->_tableName .'.* FROM ' . $this->_tableName 
                .' WHERE ' . $this->_primaryKey .'=' . $orderId;
        $query = $this->query($sql);

        $FridgeInfo = array();
        foreach ($query as $orderData) {
            $item                         = $this->parseEntity($orderData);
            $this->_items[$item->getId()] = $item;
            $FridgeInfo[$item->getId()]       = $item;
        }
        return $FridgeInfo;
    }

    public function getFridgeType($fridges_type = 1 ,$filters = array()){

        $adminId = VSSession::get('admin_id');
        try{
            $modelAdmin = VSModel::getInstance()->load('VSAdminModel');
            $group = $modelAdmin->getAdmin($adminId)->Groups()->getTitle();
        }catch(VSException $e){
           $group = ''; 
        }
        $sql_clause_user = 1;
        if($adminId && $group != 'admin'){
            $sql_clause_user = 'fridges_admin_id=' . $adminId;
        }
        
        $sql = 'SELECT * FROM ' . $this->_tableName;
               
        $condition = array();
        $condition[] = $sql_clause_user;
        $condition[] = " AND fridges_type = $fridges_type";

        if(!empty($filters['date_from']))  {
            $condition[] = "AND fridges_created_at>=".$this->doQuote($filters['date_from']);
        }

        if(!empty($filters['date_to'])) {
            $condition[] = "AND fridges_created_at<=".$this->doQuote($filters['date_to']);
        }
        $sql .= " WHERE ".VSString::implode(" ",$condition);

        $sql .= " ORDER BY ".$this->_primaryKey." DESC";

        $query = $this->query($sql);
        if(!count($query)){
            return;
        }

        $list_id = "";
        foreach ($query as $arr) {
            $item = $this->parseEntity($arr);
            if($list_id ==""){
                $list_id = '(' . $item->getId();
            }else{
                $list_id .= "," . $item->getId();
            } 
        }
        $list_id .=')'; 

        $sql = 'SELECT fridges_details_id, fridges_details_fridge_id,fridges_details_product_id, SUM(fridges_details_quantity) AS quantity FROM ' . $this->_tableFridgeDetail;
        $sql .= " WHERE fridges_details_fridge_id IN ". $list_id;
        $sql .= " GROUP BY (fridges_details_product_id)";
        $query = $this->query($sql);

        return $query;
    }
}
