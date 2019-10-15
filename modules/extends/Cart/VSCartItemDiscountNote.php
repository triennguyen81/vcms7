<?php
/**
 * Class VSCartItemDiscountNote
 * @category Module
 * @package Cart
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.3
 */

require_once __DIR__.DS.'VSCartItemDiscountNoteItem'.PHP_EXT;

class VSCartItemDiscountNote
{
    private $__data        = [];

    public function __construct($strData = '')
    {
        if (!empty($strData)) {
            $this->__data = unserialize($strData);
        }
    }

    public function items() {
        foreach($this->__data as $key => $dataItem) {
            yield new VSCartItemDiscountNoteItem($key, $dataItem['amount'], $dataItem['extra']);
        }
    }
    /**
     * Output to data type to save to database. Using serialize string.
     * @return string
     */
    public function toDBDataType()
    {
        return serialize($this->__data);
    }

    /**
     * Add discount note data.
     * @param  string  $noteKey          - Note key, use for array key and take advantage of this for language.
     * @param  integer $discountedAmount - Discount amount of the item.
     * @return self
     */
    public function add($noteKey = '', $discountedAmount = 0, $extra = '')
    {
        if (empty($noteKey)) {
            return $this;
        }

        $this->__data[$noteKey] = [
            'amount' => $discountedAmount,
            'extra'  => $extra,
        ];

        return $this;
    }
}
