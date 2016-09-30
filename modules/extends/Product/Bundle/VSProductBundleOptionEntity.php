<?php
/**
 * Class VSProductBundleOptionEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductBundleOptionEntity extends VSEntity
{
    private static $__instance     = null;
    private $__optionItems = array();

    public function getDefaultItem() {
        return $this->__optionItems[$this->getDefaultId()];
    }

    public function getItems() {
        return $this->__optionItems;
    }

    public function addItem(VSProductBundleOptionItemEntity $item) {
        $this->__optionItems[$item->getId()] = $item;
    }

    public function addItems($items = array()) {
        // Don't add if items isn't array
        if(!is_array($items)) return;

        $this->__optionItems += $items;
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
}
