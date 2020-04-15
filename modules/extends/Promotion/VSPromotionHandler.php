<?php
/**
 * Class VSPromotionHandler
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionHandler
{
    private static $__instance = null;
    public $modelPromotion     = null;

    private $__valueToCoin = 0;
    private $__coinToValue = 0;
    /**
     * Store all promotions and group by types
     * @var array
     */
    private $__types = [];
    /**
     * Store applied private coupon code
     * @var VSPromotionCouponCodeEntity
     */
    private $__inputCouponCode = null;

    /**
     * Store all applied coupon codes that can use multiple times.
     * @var array - List of VSPromotionCouponCodeEntity
     */
    private $__inputMultiCouponCodes = [];

    private $__onepay = null;
    /**
     * Store number of value discounted by quantity promotion type
     * @var float
     */
    private $__discountedByQuantity = [];

    /**
     * Store number of value discounted by coupon code promotion type
     * @var float
     */
    private $__discountedByCouponCode = [];

    /**
     * Total discount value by promotion
     * @var float
     */
    private $__totalDiscount = null;

    // const PROMOTION_SAVING_KEY   = 'promotion_id';

    const PROMOTION_LOG_KEY = 'promotion_logs';
    const ONEPAY_KEY        = 'promotion_onepay_promotion_id';
    /**
     * Key of session to store user inputed coupon code
     * that does not stack with any other coupon code types.
     * @var string
     */
    const COUPON_CODE_KEY = 'promotion_coupon_code_id';

    /**
     * Key of session to store user inputed coupon codes with multiple types.
     * @var string
     */
    const COUPON_CODE_MULTI_KEY = 'promotion_multi_coupon_code_ids';

    public function getApplyingOnepayByProduct(VSProductEntity $product)
    {
        /**
         * If private coupon code is not NULL, priority to retrieve from it.
         */
        if (null !== $this->__onepay) {
            $promotion = $this->__onepay;
            if ($promotion->hasProduct($product)) {
                return $promotion;
            }
        }

        return null;
    }

    /**
     * Get all coupon code user using.
     * @return array
     */
    public function getAllApplyingCouponCodes() {
        $couponCodePromotions = $this->__inputMultiCouponCodes;
        if(null !== $this->__inputCouponCode) $couponCodePromotions[$this->__inputCouponCode->getId()] = $this->__inputCouponCode;

        return $couponCodePromotions;
    }

    /**
     * Get coupon code promotion by specifed product.
     * @param  VSProductEntity $product
     * @return VSPromotionEntity
     */
    public function getApplyingCouponCodeByProduct(VSProductEntity $product)
    {
        /**
         * If private coupon code is not NULL, priority to retrieve from it.
         */
        if (null !== $this->__inputCouponCode) {
            $promotion = $this->__inputCouponCode;
            if ($promotion->hasProduct($product)) {
                return $promotion;
            }
        }

        /**
         * For multiple coupon code just retrive it from products and check if it's applied to shopping cart.
         */
        $promotions = $product->getPromotions(VSPromotionType::COUPON_CODE);
        if(null === $promotions) return null;
        
        foreach ($promotions as $promotion) {
            if (isset($this->__inputMultiCouponCodes[$promotion->getId()])) {
                return $promotion;
            }

        }

        return null;
    }

    public function isProductApplyingOnepay(VSProductEntity $product)
    {
        /**
         * If private coupon code is not NULL, priority to retrieve from it.
         */
        if (null !== $this->__onepay) {
            $promotion = $this->__onepay;
            return $promotion->hasProduct($product);
        }

        return false;
    }

    public function isProductApplyingCouponCode(VSProductEntity $product)
    {
        /**
         * If private coupon code is not NULL, priority to retrieve from it.
         */
        if (null !== $this->__inputCouponCode) {
            $promotion = $this->__inputCouponCode;
            if ($promotion->hasProduct($product)) {
                return true;
            }
        }

        /**
         * For multiple coupon code just retrive it from products and check if it's applied to shopping cart.
         */
        $promotions = $product->getPromotions(VSPromotionType::COUPON_CODE);
        foreach ($promotions as $promotion) {
            if (isset($this->__inputMultiCouponCodes[$promotion->getId()])) {
                return true;
            }

        }

        return false;
    }

    /**
     * Save all promotion state for later use.
     */
    public function save()
    {
        if (null !== $this->__onepay) {
            VSSession::set(self::ONEPAY_KEY, $this->__onepay->getId());
        }

        if (null !== $this->__inputCouponCode) {
            VSSession::set(self::COUPON_CODE_KEY, $this->__inputCouponCode->getId());
        } else {
            VSSession::forget(self::COUPON_CODE_KEY);
        }

        VSSession::set(self::COUPON_CODE_MULTI_KEY, VSArray::keys($this->__inputMultiCouponCodes));

        return $this;
    }

    /**
     * Apply a private coupon code promotion. This type of coupon code will not stack with other type of coupon code.
     * @param  VSPromotionEntity $promotion - The coupon code promotion to apply.
     * @return self
     */
    public function applyPrivateCouponCode(VSPromotionEntity $promotion)
    {
        $this->__inputMultiCouponCodes = [];
        $this->__inputCouponCode       = $promotion;

        return $this;
    }

    public function applyMultiCouponCode(VSPromotionEntity $promotion)
    {
        $this->__inputCouponCode                            = null;
        $this->__inputMultiCouponCodes[$promotion->getId()] = $promotion;

        return $this;
    }

    public function getOnepay()
    {
        return $this->__onepay;
    }

    public function hasOnePay()
    {
        return null !== $this->__onepay;
    }

    public function setOnepay(VSPromotionEntity $promotion)
    {
        $this->__onepay = $promotion;
        return $this;
    }

    public function applyOnepay($promotionId)
    {
        $promotion      = $this->modelPromotion->validateOnepay($promotionId);
        $this->__onepay = $promotion;
        $this->save();

        return $couponCode;
    }

    /**
     * Validate and apply coupon code to cart.
     * @param  string $code
     * @throws VSUnauthenticatedUserException - When user not logged in and using private code.
     * @throws VSInvalidCouponCodeException - when coupon code validate fail.
     * @return VSPromotionCouponCodeEntity
     */
    public function applyCouponCode($code = '')
    {
        $promotion  = $this->modelPromotion->validateCouponCode($code);
        $couponCode = $promotion->typeEntity();

        if ($couponCode->getType() == VSPromotionCouponCodeType::PUBLIC_MCODE) {
            $this->applyMultiCouponCode($promotion);
        }

        if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
            $this->applyPrivateCouponCode($promotion);
        }

        $this->save();

        return $couponCode;
    }

    public function loadCouponCodes()
    {
        $this->modelPromotion->loadCouponCodes($this->__types[VSPromotionType::COUPON_CODE]);

        return $this;
    }

    public function mapProducts($products = [])
    {
        $this->modelPromotion->mapProducts($products);

        return $this;
    }

    /**
     * Load all Onepay promotion that's currently active.
     * @return self
     */
    public function loadActiveOnepay()
    {
        // Currently just hard code for Wednesday
        // if (date('N') != 3) {
        //     return $this;
        // }

        $promotions = $this->modelPromotion->getActiveOnepay(VSDateTime::create());
        foreach ($promotions as $promotion) {
            $this->add($promotion);
        }

        return $this;
    }

    /**
     * Load all active coupon code promotions
     */
    public function loadActivePublicCouponCodes()
    {
        $promotions = $this->modelPromotion->getActivePublicCouponCodes(VSDateTime::create());
        foreach ($promotions as $promotion) {
            $this->add($promotion);
        }

        return $this;
    }

    public function clearOnepay()
    {
        // Clear session
        VSSession::forget(self::ONEPAY_KEY);
        // Clear stored variables
        $this->__onepay = null;

        $this;
    }

    /**
     * Clear all input coupon codes.
     * @return self
     */
    public function clearInputCouponCodes()
    {
        // Clear session
        VSSession::forget(self::COUPON_CODE_KEY);
        VSSession::forget(self::COUPON_CODE_MULTI_KEY);
        // Clear stored variables
        $this->__inputCouponCode       = null;
        $this->__inputMultiCouponCodes = [];

        $this;
    }

    /**
     * Clean all applied promotion.
     */
    public function clear()
    {
        $this->clearInputCouponCodes();
        $this->clearOnepay();
        VSSession::forget(self::PROMOTION_LOG_KEY);
    }

    /**
     * Get saved promotion ids.
     * @return array
     */
    public function getSavedPromotionIds()
    {
        $savedPromotionIds = VSSession::get(self::PROMOTION_LOG_KEY);
        if (empty($savedPromotionIds)) {
            $savedPromotionIds = [];
        }

        return $savedPromotionIds;
    }
    /**
     * Save applied promotion id for logging later.
     * @param  integer $promotionId
     */
    public function savePromotionId($promotionId = 0)
    {
        if (empty($promotionId)) {
            return;
        }

        $savedPromotionIds = $this->getSavedPromotionIds();
        $savedPromotionIds = VSArray::add([$promotionId => true], $savedPromotionIds);
        VSSession::set(self::PROMOTION_LOG_KEY, $savedPromotionIds);
    }

    public function discountByOnepay(VSCartItemEntity $item)
    {
        $quantity = $item->quantity();
        $product  = $item->product();
        // No need to calculate anything in this case
        if (empty($quantity) || !$product instanceof VSProductEntity) {
            return 0;
        }

        // Loading from cache
        if (isset($this->__discountedByOnepay[$product->getId()])) {
            return $this->__discountedByOnepay[$product->getId()];
        }

        $promotion = $this->getApplyingOnepayByProduct($product);
        if (empty($promotion)) {
            return 0;
        }

        $total = $item->total();
        if (empty($total)) {
            return 0;
        }

        // If price is fixed, just return the value
        if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $discount = $promotion->getValue();

            $this->savePromotionId($promotion->getId());
            if ($discount > $total) {
                $discount = $total;
            }

            $this->__discountedByCouponCode[$product->getId()] = $discount;
            return $discount;
        }

        $discount                                      = $total * $promotion->getValue() / 100;
        $discount                                      = VSNumber::roundDown($discount);
        $this->__discountedByOnepay[$product->getId()] = $discount;

        $this->savePromotionId($promotion->getId());

        return $discount;
    }

    /**
     * Get discounted price by coupon code promotion.
     * @param  VSCartItemEntity $item
     * @return integer
     */
    public function discountByCouponCode(VSCartItemEntity $item)
    {
        $product  = $item->product();
        $quantity = $item->quantity();
        // No need to calculate anything in this case
        if (empty($quantity) || !$product instanceof VSProductEntity) {
            return 0;
        }

        // Get from soft cache
        if (isset($this->__discountedByCouponCode[$product->getId()])) {
            return $this->__discountedByCouponCode[$product->getId()];
        }

        $promotion = $this->getApplyingCouponCodeByProduct($product);
        if (empty($promotion)) {
            return 0;
        }

        $total = $item->total();
        if (empty($total)) {
            return 0;
        }

        // If price is fixed, just return the value
        if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $discount = $promotion->getValue();

            $this->savePromotionId($promotion->getId());
            if ($discount > $total) {
                $discount = $total;
            }

            $this->__discountedByCouponCode[$product->getId()] = $discount;
            return $discount;
        }

        // $discountByQuantity = $this->discountByQuantity($item);
        // $total -= $discountByQuantity;

        $discount                                          = $total * $promotion->getValue() / 100;
        $discount                                          = VSNumber::roundDown($discount);
        $this->__discountedByCouponCode[$product->getId()] = $discount;

        $this->savePromotionId($promotion->getId());

        return $discount;
    }

    /**
     * Get total discount of all items.
     * @return float
     */
    public function totalDiscount()
    {
        // If total discount is already calculated, just return it
        /*if (null !== $this->__totalDiscount) {
        return $this->__totalDiscount;
        }*/

        $totalDiscount = 0;
        foreach ($this->__discountedByQuantity as $discount) {
            $totalDiscount += $discount;
        }

        foreach ($this->__discountedByCouponCode as $discount) {
            $totalDiscount += $discount;
        }

        /*if ($this->__inputCouponCodePromotion->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
        $cart = VSModel::load("Cart")->get();
        $totalDiscount += ($cart->calculateTotal() * $this->__inputCouponCodePromotion->getValue() / 100);
        }*/

        $this->__totalDiscount = $totalDiscount;

        return $totalDiscount;
    }

    public function removeInputMultiCouponCode(VSPromotionEntity $promotion)
    {
        if (isset($this->__inputMultiCouponCodes[$promotion->getId()])) {
            unset($this->__inputMultiCouponCodes[$promotion->getId()]);
        }

        VSSession::set(self::COUPON_CODE_MULTI_KEY, VSArray::keys($this->__inputMultiCouponCodes));

        return $this;
    }

    public function removeInputPrivateCouponCode()
    {
        $this->__inputCouponCode = null;
        VSSession::forget(self::COUPON_CODE_KEY);

        return $this;
    }

    public function removeInputCouponCodeByPromotion(VSPromotionEntity $promotion)
    {
        $couponCode = $promotion->typeEntity();
        if ($couponCode->getType() == VSPromotionCouponCodeType::PUBLIC_MCODE) {
            $this->removeInputMultiCouponCode($promotion);
            return $this;
        }

        // if ($couponCode->getType() == VSPromotionCouponCodeType::PRIVATE_CODE) {
        $this->removeInputPrivateCouponCode();
        // }

        // $this->save();

        return $this;

        // VSSession::forget(self::PROMOTION_SAVING_KEY);
        // $this->__inputCouponCodePromotion = null;
        // Clear session
        // VSSession::forget(self::COUPON_CODE_KEY);
        // VSSession::forget(self::COUPON_CODE_MULTI_KEY);
        // // Clear stored variables
        // $this->__inputCouponCode = null;
        // $this->__inputMultiCouponCodes = [];
    }

    public function getInputCouponCodes()
    {
        $inputCouponCodes = $this->__inputMultiCouponCodes;

        if (null !== $this->__inputCouponCode) {
            $inputCouponCodes[] = $this->__inputCouponCode;
        }

        return $inputCouponCodes;
    }

    // public function addInputCouponCodePromotion(VSPromotionEntity $promotion)
    // {
    //     if ($promotion->getType() != VSPromotionType::COUPON_CODE) {
    //         return;
    //     }
    //
    //     $this->__inputCouponCodePromotion = $promotion;
    //     $this->add($promotion);
    //
    //     // VSSession::set(self::PROMOTION_SAVING_KEY, $promotion->getId());
    //
    //     if ($code = VSRequest::post('coupon_code')) {
    //         VSSession::set(self::COUPON_CODE_KEY, VSRequest::post('coupon_code'));
    //     }
    // }

    public function calculateOrderItemCoinEarning(VSOrderItemEntity $orderItem, VSPromotionEntity $promotion = null)
    {
        $total          = $orderItem->getTotal();
        $promotionValue = 0;
        if (null !== $promotion) {
            // For fixed value type
            if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
                return VSNumber::roundMiddle($total / $this->__valueToCoin + $promotion->getValue());
            }

            $promotionValue = $promotion->getValue();
        }

        // For percent value type
        $coinEarning = $total / $this->__valueToCoin;
        return VSNumber::roundMiddle($coinEarning + ($coinEarning * $promotionValue / 100));
    }

    /**
     * Calculate user's coin earning from an order.
     * @param  VSOrderEntity $order
     * @return integer
     */
    public function calculateOrderCoinEarning(VSOrderEntity $order, $promotionCache = true)
    {
        if (empty($this->__valueToCoin)) {
            return 0;
        }

        if ($promotionCache) {
            $promotions = $this->getEarningCoinPromotions();
        } else {
            $this->modelPromotion = VSModel::load('Promotion');
            $promotions           = $this->modelPromotion->getEarnCoinPromotionsByLog($order->getId());
        }

        if (empty($promotions)) {
            return VSNumber::roundMiddle($order->getTotal() / $this->__valueToCoin);
        }

        $totalCoinEarning = 0;
        foreach ($order->items() as $item) {
            $coinEarning = 0;
            foreach ($promotions as $promotion) {
                if ($promotion->hasProductId($item->getProductId()) && $order->getTotal() >= $promotion->getMinValue()) {
                    $coinEarning += $this->calculateOrderItemCoinEarning($item, $promotion);
                } else {
                    $coinEarning += VSNumber::roundMiddle($item->getTotal() / $this->__valueToCoin);
                }
            }

            $totalCoinEarning += $coinEarning;
        }

        return $totalCoinEarning;
    }

    public function totalDiscountByOnepay(VSCartEntity $cart)
    {
        $total = 0;
        foreach ($cart->items() as $id => $item) {
            $total += $this->discountByOnepay($item);
        }

        if($total > 1000000) $total = 1000000;
        
        return $total;
    }

    /**
     * Calculate total for cart item with promotion.
     * @param  VSCartItemEntity $cartItem
     * @return integer
     */
    public function calculateCartItemTotal(VSCartItemEntity $cartItem)
    {
        // $discountByOnepay     = $this->discountByOnepay($cartItem);
        $discountByQuantity   = $this->discountByQuantity($cartItem);
        $discountByCouponCode = $this->discountByCouponCode($cartItem);

        $total = $cartItem->total() - $discountByQuantity - $discountByCouponCode;

        return $total;
    }

    /**
     * Calculuate coin earning of a cart item.
     * @param  VSCartEntity $cartItem
     * @return integer
     */
    public function calculateCoinEarning(VSCartItemEntity $cartItem)
    {
        $promotion = $this->getEarningCoinOf($cartItem);
        if (false === $promotion) {
            return 0;
        }

        $cart = VSModel::getInstance()->load('Cart')->get();
        if ($cart instanceof VSCartEntity) {
            if ($cart->total() < $promotion->getMinValue()) {
                return 0;
            }
        }

        $total = $this->calculateCartItemTotal($cartItem);
        // For fixed value type
        if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
            $this->savePromotionId($promotion->getId());
            return VSNumber::roundMiddle(($total / $this->__valueToCoin) + $promotion->getValue());
        }
        // For percent value type
        $this->savePromotionId($promotion->getId());
        $coinEarning = $total / $this->__valueToCoin;

        return VSNumber::roundMiddle($coinEarning + $coinEarning * $promotion->getValue() / 100);
    }

    /**
     * Get earning coin promotion of product.
     * @param  VSProductEntity $product
     * @return VSProductEntity
     */
    public function getEarningCoinOf(VSCartItemEntity $cartItem)
    {
        $promotions = $this->getEarningCoinPromotions();
        $product    = $cartItem->product();
        foreach ($promotions as $promotion) {
            if ($promotion->hasProduct($product)) {
                return $promotion;
            }

        }

        return false;
    }

    public function discountByQuantity(VSCartItemEntity $item)
    {
        $quantity = $item->quantity();
        $product  = $item->product();
        if (empty($quantity) || !$product instanceof VSProductEntity) {
            return 0;
        }

        if (isset($this->__discountedByQuantity[$product->getId()])) {
            return $this->__discountedByQuantity[$product->getId()];
        }

        $discount         = 0;
        $productSellPrice = $product->sellPrice($quantity);

        foreach ($this->getQuantityPromotions() as $promotion) {
            if (!$promotion->hasProduct($product)) {
                continue;
            }

            $typeEntity = $promotion->typeEntity();
            if (!$typeEntity instanceof VSPromotionQuantityEntity) {
                continue;
            }

            $this->modelPromotion = VSModel::load('Promotion');
            $cart                 = VSModel::load('Cart')->get();
            $discountQuantity     = 0;
            $appliedProducts      = $promotion->products();
            $productsQuantities   = $promotion->productsQuantities();
            $discountProduct      = $this->modelPromotion->getDiscountProduct($promotion->getId());
            $cartItems            = $cart->items();

            if (empty($typeEntity->getQuantity()) && $promotion->getType() != VSPromotionType::PRODUCT_GROUP) {
                $discountQuantity = $this->__quantity;
            } elseif ($typeEntity->getType() == VSPromotionQuantityType::EACH) {
                if ($promotion->getType() == VSPromotionType::PRODUCT_GROUP) {
                    $level        = 0;
                    $verifyAmount = 0;
                    foreach ($cartItems as $k => $v) {
                        // $k is product id
                        // $v is cart item entity
                        if (array_key_exists($k, $appliedProducts) && $v->quantity() >= $productsQuantities[$k]) {
                            $tmp   = VSNumber::roundDown($v->quantity() / $productsQuantities[$k]);
                            $level = $level == 0 ? $tmp : $level;

                            if ($tmp < $level) {
                                $level = $tmp;
                            }

                            $verifyAmount++;
                        }
                    }

                    if ($verifyAmount == count($productsQuantities)) {
                        $discountQuantity = $level * $productsQuantities[$item->id()];
                    }
                } else {
                    // promotion type is quantity
                    $discountQuantity = $quantity - $quantity % $typeEntity->getQuantity();
                }
            } else {
                if ($promotion->getType() == VSPromotionType::PRODUCT_GROUP) {
                    // if discount product has exist
                    if ($discountProduct) {
                        $verifyTotal  = 0;
                        $verifyAmount = 0;
                        foreach ($cartItems as $k => $v) {
                            // $k is product id
                            // $v is cart item entity
                            if (array_key_exists($k, $appliedProducts) && $v->quantity() >= $productsQuantities[$k]) {
                                $verifyTotal += VSNumber::roundDown($v->quantity() / $productsQuantities[$k]);
                                $verifyAmount++;
                            }
                        }

                        if ($verifyAmount == count($productsQuantities) && $discountProduct->getId() == $item->id()) {
                            $discountQuantity = VSNumber::roundDown($verifyTotal / count($productsQuantities));
                        }
                    } else {
                        $discountQuantity = VSNumber::roundDown($quantity / $typeEntity->getQuantity());
                    }
                } else {
                    // promotion type is quantity
                    $discountQuantity = VSNumber::roundDown($quantity / $typeEntity->getQuantity());
                }
            }

            if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
                $discount = $discountQuantity * ($productSellPrice - $promotion->getValue());
                $this->savePromotionId($promotion->getId());
                break;
            }

            $discount = $discountQuantity * ($productSellPrice * $promotion->getValue() / 100);
            $this->savePromotionId($promotion->getId());
            break;
        }

        $discount                                        = VSNumber::roundDown($discount);
        $this->__discountedByQuantity[$product->getId()] = $discount;
        return $discount;
    }

    /**
     * Get all promotions.
     * @return array - List of VSPromotionEntity.
     */
    public function getPromotions()
    {
        $result = [];
        foreach ($this->__types as $type => $promotions) {
            $result += $promotions;
        }

        return $result;
    }

    public function getOnepayPromotions()
    {
        if (isset($this->__types[VSPromotionType::ONEPAY])) {
            return $this->__types[VSPromotionType::ONEPAY];
        }

        return [];
    }

    /**
     * Get all promotions with earning coin type.
     * @return array - array of VSPromotionEntity or empty array.
     */
    public function getEarningCoinPromotions()
    {
        if (isset($this->__types[VSPromotionType::EARN_COIN])) {
            return $this->__types[VSPromotionType::EARN_COIN];
        }

        return [];
    }

    /**
     * Get all promotions with quantity type.
     * @return mixed - array of VSPromotionEntity or false.
     */
    public function getQuantityPromotions()
    {
        if (isset($this->__types[VSPromotionType::QUANTITY])) {
            return $this->__types[VSPromotionType::QUANTITY];
        }

        if (isset($this->__types[VSPromotionType::PRODUCT_GROUP])) {
            return $this->__types[VSPromotionType::PRODUCT_GROUP];
        }

        return [];
    }

    /**
     * Get a promotion by its id.
     * @param  integer $promotionId
     * @return mixed - VSPromotionEntity or false.
     */
    public function getByPromotionId($promotionId = 0)
    {
        if (empty($promotionId)) {
            return false;
        }

        foreach ($this->__types as $type => $promotions) {
            if (isset($promotions[$promotionId])) {
                return $promotions[$promotionId];
            }

        }

        return false;
    }

    /**
     * Add a promotion to this handler.
     * @param  VSPromotionEntity $promotion
     */
    public function add(VSPromotionEntity $promotion)
    {
        $this->__types[$promotion->getType()][$promotion->getId()] = $promotion;
    }

    private function __construct()
    {
        $this->modelPromotion = VSModel::load('Promotion');
        $this->__valueToCoin  = intval(VSSetting::s('coin_value_to_coin', '10000'));
        $this->__coinToValue  = intval(VSSetting::s('coin_to_value', '5'));

        // Loading applied Onepay Promotion
        $onepayPromotionId = VSSession::get(self::ONEPAY_KEY);
        if (!empty($onepayPromotionId)) {
            $this->setOnepay(
                $this->modelPromotion->getItem($onepayPromotionId)
            );
        }

        // Loading applied promotion coupon code
        $multiCouponCodePromotionIds = VSSession::get(self::COUPON_CODE_MULTI_KEY);
        if (!empty($multiCouponCodePromotionIds)) {
            $promotions = $this->modelPromotion->getByIds($multiCouponCodePromotionIds);
            foreach ($promotions as $promotion) {
                $this->applyMultiCouponCode($promotion);
            }
        }

        $couponCodePromotionId = VSSession::get(self::COUPON_CODE_KEY);
        if (!empty($couponCodePromotionId)) {
            try {
                $promotion = $this->modelPromotion->getItem($couponCodePromotionId);
                $this->applyPrivateCouponCode($promotion);
            } catch (VSException $e) {}
        }

        // $promotionId = VSSession::get(self::PROMOTION_SAVING_KEY);
        // if (!empty($promotionId)) {
        //     $promotion      = $this->modelPromotion->getItem($promotionId, true);
        //
        //     if ($promotion->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
        //         $couponCode = VSSession::get(self::COUPON_CODE_KEY);
        //
        //         if (!empty($couponCode)) {
        //             if ($tmp = $this->modelPromotion->getByCouponCode($couponCode)) {
        //                 $promotion = $tmp;
        //             } else {
        //                 VSSession::forget(self::PROMOTION_SAVING_KEY);
        //                 VSSession::forget(self::COUPON_CODE_KEY);
        //                 return;
        //             }
        //         }
        //     }
        //
        //     if ($promotion->getStatus() < 1
        //         || true !== $promotion->isValidNow()) {
        //         VSSession::forget(self::PROMOTION_SAVING_KEY);
        //         return;
        //     }
        //
        //     $this->addInputCouponCodePromotion($promotion);
        // }
    }

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }
}
