<?php
/**
 * Class VSPromotionModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS.'Type'.DS.'VSLoader.php';

class VSPromotionModel extends VSModelBackend
{
    protected $_tableName  = TABLE_PREFIX . 'promotions';
    protected $_primaryKey = 'promotions_id';
    protected $_fieldPrefix    = 'promotions_';

    protected $_tableObject    = TABLE_PREFIX . 'promotions_objects';
    protected $_objectPrefix  = 'promotions_objects_';

    protected $_tableQuantity = TABLE_PREFIX.'promotions_quantities';
    protected $_quantityPrefix = 'promotions_quantities_';

    protected $_codeObjectTableName    = TABLE_PREFIX . 'codes_objects';
    protected $_codeObjectFieldPrefix  = 'codes_objects_';

    protected $_promotions = array();

    private $__modelCouponCode = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPromotionEntity');
        $this->__modelCouponCode = VSModel::getInstance()->load($this,"CouponCode/");
    }

    /**
     * Get active coin promotion at specific time.
     * @param  string $timestamp
     * @return VSPromotionEntity - Coin promotion
     */
    public function getActiveCoinPromotionsByTime($timestamp = "") {
        $sql = "SELECT * FROM ".$this->_tableName.
            " WHERE ".$this->_fieldPrefix."start <= ".$this->doQuote($timestamp).
            " AND ".$this->_fieldPrefix."end >= ".$this->doQuote($timestamp).
            " AND (".$this->_fieldPrefix."type = ".VSPromotionType::USE_COIN.
            " OR ".$this->_fieldPrefix."type = ".VSPromotionType::EARN_COIN.")".
            " ORDER BY ".$this->_fieldPrefix."value DESC";
        $data = $this->query($sql);

        if(empty($data)) return array();
        $promotions = $this->parseEntities($data);

        // Load products for earning coin promotion
        $sqlProduct = "SELECT * FROM ".$this->_tableObject.
           " WHERE ".$this->_objectPrefix."promotion_id IN(".VSString::implode(",", VSArray::keys($promotions)).")";
        $dataProduct = $this->query($sqlProduct);
        foreach($dataProduct as $row) {
            $promotions[$row[$this->_objectPrefix.'promotion_id']]->addObjectId('Product',$row[$this->_objectPrefix.'object_id']);
        }

        return $promotions;
    }

    public function getItem($id = 0, $reload = false) {
        $promotion = parent::getItem($id,$reload);
        if($promotion->getType()==VSPromotionType::COUPON_CODE) {
            $this->__modelCouponCode->getForPromotion($promotion);
        }

        return $promotion;
    }

    // public function getAll($filters = array())
    // {
    //     $elements = array();
    //
    //     /**
    //      * For sorting
    //      */
    //     $orderBy = "";
    //     $sc      = "";
    //     if (empty($filters['sort'])) {
    //         // Default sorting
    //         $elements['order'] = $this->_primaryKey.' DESC,'
    //         . $this->_fieldPrefix . 'updated_at DESC';
    //     } else {
    //         if ($this->_entity->hasField($filters['sort'])) {
    //             $orderBy = $this->_fieldPrefix . $filters['sort'];
    //         } else {
    //             $orderBy = $this->_primaryKey;
    //         }
    //
    //         $order = strtoupper(empty($filters['order']) ? ' ASC' : $filters['order']);
    //         if ($order == 'DESC') {
    //             $sc = ' DESC';
    //         }
    //
    //         $elements['order'] = $orderBy . $sc;
    //     }
    //
    //     $data     = $this->getPaging($elements);
    //
    //     $promotions = array();
    //     foreach ($data as $v) {
    //         $item                         = clone $this->_entity->init($v);
    //         $this->_items[$item->getId()] = $promotions[$item->getId()] = $item;
    //     }
    //     return $promotions;
    // }

    public function edit($promotionId = 0, $data = array()) {
        $this->start();
        parent::setNoCommit();

        $promotion = parent::edit($promotionId,$data);
        if($promotion->getType() == VSPromotionType::COUPON_CODE) {
            $couponCode = $this->__modelCouponCode->getByPromotionId($promotionId);

            if($couponCode instanceof VSPromotionCouponCodeEntity) {
                $this->__modelCouponCode->edit($couponCode->getId(),$data);
            }
        }

        $this->end();

        return $promotion;
    }

    /**
     * Overwrite add method of parent.
     * @param  array $data - Data to add.
     * @return integer - Promotion id.
     */
    public function add($data = array())
    {
        $this->start();
        parent::setNoCommit();
        $data['lang'] = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $promotionId = parent::add($data);
        $data['id'] = $promotionId;

        switch($data['type']) {
            case VSPromotionType::COUPON_CODE:
                $this->__modelCouponCode->add($data);
                break;
            case VSPromotionType::QUANTITY:
                $this->__addQuantity($promotionId,$data['promotion_quantity']);
            case VSPromotionType::EARN_COIN:
                $this->__addObjects($promotionId, 'Product', $data['product_ids']);
                break;
        }

        $this->end();

        return $promotionId;
    }

    private function __addQuantity($promotionId = 0, $quantity = 0) {
        if(empty($promotionId)) {
            throw new VSException(__METHOD__." - Promotion id is empty");
        }

        $data = array(
            $this->_quantityPrefix."promotion_id" => $promotionId,
            $this->_quantityPrefix."quantity" => intval($quantity),
        );

        $this->insert($data,$this->_tableQuantity);
    }

    private function __addObjects($promotionId = 0, $object = null, $objectIds = array()) {
        if(empty($object) || empty($objectIds)) {
            return;
        }

        if(empty($promotionId)) {
            throw new VSException(__METHOD__." - Promotion id is empty");
        }

        $moduleName = VSModule::parseModuleName($object);

        $data = array(
            $this->_objectPrefix."promotion_id" => $promotionId,
            $this->_objectPrefix."object_type" => $moduleName,
        );

        foreach($objectIds as $id) {
            $data[$this->_objectPrefix."object_id"] = $id;
            $this->insert($data,$this->_tableObject);
        }
    }

    public function getAll($filters = array())
    {
        $isSearch = false;
        $sql = "SELECT * FROM " . $this->_tableName;
        $conditions = array();
        $conditions[] = $this->_fieldPrefix . "lang=" . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        // Check keyword length
        if(isset($filters['title'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($title);
            $noSpace      = VSString::replace($cleanKeyword," ");
            if (strlen($noSpace) < 3) {
                throw new VSException(
                    'Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt',
                    'search_keyword_length_error'
                );
            }

            $conditions[] = "(MATCH(".$this->_fieldPrefix."title) AGAINST(".$this->doQuote($cleanKeyword)." IN NATURAL LANGUAGE MODE))";

            unset($filters['title']);
            $isSearch = true;
        }

        // Converting datetime input value
        $from = null;
        if (!empty($filters['from'])) {
            $from = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $filters['from'] . ' 00:00:00');
            unset($filters['from']);
        }
        $to = null;
        if (!empty($filters['to'])) {
            $to = VSDatetime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $filters['to'] . ' 24:00:00');
            unset($filters['to']);
        }

        $timeConditions = array();
        // Build condition if user input from
        if (null !== $from) {
            $timeConditions[] = "(".$this->_fieldPrefix."start>=".$this->doQuote($from).
                " OR ".$this->_fieldPrefix."end>=".$this->doQuote($from).
                " OR ".$this->_fieldPrefix."end='0000-00-00 00:00:00')";
        }
        // Build condition if user input to
        if (null !== $to) {
            $timeConditions[] = $this->_fieldPrefix."start<=".$this->doQuote($to);
        }

        // And if user input both
        if(null !== $from && null !== $to) {
            $timeConditions[] = "((".$this->_fieldPrefix."start>=".$this->doQuote($from).
                " AND ".$this->_fieldPrefix."start<=".$this->doQuote($to).
                ") OR (".$this->_fieldPrefix."start<=".$this->doQuote($from).
                " AND (".$this->_fieldPrefix."end>=".$this->doQuote($from).
                " OR ".$this->_fieldPrefix."end='0000-00-00 00:00:00')))";
        }

        if(!empty($timeConditions)) $conditions[] = "(".VSString::implode(" AND ",$timeConditions).")";

        /**
         * For sorting
         */
        $order = "";
        if ($isSearch === false) {
            // Default sorting
            $order = "ORDER BY " . $this->_primaryKey." DESC";
            if (isset($filters['sort'])) {
                $filters['sort'] = VSArray::removeNull($filters['sort']);
            }

            if (!empty($filters['sort'])) {
                $order = $this->_buildSortQuery($filters['sort']);
            }
        }
        unset($filters['sort']);
        unset($filters['order']);

        if (empty($filters['limit'])) {
            $pageSize = VSSetting::s(VSRequest::vs(0) . '_admin_default_pagesize', 15);
        } else {
            $pageSize = $filters['limit'];
        }
        unset($filters['limit']);

        $paging = false;
        if (!empty($filters['paging'])) {
            $paging = $filters['paging'];
        }
        unset($filters['paging']);

        foreach($filters as $key => $value) {
            $conditions[] = $this->_fieldPrefix.$key."=".$value;
        }

        $sql .= " WHERE ".VSString::implode(" AND ",$conditions)." ".$order;
        // ddd($sql);
        $data = $this->getPagingByCustomSQL($sql, $pageSize, $paging);
        $promotions = $this->parseEntities($data);

        return $promotions;
    }
}
