<?php
/**
 * Class VSCartEventHandler
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Cart 1.0.1
 */

class VSCartEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function __construct()
    {
        parent::__construct();
    }

    public function init()
    {
        // Event fire when submit form to add item.
        // In this case, user may input some additional data e.g coupon code.
        // VSEvent::listen('cart/postAddItem', 'VSCartEventHandler::postAddItem');
        // VSEvent::listen('cart/addItem', 'VSCartEventHandler::addItemEvent');
        // Event fire when click update cart e.g items' quantity
        VSEvent::listen('cart/update', 'VSCartEventHandler::update');
        VSEvent::listen('cart/removeItem', 'VSCartEventHandler::cartRemoveItem');
    }

    /**
     * Trigger some other specific events when cart remove item.
     */
    public static function cartRemoveItem() {
        // Sub-total might be changed
        VSEvent::trigger('cart/subTotalChange');
    }

    /**
     * Trigger some other specific events when cart update.
     */
    public static function updateEvent() {
        // Sub-total might be changed
        VSEvent::trigger('cart/subTotalChange');
    }

    // public static function postAddItem() {
    //
    // }

    // public static function addItemEvent() {
    //     // When item add, sub-total should be changed as well
    //     VSEvent::trigger('cart/subTotalChange');
    // }
}
