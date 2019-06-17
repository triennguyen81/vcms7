<?php
/**
 * Class VSPromotionUserEventHandler
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionUserEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function init() {
        VSEvent::listen('user/logout',"VSPromotionUserEventHandler::logout");
    }

    public static function logout() {
        $promotionHandler = VSPromotionHandler::getInstance();
        $promotionHandler->removeInputCouponCode();
    }
}
