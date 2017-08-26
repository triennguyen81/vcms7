<?php
/**
 * Class VSControllerERP
 * This file is another branch and contain controller library method for ERP Appication.
 * @category Library
 * @package Controller
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Controller 1.0
 */

class VSControllerERP extends VSControllerBackend {
    public function __contruct() {
        parent::__construct();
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
        $stringStartDate = $startDate->format('Y-m-d');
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
        $stringEndDate = $endDate->format('Y-m-d');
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
