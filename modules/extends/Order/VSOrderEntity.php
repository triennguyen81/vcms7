<?php
/**
 * Class VSOrderEntity
 */

class VSOrderEntity extends VSEntity
{
    private $__objects = array();

    public function __construct()
    {
    }

    public function addObjects($data = array())
    {
        if (!empty($data)) {
            foreach ($data as $k => $v) {
                $this->__objects[$v['item_id']] = $v;
            }
        }
    }

    public function getOrderTotal()
    {
        if (empty($this->__objects)) {
            return 0;
        }

        $total = 0;
        foreach ($this->__objects as $obj) {
            $total += ($obj['price'] * $obj['amount']);
        }

        return $total;
    }

    public function getOrderDate()
    {
        return date(VSSetting::s('global_date_format_' . VSLanguageBackend::getInstance()->getContentLanguage()->getCode(), 'd/m/Y'), strtotime($this->getCreatedAt()));
    }
}
