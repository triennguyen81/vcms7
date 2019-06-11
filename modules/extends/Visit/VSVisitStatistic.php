<?php
/**
 * Class VSVisitStatistic
 * @category Module
 * @package Visit
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Visit 1.0
 */

class VSVisitStatistic {
    private $__total = 0;
    private $__totalActive = 0;
    private $__totalToday = 0;
    private $__totalThisWeek = 0;

    public function getTotalThisWeek() {
        return $this->__totalThisWeek;
    }

    public function setTotalThisWeek($totalThisWeek = 0) {
        $this->__totalThisWeek = $totalThisWeek;

        return $this;
    }

    public function getTotalToday() {
        return $this->__totalToday;
    }

    public function setTotalToday($totalToday = 0) {
        $this->__totalToday = $totalToday;

        return $this;
    }

    public function getTotal() {
        return $this->__total;
    }

    public function getTotalActive() {
        return $this->__totalActive;
    }

    public function setTotal($total = 0) {
        $this->__total = intval($total);

        return $this;
    }

    public function setTotalActive($totalActive = 0) {
        $this->__totalActive = intval($totalActive);

        return $this;
    }

    public function __construct() {
    }
}
