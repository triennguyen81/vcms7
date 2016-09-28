<?php
/**
 * Class VSProductOptionItemSelectEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductOptionItemSelectEntity extends VSProductOptionItemProperty {
    private $__title = "";
    private $__fieldPrefix = "product_option_items_select_";

    public function title() {
        return $this->__title;
    }

    public function setTitle($title = "") {
        $this->__title = intval($title);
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

    public function __construct($data = array())
    {
        parent::__construct($data[$this->__fieldPrefix.'item_id']);
        $this->setTitle($data[$this->__fieldPrefix.'title']);
    }
}
