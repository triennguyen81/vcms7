<?php
/**
 * Class VSUserOrderEventHandler
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Location 1.1.1
 */

class VSLocationUserEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public function init() {
        VSEvent::listen('user/info',"VSLocationUserEventHandler::loadAreas");
    }

    public static function loadAreas() {
        $modelLocation = VSModel::load('Location');
        $apiController = $modelLocation->getAPIController();
        // Sapakitchen have north, south,... areas. So need to overwrite this
        $areas = $apiController->getProvinces();
        // Incompleted function
        // ddd($areas);
    }
}
