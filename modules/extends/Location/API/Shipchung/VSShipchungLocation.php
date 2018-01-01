<?php
/**
 * Class VSShipchungLocation
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.4, Location 1.0
 */

class VSShipchungLocation extends VSLocation implements VSLocationInterface {
    public function __construct($id = 0, $title = "") {
        parent::__construct($id, $title);
    }
}
