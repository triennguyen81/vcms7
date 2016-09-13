<?php
/**
 * Class VSProductEntity
 */

class VSProductEntity extends VSEntity
{
    private static $__instance     = null;
    private $__labelIds            = array();
    private $__labels              = array();
    private $__attributeItemIds    = null;
    private $__attributeValues     = null;
    private $__attributeItemValues = null;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {

    }

    public function isInLabel($id)
    {
        if (in_array($id, $this->__labelIds)) {
            return true;
        }

        return false;
    }

    public function addLabels($labels = array())
    {
        if (!is_array($labels)) {
            return;
        }

        $this->__labels   = array_merge($labels, $this->__labels);
        $this->__labelIds = array_merge(array_keys($labels), $this->__labelIds);
    }

    public function getSalesPrice()
    {
        if ($this->getDiscountPrice() > 0) {
            return $this->getDiscountPrice();
        }

        return $this->getPrice();
    }

    public function getBasePrice()
    {
        if ($this->getDiscountPrice() > 0) {
            return $this->getPrice();
        }

        return '';
    }

    public function getPercentSaleoff()
    {
        if ($this->getDiscountPrice() > 0 && $this->getPrice() > $this->getDiscountPrice()) {
            return round((($this->getPrice() - $this->getDiscountPrice()) / $this->getPrice()) * 100) . '%';
        }

        return '';
    }

    public function getDate()
    {
        $arr = explode(" ", $this->getCreatedAt());
        return !empty($arr[0]) ? $arr[0] : '';
    }

    public function getAttributeItemIds()
    {
        if (!is_null($this->__attributeItemIds)) {
            return $this->__attributeItemIds;
        }

        $attributeModel     = VSModel::getInstance()->load('Attribute');
        $attributeItemModel = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        return $this->__attributeItemIds = $attributeItemModel->getIdsByObject($this, $this->getId());
    }

    public function getAttributeValues()
    {
        if (!is_null($this->__attributeValues)) {
            return $this->__attributeValues;
        }

        $attributeModel = VSModel::getInstance()->load('Attribute');

        return $this->__attributeValues = $attributeModel->getValuesByObject($this, $this->getId());
    }

    public function getAttributeItemValues()
    {
        if (!is_null($this->__attributeItemValues)) {
            return $this->__attributeItemValues;
        }

        $attributeModel     = VSModel::getInstance()->load('Attribute');
        $attributeItemModel = VSModel::getInstance()->load($attributeModel, 'AttributeItem');

        return $this->__attributeItemValues = $attributeItemModel->getValuesByObject($this, $this->getId());
    }
}
