<?php
/**
 * Class VSProductEntity
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSProductEntity extends VSEntity
{
    private static $__instance = null;

    private $__promotions = [];

    private $__businesses = [];

    private $__articles = [];

    private $__tierPrices = [];

    private $__userGroupPrices = [];
    /**
     * Store custom attributes and theirs values
     * @var [ key => value ]
     */
    private $__attributes = [];

    private $__configurableAtrributeGroup = null;
    /**
     * Attributes of configurable product.
     * @var array - List of VSAttributeEntity.
     */
    private $__configurableAttributes = [];
    /**
     * List of configurable products.
     * @var array - List of VSProductEntity
     */
    private $__configurableProducts = [];

    /**
     * Attribute group that product belong to.
     * @var VSAttributeGroupEntity
     */
    private $__attributeGroup  = null;
    private $__bundleOptions   = [];
    private $__options         = [];
    private $__relatedProducts = [];
    private $__lowestPrice     = 1000000000000;
    private $__highestPrice    = 0;

    private $__sellPrice          = null;
    private $__hasDiscountedPrice = null;

    /**
     * View object.
     * @var VSArticleViewEntity
     */
    private $__tracking = null;
    private $__unit     = null;

    protected $_wishList = false;
    protected $_like     = false;

    private $__review = null;

    public function review() {
        return $this->__review;
    }

    public function setReview(VSReview $review) {
        $this->__review = $review;

        return $this;
    }

    public function getPromotions($type = 0) {
        if(!$this->hasPromotion($type)) return null;

        return $this->__promotions[$type];
    }

    public function hasPromotion($type = 0) {
        return !empty($this->__promotions[$type]);
    }

    public function addPromotion(VSPromotionEntity $promotion) {
        $this->__promotions[$promotion->getType()][] = $promotion;

        return $this;
    }

    public function businesses()
    {
        return $this->__businesses;
    }

    public function addBusinesses($businesses = [])
    {
        $this->__businesses += $businesses;

        return $this;
    }

    public function unit()
    {
        return $this->__unit;
    }

    public function setUnit(VSEntity $unit)
    {
        $this->__unit = $unit;
    }

    public function tracking()
    {
        return $this->__tracking;
    }

    public function setTracking(VSEntity $tracking)
    {
        $this->__tracking = $tracking;
    }

    public function isConfigurable()
    {
        return $this->getType() == VSProductType::CONFIGURABLE;
    }

    public function addArticle(VSArticleEntity $article)
    {
        $this->__articles[$article->getId()] = $article;
    }

    public function articles()
    {
        return $this->__articles;
    }

    public function addArticles($articles = [])
    {
        $this->__articles = $articles;
    }

    public function tierPrices()
    {
        return $this->__tierPrices;
    }

    public function addTierPrices($prices = [])
    {
        $this->__tierPrices = $prices;
    }

    public function userGroupPrice()
    {
        return current($this->__userGroupPrices);
    }

    public function addUserGroupPrice(VSEntity $price)
    {
        $this->__userGroupPrices[$price->getId()] = $price;
    }

    public function addUserGroupPrices($prices = [])
    {
        $this->__userGroupPrices = $prices;
    }

    public function attributeGroup()
    {
        return $this->__attributeGroup;
    }

    public function setAttributeGroup(VSAttributeGroupEntity $group)
    {
        $this->__attributeGroup = $group;
    }

    public function hasDiscountedPrice($quantity = 1)
    {
        if (true === $this->__hasDiscountedPrice) {
            return $this->__hasDiscountedPrice;
        }

        $this->__hasDiscountedPrice = true;
        if ($this->hasSpecialPriceNow()) {
            return true;
        }

        if (!empty($this->userGroupPrice())) {
            $userGroupPrice = $this->userGroupPrice();
            if ($userGroupPrice->getPrice() > 0) {
                return true;
            }
        }

        if ($this->__tierPrices && $quantity) {
            foreach ($this->__tierPrices as $price) {
                if ($quantity >= $price->getQuantity()) {
                    return true;
                }
            }
        }

        return $this->__hasDiscountedPrice = false;
    }
    /**
     * Product sell price. Auto identify sell price from original or special price.
     * @return string - Price string as decimal type from database.
     */
    public function sellPrice($quantity = 1)
    {
        if (null !== $this->__sellPrice) {
            return $this->__sellPrice;
        }

        if ($this->hasSpecialPriceNow()) {
            $this->__sellPrice = $this->getSpecialPrice();
            return $this->__sellPrice;
        }

        if (!empty($this->userGroupPrice())) {
            $userGroupPrice = $this->userGroupPrice();
            if ($userGroupPrice->getPrice() > 0) {
                $this->__sellPrice = $userGroupPrice->getPrice();
                return $this->__sellPrice;
            }
        }

        $this->__sellPrice = $this->getPrice();
        if ($this->__tierPrices && $quantity) {
            $tierPrice = null;
            foreach ($this->__tierPrices as $price) {
                if ($quantity >= $price->getQuantity()) {
                    $tierPrice = $price->getPrice();
                }
            }

            if(null !== $tierPrice) {
                $this->__sellPrice = $tierPrice;
                return $this->__sellPrice;
            }
        }

        return $this->__sellPrice;
    }

    public function highestPrice()
    {
        return $this->__highestPrice;
    }

    public function lowestPrice()
    {
        return $this->__lowestPrice;
    }

    public function setLowestPrice($price = 0)
    {
        $this->__lowestPrice = $price;
    }

    public function setHighestPrice($price = 0)
    {
        $this->__highestPrice = $price;
    }

    public function getRelatedProducts()
    {
        return $this->__relatedProducts;
    }

    public function addRelatedProduct(VSProductEntity $product)
    {
        $this->__relatedProducts[$product->getId()] = $product;
    }

    public function addRelatedProducts($products = [])
    {
        // Don't add if options is not array
        if (!is_array($products) || empty($products)) {
            return;
        }

        $this->__relatedProducts += $products;
    }

    public function attributes()
    {
        return $this->__attributes;
    }

    public function attribute($key = '')
    {
        if (empty($key) || !isset($this->__attributes[$key])) {
            return null;
        }

        return $this->__attributes[$key];
    }

    public function addAttribute(VSAttribute $attribute)
    {
        $this->__attributes[$attribute->key()] = $attribute;
    }

    public function addAttributeItem($key = '', $item)
    {
        $this->__attributes[$key][$item->getId()] = $item;
    }

    public function configurableProducts()
    {
        return $this->__configurableProducts;
    }
    public function addConfigurableProducts($products = [])
    {
        $this->__configurableProducts = $products;
    }

    public function configurableAttributeGroup() {
        return $this->__configurableAtrributeGroup;
    }
    
    public function setConfigurableAttributeGroup(VSAttributeGroupEntity $group) {
        $this->__configurableAtrributeGroup = $group;
        return $this;
    }

    /**
     * Retrieve configurable attributes of an configurable product.
     * @return array - List of VSAttributeEntity.
     */
    public function configurableAttributes()
    {
        return $this->__configurableAttributes;
    }
    /**
     * Add configurable attributes of an configurable product.
     * @param  array $attributes
     */
    public function addConfigurableAttributes($attributes = [])
    {
        $this->__configurableAttributes = $attributes;
    }

    public function addAttributes($attributes = [])
    {
        $this->__attributes = $attributes;
    }

    public function options()
    {
        if ($this->getType() == VSProductType::GROUPED) {
            return;
        }
        return $this->__options;
    }

    public function addOptions($options = [])
    {
        if ($this->getType() == VSProductType::GROUPED) {
            throw new VSException(__METHOD__ . ' - Grouped product can\'t add options');
        }

        // Don't add if options is not array
        if (!is_array($options) || empty($options)) {
            return;
        }

        $this->__options += $options;
    }

    /**
     * Get a bundle option by specific key.
     * @param  string $key - Key to get bundle option.
     * @return VSProductBundleOptionEntity
     */
    public function getBundleOption($key = '')
    {
        if ($this->getType() != VSProductType::BUNDLE
            || empty($key)) {
            return;
        }

        foreach ($this->__bundleOptions as $option) {
            if ($option->getKey() == $key) {
                return $option;
            }
        }
    }

    public function getBundleOptions()
    {
        if ($this->getType() != VSProductType::BUNDLE) {
            return;
        }
        return $this->__bundleOptions;
    }

    public function addBundleOption(VSProductBundleOptionEntity $option)
    {
        $this->__bundleOptions[$option->getId()] = $option;
    }

    /**
     * Add list of bundle options to product.
     * @param  array $options - List of VSProductBundleOptionEntity.
     */
    public function addBundleOptions($options = [])
    {
        if ($this->getType() != VSProductType::BUNDLE) {
            throw new VSException(__METHOD__ . ' - Only bundle product can add bundle options');
        }

        // Don't add if options is not array
        if (!is_array($options) || empty($options)) {
            return;
        }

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

    public function discountPercent()
    {
        if ($this->getPrice() == 0) {
            return 0;
        }

        return (1 - $this->getSpecialPrice() / $this->getPrice()) * 100;
    }
    /**
     * Check if product has special price now.
     * @return boolean
     */
    public function hasSpecialPriceNow()
    {
        // Special price is empty?
        if (empty(floatval(self::getSpecialPrice()))) {
            return false;
        }

        // No special from input but got special price
        if (empty(self::specialFrom())) {
            return true;
        }

        $currentTime = VSDateTime::create();
        // Special from is later than now
        if (VSDateTime::createFromFormat('Y-m-d H:i:s', self::getSpecialFrom())->isLater($currentTime)) {
            return false;
        }

        // No special to input but got special price and later than special from.
        if (empty(self::specialTo())) {
            return true;
        }

        // But if it is earlier, mean special price expired
        if (VSDateTime::createFromFormat('Y-m-d H:i:s', self::getSpecialTo())->isEarlier($currentTime)) {
            return false;
        }

        return true;
    }

    /**
     * Check if product has special price now.
     * @return boolean
     */
    public function isNew()
    {
        try {
            $currentTime = VSDateTime::create();
            $dtFrom      = VSDateTime::createFromFormat('Y-m-d', $this->getNewFrom());
            $dtTo        = VSDateTime::createFromFormat('Y-m-d', $this->getNewTo());
            // New from is earlier than now
            if ($dtFrom->isLater($currentTime)) {
                return false;
            }

            if ($dtTo->isEmpty()) {
                if ($dtFrom->isEmpty()) {
                    return false;
                }

            } elseif ($dtTo->isEarlier($currentTime)) {
                return false;
            }

        } catch (Exception $e) {return false;}

        return true;
    }

    public function specialFrom()
    {
        return VSDateTime::parseOutputDate($this->getSpecialFrom());
    }

    public function specialTo()
    {
        return VSDateTime::parseOutputDate($this->getSpecialTo());
    }

    public function newTo()
    {
        try {
            $dtTo = VSDateTime::createFromFormat('Y-m-d', $this->getNewTo());
            if ($dtTo->isEmpty()) {
                return '';
            }

        } catch (Exception $e) {
            return '';
        }

        return $dtTo->format('d/m/Y');
    }

    public function newFrom()
    {
        try {
            $dtFrom = VSDateTime::createFromFormat('Y-m-d', $this->getNewFrom());
            if ($dtFrom->isEmpty()) {
                return '';
            }

        } catch (Exception $e) {
            return '';
        }

        return $dtFrom->format('d/m/Y');
    }

    // Just alias of getHasWeight
    public function hasWeight()
    {
        return self::getHasWeight();
    }

    public function getTypeName()
    {
        $lang     = VSLanguageBackend::getInstance();
        $type     = self::getType();
        $typeName = $lang->t('product_type_' . $type, VSProductType::TYPE[self::getType()]);

        return $typeName;
    }

    public function setLike($value = true)
    {
        $this->_like = $value;
    }

    public function setWishList($value = true)
    {
        $this->_wishList = $value;
    }
}
