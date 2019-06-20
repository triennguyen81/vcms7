<?php
/**
 * Class VSURLEntity
 * @category Library
 * @package URL
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSURLEntity {
    private $__value = '';

    public function __toString() {
        return $this->__value;
    }
    
    public function __construct($URL = '') {
        $this->__value = $URL;
    }
}
