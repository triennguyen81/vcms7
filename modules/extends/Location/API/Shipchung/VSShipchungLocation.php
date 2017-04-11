<?php
require_once __DIR__ . DS ."VSShipchungLocationEntity" . PHP_EXT;
class VSShipchungLocation extends VSLocation implements VSLocationInterface {
    private $__cachePath = VS_CACHE_PATH."API".DS."Shipchung".DS;

    private function __loadAreaData($url = "", $areaId = 0, $varPrefix = "City") {
        // Identify cache path
        if(VSSetting::s('shipping_shipchung_enable_cache',1)) {
            $jsonPath = $this->__cachePath.$varPrefix;
            if(!empty($areaId)) $jsonPath .= "-".$areaId;
            $jsonPath .= ".json";

            if(VSFile::exists($jsonPath)) {
                $areaData = VSJson::decodeFile($jsonPath);
                if(!empty($areaData)) return $areaData;
            }
        }

        if(0 == intval($areaId)) $url = VSSetting::s('shipping_shipchung_city_url',"http://services.shipchung.vn/api/merchant/rest/lading/city");
        else $url .= "/".$areaId;

        $response = VSRequest::doGet($url);
        if($response->status_code != 200) {
            throw new VSException("Lỗi kết nối API ShipChung: ".$response->status_code,'shipping_shipchung_connection_error');
        }

        $body = VSJson::decode($response->body);
        $areaData = $body['data'];

        // Create cache so later we don't have to pull data from Shipchung anymore
        if(VSSetting::s('shipping_shipchung_enable_cache',1)) {
            if(!VSFile::exists($this->__cachePath)) {
                VSDir::create($this->__cachePath);
            }

            $jsonData = VSJson::encode($body['data']);
            VSFile::write($jsonPath,$jsonData);
        }

        return $areaData;
    }

    public function getAreas($areaId = 0, $customVar = null) {
        switch($customVar) {
            case 'district':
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

        $areaData = $this->__loadAreaData($url, $areaId, $varPrefix);

        $areas = array();
        foreach($areaData as $row) {
            $area = new VSShipchungLocationEntity($row[$varPrefix.'Id'], $row[$varPrefix.'Name']);
            $areas[$area->getId()] = $area;
        }

        return $areas;
    }

    public function getProvinces() {
        return $this->getAreas();
    }
}
