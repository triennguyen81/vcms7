<?php
require_once __DIR__ . DS ."VSShipchungLocationEntity" . PHP_EXT;
class VSShipchungLocation extends VSLocation implements VSLocationInterface {
    public function getAreas($areaId = 0, $customVar = null) {
        switch($customVar) {
            case 'district':
                $url = VSSetting::s('location_shipchung_province_url',"http://services.shipchung.vn/api/merchant/rest/lading/province/");
                $varPrefix = "Province";
                break;
            case 'ward':
                $url = VSSetting::s('location_shipchung_ward_url',"http://services.shipchung.vn/api/merchant/rest/lading/ward/");
                $varPrefix = "Ward";
                break;
            default:
                $url = VSSetting::s('location_shipchung_city_url',"http://services.shipchung.vn/api/merchant/rest/lading/city");
                $varPrefix = "City";
                break;
        }

        if(0 == intval($areaId)) $url = VSSetting::s('location_shipchung_city_url',"http://services.shipchung.vn/api/merchant/rest/lading/city");
        else $url .= "/".$areaId;

        $response = VSRequest::doGet($url);
        if($response->status_code != 200) {
            throw new VSException("Lỗi kết nối API ShipChung: ".$response->status_code,'shipping_shipchung_connection_error');
        }

        $body = VSJson::decode($response->body);

        $areas = array();
        foreach($body['data'] as $row) {
            $area = new VSShipchungLocationEntity($row[$varPrefix.'Id'], $row[$varPrefix.'Name']);
            $areas[$area->getId()] = $area;
        }

        return $areas;
    }

    public function getProvinces() {
        return $this->getAreas();
    }
}
