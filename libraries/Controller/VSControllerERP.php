<?php
/**
 * Class VSControllerERP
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

    public function getStartDate() {
        return VSSession::get('ERP_saved_start_date');
    }

    public function getEndDate() {
        return VSSession::get('ERP_saved_end_date');
    }

    public function saveEndDate() {
        $endDate = $this->request->get('end_date');
        VSSession::set('ERP_saved_end_date', $endDate);
    }

    public function saveStartDate() {
        $startDate = $this->request->get('start_date');
        VSSession::set('ERP_saved_start_date', $startDate);
    }

    /**
     * Save date to session when user choose date.
     */
    public function saveDateRange() {
        $this->saveStartDate();
        $this->saveEndDate();

        VSRedirect::to(VSRequest::referrer());
    }
}
