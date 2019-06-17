<?php
/**
 * Class VSControllerERP
 * This file is another branch and contain controller library method for ERP Appication.
 * @category Library
 * @package Controller
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Controller 1.0
 */

class VSControllerERP extends VSControllerBackend {
    public $admin = null;

    public function __contruct() {
        parent::__construct();
        $this->admin = VSAdmin::getAuthenticated();
    }

    public function getDateTimeRange() {
        $startDateTime = $this->getStartDateTime();
        $endDateTime = $this->getEndDateTime();
        $dateTimeRange = VSDateTimeRange::createFromFormat(VSDateTime::DB_DATETIME, $startDateTime, $endDateTime);

        return $dateTimeRange;
    }

    /**
     * Get saved start date in session. Using for report.
     * If there is no saved start date, return 7 days ago.
     * @return string - Iso Date string.
     */
    public function getStartDateTime() {
        $stringStartDateTime = VSSessionERP::get('saved_start_datetime');
        if(!empty($stringStartDateTime)) return $stringStartDateTime;

        $startDateTime = VSDateTime::create()->subtractDay(7);
        $stringStartDateTime = $startDateTime->format(VSDateTime::DB_DATETIME);
        $this->saveStartDate($stringStartDateTime);

        return $stringStartDateTime;
    }

    /**
     * Get saved end date in session. Using for report.
     * If there is no saved end date, return current.
     * @return string - Iso Date string.
     */
    public function getEndDateTime() {
        $stringEndDateTime = VSSessionERP::get('saved_end_datetime');
        if(!empty($stringEndDateTime)) return $stringEndDateTime;

        $endDateTime = VSDateTime::create();
        $stringEndDateTime = $endDateTime->format(VSDateTime::DB_DATETIME);
        $this->saveEndDateTime($stringEndDateTime);

        return $stringEndDateTime;
    }

    public function saveEndDateTime($dateTime = '') {
        VSSessionERP::set('saved_end_datetime', $dateTime);
    }

    public function saveStartDateTime($dateTime = '') {
        VSSessionERP::set('saved_start_datetime', $dateTime);
    }

    /**
     * Get saved date time range in session. Using for report.
     * @return VSDateTimeRange
     */
    public function getDateRange() {
        $startDate = $this->getStartDate();
        $endDate = $this->getEndDate();
        $dateTimeRange = VSDateTimeRange::createFromFormat(VSDateTime::DB_DATE, $startDate, $endDate);

        return $dateTimeRange;
    }

    /**
     * Get saved start date in session. Using for report.
     * If there is no saved start date, return 7 days ago.
     * @return string - Iso Date string.
     */
    public function getStartDate() {
        $stringStartDate = VSSessionERP::get('saved_start_date');
        if(!empty($stringStartDate)) return $stringStartDate;

        $startDate = VSDateTime::create()->subtractDay(7);
        $stringStartDate = $startDate->format(VSDateTime::DB_DATE);
        $this->saveStartDate($stringStartDate);

        return $stringStartDate;
    }

    /**
     * Get saved end date in session. Using for report.
     * If there is no saved end date, return today.
     * @return string - Iso Date string.
     */
    public function getEndDate() {
        $stringEndDate = VSSessionERP::get('saved_end_date');
        if(!empty($stringEndDate)) return $stringEndDate;

        $endDate = VSDateTime::create();
        $stringEndDate = $endDate->format(VSDateTime::DB_DATE);
        $this->saveEndDate($stringEndDate);

        return $stringEndDate;
    }

    public function saveEndDate($date = '') {
        VSSessionERP::set('saved_end_date', $date);
    }

    public function saveStartDate($date = '') {
        VSSessionERP::set('saved_start_date', $date);
    }

    /**
     * Save date to session when user choose date.
     */
    public function saveDateRange() {
        $this->saveStartDate($this->request->get('start_date'));
        $this->saveEndDate($this->request->get('end_date'));

        VSRedirect::to(VSRequest::referrer());
    }
}
