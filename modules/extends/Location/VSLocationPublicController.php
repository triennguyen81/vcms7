<?php
/**
 * Class VSLocationPublicController
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once __DIR__.DS."VSAreaEntity.php";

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
    }

    public function postChildren() {
        $parentId = $this->request->vs(2);
        $type = $this->request->post('type');
        $result = array('status' => true, 'message' => '');

        try {
            $customVar = "city";
            // Switch value map to shipchung
            switch($type) {
                case 'district': $customVar = "province"; break;
                case 'ward': $customVar = "ward"; break;
            }

            $areas = $this->__getAreas($parentId, $customVar);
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
            switch($type) {
                case 'district': $customVar = 'province'; break;
                case 'ward': $customVar = 'ward'; break;
            }
            $areas = $this->__getAreas($parentId, $customVar);
            $data = array();
            foreach($areas as $areaId => $area) {
                $data[$areaId] = $area->getTitle();
            }
ddd("go here");
            $result['areas'] = $data;
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }
    /**
     * Using Shipchung API
     * This function is just temporary. Need to place them to API Controller later.
     * @param  integer $areaId - Parent area id to get children.
     * @param  string  $customVar - Type of area.
     * @return array - List of area entity.
     */
    private function __getAreas($areaId = 0, $customVar = null) {
        switch($customVar) {
            case 'province':
                $url = VSSetting::s('shipping_shipchung_province_url',"http://services.shipchung.vn/api/merchant/rest/lading/province/");
                $varPrefix = "Province";
                break;
            case 'ward':
                $url = VSSetting::s('shipping_shipchung_ward_url',"http://services.shipchung.vn/api/merchant/rest/lading/ward/");
                $varPrefix = "Ward";
                break;
            default:
                $url = VSSetting::s('shipping_shipchung_city_url',"http://services.shipchung.vn/api/merchant/rest/lading/city");
                $varPrefix = "City";
                break;
        }

        if(0 == intval($areaId)) $url = VSSetting::s('shipping_shipchung_city_url',"http://services.shipchung.vn/api/merchant/rest/lading/city");
        else $url .= $areaId;

        $response = VSRequest::doGet($url);
        if($response->status_code != 200) {
            throw new VSException("Lỗi kết nối API ShipChung: ".$response->status_code,'shipping_shipchung_connection_error');
        }

        $body = VSJson::decode($response->body);

        $areas = array();
        foreach($body['data'] as $row) {
            $area = new VSAreaEntity($row[$varPrefix.'Id'], $row[$varPrefix.'Name']);
            $areas[$area->getId()] = $area;
        }

        return $areas;
    }
}
