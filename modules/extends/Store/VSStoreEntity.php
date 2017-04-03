<?php
/**
 * Class VSStoreEntity
 */

class VSStoreEntity extends VSEntity {
	protected $_product = array();

    public function __construct()  {
    }

    public function addProduct($product = array()){
    	$this->_product = $product;
    }

    public function getProduct(){
    	return $this->_product;
    }
}
