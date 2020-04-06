<?php
/**
 * Class VSFacebookOpenGraph
 * @category Library
 * @package Facebook
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Facebook 1.0
 */

class VSFacebookOpenGraph {
    private static $__instance = null;

    private $__appId = '';
    
    private $__URL = '';
    private $__type = '';
    private $__title = '';
    private $__description = '';
    private $__image = '';
    
    private $_priceAmount = 0;

    public function priceCurrency() {
        return VSLanguage::currentApp()->t('global_currency', 'VND');
    }

    public function priceAmount() {
        return number_format($this->__priceAmount, 2, '.', '');
    }

    public function setPriceAmount($amount = 0) {
        $this->__priceAmount = floatval($amount);
        return $this;
    }

    public function image() {
        return $this->__image;
    }

    public function setImage($imageURL = '') {
        $this->__image = $imageURL;
        return $this;
    }

    public function isEmptyDescription() {
        return empty($this->__description);
    }

    public function description() {
        return $this->__description;
    }

    public function setDescription($description = '') {
        $this->__description = $description;
        return $this;
    }

    public function isEmptyTitle() {
        return empty($this->__title);
    }

    public function title() {
        return $this->__title;
    }

    public function setTitle($title = '') {
        $this->__title = $title;
        return $this;
    }

    public function isEmptyURL() {
        return empty($this->__URL);
    }

    public function URL() {
        return $this->__URL;
    }

    public function setURL($URL = '') {
        $this->__URL = $URL;
        return $this;
    }

    public function appId() {
        return $this->__appId;
    }

    public function type() {
        if(empty($this->__type)) $this->__type = 'website';

        return $this->__type;
    }

    public function setType($type = 'website') {
        $this->__type = $type;
        return $this;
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

    public function __construct() {
        $this->__appId = VSSetting::s('facebook_app_id', '');
        $this->__image = VSSetting::s('facebook_open_graph_default_image', '');
    }
}
