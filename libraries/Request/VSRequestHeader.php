<?php
/**
 * Class VSRequestHeader
 * Class contain methods to control PHP headers functions.
 * @category Library
 * @package Request
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.5, Request 1.1
 */

class VSRequestHeader {
    public function set($header = '', $replace = true, $httpResponseCode = false) {
        if(false === $httpResponseCode) {
            header($header, $replace);
            return;
        }

        header($header, $replace, $httpResponseCode);
    }
}
