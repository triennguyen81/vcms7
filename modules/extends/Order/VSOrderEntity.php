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

        return $this;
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

    public function getObjects()
    {
        if (empty($this->__objects) || !is_array($this->__objects)) {
            return array();
        }

        return $this->__objects;
    }

    public function getObjectData($objectId, $data = '')
    {
        if (empty($this->__objects)) {
            return '';
        }

        if (!isset($this->__objects[$objectId][$data])) {
            return '';
        }

        return $this->__objects[$objectId][$data];
    }

    public function getOrderDate()
    {
        return date(VSSetting::s('global_date_format_' . VSLanguageBackend::getInstance()->getContentLanguage()->getCode(), 'd/m/Y'), strtotime($this->getCreatedAt()));
    }

    public function checkStatusNew()
    {
        if ($this->getStatus() === VSOrderModel::STATUS_NEW) {
            return true;
        }

        return false;
    }

    public function checkStatusProcessed()
    {
        if ($this->getStatus() === VSOrderModel::STATUS_PROCESSED) {
            return true;
        }

        return false;
    }

    public function checkStatusSuccess()
    {
        if ($this->getStatus() === VSOrderModel::STATUS_SUCCESS) {
            return true;
        }

        return false;
    }

    public function checkStatusCancel()
    {
        if ($this->getStatus() === VSOrderModel::STATUS_CANCEL) {
            return true;
        }

        return false;
    }
}
