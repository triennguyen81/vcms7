<?php
/**
 * Class VSReporteverydayModel
 */

class VSReporteverydayModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'reporteverydays';
    protected $_primaryKey = 'reporteverydays_id';
    protected $_fieldPrefix ='reporteverydays_';
    protected $_reporteverydays = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSReporteverydayEntity');
    }

    public function getAll() {
        $reporteverydaysData = $this->get(array(),array(),"LIMIT 0,10");
        foreach($reporteverydaysData as $k => $v) {
            $reporteverydayItem = clone $this->_entity->init($v);
            $this->_reporteverydays[$reporteverydayItem->getId()] = $reporteverydayItem;
        }
        
        return $this->_reporteverydays;
    }


    public function add($data = array()) {
        $this->start();
        parent::setNoCommit();
        $reporteverydayId = parent::add($data);

        // Add quanity to store product
        if($data['product'] && count($data['product'])){

            $modelReporteverydayDetail = VSModel::getInstance()->load($this, "ReporteverydayDetail");
            $modelReporteverydayDetail->addToItems($reporteverydayId, $data);
        }
        $this->end();
    }

    public function delete($id = 0){
        $this->start();
        parent::setNoCommit();
        parent::delete($id);
        $modelReporteverydayDetail = VSModel::getInstance()->load($this, "ReporteverydayDetail");
            $modelReporteverydayDetail->removeItem($id);
        $this->end();
    }
    // this is function get sales result veryday
    public function getSalesReportStore(){

        $adminId = VSSession::get('admin_id');
        try{
            $modelAdmin = VSModel::getInstance()->load('VSAdminModel');
            $group = $modelAdmin->getAdmin($adminId)->Groups()->getTitle();
        }catch(VSException $e){
           $group = ''; 
        }

        $sql_clause_store = 1;
        try{
            $modelStore = VSModel::getInstance()->load('Store');
            $store = $modelStore->getStoreUser();
            if(count($store)){
                $sql_clause_store = 'reporteverydays_stores_id IN (' . implode(',',array_keys($store)) . ')';
            }
        }catch(VSException $e){
           $sql_clause_store = 1; 
        }

        $sql =  'SELECT ' . $this->_tableName .'.* FROM ' . $this->_tableName 
                .' WHERE ' . $sql_clause_store . ' ORDER BY  reporteverydays_created_at DESC';

        $query = $this->getPagingByCustomSQL($sql);
 
        $SalesReport = array();
        foreach ($query as $reportData) {
            $item                         = $this->parseEntity($reportData);
            $this->_items[$item->getId()] = $item;
            $SalesReport[$item->getId()]       = $item;
        }
        return $SalesReport;
    }

    public function getCompanySales($filters = array()){

        $sql = 'SELECT SUM( reporteverydays_quantity) AS sales, SUM(reporteverydays_quantity_require ) AS sales_require   FROM ' . $this->_tableName;

        $condition = array();
        if(!empty($filters['from']))  {
            $condition[] = "reporteverydays_report_at >=".$this->doQuote($filters['from']);
        }

        if(!empty($filters['to'])) {
            $condition[] = "AND reporteverydays_report_at<=".$this->doQuote($filters['to']);
        }

        $sql .= " WHERE ".VSString::implode(" ",$condition);
        
        $query = $this->query($sql);
        return reset($query);
    }

    public function getBranchStoreSales($filters = array()){
        
        $sql = 'SELECT reporteverydays_id, reporteverydays_stores_id,  SUM( reporteverydays_quantity) AS reporteverydays_quantity, SUM(reporteverydays_quantity_require ) AS reporteverydays_quantity_require   FROM ' . $this->_tableName;

        $condition = array();
        if(!empty($filters['from']))  {
            $condition[] = "reporteverydays_report_at >=".$this->doQuote($filters['from']);
        }

        if(!empty($filters['to'])) {
            $condition[] = "AND reporteverydays_report_at<=".$this->doQuote($filters['to']);
        }

        $sql .= " WHERE ".VSString::implode(" ",$condition);  
        $sql .=" GROUP BY reporteverydays_stores_id";
        
        $query = $this->query($sql);

        $branchStoreSales = array();
        foreach ($query as $reportData) {
            $item                         = $this->parseEntity($reportData);
            $this->_items[$item->getId()] = $item;
            $branchStoreSales[$item->getId()]       = $item;
        }
        return $branchStoreSales;
    }

    public function getStatisticalSales($filters = array()){

        $sql = 'SELECT *  FROM ' . $this->_tableName;

        $condition = array();
        $clause_store = 1;
        if(!empty($filters['store']) && is_numeric($filters['store']) ){
            $clause_store ='reporteverydays_stores_id=' . $filters['store']; 
        }
        $condition[] = $clause_store;
        if(!empty($filters['from']))  {
            $condition[] = "AND reporteverydays_report_at >=".$this->doQuote($filters['from']);
        }

        if(!empty($filters['to'])) {
            $condition[] = "AND reporteverydays_report_at<=".$this->doQuote($filters['to']);
        }

        $sql .= " WHERE ".VSString::implode(" ",$condition);
        
        $query = $this->query($sql);

        $statisticalSales = array();
        foreach ($query as $reportData) {
            $item                         = $this->parseEntity($reportData);
            $this->_items[$item->getId()] = $item;
            $statisticalSales[$item->getId()]       = $item;
        }
        return $statisticalSales;
    }

    public function getManagerSales($filters = array(), &$total){
        $sqlQuery ="SELECT rd.reporteveryday_details_product_id, rd.reporteveryday_details_id, SUM(reporteveryday_details_quantity) AS reporteveryday_details_quantity, SUM(reporteveryday_details_quantity_require) AS reporteveryday_details_quantity_require, SUM(reporteveryday_details_quantity * reporteveryday_details_price) AS reporteveryday_details_price FROM vcms_reporteveryday_details AS rd INNER JOIN " . $this->_tableName . " AS r  ON rd.reporteveryday_details_reporteveryday_id = r." . $this->_primaryKey;

        $condition = array();
        if(!empty($filters['store'])){
            $condition[] = "r." . $this->_fieldPrefix . "stores_id IN (" . VSString::implode(",", $filters['store']) . ")"; 
        }

        if(!empty($filters['from'])){
            $condition[] = "r." . $this->_fieldPrefix ."report_at >='". $filters['from'] . "'";
        }

        if(!empty($filters['to'])){
            $condition[] = "r." . $this->_fieldPrefix ."report_at <='" . $filters['to']. "'";
        }

        $GroupBy = 'GROUP BY rd.reporteveryday_details_product_id';
        $OrderBy = 'ORDER BY r.reporteverydays_report_at DESC';
        $sqlQuery .= " WHERE " . VSString::implode(" AND ", $condition) . " " . $GroupBy . " " . $OrderBy;  

        $data = $this->Query($sqlQuery);

        $managerSales = array();
        $modelReporteverydayDetail = VSModel::getInstance()->load($this, 'ReporteverydayDetail');
        foreach ($data as $reportData) {
            $item                         = $modelReporteverydayDetail->parseEntity($reportData);
            $this->_items[$item->getId()] = $item;
            $total += $item->getPrice();
            $managerSales[$item->getId()]       = $item;
        }
        return $managerSales;
    }

    public function getSalesByStores($filters = array()){
        $sqlQuery ="SELECT r.reporteverydays_stores_id AS stores_id, SUM(rd.reporteveryday_details_quantity) AS quantity, SUM(rd.reporteveryday_details_quantity_require) AS quantity_require, SUM(rd.reporteveryday_details_quantity * rd.reporteveryday_details_price) AS sale, SUM(rd.reporteveryday_details_quantity_require * rd.reporteveryday_details_price) AS sale_require FROM " . $this->_tableName . " AS r INNER JOIN vcms_reporteveryday_details AS rd ON rd.reporteveryday_details_reporteveryday_id = r." . $this->_primaryKey;

        $condition = array();
        if(!empty($filters['storeid'])){
            $condition[] = "r." . $this->_fieldPrefix . "stores_id IN (" . VSString::implode(",", $filters['storeid']) . ")"; 
        }

        if(!empty($filters['from'])){
            $condition[] = "r." . $this->_fieldPrefix ."report_at >='". $filters['from'] . "'";
        }

        if(!empty($filters['to'])){
            $condition[] = "r." . $this->_fieldPrefix ."report_at <='" . $filters['to']. "'";
        }

        $GroupBy = 'GROUP BY r.reporteverydays_stores_id';
        $sqlQuery .= " WHERE " . VSString::implode(" AND ", $condition) . " " . $GroupBy . " " . $OrderBy;  

        $data = $this->Query($sqlQuery);
        $saleStore = array();
        foreach ($data as $row) {
            $saleStore[$row['stores_id']]       = $row;
        }
        return $saleStore;
    }
}
