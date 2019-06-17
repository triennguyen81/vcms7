<?php
/**
 * Class VSFileSearch
 * @category Module
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 2.0
 */

class VSFileSearch {
    const ALL = 1; // Search all
    const FOLDER = 2; // Folder search only
    const FILE = 3; // File search only

    const TYPE = array(
        self::ALL => 'Tất cả',
        self::FOLDER => 'Thư mục',
        self::FILE => 'File'
    );
}
