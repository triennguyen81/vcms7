<?php
/**
 * Class VSEnvironmentModel
 * @category Module
 * @package Environment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Environment 1.0
 */

require_once __DIR__.DS.'API'.DS.'VSEnvironmentAPI'.PHP_EXT;

class VSEnvironmentModel extends VSModelBackend {
    public function getAPIController() {
        return VSEnvironmentAPI::getController();
    }
}
