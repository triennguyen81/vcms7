<?php
/**
 * Class VSDateTimeRange
 * @category Library
 * @package DateTime
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSDateTimeRange {
    protected $_startDate = null;
    protected $_endDate = null;

    public function toString($format, $separator = ' - ') {
        return $this->_startDate->format($format).$separator.$this->_endDate->format($format);
    }

    public function getTotalDays() {
        $diff = $this->_startDate->diff($this->_endDate);

        return $diff->days;
    }

    public function getEndDate() {
        return $this->_endDate;
    }

    public function getStartDate() {
        return $this->_startDate;
    }

    public static function createFromFormat($format, $stringStartDate = '', $stringEndDate = '') {
        $now = VSDatetime::create();

        if(!empty($stringStartDate)) $startDate = VSDateTime::createFromFormat($format, $stringStartDate);
        else $startDate = $now;

        if(!empty($stringEndDate)) $endDate = VSDateTime::createFromFormat($format, $stringEndDate);
        else $endDate = $now;

        return new self($startDate, $endDate);
    }

    public function __construct(VSDateTime $startDate = null, VSDateTime $endDate = null) {
        $this->_startDate = $startDate;
        $this->_endDate = $endDate;
    }
}
