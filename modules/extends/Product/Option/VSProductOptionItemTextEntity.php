<?php
/**
 * Class VSProductOptionItemTextEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSProductOptionItemTextEntity extends VSProductOptionItemProperty {
    private $__maxCharacters = 0;
    private $__fieldPrefix = "product_option_items_text_";

    public function maxCharacters() {
        return $this->__maxCharacters;
    }

    public function setMaxCharacters($maxChar = 0) {
        $this->__maxCharacters = intval($maxChar);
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
        $this->setMaxCharacters($data[$this->__fieldPrefix.'max_characters']);
    }
}
