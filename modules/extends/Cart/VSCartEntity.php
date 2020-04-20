<?php
/**
 * Class VSCartEntity
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
require_once __DIR__ . DS . 'VSCartItemEntity' . PHP_EXT;

class VSCartEntity
{
    private $__items = [];
    private $__totalItems = null;

    private $__total = null;

    /**
     * Store shipping.
     * @var VSShippingEntity
     */
    private $__shipping = null;

    /**
     * Store shipping data loaded from cookie or session.
     * @var array
     */
    private $__shippingData = [];

    private $__coinUsing = null;

    /**
     * Reset cart.
     */
    public function reset()
    {
        $this->__items        = [];
        $this->__total        = 0;
        $this->__shipping     = null;
        $this->__shippingData = [];
        $this->__coinUsing    = null;
    }

    public function coinUsing()
    {
        return $this->__coinUsing;
    }

    public function addCoinUsing(VSCoinUsingEntity $coinUsing)
    {
        $this->__coinUsing = $coinUsing;
    }

    /**
     * Get shipping fee.
     * @return float
     */
    public function shippingFee()
    {
        // Unidentify shipping fee
        if (empty($this->__shipping)) {
            return -1;
        }

        // Free shipping
        if ($this->total() >= VSSetting::s('order_free_shipping_amount', 300000)) {
            return 0;
        }

        return $this->__shipping->fee($this->total());
    }

    /**
     * Get shipping entity.
     * @return VSShippingEntity
     * @see /modules/extends/Order/Shipping
     */
    public function shipping()
    {
        return $this->__shipping;
    }

    /**
     * Final total is total after apply shipping fee and coin using amount for cart.
     * @return float
     */
    public function finalTotal()
    {
        // Get shipping fee
        $shippingFee = $this->shippingFee();
        if ($shippingFee < 0) {
            $shippingFee = 0;
        }

        $total = $shippingFee + $this->__total;
        // Apply coin using
        if (!empty($this->__coinUsing)) {
            $total += $this->__coinUsing->getAmount();
        }

        return $total;
    }

    /**
     * Apply shipping to cart.
     * @param  VSShippingEntity $shipping
     */
    public function applyShipping(VSShippingEntity $shipping = null)
    {
        $this->__shipping = $shipping;
    }

    /**
     * Calculate cart total and saving it to total property for later use.
     */
    public function calculateTotal()
    {
        $promotionHandler = null;
        if (VSModule::checkInstall('Promotion')) {
            $promotionHandler = VSPromotionHandler::getInstance();
        }

        $total = 0;
        foreach ($this->__items as $id => $item) {
            if(null !== $promotionHandler) {
                $total += $promotionHandler->calculateCartItemTotal($item);
                continue;
            }

            $total += $item->total();
        }

        $this->__total = $total;
    }

    /**
     * Get cart total (not include shipping fee).
     * @return float
     */
    public function total($loadCache = false)
    {
        // Calculate total if total is null
        if (!$loadCache || $this->__total == null) {
            $this->calculateTotal();
        }

        return $this->__total;
    }

    /**
     * Remove an item in cart.
     * @param  integer $id - Cart item id.
     * @return VSCartItemEntity - Removed Item.
     */
    public function removeItem($id = 0, $subId = 0)
    {
        // Check if main item existed
        if (!isset($this->__items[$id])) {
            return false;
        }

        $item = $this->__items[$id];
        if (!empty($subId)) {
            // Update item quantity
            $subItemQuantity = $item->getItem($subId)->quantity();
            $item->setQuantity($item->quantity() - $subItemQuantity);

            $subItem = $item->removeItem($subId);
            // If main item still have sub item, just return here
            if (count($item->subItems()) > 0) {
                return $subItem;
            }

        }

        $item = $this->__items[$id];
        unset($this->__items[$id]);

        return $item;
    }

    public function addItem(VSCartItemEntity $item)
    {
        $this->__items[$item->getId()] = $item;
    }

    /**
     * Get total quantity of items in cart.
     * @return integer
     */
    public function quantity()
    {
        $quantity = 0;
        foreach ($this->__items as $id => $item) {
            if ($item->hasItems()) {
                foreach ($item->subItems() as $subItem) {
                    $quantity += $subItem->quantity();
                }
                continue;
            }

            $quantity += $item->quantity();
        }

        return $quantity;
    }

    /**
     * Cart empty state.
     * @return boolean
     */
    public function isEmpty() {
        return empty($this->__items);
    }

    /**
     * Get total number of cart items.
     * @return integer
     */
    public function totalItems()
    {
        if(null === $this->__totalItems) {
            $count = 0;
            foreach($this->__items as $item) {
                if($numberOfItems = $item->hasItems()) {
                    $count += $numberOfItems;
                    continue;
                }

                $count++;
            }

            $this->__totalItems = $count;
        }

        return $this->__totalItems;
    }

    /**
     * Load all products' data by product ids saved on cart.
     * @return array - Loaded products.
     */
    public function loadProducts() {
        $products = VSModel::load('Product')->getByIds($this->productIds(),[
            'load_category' => VSSetting::s('cart_load_products_load_categories', 0)?true:false
        ]);
        $this->addProducts($products);

        return $products;
    }

    public function getProducts()
    {
        $products = [];
        foreach ($this->__items as $id => $item) {
            $product = $item->product();
            if ($product === null) {
                continue;
            }

            $products[$id] = $item->product();
        }

        return $products;
    }

    /**
     * Set products to items.
     * @param  array $products - List of VSProductEntity.
     */
    public function addProducts($products = [])
    {
        if (empty($products)) {
            return false;
        }

        foreach ($products as $product) {
            if (!isset($this->__items[$product->getId()])) {
                continue;
            }

            $item = $this->__items[$product->getId()];
            $item->setProduct($product);
            foreach ($item->subItems() as $subItem) {
                if (!isset($products[$subItem->id()])) {
                    continue;
                }

                $subItem->setProduct($products[$subItem->id()]);
            }
        }

        return $this;
    }

    /**
     * Get product ids.
     * @return array - List of product id.
     */
    public function productIds()
    {
        $productIds = VSArray::keys($this->__items);
        foreach ($this->__items as $item) {
            foreach ($item->subItems() as $subItem) {
                $productIds[] = $subItem->id();
            }
        }

        return $productIds;
    }

    /**
     * Get all cart items.
     * @return array - VSCartItemEntity.
     */
    public function items()
    {
        return $this->__items;
    }

    /**
     * Get an item in cart by its id.
     * @param  integer $itemId - Item id.
     * @return VSCartItemEntity
     */
    public function item($itemId = 0)
    {
        if (empty($itemId) || !isset($this->__items[$itemId])) {
            return false;
        }

        return $this->__items[$itemId];
    }

    /**
     * Add a product to cart.
     * @param  VSProductEntity $product  - Product.
     * @param  integer         $quantity - Quantity.
     * @param array $productItems - Selected children of bought product.
     * @return VSCartItemEntity
     */
    public function add(VSProductEntity $product, $quantity = 0, $productItems = [])
    {
        if (empty($quantity)) {
            return false;
        }

        // If product is already in cart, just increase quantity
        if ($item = $this->item($product->getId())) {
            $item->addQuantity($quantity);
        } else {
            // Add new item to cart and its quantity
            $item                       = new VSCartItemEntity($product->getId(), $quantity);
            $this->__items[$item->id()] = $item;
        }
        // Set product to cart item
        if (empty($item->product())) {
            $item->setProduct($product);
        }

        // Process children products of configuration, bundle, group
        $items = [];
        foreach ($productItems as $productItem) {
            if ($subItem = $item->getItem($productItem->getId())) {
                $subItem->addQuantity($quantity);
            } else {
                $subItem = new VSCartItemEntity($productItem->getId(), $quantity);
                $item->addItem($subItem);
            }
        }

        if (!empty($items)) {
            $item->addItems($items);
        }

        return $item;
    }

    public function init($data = [])
    {
        if (!empty($data['items'])) {
            foreach ($data['items'] as $itemId => $quantity) {
                $item                       = new VSCartItemEntity($itemId, $quantity);
                $this->__items[$item->id()] = $item;
                if (isset($data['subItems'][$item->id()])) {
                    foreach ($data['subItems'][$item->id()] as $subItemId => $quantity) {
                        $subItem = new VSCartItemEntity($subItemId, $quantity);
                        $item->addItem($subItem);
                    }
                }
            }
        }

        if (!empty($data['shipping'])) {
            $this->__shippingData = $data['shipping'];
        }

        return $this;
    }

    /**
     * Get cart mapping data as array.
     * @return array - Cart mapping data.
     */
    public function getMappingData()
    {
        $data = [];
        // Cart items (products) array
        foreach ($this->__items as $item) {
            $data['items'][$item->id()] = $item->quantity();
            foreach ($item->subItems() as $subItem) {
                $data['subItems'][$item->id()][$subItem->id()] = $subItem->quantity();
            }
        }

        return $data;
    }
}
