<?php
/**
 * Class VSModelERP
 * This class extends VSModelBackend but add more useful functions for ERP Library.
 * By this way, the VSModelBackend will not be heavy.
 * @category Module
 * @package Model
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Model 1.2
 */

class VSModelERP extends VSModelBackend {
    public $lang = null;

    public function __construct() {
        parent::__construct();
        $this->lang = VSLanguageBackend::getInstance();
    }

    /**
     * Parse a VSDateTime object to string of output date.
     * @param  VSDateTime $date [description]
     * @return string - Parsed date string.
     */
    public function parseOutputDate(VSDateTime $date) {
        return $date->format($this->lang->t('datetime_format_input_date','d/m/Y'));
    }

    /**
     * Parse date input data, if it's empty, make it's today.
     * @param  string $dateString
     * @return VSDateTime
     */
    public function parseInputDate($dateString = '') {
        $date = null;

        if(empty($dateString)) $date = VSDateTime::create();
        else {
            $date = VSDateTime::createFromFormat(
                $this->lang->t('datetime_format_input_date','d/m/Y'), $dateString
            );
        }

        return $date;
    }
}
