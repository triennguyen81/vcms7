<?php
/**
 * Class VSPromotionCouponCodeModel
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionCouponCodeModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'promotion_coupon_codes';
    protected $_primaryKey  = 'promotion_coupon_codes_id';
    protected $_fieldPrefix = 'promotion_coupon_codes_';

    protected $_tableObject  = TABLE_PREFIX . 'promotion_coupon_codes_objects';
    protected $_objectPrefix = 'promotion_coupon_codes_objects_';

    protected $_tableProduct  = TABLE_PREFIX . 'products';
    protected $_productPrefix = 'products_';

    protected $_tableUser  = TABLE_PREFIX . 'users';
    protected $_userPrefix = 'users_';

    protected $_tableLimit  = TABLE_PREFIX . 'promotion_coupon_code_limit';
    protected $_limitPrefix = 'promotion_coupon_code_limit_';

    protected $_tableLogs  = TABLE_PREFIX . 'promotion_coupon_code_logs';
    protected $_logsPrefix = 'promotion_coupon_code_logs_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function editLimit($couponCodeId = 0, $limit = 0)
    {
        if (empty($couponCodeId)) {
            throw new VSException(__METHOD__ . " - Coupon code id is empty");
        }

        $result = $this->update(array(
            $this->_limitPrefix . 'limit' => $limit,
        ), array(
            $this->_limitPrefix . 'code_id' => $couponCodeId,
        ), '', $this->_tableLimit);

        if ($result === false) {
            throw new VSException(__METHOD__ . " - Error while updating limit for public coupon code");
        }

        if ($result != 0) {
            return;
        }

        $result = $this->insert(array(
            $this->_limitPrefix . 'code_id' => $couponCodeId,
            $this->_limitPrefix . 'limit'   => $limit,
        ), $this->_tableLimit);

        if ($result === false) {
            throw new VSException(__METHOD__ . " - Error while updating limit for public coupon code");
        }
    }

    /**
     * Just overwrite method of VSModel::getItem().
     * @param  integer $itemId
     * @param  boolean $reload
     * @return VSPromotionCouponCodeEntity
     */
    public function getItem($itemId = 0, $reload = false)
    {
        $item = parent::getItem($itemId, $reload);

        $data = $this->get(array(), array(
            $this->_limitPrefix . 'code_id' => $item->getId(),
        ), '', $this->_tableLimit);

        if (empty($data)) {
            return $item;
        }

        $limitData = current($data);
        $item->setLimit($limitData[$this->_limitPrefix . 'limit']);
        $item->setUsedQuantity($limitData[$this->_limitPrefix . 'used_quantity']);

        return $item;
    }

    /**
     * Load coupon code to list of promotions.
     * @param  array  $promotions
     * @return array - List or loaded coupon codes.
     */
    public function getForPromotions($promotions = array())
    {
        $promotionIds = array();
        foreach ($promotions as $promotion) {
            if (!$promotion instanceof VSPromotionEntity
                || $promotion->getType() != VSPromotionType::COUPON_CODE) {
                continue;
            }

            $promotionIds[] = $promotion->getId();
        }

        if (empty($promotionIds)) {
            return;
        }

        $sql = "SELECT * FROM " . $this->_tableName .
        " WHERE " . $this->_fieldPrefix . "promotion_id IN (" . VSString::implode(",", $promotionIds) . ")";
        $data = $this->query($sql);

        $couponCodes = array();
        foreach ($data as $row) {
            $couponCode = $this->parseEntity($row);
            $promotions[$couponCode->getPromotionId()]->setTypeEntity($couponCode);
            $couponCodes[$couponCode->getId()] = $couponCode;
        }

        return $couponCodes;
    }

    public function getByPromotion(VSPromotionEntity $promotion)
    {
        if ($promotion->getType() != VSPromotionType::COUPON_CODE) {
            return;
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix . "promotion_id" => $promotion->getId(),
        ));

        $couponCode = $this->parseEntity(current($data));
        if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            return $couponCode;
        }

        // Getting limit
        $data = $this->get(array(), array(
            $this->_limitPrefix . 'code_id' => $couponCode->getId(),
        ), '', $this->_tableLimit);

        if (empty($data)) {
            return $couponCode;
        }

        $limitData = current($data);
        $couponCode->setLimit($limitData[$this->_limitPrefix . 'limit']);

        return $couponCode;
    }

    /**
     * Get coupon code by promotion id.
     * @param  integer $promotionId
     * @param  boolean if false then return just one copondoe, otherwise return all
     * @return VSPromotionCouponCodeEntity
     */
    public function getByPromotionId($promotionId = 0, $returnAll = false)
    {
        if (!is_numeric($promotionId)) {
            return false;
        }

        $data = $this->get(array(), array(
            $this->_fieldPrefix . 'promotion_id' => intval($promotionId),
        ));

        if (empty($data)) {
            return false;
        }

        if ($returnAll) {
            $list = array();
            foreach ($data as $row) {
                $item = $this->parseEntity($row);

                $this->_items[$item->getId()] = $list[$item->getId()] = $item;
            }

            return $list;
        }

        return $this->parseEntity(current($data));
    }

    /**
     * Override method of parent. This method just add users and products.
     * @param  integer $id   - Coupon code id.
     * @param  array   $data - Data to edit.
     * @return VSPromotionCouponCodeEntity
     */
    public function edit($id = 0, $data = array())
    {
        if (empty($data)) {
            return;
        }

        if (empty($id)) {
            throw new VSException(__METHOD__ . " - Id is empty to edit coupon code");
        }

        // Add linked products
        if (!empty($data['product_ids'])) {
            $this->addObjects($id, 'Product', $data['product_ids']);
        }
        // Add linked users if coupon code type is once
        if ($data['coupon_code_type'] == VSPromotionCouponCodeType::PRIVATE_CODE
            || !empty($data['user_ids'])) {
            $this->addObjects($id, 'User', $data['user_ids']);
        }

        return $this->getItem($id);
    }

    /**
     * Add coupon code data.
     */
    public function add($data = array())
    {
        if (empty($data)) {
            return;
        }

        if (empty($data['promotion_id'])) {
            throw new VSException(__METHOD__ . " - Promotion id is empty to add coupon code");
        }

        // $data['code'] = VSString::toUpper($data['code']);

        $codeId = parent::add($data);
        // Add limit for coupon code
        $this->addLimit($codeId, $data);

        return $codeId;
    }

    /**
     * Add limit for public coupon code.
     * @param  integer $codeId - Id of coupon code.
     * @param  array   $data   - Posted form data.
     */
    public function addLimit($codeId = 0, $data = array())
    {
        if (VSSetting::s('promotion_coupon_code_public_limit_quantity', 0) == 0 || empty($codeId)
            || $data['type'] == VSPromotionCouponCodeType::PRIVATE_CODE) {
            return;
        }

        $limit = abs(intval($data['limit']));
        if ($limit < 1) {
            return;
        }

        $data = array(
            $this->_limitPrefix . 'code_id' => $codeId,
            $this->_limitPrefix . 'limit'   => $limit,
        );

        $this->insert($data, $this->_tableLimit);
    }

    /**
     * Add object for coupon code
     * @param  integer         $codeId       id of coupon code
     * @param  string|object   $object       object type
     * @param  array           $objectIds    array of list object id
     * @return void
     */
    // public function addObjects($codeId = 0, $object = '', $objectIds = array())
    // {
    //     if (empty($object)) {
    //         throw new VSException(__METHOD__ . " - Object is empty");
    //     }
    //
    //     if (empty($codeId)) {
    //         throw new VSException(__METHOD__ . " - Coupon code id is empty");
    //     }
    //
    //     $moduleName = VSModule::parseModuleName($object);
    //
    //     // delete linked object
    //     $this->massDelete(array(
    //         $this->_objectPrefix . 'code_id'     => $codeId,
    //         $this->_objectPrefix . 'object_type' => $moduleName,
    //     ), $this->_tableObject);
    //
    //     $data = array(
    //         $this->_objectPrefix . 'code_id'     => $codeId,
    //         $this->_objectPrefix . 'object_type' => $moduleName,
    //     );
    //
    //     foreach ($objectIds as $id) {
    //         if (!empty($id)) {
    //             $data[$this->_objectPrefix . 'object_id'] = $id;
    //             $this->insert($data, $this->_tableObject);
    //         }
    //     }
    // }

    public function getObjectIds($codeId = 0, $object = '')
    {
        if (empty($object)) {
            return array();
        }

        if (empty($codeId)) {
            return array();
        }

        $moduleName = VSModule::parseModuleName($object);

        if (is_array($codeId)) {
            $sql = 'SELECT * FROM ' . $this->_tableObject . ' ' .
            'WHERE ' . $this->_objectPrefix . 'code_id IN (' . implode(',', $codeId) . ') ' .
            'AND ' . $this->_objectPrefix . 'object_type =' . $this->doQuote($moduleName);
            $data = $this->query($sql);
        } else {
            $data = $this->get(array(),
                array(
                    $this->_objectPrefix . 'code_id'     => $codeId,
                    $this->_objectPrefix . 'object_type' => $moduleName,
                ),
                '', $this->_tableObject
            );
        }

        $list = array();

        foreach ($data as $v) {
            $list[] = $v[$this->_objectPrefix . 'object_id'];
        }

        return $list;
    }

    public function getAll($promotionId = 0)
    {
        $sql = 'SELECT cc.*,li.' . $this->_limitPrefix . 'limit FROM ' . $this->_tableName . ' cc ' .
        'LEFT JOIN ' . $this->_tableLimit . ' li ' .
        'ON cc.' . $this->_primaryKey . '=li.' . $this->_limitPrefix . 'code_id ';

        if (!empty($promotionId)) {
            $sql .= 'WHERE cc.' . $this->_fieldPrefix . 'promotion_id=' . intval($promotionId) . ' ';
        }

        $sql .= 'ORDER BY ' . $this->_primaryKey . ' DESC';
        $data  = $this->query($sql);
        $codes = array();

        foreach ($data as $v) {
            $item = clone $this->_entity->init($v);
            $item->setLimit($v[$this->_limitPrefix . 'limit']);
            $codes[$item->getId()] = $this->_items[$item->getId()] = $item;
        }

        if (!empty($codes)) {
            $codeIds = VSArray::keys($codes);

            // Get objects linked to coupon code
            // $sql = 'SELECT * FROM ' . $this->_tableObject . ' ' .
            // 'WHERE ' . $this->_objectPrefix . 'code_id IN (' . implode(',', $codeIds) . ')';

            // $dataObject = $this->query($sql);
            // $listObject = array();
            //
            // foreach ($dataObject as $v) {
            //     $listObject[$v[$this->_objectPrefix . 'code_id']][$v[$this->_objectPrefix . 'object_type']][] = $v[$this->_objectPrefix . 'object_id'];
            // }

            // Get orders linked to coupon code
            $orderModel = VSModel::load('Order');
            $sql        = 'SELECT ' .
            $this->_logsPrefix . 'code_id,' . $this->_logsPrefix . 'order_id ' .
            'FROM ' . $this->_tableLogs . ' ' .
            'WHERE ' . $this->_logsPrefix . 'code_id IN (' . implode(',', $codeIds) . ')';
            $dataLogs = $this->query($sql);
            $listLogs = array();

            foreach ($dataLogs as $v) {
                $listLogs[$v[$this->_logsPrefix . 'code_id']][] = $v[$this->_logsPrefix . 'order_id'];
            }

            // Assign all to array Coupon code entity
            foreach ($codes as $id => $value) {
                // assign objects to array Coupon code entity
                if (isset($listObject[$id]) && is_array($listObject[$id])) {
                    $value->setObjects($listObject[$id]);
                }

                // assign orders to array Coupon code entity
                if (isset($listLogs[$id]) && is_array($listLogs[$id])) {
                    $value->setOrders($orderModel->getByIds($listLogs[$id]));
                }
            }
        }

        return $codes;
    }

    /**
     * Check exist code
     * @param  string $code   code need check
     * @param  string $except except this code
     * @return int         amount codes existing
     */
    /*public function checkExistCode($code = '', $except = '')
{
if (empty($code)) {
return 0;
}

$where = $this->_fieldPrefix . "code = " . $this->doQuote($code);

if (!empty($except)) {
$where .= ' AND ' . $this->_fieldPrefix . "code <> " . $this->doQuote($except);
}

return $this->count($where);
}*/
}
