<?php
/**
 * Class VSEmailTaskStatus
 * @category Module
 * @package Email
 * @author Dinh Nguyen <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSEmailTaskStatus
{
    const WAITING     = 1;
    const PROGRESSING = 2;
    const SENDING     = 3;
    const PAUSING     = 4;
    const RESENDING   = 5;
    const DONE        = 6;

    const STATUS = [
        self::WAITING     => 'Chờ kích hoạt',
        self::PROGRESSING => 'Đang xử lý',
        self::SENDING     => 'Đang gửi mail',
        self::PAUSING     => 'Tạm ngừng',
        self::RESENDING   => 'Đang gửi lại',
        self::DONE        => 'Hoàn thành',
    ];

    const ICONS = [
        self::WAITING     => 'fa fa-hourglass',
        self::PROGRESSING => 'fa fa-hourglass-half',
        self::SENDING     => 'fa fa-spin fa-spinner',
        self::PAUSING     => 'fa fa-pause-circle',
        self::RESENDING   => 'fa fa-reply',
        self::DONE        => 'fa fa-check-square-o',
    ];

    const LABELS = [
        self::WAITING     => 'default',
        self::PROGRESSING => 'primary',
        self::SENDING     => 'primary',
        self::PAUSING     => 'warning',
        self::RESENDING   => 'primary',
        self::DONE        => 'success',
    ];
}
