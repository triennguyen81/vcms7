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
    const WAITING   = 1;
    const SENDING   = 2;
    const RESENDING = 3;
    const DONE      = 4;

    const STATUS = [
        self::WAITING   => 'waiting',
        self::SENDING   => 'sending',
        self::RESENDING => 'resending',
        self::DONE      => 'done',
    ];

    const ICONS = [
        self::WAITING   => 'fa fa-hourglass-half',
        self::SENDING   => 'fa fa-spin fa-spinner',
        self::RESENDING => 'fa fa-reply',
        self::DONE      => 'fa fa-check-square-o',
    ];

    const LABELS = [
        self::WAITING   => 'default',
        self::SENDING   => 'primary',
        self::RESENDING => 'warning',
        self::DONE      => 'success',
    ];
}
