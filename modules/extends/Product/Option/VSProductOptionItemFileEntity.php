<?php
/**
 * Class VSProductOptionItemFileEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSProductOptionItemFileEntity extends VSProductOptionItemProperty {
    private $__allowedExtensions = '';
    private $__maxWidth = 0;
    private $__maxHeight = 0;

    private $__fieldPrefix = "product_option_items_file_";

    public function allowedExtensions() {
        return $this->__allowedExtensions;
    }

    public function setAllowedExtensions($extensions = "") {
        $this->__allowedExtensions = intval($extensions);
    }

    public function maxWidth() {
        return $this->__maxWidth;
    }

    public function setMaxWidth($max = 0) {
        $this->__maxWidth = intval($max);
    }

    public function maxHeight() {
        return $this->__maxHeight;
    }

    public function setMaxHeight($max = 0) {
        $this->__maxHeight= intval($max);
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

        $this->setAllowedExtensions($data[$this->__fieldPrefix.'allowed_extensions']);
        $this->setMaxWidth($data[$this->__fieldPrefix.'max_width']);
        $this->setMaxHeight($data[$this->__fieldPrefix.'max_height']);
    }
}
