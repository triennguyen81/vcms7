<?php
/**
 * Class VSPromotionStatisticEntity
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSPromotionStatistic {
    private $__orders = array();
    private $__promotion = null;
    private $__totalOrder = 0;
    private $__orderTotal = 0;
    private $__totalInProgressOrder = 0;
    private $__totalFinishedOrder = 0;

    public function orders() {
        return $this->__orders;
    }

    public function addOrder(VSOrderEntity $order) {
        $this->__orders[$order->getId()] = $order;
    }

    public function promotion() {
        return $this->__promotion;
    }

    public function setPromotion(VSPromotionEntity $promotion) {
        $this->__promotion = $promotion;
    }

    public function totalFinishedOrder() {
        return $this->__totalFinishedOrder;
    }

    public function setTotalFinishedOrder($totalFinishedOrder = 0) {
        $this->__totalFinishedOrder = $totalFinishedOrder;
    }

    public function totalInProgressOrder() {
        return $this->__totalInProgressOrder;
    }

    public function setTotalInProgressOrder($totalInProgressOrder = 0) {
        $this->__totalInProgressOrder = intval($totalInProgressOrder);
    }

    public function orderTotal() {
        return $this->__orderTotal;
    }

    public function setOrderTotal($orderTotal = 0) {
        $this->__orderTotal = floatval($orderTotal);
    }

    public function totalOrder() {
        return $this->__totalOrder;
    }

    public function setTotalOrder($totalOrder = 0) {
        $this->__totalOrder = intval($totalOrder);
    }
}
