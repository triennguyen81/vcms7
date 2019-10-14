<?php
/**
 * Class VSBookingStatus
 * @category Module
 * @package Hospital
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1
 */

class VSBookingStatus {
    const NOT_VIEWED = 0;
    const VIEWED = 1;
    const REPLIED = 2;
    const CONFIRMED = 3;

    const STATUS = [
        self::NOT_VIEWED => 'Mới',
        self::VIEWED => 'Đã xem',
        self::REPLIED => 'Đã phản hồi',
        self::CONFIRMED => 'Đã xác nhận'
    ];

    const LABEL = [
        self::NOT_VIEWED => 'danger',
        self::VIEWED => 'warning',
        self::REPLIED => 'info',
        self::CONFIRMED => 'success'
    ];
}
