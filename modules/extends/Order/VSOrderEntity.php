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
        $total = 0;
        foreach($this->__items as $item) {
            $total += $item->getPrice()*$item->getQuantity();
        }

        return $total;
    }

    public function sellPriceTotal() {
        $total = 0;
        foreach($this->__items as $item) {
            $total += $item->getSellPrice()*$item->getQuantity();
        }

        return $total;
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
