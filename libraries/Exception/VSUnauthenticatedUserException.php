<?php
/**
 * Class VSUnauthenticatedUserException
 * @category Library
 * @package Exception
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSUnauthenticatedUserException extends VSException {
    public function __construct($msg,$key=null) {
        parent::__construct($msg, $key);
    }
}
