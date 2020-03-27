<?php
/**
 * Class VSFileTypeObject
 * @category Library
 * @package File
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, File 1.1
 */

class VSFileTypeObject implements VSFileTypeInterface {
    public function canCreateThumb() {
        return false;
    }
    
    public function getThumbURL(VSFileEntity $file, $width = 0, $height = 0, $cropMethod = 0, $backgroundColor = '')
    {
        // Just put here for later code
        return '';
    }
}
