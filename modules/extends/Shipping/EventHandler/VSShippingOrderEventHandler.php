<?php
/**
 * Class VSShippingOrderEventHandler
 * @category Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Shipping 1.0
 */

class VSShippingOrderEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function init() {
        VSEvent::listen('order/info','VSShippingOrderEventHandler::loadByUserAddress');
    }

    /**
     * Load shipping by user address.
     * @param  VSUserEntity $user
     * @return VSShippingEntity
     * @see VSOrderPublicController::info() for sample.
     */
    public static function loadByUserAddress(VSCartEntity $cart, VSUserEntity $user = null) {
        if(empty($user)) return;
        // Loading the model
        $modelShipping = VSModel::load('Shipping');
        $shipping = $modelShipping->getByUserAddress($user);
        $cart->applyShipping($shipping);
    }
}
