<?php
/**
 * Class VSWarehouseTargetWeekdaysEntity
 * @category Module
 * @package Warehouse
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.5, Warehouse 1.1
 */

class VSWarehouseTargetWeekdaysEntity extends VSEntity
{
    public function dayQuantity(VSDateTime $date)
    {
        $stringWeekDay = $date->format('l');
        $quantity      = $this->{'get' . $stringWeekDay}();

        return $quantity;
    }

    public function getNeededOrderQuantity($totalDays = 0)
    {
        if (empty($totalDays)) {
            return 0;
        }

        $count    = 1;
        $quantity = 0;
        $today    = VSDateTime::create();
        while ($count <= $totalDays) {
            $today->addDay(1);
            $quantity += $this->dayQuantity($today);
            $count++;
        }

        return $quantity;
    }
}
