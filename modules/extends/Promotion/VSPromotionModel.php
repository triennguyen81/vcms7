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

    protected $_codeObjectTableName    = TABLE_PREFIX . 'codes_objects';
    protected $_codeObjectFieldPrefix  = 'codes_objects_';

    protected $_promotions = array();

    private $__modelCouponCode = null;
    private $__modelQuantity = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSPromotionEntity');
        $this->__modelCouponCode = VSModel::getInstance()->load($this,"CouponCode/");
        $this->__modelQuantity = VSModel::getInstance()->load($this,"Quantity/");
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

    /**
     * Load products for a promotion
     * @param  VSPromotionCouponCodeEntity $couponCode
     */
    public function loadUsers(VSPromotionEntity $promotion) {
        $userPrefix = 'users_';
        $sql = "SELECT u.* FROM ".TABLE_PREFIX."users u ".
            "LEFT JOIN ".$this->_tableObject." cco ".
            "ON u.".$userPrefix."id=cco.".$this->_objectPrefix."object_id ".
            "WHERE cco.".$this->_objectPrefix."promotion_id=? ".
            "AND cco.".$this->_objectPrefix."object_type=? ".
            "ORDER BY u.".$userPrefix."first_name,u.".$userPrefix."last_name";

        $data = $this->query($sql,array($promotion->getId(),'User'));

        $modelUser = VSModel::getInstance()->load("User");
        foreach($data as $row) {
            $user = $modelUser->parseEntity($row);
            $promotion->addUser($user);
        }
    }

    /**
     * Load products for a coupon code.
     * @param  VSPromotionCouponCodeEntity $couponCode
     */
    public function loadProducts(VSPromotionEntity $promotion) {
        $productPrefix = "products_";
        $sql = "SELECT p.* FROM ".TABLE_PREFIX."products p ".
            "LEFT JOIN ".$this->_tableObject." cco ".
            "ON p.".$productPrefix."id=cco.".$this->_objectPrefix."object_id ".
            "WHERE cco.".$this->_objectPrefix."promotion_id=? ".
            "AND cco.".$this->_objectPrefix."object_type=?";

        $data = $this->query($sql,array($promotion->getId(),'Product'));

        $modelProduct = VSModel::getInstance()->load("Product");
        foreach($data as $row) {
            $product = $modelProduct->parseEntity($row);
            $promotion->addProduct($product);
        }
    }

    /**
     * Get promotion by id.
     * @param  integer $id
     * @param  boolean $reload [description]
     * @return VSPromotionEntity
     */
    public function getItem($id = 0, $reload = false) {
        $promotion = parent::getItem($id,$reload);

        $typeEntity = $this->getTypeEntity($promotion);
        if(false !== $typeEntity) $promotion->setTypeEntity($typeEntity);

        if($promotion->getType() == VSPromotionType::COUPON_CODE
        && $promotion->typeEntity()->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            $this->loadUsers($promotion);
        }

        $this->loadProducts($promotion);

        return $promotion;
    }

    public function getTypeEntity(VSPromotionEntity $promotion) {
        switch($promotion->getType()) {
            case VSPromotionType::COUPON_CODE:
                $typeEntity = $this->__modelCouponCode->getByPromotion($promotion);
                break;

            case VSPromotionType::QUANTITY:
                $typeEntity = $this->__modelQuantity->getByPromotion($promotion);
                break;
        }

        if(!$typeEntity instanceof VSPromotionTypeEntity) return false;

        return $typeEntity;
    }

    public function edit($promotionId = 0, $data = array()) {
        $this->start();
        parent::setNoCommit();

        $promotion = parent::edit($promotionId, $data);
        // Add list of products for promotion
        if(!empty($data['product_ids'])) {
            $this->__addObjects($promotionId, 'Product', $data['product_ids']);
        }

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

        // Add list of products for promotion
        if(!empty($data['product_ids'])) {
            $this->__addObjects($promotionId, 'Product', $data['product_ids']);
        }
        // Add list of users for promotion
        if(!empty($data['user_ids'])) {
            $this->__addObjects($promotionId, 'User', $data['user_ids']);
        }

        switch($data['type']) {
            case VSPromotionType::COUPON_CODE:
                $data['coupon_code']['promotion_id'] = $promotionId;
                $this->__modelCouponCode->add($data['coupon_code']);
                break;
            case VSPromotionType::QUANTITY:
                $data['quantity']['promotion_id'] = $promotionId;
                $this->__modelQuantity->add($data['quantity']);
        }

        $this->end();

        return $promotionId;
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

    /**
     * Remove an object link to coupon code.
     * @param  integer $couponCodeId
     * @param  mixed  $object       - Instance of object to identify module name or string of module name.
     * @param  integer $objectId
     */
    public function removeObject($promotionId = 0, $object = null, $objectId = 0) {
        if(empty($promotionId) || empty($object)) {
            throw new VSException(__METHOD__." - Coupon code id or object is empty");
        }

        if(!is_object($object) && empty($objectId)) {
            throw new VSException(__METHOD__." - Object id is empty");
        }

        if(is_object($object) && empty($objectId)) $objectId = $object->getId();

        $objectName = VSModule::parseModuleName($object);
        $result = $this->massDelete(array(
            $this->_objectPrefix."object_type" => $objectName,
            $this->_objectPrefix."object_id" => $objectId,
            $this->_objectPrefix."promotion_id" => $promotionId
        ),$this->_tableObject);

        if($result === false) {
            throw new VSException(__METHOD__." - There was an error while deleting object");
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
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['title']);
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
