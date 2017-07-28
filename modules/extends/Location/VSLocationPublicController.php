<?php
/**
 * Class VSLocationPublicController
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.4, Location 1.0
 */

class VSLocationPublicController extends VSControllerPublic {
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    public function __construct()
    {
        parent::__construct();
        $this->model = VSModel::getInstance()->load($this);
    }

    public function postChildren() {
        $parentId = $this->request->vs(2);
        $type = $this->request->post('type');
        $result = array('status' => true, 'message' => '');

        try {
            $locationController = $this->model->getAPIController();
            $areas = $locationController->getAreas($parentId, $type);
            $data = array();
            foreach($areas as $areaId => $area) {
                $data[$areaId] = $area->getTitle();
            }

            $result['areas'] = $data;
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function children() {
        $parentId = $this->request->vs(2);
        $type = $this->request->post('type');
        $result = array('status' => true, 'message' => '');

        try {
            $areas = $this->__getAreas($parentId, $type);
            $data = array();
            foreach($areas as $areaId => $area) {
                $data[$areaId] = $area->getTitle();
            }

            $result['areas'] = $data;
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }
}
