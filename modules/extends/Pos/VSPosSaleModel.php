<?php
/**
 * Class VSPosSaleModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Pos 1.0
 */

class VSPosSaleModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'pos_sales';
     protected $_primaryKey     = 'pos_sales_id';
     protected $_fieldPrefix    = 'pos_sales_';

     /**
      * Add sale to POS.
      * @param  VSPosEntity $pos
      * @param  array       $data
      * @return VSOrderEntity
      */
     public function addToPos(VSPosEntity $pos, $data = array()) {
         // First build order items
         $count = 0;
         $orderTotal = 0;
         $dataProducts = array();
         $modelProduct = VSModel::getInstance()->load('Product');
         foreach($data['product_ids'] as $key => $productId) {
             $quantity = $data['quantities'][$key];
             if(empty($productId) || empty($quantity)) continue;

             try {
                $product = $modelProduct->getItem($productId);
             }
             catch(VSException $e) {
                 // Notify errors
                 VSAlert::setErrors($e->message());
                 continue;
             }

             $productTotal = $product->getPrice()*$quantity;
             $dataProduct = array(
                 'product_id' => $product->getId(),
                 'title' => $product->getTitle(),
                 'sku' => $product->getSku(),
                 'description' => $product->getDescription(),
                 'price' => $product->getPrice(),
                 'sell_price' => $product->getPrice(),
                 'quantity' => $quantity,
                 'total' => $productTotal
             );

             $dataProducts[] = $dataProduct;
             $orderTotal += $productTotal;
             $count++;
         }

         if($count === 0) {
             throw new VSException('Bạn chưa nhập sản phẩm nào để ghi nhận bán hàng','pos_sale_product_empty');
         }

         $dataOrder = array(
             'code' => VSSetting::s('order_code_prefix', 'VSO'),
             'name' => $pos->getTitle(),
             'phone' => $pos->getPhone(),
             'email' => $pos->getEmail(),
             'address' => $pos->getAddress(),
             'note' => $data['note'],
             'billing_name' => $pos->getTitle(),
             'billing_phone' => $pos->getPhone(),
             'billing_email' => $pos->getEmail(),
             'billing_address' => $pos->getAddress(),
             'receiver_name' => $pos->getTitle(),
             'receiver_phone' => $pos->getPhone(),
             'receiver_email' => $pos->getEmail(),
             'receiver_address' => $pos->getAddress(),
             'total' => $orderTotal,
             'items' => $dataProducts
         );

         $modelOrder = VSModel::getInstance()->load('Order');
         $orderId = $modelOrder->add($dataOrder);

         $this->add(array(
             'pos_id' => $pos->getId(),
             'user_id' => $this->_getCreatorId(),
             'order_id' => $orderId,
             'date' => $this->parseInputDate($data['date'])->format('Y-m-d')
         ));

         $order = $modelOrder->getItem($orderId);

         // Add accounting
         if(VSModule::checkInstall('Accounting')) {
             $modelPos = VSModel::getInstance()->load('Pos');
             // In case default account of this POS not existed yet
             $accounting = $modelPos->getDefaultAccounting($pos->getId());
             $modelAccounting = VSModel::getInstance()->load('Accounting');
             // Add transaction
             // Get date from order
             $stringTime = $order->getCreatedAt();
             $date = VSDateTime::createFromFormat('Y-m-d H:i:s', $stringTime);
             $stringDate = $date->format($language->t('datetime_format_input_date','d/m/Y'));

             $language = VSLanguageBackend::getInstance();
             $description = sprintf($language->t(
                 'accounting_add_transaction_by_order_description',
                 'Bán hàng theo đơn hàng số %s'), $order->getCode()
             );

             $dataTransaction = array(
                 'category' => $pos->saleTransactionCategory()->getId(),
                 'date' => $stringDate,
                 'description' => $description,
                 'transaction_type' => VSAccountingTransactionType::DEPOSIT,
                 'amount' => $order->getTotal(),
                 'receipt' => array(
                    'code' => $order->getCode(),
                    'date' => $stringDate,
                    'object_type' => 'Order',
                    'object_id' => $order->getId()
                 )
             );

             $modelAccounting->addTransaction($accounting, $dataTransaction);
         }

         return $order;
     }

     /**
      * Get instance of object for Singleton.
      * @return $__instance - Instance of object.
      */
     public static function getInstance()
     {
         if (null === self::$__instance) {
             self::$__instance = new self();
         }

         return self::$__instance;
     }

     /**
      * Class constructor. A model need to load an enity.
      */
     public function __construct()
     {
         parent::__construct();
         $this->_entity = VSEntity::getInstance()->load($this);
     }

     public function getAll($active = false)
     {
        //  $elements = array();
        //  $where    = array($this->_fieldPrefix . '' => );
        //  if ($active) {
        //      $where = array_merge($where, array($this->_fieldPrefix . 'status' => 1));
        //  }
        //  $elements['where'] = $where;
        //  $elements['pagesize'] = ;
         //
        //  $data     = $this->getPaging($elements);
        //  $items = array();
        //  foreach ($data as $k => $v) {
        //      $item                     = clone $this->_entity->init($v);
        //      $items[$item->getId()] = $item;
        //  }
         //
        //  $this->_items = array_merge($items, $this->_items);
         //
        //  return $items;
     }
}
