<?php
/**
 * Class VSFileTypeUpload
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.2, File 1.1
 */

class VSFileTypeUpload {
    const NONE = 0;
    const ADMIN_UPLOAD = 1;
    const PUBLIC_UPLOAD = 2;

    const TYPE = array(
        self::NONE => 'Không',
        self::ADMIN_UPLOAD => 'Chỉ admin',
        self::PUBLIC_UPLOAD => 'Tất cả'
    );

    const LABEL = array(
        self::NONE => 'red',
        self::ADMIN_UPLOAD => 'yellow',
        self::PUBLIC_UPLOAD => 'blue'
    );
}
