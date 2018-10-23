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
    /**
     * Get API Controller by specified name.
     * @param  string $apiName - Name of API to get Controller.
     * @return object - Environment API controller.
     */
    public function getAPIController($apiName = '', VSController $mainController = null) {
        return VSEnvironmentAPI::getController($apiName, $mainController);
    }
}
