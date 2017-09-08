<?php
/**
 * Class VSPromotionModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__ . DS . "Trait" . DS . "VSModel.php";
require_once __DIR__ . DS . 'Type' . DS . 'VSLoader.php';

class VSPromotionModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'promotions';
    protected $_primaryKey  = 'promotions_id';
    protected $_fieldPrefix = 'promotions_';

    protected $_tableObject  = TABLE_PREFIX . 'promotions_objects';
    protected $_objectPrefix = 'promotions_objects_';

    protected $_tableCouponCode  = TABLE_PREFIX . 'promotion_coupon_codes';
    protected $_couponCodePrefix = 'promotion_coupon_codes_';

    protected $_tableLog  = TABLE_PREFIX . 'promotion_logs';
    protected $_logPrefix = 'promotion_logs_';

    protected $_promotions = array();

    private $__modelCouponCode = null;
    private $__modelQuantity   = null;

    public function __construct()
    {
        parent::__construct();
        $this->_entity           = VSEntity::getInstance()->load($this, 'VSPromotionEntity');
        $this->__modelCouponCode = VSModel::getInstance()->load($this, "CouponCode/");
        $this->__modelQuantity   = VSModel::getInstance()->load($this, "Quantity/");
    }

    public function countObject(VSPromotionEntity $promotion, $object = null)
    {
        $objectName = VSModule::parseModuleName($object);

        $count = $this->count(
            $this->_objectPrefix . "promotion_id=" . $promotion->getId() .
            " AND " . $this->_objectPrefix . "object_type=" . $this->doQuote($objectName)
            , $this->_tableObject);

        return $count;
    }

    /**
     * Get active coin promotion at specific time.
     * @param  string $timestamp
     * @return VSPromotionEntity - Coin promotion
     */
    public function getActiveCoinPromotionsByTime($timestamp = "")
    {
        $sql = 'SELECT * FROM ' . $this->_tableName .
        ' WHERE ' . $this->_fieldPrefix . 'start <= ' . $this->doQuote($timestamp) .
        ' AND ' . $this->_fieldPrefix . 'end >= ' . $this->doQuote($timestamp) .
        ' AND ' . $this->_fieldPrefix . 'status=1' .
        ' AND (' . $this->_fieldPrefix . 'type = ' . VSPromotionType::USE_COIN .
        ' OR ' . $this->_fieldPrefix . 'type = ' . VSPromotionType::EARN_COIN . ')' .
        ' ORDER BY ' . $this->_fieldPrefix . 'value DESC';
        $data = $this->query($sql);

        if (empty($data)) {
            return array();
        }

        $promotions = $this->parseEntities($data);

        // Load products for earning coin promotion
        $sqlProduct = 'SELECT * FROM ' . $this->_tableObject .
        ' WHERE ' . $this->_objectPrefix . 'promotion_id IN(' . VSString::implode(',', VSArray::keys($promotions)) . ')';
        $dataProduct = $this->query($sqlProduct);
        foreach ($dataProduct as $row) {
            $promotions[$row[$this->_objectPrefix . 'promotion_id']]->addObjectId('Product', $row[$this->_objectPrefix . 'object_id']);
        }

        return $promotions;
    }

    public function edit($promotionId = 0, $data = array())
    {
        $this->start();
        parent::setNoCommit();

        $promotion = parent::edit($promotionId, $data);
        // Add list of products for promotion
        if (!empty($data['product_ids'])) {
            $this->__addObjects($promotionId, 'Product', $data['product_ids']);
        }
        // Add discount product for promotion
        if (!empty($data['product_id_selected'])) {
            $this->__addDiscountProduct($promotionId, $data['product_id_selected']);
        }
        // Add product quantity for promotion
        if (!empty($data['product_quantity'])) {
            $this->__addProductQuantity($promotionId, $data['product_quantity']);
        }
        // Add list of users for promotion
        if (!empty($data['user_ids'])) {
            $this->__addObjects($promotionId, 'User', $data['user_ids']);
        }

        $promotion = $this->getItem($promotionId, true);
        if ($promotion->getType() == VSPromotionType::COUPON_CODE) {
            $couponCodeType = $promotion->typeEntity()->getType();
            if ($couponCodeType == VSPromotionCouponCodeType::MULTI_CODE || empty($couponCodeType)) {
                $data['coupon_code']['promotion_id'] = $promotionId;
                $data['coupon_code']['type']         = VSPromotionCouponCodeType::MULTI_CODE;

                for ($i = 0; $i < $data['coupon_code']['amount']; $i++) {
                    $data['coupon_code']['code'] = VSString::randomText(VSSetting::s('promotion_coupon_code_length', 6));

                    $this->__modelCouponCode->add($data['coupon_code']);
                }
            } else {
                $couponCode = $this->__modelCouponCode->getByPromotionId($promotionId);

                if ($couponCode instanceof VSPromotionCouponCodeEntity) {
                    $this->__modelCouponCode->edit($couponCode->getId(), $data);
                }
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
        $promotionId  = parent::add($data);

        // Add list of products for promotion
        if (!empty($data['product_ids'])) {
            $this->__addObjects($promotionId, 'Product', $data['product_ids']);
        }
        // Add discount product for promotion
        if (!empty($data['product_id_selected'])) {
            $this->__addDiscountProduct($promotionId, $data['product_id_selected']);
        }
        // Add product quantity for promotion
        if (!empty($data['product_quantity'])) {
            $this->__addProductQuantity($promotionId, $data['product_quantity']);
        }
        // Add list of users for promotion
        if (!empty($data['user_ids'])) {
            $this->__addObjects($promotionId, 'User', $data['user_ids']);
        }

        switch ($data['type']) {
            case VSPromotionType::COUPON_CODE:
                $data['coupon_code']['promotion_id'] = $promotionId;

                if ($data['coupon_code']['type'] != VSPromotionCouponCodeType::MULTI_CODE) {
                    $this->__modelCouponCode->add($data['coupon_code']);
                } else {
                    for ($i = 0; $i < $data['coupon_code']['amount']; $i++) {
                        $data['coupon_code']['code'] = VSString::randomText(VSSetting::s('promotion_coupon_code_length', 6));

                        $this->__modelCouponCode->add($data['coupon_code']);
                    }
                }

                break;
            case VSPromotionType::PRODUCT_GROUP:
            case VSPromotionType::QUANTITY:
                $data['quantity']['promotion_id'] = $promotionId;
                $this->__modelQuantity->add($data['quantity']);
        }

        $this->end();

        return $promotionId;
    }

    private function __addObjects($promotionId = 0, $object = null, $objectIds = array())
    {
        if (empty($object) || empty($objectIds)) {
            return;
        }

        if (empty($promotionId)) {
            throw new VSException(__METHOD__ . ' - Promotion id is empty');
        }

        $moduleName = VSModule::parseModuleName($object);

        $data = array(
            $this->_objectPrefix . 'promotion_id' => $promotionId,
            $this->_objectPrefix . 'object_type'  => $moduleName,
        );

        foreach ($objectIds as $id) {
            $data[$this->_objectPrefix . 'object_id'] = $id;
            $this->insert($data, $this->_tableObject);
        }
    }

    /**
     * Remove an object link to coupon code.
     * @param  integer $couponCodeId
     * @param  mixed  $object       - Instance of object to identify module name or string of module name.
     * @param  integer $objectId
     */
    public function removeObject($promotionId = 0, $object = null, $objectId = 0)
    {
        if (empty($promotionId) || empty($object)) {
            throw new VSException(__METHOD__ . " - Coupon code id or object is empty");
        }

        if (!is_object($object) && empty($objectId)) {
            throw new VSException(__METHOD__ . " - Object id is empty");
        }

        if (is_object($object) && empty($objectId)) {
            $objectId = $object->getId();
        }

        $objectName = VSModule::parseModuleName($object);
        $result     = $this->massDelete(array(
            $this->_objectPrefix . "object_type"  => $objectName,
            $this->_objectPrefix . "object_id"    => $objectId,
            $this->_objectPrefix . "promotion_id" => $promotionId,
        ), $this->_tableObject);

        if ($result === false) {
            throw new VSException(__METHOD__ . " - There was an error while deleting object");
        }
    }

    /**
     * Select discount product in list product that applied promotion
     * @param  integer $promotionId promotion id
     * @param  integer $productId   discount product id
     * @return void
     */
    private function __addDiscountProduct($promotionId = 0, $productId = 0)
    {
        if (empty($promotionId) || empty($productId)) {
            return;
        }

        $resultDelete = $this->massDelete(
            array(
                $this->_discountProductPrefix . 'promotion_id' => $promotionId,
            ),
            $this->_tableDiscountProduct
        );

        if ($result === false) {
            throw new VSException(__METHOD__ . " - There was an error while updating discount product for promotion");
        }

        $this->insert(
            array(
                $this->_discountProductPrefix . 'promotion_id' => $promotionId,
                $this->_discountProductPrefix . 'product_id'   => $productId,
            ),
            $this->_tableDiscountProduct
        );
    }

    /**
     * Add product quantity in list product that applied promotion
     * @param  integer $promotionId promotion id
     * @param  array   $quantityProduct quantity of products
     * @return void
     */
    private function __addProductQuantity($promotionId = 0, $quantityProduct = array())
    {
        if (empty($promotionId) || empty($quantityProduct)) {
            return;
        }

        $resultDelete = $this->massDelete(
            array(
                $this->_productQuantitiesPrefix . 'promotion_id' => $promotionId,
            ),
            $this->_tableProductQuantities
        );

        if ($result === false) {
            throw new VSException(__METHOD__ . " - There was an error while updating product quantity for promotion");
        }

        $data = array(
            $this->_productQuantitiesPrefix . 'promotion_id' => $promotionId,
        );

        foreach ($quantityProduct as $productId => $quantity) {
            $data[$this->_productQuantitiesPrefix . 'product_id'] = $productId;
            $data[$this->_productQuantitiesPrefix . 'quantity']   = $quantity;

            $this->insert($data, $this->_tableProductQuantities);
        }
    }

    public function getAll($filters = array())
    {
        $isSearch     = false;
        $sql          = "SELECT * FROM " . $this->_tableName . ' p ';
        $conditions   = array();
        $conditions[] = $this->_fieldPrefix . 'lang=' . $this->doQuote(VSLanguageBackend::getInstance()->getContentLanguage()->getCode());

        // Check keyword length
        if (isset($filters['title'])) {
            $cleanKeyword = VSString::unicodeAlphaNumeric($filters['title']);
            $noSpace      = VSString::replace($cleanKeyword, " ");
            if (strlen($noSpace) < 3) {
                throw new VSException(
                    'Từ khoá tìm kiếm phải có ít nhất 3 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt',
                    'search_keyword_length_error'
                );
            }

            $conditions[] = "(MATCH(p." . $this->_fieldPrefix . "title) AGAINST(" . $this->doQuote($cleanKeyword) . " IN NATURAL LANGUAGE MODE))";

            unset($filters['title']);
            $isSearch = true;
        }

        // Converting datetime input value
        $from = null;
        if (!empty($filters['from'])) {
            $from = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $filters['from'] . ' 00:00:00');
            unset($filters['from']);
        }
        $to = null;
        if (!empty($filters['to'])) {
            $to = VSDateTime::getDateTimeString(
                VSSetting::s('datetime_datetime_format', 'd/m/Y H:i:s'), $filters['to'] . ' 24:00:00');
            unset($filters['to']);
        }

        $timeConditions = array();
        // Build condition if user input from
        if (null !== $from) {
            $timeConditions[] = "(p." . $this->_fieldPrefix . "start>=" . $this->doQuote($from) .
            " OR p." . $this->_fieldPrefix . "end>=" . $this->doQuote($from) .
            " OR p." . $this->_fieldPrefix . "end='0000-00-00 00:00:00')";
        }
        // Build condition if user input to
        if (null !== $to) {
            $timeConditions[] = "p." . $this->_fieldPrefix . "start<=" . $this->doQuote($to);
        }

        // And if user input both
        if (null !== $from && null !== $to) {
            $timeConditions[] = "((p." . $this->_fieldPrefix . "start>=" . $this->doQuote($from) .
            " AND p." . $this->_fieldPrefix . "start<=" . $this->doQuote($to) .
            ") OR (p." . $this->_fieldPrefix . "start<=" . $this->doQuote($from) .
            " AND (p." . $this->_fieldPrefix . "end>=" . $this->doQuote($from) .
            " OR p." . $this->_fieldPrefix . "end='0000-00-00 00:00:00')))";
        }

        if (!empty($timeConditions)) {
            $conditions[] = "(" . VSString::implode(" AND ", $timeConditions) . ")";
        }

        /**
         * Coupon code conditions.
         */
        $hasCouponCodeJoin = false;
        if (!empty($filters['coupon_code'])) {
            $conditions[]      = "cc." . $this->_couponCodePrefix . "code LIKE " . $this->doQuote("%" . $filters['coupon_code'] . "%");
            $hasCouponCodeJoin = true;
            unset($filters['coupon_code']);
        }

        if (!empty($filters['coupon_code_type'])) {
            $conditions[]      = "cc." . $this->_couponCodePrefix . "type=" . $filters['coupon_code_type'];
            $hasCouponCodeJoin = true;
            unset($filters['coupon_code_type']);
        }

        $joinCouponCode = "";
        if (true === $hasCouponCodeJoin) {
            $joinCouponCode = "LEFT JOIN " . $this->_tableCouponCode . " cc " .
            "ON cc." . $this->_couponCodePrefix . "promotion_id=p." . $this->_primaryKey . " ";
        }

        /**
         * For sorting
         */
        $order = "";
        if ($isSearch === false) {
            // Default sorting
            $order = "ORDER BY " . $this->_primaryKey . " DESC";
            if (isset($filters['sort'])) {
                $filters['sort'] = VSArray::removeNull($filters['sort']);
            }

            if (!empty($filters['sort'])) {
                $order = "ORDER BY " . $this->_buildSortQuery($filters['sort']);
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

        foreach ($filters as $key => $value) {
            $conditions[] = $this->_fieldPrefix . $key . "=" . $value;
        }

        $sql .= $joinCouponCode . " WHERE " . VSString::implode(" AND ", $conditions) . " " . $order;
        // ddd($sql);
        $data       = $this->getPagingByCustomSQL($sql, $pageSize, $paging);
        $promotions = $this->parseEntities($data);

        return $promotions;
    }

    use VSPromotionModelTrait;
}
