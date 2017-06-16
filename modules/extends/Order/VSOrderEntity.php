<?php
/**
 * Class VSOrderEntity
 * @category Module
 * @package Order
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSOrderEntity extends VSEntity
{
    private $__items = array();
    private $__sellPriceTotal = null;
    private $__originalTotal = null;

    public function calculateCoinEarning($valueToCoin = 0, $promotion = null) {
        if(empty($valueToCoin)) return 0;
        if(!$promotion instanceof VSPromotionEntity
        || $promotion->getType()!= VSPromotionType::EARN_COIN) return $this->getTotal()/$valueToCoin;

        $totalCoinEarning = 0;
        foreach($this->__items as $item) {
            $coinEarning = 0;
            if($promotion->hasProduct($item->getProductId())) {
                $coinEarning = $promotion->calculateCoinEarning($item->getSellPrice(), $valueToCoin);
            }
            else $coinEarning = $item->getSellPrice()/$valueToCoin;

            $totalCoinEarning += $coinEarning;
        }

        return $totalCoinEarning;
    }

    public function weight() {
        $weight = 0;
        foreach($this->__items as $item) {
            $weight += $item->weight();
        }

        return $weight;
    }

    public function paymentType() {
        if(defined('VS_ADMIN')) $lang = VSLanguageBackend::getInstance();
        else $lang = VSLanguagePublic::getInstance();

        $types = VSPaymentType::TYPE;
        if(!isset($types[$this->getPaymentType()])) {
            $text = $lang->t('order_payment_unidentify',"Khách hàng chưa chọn phương thức");
        }
        else {
            $text = $lang->t('order_payment_'.$this->getPaymentType(), VSPaymentType::TYPE[$this->getPaymentType()]);
        }

        return $text;
    }

    public function labelClass() {
        return VSOrderStatus::LABEL_CLASS[$this->getStatus()];
    }

    public function status() {
        if(defined('VS_ADMIN')) $lang = VSLanguageBackend::getInstance();
        else $lang = VSLanguagePublic::getInstance();

        $text = $lang->t('order_status_'.$this->getStatus(),VSOrderStatus::STATUS[$this->getStatus()]);

        return $text;
    }

    /**
     * The total without any discounted applying.
     * @return float
     */
    public function originalTotal() {
        if($this->__originalTotal !== null) return $this->__originalTotal;

        $originalTotal = 0;
        $sellPriceTotal = 0;
        foreach($this->__items as $item) {
            if($item->hasItems()) {
                foreach($item->items() as $subItem) {
                    $originalTotal += $subItem->getPrice()*$subItem->getQuantity();
                    $sellPriceTotal += $subItem->getSellPrice()*$subItem->getQuantity();
                }

                continue;
            }

            $originalTotal += $item->getPrice()*$item->getQuantity();
            $sellPriceTotal += $item->getSellPrice()*$item->getQuantity();
        }

        $this->__originalTotal = $originalTotal;
        $this->__sellPriceTotal = $sellPriceTotal;

        return $originalTotal;
    }

    public function sellPriceTotal() {
        if($this->__sellPriceTotal !== null) return $this->__sellPriceTotal;

        $sellPriceTotal = 0;
        $originalTotal = 0;
        foreach($this->__items as $item) {
            if($item->isConfigurable()) {
                foreach($item->items() as $subItem) {
                    $sellPriceTotal += $subItem->getSellPrice()*$subItem->getQuantity();
                    $originalTotal += $subItem->getPrice()*$subItem->getQuantity();
                }

                continue;
            }

            $sellPriceTotal += $item->getSellPrice()*$item->getQuantity();
            $originalTotal += $item->getPrice()*$item->getQuantity();
        }

        $this->__sellPriceTotal = $sellPriceTotal;
        $this->__originalTotal = $originalTotal;

        return $sellPriceTotal;
    }

    public function items() {
        return $this->__items;
    }

    public function addItems($items = array()) {
        if(!is_array($items)) return;

        $this->__items += $items;
    }

    public function addItem(VSEntity $item) {
        $this->__items[$item->getId()] = $item;
    }
}
