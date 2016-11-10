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
    protected $_objectTableName    = TABLE_PREFIX . 'promotions_objects';
    protected $_objectFieldPrefix  = 'promotions_objects_';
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

    public function getItem($id = 0, $reload = false) {
        $promotion = parent::getItem($id,$reload);
        if($promotion->getType()==VSPromotionType::COUPON_CODE) {
            $this->__modelCouponCode->loadForPromotion($promotion);
        }

        return $promotion;
    }

    public function getAll()
    {
        $elements = array();

        $elements['order'] = $this->_fieldPrefix . 'created_at DESC';

        $data     = $this->getPaging($elements);

        $promotions = array();
        foreach ($data as $v) {
            $item                         = clone $this->_entity->init($v);
            $this->_items[$item->getId()] = $promotions[$item->getId()] = $item;
        }
        return $promotions;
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
        $promotionId = parent::add($data);
        $data[$this->_primaryKey] = $promotionId;

        if($data[$this->_fieldPrefix.'type'] == VSPromotionType::COUPON_CODE) {
            $this->__modelCouponCode->add($data);
        }

        $this->end();

        return $promotionId;
    }

    public function edit($id = 0, $data = array())
    {
        // Proccess start time
        $datetime = $data[$this->_fieldPrefix . 'start_date'] . " " . $data[$this->_fieldPrefix.'start_time'] . ":00";
        $data[$this->_fieldPrefix . 'start_day'] = date("Y-m-d H:i:s",strtotime(str_replace("/", "-", $datetime)));
        // Proccess end time
        $datetime = $data[$this->_fieldPrefix . 'end_date'] . " " . $data[$this->_fieldPrefix.'end_time'] . ":00";
        $data[$this->_fieldPrefix . 'end_day'] = date("Y-m-d H:i:s",strtotime(str_replace("/", "-", $datetime)));

        $itemId = parent::edit($id,$data);

        return $itemId;
    }
    //###########  Add  promotion_object
    public function addObjects($object, $itemId, $listObject = array())
    {
        if (empty($object) || empty($itemId)) {
            VSDebug::logError('Add product object error: object or itemId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);
        $itemId     = intval($itemId);

        // Beginning transaction
        $this->start();

        // First deleting current relationship
        $deleteSql = 'DELETE FROM `' . $this->_objectTableName . '` WHERE ' .
        $this->_objectFieldPrefix . 'object_type = ? AND ' . $this->_objectFieldPrefix . 'promotion_id= ?';

        $result = $this->query($deleteSql, array($moduleName, $itemId));
        if ($result === false) {
            $this->back();
            VSDebug::logError('Add product object: delete current relationship error. SQL: ' . $deleteSql);
            return;
        }

        if (!empty($listObject)) {
            // Start building mass insert query
            $data = array(
                $this->_objectFieldPrefix . 'object_type' => $moduleName,
                $this->_objectFieldPrefix . 'promotion_id'     => $itemId,
            );
            $arrValues = $arrBind = array();
            foreach ($listObject as $objId) {
                $data[$this->_objectFieldPrefix . 'object_id'] = intval($objId);

                $arrValues = array_merge(array_values($data), $arrValues);
                $arrBind[] = '(?,?,?)';
            }

            $insertSql = 'INSERT INTO `' . $this->_objectTableName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($listObject, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }
    //######### Add codes_objects------------------
    public function addCodesObjects($object, $codeId, $objId)
    {
        if (empty($object) || empty($codeId) || empty($objId)) {
            VSDebug::logError('Add product object error: object or itemId is empty.');
            return;
        }

        // Identify class name
        if (is_object($object)) {
            $className = get_class($object);
        } else {
            $className = $object;
        }

        $moduleName = VSModule::parse($className);

        // Beginning transaction
        $this->start();

        if (!empty($object)) {
            // Start building mass insert query
            $data = array(
                $this->_codeObjectFieldPrefix . 'object_type' => $moduleName,
                $this->_codeObjectFieldPrefix . 'object_id'     => $objId,
                $this->_codeObjectFieldPrefix . 'code_id'     => $codeId,
            );
            $arrValues = $arrBind = array();
            $arrValues = array_merge(array_values($data), $arrValues);
            $arrBind[] = '(?,?,?)';

            $insertSql = 'INSERT INTO `' . $this->__codeObjectTableName . '` ' .
            '(' . VSDatabase::getColumnString('', array_keys($data)) . ')' .
            ' VALUES ' . implode(',', $arrBind);
            // ddd($listObject, $data, $arrValues, $arrBind, $insertSql);
            $result = $this->query($insertSql, $arrValues);
            if ($result === false) {
                $this->back();
                VSDebug::logError('Add product object: insert into sql error. SQL: ' . $insertSql);
                return;
            }
        }

        $this->end();

        return true;
    }
}
