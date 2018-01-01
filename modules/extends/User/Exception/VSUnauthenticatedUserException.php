<?php
/**
 * Class VSUnauthenticatedUserException
 * @category Library
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSUnauthenticatedUserException extends VSException {
    public function __construct($msg,$key=null) {
        parent::__construct($msg, $key);
    }
}
