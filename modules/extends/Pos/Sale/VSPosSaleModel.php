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

require_once __DIR__.DS.'VSPosSaleStatistic'.PHP_EXT;

class VSPosSaleModel extends VSModelERP {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'pos_sales';
     protected $_primaryKey     = 'pos_sales_id';
     protected $_fieldPrefix    = 'pos_sales_';

     protected $_tableOrder = TABLE_PREFIX.'orders';
     protected $_prefixOrder = 'orders_';

     protected $_tableOrderProduct = TABLE_PREFIX.'orders_products';
     protected $_prefixOrderProduct = 'orders_products_';

     protected $_tableTarget = TABLE_PREFIX.'pos_targets';
     protected $_prefixTarget = 'pos_targets_';

     public $modelOrder = null;

     public function getByTarget(VSPosTargetEntity $target, VSDateTimeRange $dateRange = null) {
         $sql = 'SELECT ps.'.$this->_fieldPrefix.'date AS \'date\',
                SUM(op.'.$this->_prefixOrderProduct.'quantity) AS quantity,
                SUM(op.'.$this->_prefixOrderProduct.'total) AS total
            FROM '.$this->_tableName.' ps
            LEFT JOIN '.$this->_tableOrder.' o
                ON o.'.$this->_prefixOrder.'id = ps.'.$this->_fieldPrefix.'order_id
            LEFT JOIN '.$this->_tableOrderProduct.' op
                ON op.'.$this->_prefixOrderProduct.'order_id = ps.'.$this->_fieldPrefix.'order_id
            WHERE op.'.$this->_prefixOrderProduct.'product_id = '.$target->getProductId().'
            AND ps.'.$this->_fieldPrefix.'pos_id = '.$target->getPosId().'
            AND (ps.'.$this->_fieldPrefix.'date
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d')).'
                AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d')).')
            GROUP BY ps.'.$this->_fieldPrefix.'date
            ORDER BY ps.'.$this->_fieldPrefix.'date';
         $data = $this->query($sql);

         $saleDetails = array();
         foreach($data as $row) {
             $saleDetails[] = new VSPosSaleDetail($row);
         }

         return $saleDetails;
     }

     public function getStatisticByPosTargets(VSPosEntity $pos, $targets = array(), VSDateTimeRange $dateRange = null) {
         $conditions = array();
         $conditions[] = 'ps.'.$this->_fieldPrefix.'pos_id = '.$pos->getId();
         if(null === $dateRange) {
             $conditions[] = 'ps.'.$this->_fieldPrefix.'date = CURDATE()';
         }
         else {
             $conditions[] = 'ps.'.$this->_fieldPrefix.'date
                BETWEEN '.$this->doQuote($dateRange->getStartDate()->format('Y-m-d')).'
                AND '.$this->doQuote($dateRange->getEndDate()->format('Y-m-d'));
         }

         $sql = 'SELECT SUM(op.'.$this->_prefixOrderProduct.'quantity) AS quantity,
            SUM(op.'.$this->_prefixOrderProduct.'price) as total,
            t.'.$this->_prefixTarget.'id AS target_id FROM '.$this->_tableName.' ps
            LEFT JOIN '.$this->_tableOrder.' o
                ON o.'.$this->_prefixOrder.'id = ps.'.$this->_fieldPrefix.'order_id
            LEFT JOIN '.$this->_tableOrderProduct.' op
                ON op.'.$this->_prefixOrderProduct.'order_id = o.'.$this->_prefixOrder.'id
            LEFT JOIN '.$this->_tableTarget.' t
                ON t.'.$this->_prefixTarget.'product_id = op.'.$this->_prefixOrderProduct.'product_id
                AND t.'.$this->_prefixTarget.'pos_id = '.$pos->getId().'
            WHERE '.VSString::implode(' AND ', $conditions).'
            AND t.'.$this->_prefixTarget.'id IS NOT NULL
            ORDER BY o.'.$this->_prefixOrder.'created_at';
         $data = $this->query($sql);

         $statistic = new VSPosSaleStatistic();
         $statistic->addTargets($targets);

         $sales = array();
         foreach($data as $row) {
             if(empty($row['quantity'])) continue;

             $posSale = new VSPosSale($row);
             $statistic->addSale($posSale);
         }

         return $statistic;
     }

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

         $this->modelOrder = VSModel::getInstance()->load('Order');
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
