<?php
/**
 * Class VSProductEntity
 */

class VSProductEntity extends VSEntity
{
    private static $__instance     = null;
    private $__attributeItemIds    = null;
    private $__attributeValues     = null;
    private $__attributeItemValues = null;
    private $__bundleOptions = array();

    public function getBundleOptions() {
        return $this->__bundleOptions;
    }

    public function addBundleOptions($options = array()) {
        if($this->getType() != VSProductType::BUNDLE) {
            throw new VSException(__METHOD__." - Only bundle product can add bundle options");
        }

        // Don't add if options is not array
        if(!is_array($options)) return;

        $this->__bundleOptions += $options;
    }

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

    public function price() {
        return number_format(self::getPrice(),2);
    }

    public function quantity() {
        return number_format(self::getQuantity());
    }

    public function specialFrom() {
        return VSDatetime::parseOutputDate($this->getSpecialFrom());
    }

    public function specialTo() {
        return VSDatetime::parseOutputDate($this->getSpecialTo());
    }

    public function newTo() {
        return VSDatetime::parseOutputDate($this->getNewTo());
    }

    public function newFrom() {
        return VSDatetime::parseOutputDate($this->getNewFrom());
    }

    // Just alias of getHasWeight
    public function hasWeight() {
        return self::getHasWeight();
    }

    public function getTypeName() {
        $lang = VSLanguageBackend::getInstance();
        $type = self::getType();
        $typeName = $lang->t('product_type_'.$type,VSProductType::TYPE[self::getType()]);

        return $typeName;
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
