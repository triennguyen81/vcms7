<?php
/**
 * Class VSPurchaseModel
 */

class VSPurchaseProposeModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'purchases_proposes';
    protected $_primaryKey = 'purchases_proposes_id';
    protected $_fieldPrefix = 'purchases_proposes_';
    protected $_purchases_proposes = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPurchaseProposeEntity');
    }

    public function getTotalProposes($store = array()){

        $sql_clause_store = 1;
        if(count($store)){
                $sql_clause_store = 'purchases_proposes_stores_id IN (' . implode(',',array_keys($store)) . ')';
        }
        $sqlQuery = "SELECT SUM(`purchases_proposes_quantity`) AS purchases_proposes_quantity, purchases_proposes_stores_id, purchases_proposes_date_at, purchases_proposes_id  FROM vcms_purchases_proposes WHERE $sql_clause_store GROUP BY YEAR(`purchases_proposes_date_at`), MONTH(`purchases_proposes_date_at`), DATE(`purchases_proposes_date_at`), purchases_proposes_stores_id  ORDER BY purchases_proposes_date_at DESC";
        $data = $this->getPagingByCustomSQL($sqlQuery);
        $PurchaseProposes = array();
        foreach ($data as $proposesData) {
            $item    = $this->parseEntity($proposesData);
            $this->_items[$item->getId()] = $item;
            $PurchaseProposes[$item->getId()]       = $item;
        }
        return $PurchaseProposes;
    }

    public function getProposesByProduct($filters = array()){

        $sqlQuery = "SELECT  p.purchases_proposes_id, p.purchases_proposes_product_id, SUM(purchases_proposes_quantity) AS purchases_proposes_quantity FROM " . $this->_tableName . " p ";

        $condition   = array();

        if(!empty($filters['store'])){
            $condition[] = "p." . $this->_fieldPrefix . "stores_id IN (" . VSString::implode(",", $filters['store']) . ")";  
        }
        
        if(!empty($filters['from'])){
            $condition[] = "p." . $this->_fieldPrefix ."date_at >='". $filters['from'] . "'";
        }

        if(!empty($filters['to'])){
            $condition[] = "p." . $this->_fieldPrefix ."date_at <='" . $filters['to']. "'";
        }
        $GroupBy = 'GROUP BY purchases_proposes_product_id, purchases_proposes_stores_id';
        $orderBy = 'ORDER BY purchases_proposes_date_at DESC';
        $sqlQuery .= " WHERE " . VSString::implode(" AND ", $condition) . " " . $GroupBy . " " . $order;

        $data = $this->Query($sqlQuery);
        $purchaseProposesDetail = array();
        foreach ($data as $proposesData) {
            $item    = $this->parseEntity($proposesData);
            $this->_items[$item->getId()] = $item;
            $purchaseProposesDetail[$item->getId()]       = $item;
        }
        return $purchaseProposesDetail;
    }
}
