<?php
/**
 * Class VSModelERP
 * This class extends VSModelBackend but add more useful functions for ERP Library.
 * By this way, the VSModelBackend will not be heavy.
 * @category Module
 * @package Model
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Model 1.2
 */

class VSModelERP extends VSModelBackend {
    /**
     * Parse date input data, if it's empty, make it's today.
     * @param  string $dateString
     * @return VSDateTimeEntity
     */
    public function parseInputDate($dateString = '') {
        $date = null;

        if(empty($dateString)) $date = VSDateTime::create();
        else {
            $language = VSLanguageBackend::getInstance();
            $date = VSDateTime::createFromFormat(
                $language->t('datetime_format_input_date','d/m/Y'), $dateString
            );
        }

        return $date;
    }
}
