<?php
/**
 * Class VSPosTargetModel
 * @category Module
 * @package Pos
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Pos 1.0
 */

class VSPosTargetModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'pos_targets';
    protected $_primaryKey     = 'pos_targets_id';
    protected $_fieldPrefix    = 'pos_targets_';

    protected $_tableTargetWeekdays  = TABLE_PREFIX . 'pos_target_weekdays';
    protected $_prefixTargetWeekdays = 'pos_target_weekdays_';

    public $modelTargetWeekdays = null;
    public $modelTargetDay      = null;
    public $modelTargetPrice    = null;
    public $modelProduct        = null;

    public $admin = null;

    /**
     * Update product data like title and sku to target product.
     * @param  VSProductEntity $product
     * @param  array           $data
     * @return boolean
     */
    public function updateProduct(VSProductEntity $product, $data = array()) {
        if(empty($data)) return true;

        $sql = 'UPDATE '.$this->_tableName.' SET
            '.$this->_fieldPrefix.'product_title = ?,
            '.$this->_fieldPrefix.'product_sku = ?
            WHERE '.$this->_fieldPrefix.'product_id = ?';

        $result = $this->query($sql, array($data['title'], $data['sku'], $product->getId()));

        if(false === $result) {
            throw new VSException('Có lỗi xảy ra trong quá trình cập nhật sản phẩm', 'pos_target_product_update_error');
        }

        true;
    }

    /**
     * Check if there is any product is in targets by specified product id.
     * @param  integer  $productId
     * @return boolean
     */
    public function hasProduct(VSProductEntity $product)
    {
        return $this->count(
            $this->_fieldPrefix . 'product_id = ' . $product->getId()
        ) > 0;
    }

    public function addToPos(VSPosEntity $pos, $data = array())
    {
        $targetDayProductIds = VSArray::shift($data['target_days']);
        $creatorId           = $this->_getCreatorId();

        $targetIds = array();
        foreach ($targetDayProductIds as $key => $productId) {
            if (empty($productId)) {
                continue;
            }

            $product    = $this->modelProduct->getItem($productId);
            $dataTarget = array(
                'creator_id'    => $creatorId,
                'pos_id'        => $pos->getId(),
                'product_id'    => $product->getId(),
                'product_title' => $product->getTitle(),
                'product_sku'   => $product->getSku(),
            );

            $targetId                     = $this->add($dataTarget);
            $targetIds[$product->getId()] = $targetId;

            $this->modelTargetPrice->add(array(
                'target_id' => $targetId,
                'price'     => $product->getPrice(),
            ));

            foreach ($data['target_days'] as $date => $quantities) {
                if (empty($quantities[$key])) {
                    continue;
                }

                $dataTargetDay = array(
                    'creator_id' => $creatorId,
                    'target_id'  => $targetId,
                    'date'       => $date,
                    'quantity'   => $quantities[$key],
                );

                $this->modelTargetDay->add($dataTargetDay);
            }
        }

        $targetWeekdayProductIds = VSArray::shift($data['target_weekdays']);
        $dataWeekdays            = $data['target_weekdays'];
        foreach ($targetWeekdayProductIds as $key => $productId) {
            if (empty($productId)) {
                continue;
            }

            if (!isset($targetIds[$productId])) {
                $product    = $this->modelProduct->getItem($productId);
                $dataTarget = array(
                    'creator_id'    => $creatorId,
                    'pos_id'        => $pos->getId(),
                    'product_id'    => $product->getId(),
                    'product_title' => $product->getTitle(),
                    'product_sku'   => $product->getSku(),
                );
                $targetId = $this->add($dataTarget);

                $this->modelTargetPrice->add(array(
                    'target_id' => $targetId,
                    'price'     => $product->getPrice(),
                ));
            } else {
                $targetId = $targetIds[$productId];
            }

            $dataTargetWeekDays = array(
                'target_id' => $targetId,
                'monday'    => $dataWeekdays[1][$key],
                'tuesday'   => $dataWeekdays[2][$key],
                'wednesday' => $dataWeekdays[3][$key],
                'thursday'  => $dataWeekdays[4][$key],
                'friday'    => $dataWeekdays[5][$key],
                'saturday'  => $dataWeekdays[6][$key],
                'sunday'    => $dataWeekdays[7][$key],
            );

            $this->modelTargetWeekdays->add($dataTargetWeekDays);
        }
    }

    public function getAllGroupByProducts($filters = array())
    {
        $conditions = [];
        if(!$this->admin->hasPermission('pos/owner')) {
            $modelPos = VSModel::load('Pos');
            $posIds = $modelPos->getIdsByUser($this->admin);
            $conditions[] = 't.'.$this->_fieldPrefix.'pos_id IN ('.VSString::implode(',',$posIds).')';
        }

        $sql = 'SELECT t.*, SUM(tw.' . $this->_prefixTargetWeekdays . 'monday) AS ' . $this->_prefixTargetWeekdays . 'monday,
                 SUM(tw.' . $this->_prefixTargetWeekdays . 'tuesday) AS ' . $this->_prefixTargetWeekdays . 'tuesday,
                 SUM(tw.' . $this->_prefixTargetWeekdays . 'wednesday) AS ' . $this->_prefixTargetWeekdays . 'wednesday,
                 SUM(tw.' . $this->_prefixTargetWeekdays . 'thursday) AS ' . $this->_prefixTargetWeekdays . 'thursday,
                 SUM(tw.' . $this->_prefixTargetWeekdays . 'friday) AS ' . $this->_prefixTargetWeekdays . 'friday,
                 SUM(tw.' . $this->_prefixTargetWeekdays . 'saturday) AS ' . $this->_prefixTargetWeekdays . 'saturday,
                 SUM(tw.' . $this->_prefixTargetWeekdays . 'sunday) AS ' . $this->_prefixTargetWeekdays . 'sunday
             FROM ' . $this->_tableTargetWeekdays . ' tw
             LEFT JOIN ' . $this->_tableName . ' t
                ON t.' . $this->_fieldPrefix . 'id = tw.' . $this->_prefixTargetWeekdays . 'target_id';

        if(!empty($conditions)) $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
        $sql .= ' GROUP BY t.' . $this->_fieldPrefix . 'product_id
            ORDER BY t.' . $this->_fieldPrefix . 'product_title';

        $data = $this->query($sql);

        $targets    = array();
        $productIds = array();
        foreach ($data as $row) {
            $target         = $this->parseEntity($row);
            $weekdaysTarget = $this->modelTargetWeekdays->parseEntity($row);
            $target->setWeekdaysTarget($weekdaysTarget);

            $targets[$target->getId()] = $target;
            $productIds[]              = $target->getProductId();
        }

        if (!empty($filters['load_product']) && $filters['load_product'] === true) {
            $products = $this->modelProduct->getByIds($productIds);
            foreach ($targets as $target) {
                if(empty($target->getProductId())) continue;
                $target->setProduct($products[$target->getProductId()]);
            }
        }

        return $targets;
    }

    public function getAll($filters = array())
    {
        $sql = 'SELECT * FROM '.$this->_tableName;

        $conditions = [];
        if (isset($filters['status'])) {
            $status = 0;
            if (true === $filters['status']) {
                $status = 1;
            }

            $conditions[] = $this->_fieldPrefix.'status = '.$status;
        }

        if(!$this->admin->hasPermission('pos/owner')) {
            $modelPos = VSModel::load('Pos');
            $posIds = $modelPos->getIdsByUser($this->admin);
            $conditions[] = $this->_fieldPrefix.'pos_id IN ('.VSString::implode(',',$posIds).')';
        }

        $sql .= ' WHERE '.VSString::implode(' AND ', $conditions);
        if (!empty($filters['group_by'])) {
            $sql .= ' GROUP BY ' . VSString::implode(',', $filters['group_by'], $this->_fieldPrefix . '%s');
        }

        $data = $this->getPagingByCustomSQL($sql, null, false);

        $targets    = array();
        $productIds = array();
        foreach ($data as $row) {
            $target                    = $this->parseEntity($row);
            $targets[$target->getId()] = $target;
            $productIds[]              = $target->getProductId();
        }

        if (!empty($filters['load_product']) && $filters['load_product'] === true) {
            $products = $this->modelProduct->getByIds($productIds);
            foreach ($targets as $target) {
                $target->setProduct($products[$target->getProductId()]);
            }
        }

        $this->modelTargetWeekdays->loadByTargets($targets);

        return $targets;
    }

    public function getItem($targetId = 0, $reload = false)
    {
        $target = parent::getItem($targetId, $reload);

        $product = $this->modelProduct->getItem($target->getProductId());
        $target->setProduct($product);
        $this->modelTargetWeekdays->loadByTarget($target);

        return $target;
    }

    public function loadTargetDays($targets = array(), VSDateTimeRange $dateRange = null)
    {
        if (empty($targets) || null === $dateRange) {
            return array();
        }

        $dayTargets = $this->modelTargetDay->loadByTargets($targets, $dateRange);

        return $dayTargets;
    }

    /**
     * Get target by pos.
     * @param  VSPosEntity $pos
     * @return VSPosTargetEntity
     */
    public function loadByPos(VSPosEntity $pos, $loadProduct = false)
    {
        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'pos_id' => $pos->getId(),
        ));

        $targets    = array();
        $productIds = array();
        foreach ($data as $row) {
            $target                    = $this->parseEntity($row);
            $targets[$target->getId()] = $target;
            $productIds[]              = $target->getProductId();
        }

        if (false !== $loadProduct) {
            $products = $this->modelProduct->getByIds($productIds);
            foreach ($targets as $target) {
                $target->setProduct($products[$target->getProductId()]);
            }
        }

        $this->modelTargetWeekdays->loadByTargets($targets);

        return $targets;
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
        $this->_entity             = VSEntity::getInstance()->load($this);
        $this->modelTargetWeekdays = VSModel::load($this, 'TargetWeekdays');
        $this->modelTargetDay      = VSModel::load($this, 'TargetDay');
        $this->modelTargetPrice    = VSModel::load($this, 'TargetPrice');
        $this->modelProduct        = VSModel::load('Product');
        $this->admin = VSAdmin::getAuthenticated();
    }
}
