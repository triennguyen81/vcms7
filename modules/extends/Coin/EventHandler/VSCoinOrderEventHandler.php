<?php
/**
 * Class VSCoinOrderEventHandler
 * @category Module
 * @package Coin
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCoinOrderEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    /**
     * Initialize when handler loading.
     */
    public function init() {
        VSEvent::listen('order/paymentreturn',"VSCoinOrderEventHandler::updateOrderId");
    }

    /**
     * Trigger to update order id for coin using data.
     * @param  VSOrderEntity $order
     * @param  VSUserEntity $user
     */
    public static function updateOrderId(VSOrderEntity $order, VSUserEntity $user) {
        $modelCoin      = VSModel::getInstance()->load("Coin");
        $modelCoinUsing = VSModel::getInstance()->load($modelCoin, "CoinUsing");
        $coinUsing      = $modelCoinUsing->getByUserId($user->getId());

        if(false === $coinUsing) return;

        $coinUsing->setOrderId($order->getId());
        $coinUsingData = $modelCoinUsing->parseData($coinUsing);
        $modelCoinUsing->edit($coinUsing->getId(), $coinUsingData);
    }
}
