<?php
/**
 * Class VSShipchungLocationAPI
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.4, Location 1.0
 */

require_once __DIR__ . DS ."VSShipchungLocation" . PHP_EXT;

class VSShipchungLocationAPI extends VSLocationAPI implements VSLocationAPIInterface {
    private $__cachePath = VS_CACHE_PATH."API".DS."Shipchung".DS;

    public function getWardName($wardId = 0, $districtId = 0) {
        return $this->getAreaName($wardId, $districtId, "ward");
    }

    public function getDistrictName($districtId = 0, $provinceId = 0) {
        return $this->getAreaName($districtId, $provinceId, "district");
    }

    public function getProvinceName($provinceId = 0) {
        return $this->getAreaName($provinceId);
    }

    public function getAreaName($areaId = 0, $parentId = 0, $type = "") {
        if(empty($areaId)) return '';
        if(empty($type)) $type = "province";

        $areas = $this->getAreas($parentId, $type);
        if(!isset($areas[$areaId])) return '';

        $area = $areas[$areaId];
        if(!$area instanceof VSLocationEntity) return '';

        return $area->getTitle();
    }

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

    public function getAreas($parentId = 0) {
        $args = func_get_args();

        $customVar = '';
        if(count($args) > 1) $customVar = $args[1];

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

        $areaData = $this->__loadAreaData($url, $parentId, $varPrefix);

        $areas = array();
        foreach($areaData as $row) {
            $area = new VSShipchungLocation($row[$varPrefix.'Id'], $row[$varPrefix.'Name']);
            $areas[$area->getId()] = $area;
        }

        return $areas;
    }

    public function getProvinces() {
        return $this->getAreas();
    }
}
