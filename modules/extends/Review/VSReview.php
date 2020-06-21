<?php
/**
 * Class VSReview
 * The review of an object that contain review items.
 * @category Module
 * @package Review
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Review 1.0
 */

class VSReview
{
    private $__average = 0;
    private $__total = 0;
    private $__rate5 = 0;
    private $__rate4 = 0;
    private $__rate3 = 0;
    private $__rate2 = 0;
    private $__rate1 = 0;

    private $__items = [];

    public function rate5()
    {
        return $this->__rate5;
    }

    public function rate4()
    {
        return $this->__rate4;
    }

    public function rate3()
    {
        return $this->__rate3;
    }

    public function rate2()
    {
        return $this->__rate2;
    }

    public function rate1()
    {
        return $this->__rate1;
    }

    public function total()
    {
        return $this->__total;
    }

    public function average()
    {
        return $this->__average;
    }

    public function addItems($items = [])
    {
        $this->__items = $items;

        return $this;
    }
    public function getItems($items = [])
    {
        return $this->__items;
    }
    public function __construct($data = [])
    {
        $this->__average = floatval($data['avg_rate']);
        $this->__total = intval($data['sum_total']);

        if (!empty($data['sum_rate5'])) {
            $this->__rate5 = intval($data['sum_rate5']);
        }

        if (!empty($data['sum_rate4'])) {
            $this->__rate4 = intval($data['sum_rate4']);
        }

        if (!empty($data['sum_rate3'])) {
            $this->__rate3 = intval($data['sum_rate3']);
        }

        if (!empty($data['sum_rate2'])) {
            $this->__rate2 = intval($data['sum_rate2']);
        }

        if (!empty($data['sum_rate1'])) {
            $this->__rate1 = intval($data['sum_rate1']);
        }

    }
}
