<?php
/**
 * Class VSDateTimeRange
 * @category Library
 * @package DateTime
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, DateTime 1.1
 */

class VSDateTimeRange {
    protected $_startDate = null;
    protected $_endDate = null;

    /**
     * Create array of date in range.
     * @param  integer $max - Maximum elements of array.
     * @return array        - List of VSDateTime.
     */
    public function toArray($max = null, $outRange = true) {
        $date = clone $this->_startDate;
        if(null === $max) $endDate = $this->_endDate;
        else {
            $endDate = clone $date;
            $endDate->addDay(intval($max-1));
        }

        $numberOfDate = 1;
        $arrayDates = array();
        while(!$date->isLater($endDate)) {
            if(false === $outRange && $numberOfDate > $this->getTotalDays()) {
                break;
            }

            $arrayDates[] = clone $date;
            $date->addDay(1);

            $numberOfDate++;
        }

        return $arrayDates;
    }

    public function join($dateFormat = 'M jS', $step = 1, $separator = ',', $format = '') {
        $date = clone $this->_startDate;

        $arrayDates = array();
        while(!$date->isLater($this->_endDate)) {
            $arrayDates[] = $date->format($dateFormat);
            $date->addDay(1);
        }

        $stringDates = VSString::implode($separator, $arrayDates, $format);

        return $stringDates;
    }

    public function toString($format, $max = null, $separator = ' - ') {
        return $this->_startDate->format($format).$separator.$this->_endDate->format($format);
    }

    public function getTotalDays() {
        $diff = $this->_startDate->diff($this->_endDate);

        return $diff->days+1;
    }

    public function getEndDate() {
        return $this->_endDate;
    }

    public function getStartDate() {
        return $this->_startDate;
    }

    public static function createFromFormat($format, $stringStartDate = '', $stringEndDate = '') {
        $now = VSDateTime::create();

        if(!empty($stringStartDate)) $startDate = VSDateTime::createFromFormat($format, $stringStartDate);
        else $startDate = $now;

        if(!empty($stringEndDate)) $endDate = VSDateTime::createFromFormat($format, $stringEndDate);
        else $endDate = $now;

        return new self($startDate, $endDate);
    }

    public static function create(VSDateTime $startDate = null, VSDatetime $endDate = null) {
        if(null === $startDate) $startDate = VSDateTime::create();
        if(null === $endDate) $endDate = VSDateTime::create();

        return new self($startDate, $endDate);

    }

    public function __construct(VSDateTime $startDate = null, VSDateTime $endDate = null) {
        $this->_startDate = $startDate;
        $this->_endDate = $endDate;
    }
}
