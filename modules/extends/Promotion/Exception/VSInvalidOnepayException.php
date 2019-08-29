<?php
/**
 * Class VSInvalidOnepayException
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.3
 */
class VSInvalidOnepayException extends VSException {
    public function __construct($msg,$key=null) {
        parent::__construct($msg, $key);

        $numArgument = func_num_args();
        if($numArgument > 2) {
            $arguments = array_slice(func_get_args(),2);
            foreach($arguments as $argument) {
                $this->_vars[] = $argument;
            }
        }
    }
}
