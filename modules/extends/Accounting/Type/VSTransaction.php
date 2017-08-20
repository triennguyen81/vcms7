<?php
/**
 * Class VSAccountingTransactionType
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, Accounting 1.0
 */

class VSAccountingTransactionType {
    const DEPOSIT = 1;
    const WITHDRAW = 2;

    const TYPE = array(
        self::DEPOSIT => 'Thu',
        self::WITHDRAW => 'Chi'
    );
}
