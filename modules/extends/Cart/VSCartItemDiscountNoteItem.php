<?php
/**
 * Class VSCartItemDiscountNoteItem
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.3
 */

class VSCartItemDiscountNoteItem {
    private $__defaultText = [
        'direct' => 'Giảm trực tiếp',
        'coupon' => 'Mã khuyến mãi',
        'onepay'  => 'Onepay',
    ];

    private $__key = '';
    private $__amount = '';
    private $__extra = '';

    public function __toString() {
        $lang = VSLanguageBackend::getInstance();

        return
            $lang->t('order_item_discount_'.$this->__key, $this->__defaultText[$this->__key]).
            (!empty($this->__extra)?$this->__extra.' ':'').': '.number_format($this->__amount)
        ;
    }
    public function __construct($key, $amount, $extra = '') {
        $this->__key = $key;
        $this->__amount = $amount;
        $this->__extra = $extra;
    }
}
