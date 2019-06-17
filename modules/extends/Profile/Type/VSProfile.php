<?php
/**
 * Define all constant types of Profile.
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Hospital 1.1
 */

class VSProfileGender {
    const MALE = 1;
    const FEMALE = 2;
    const GAY = 3;
    const LESBIAN = 4;
    const TRANSGENDER = 5;
    const BISEXUAL = 6;
    const OTHER = 7;

    const TYPE = [
        self::MALE => 'Nam',
        self::FEMALE => 'Nữ',
        self::GAY => 'Gay',
        self::LESBIAN => 'Les',
        self::TRANSGENDER => 'Chuyển giới',
        self::BISEXUAL => 'Lưỡng tính',
        self::OTHER => 'Không xác định'
    ];
}
