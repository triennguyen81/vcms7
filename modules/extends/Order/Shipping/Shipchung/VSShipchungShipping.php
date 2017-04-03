<?php
require_once __DIR__ . DS ."VSShipchungShippingEntity" . PHP_EXT;
class VSShipchungShipping extends VSShipping implements VSShippingInterface {

    public function calculate($data = array()) {
        if(empty($data['cod'])) $data['cod'] = VSSetting::s('shipping_shipchung_cod',2);
        if(empty($data['service'])) $data['service'] = VSSetting::s('shipping_shipchung_service',2); // 1: slow, 2: fast
        if(empty($data['protected'])) $data['protected'] = VSSetting::s('shipping_shipchung_protected',2);
        if(empty($data['checking'])) $data['checking'] = VSSetting::s('shipping_shipchung_checking',1);
        if(empty($data['fragile'])) $data['fragile'] = VSSetting::s('shipping_shipchung_fragile',1);
        if(empty($data['payment'])) $data['payment'] = VSSetting::s('shipping_shipchung_payment',2);

        $postData = array(
            'From' => array(
                'City' => VSSetting::s('shipping_shipchung_from_city_id',52),
                'Province' => VSSetting::s('shipping_shipchung_from_province_id',569),
                'Ward' => VSSetting::s('shipping_shipchung_from_ward_id',4312),
            ),
            'To' => array(
                'City' => $data['provinceId'],
                'Province' => $data['districtId'],
                'Ward' => $data['wardId']
            ),
            'Order' => array(
                'Amount' => $data['amount'],
                'Weight' => $data['weight'],
                'BoxSize' => $data['boxSize']
            ),
            'Config' => array(
                'Service' => $data['service'], // 1: slow, 2: fast
                'CoD' => $data['cod'],
                'Protected' => $data['protected'],
                'Checking' => $data['checking'],
                'Fragile' => $data['fragile'],
                'Payment' => $data['payment']
            ),
            'MerchantKey' => VSSetting::s('shipping_shipchung_merchant_key',"merchant_key_setting_value")
        );

        $url = VSSetting::s('shipping_shipchung_calculate_url',"http://services.shipchung.vn/api/rest/courier/calculate");
        $response = VSRequest::doPost($postData,$url);
        if($response->status_code != 200) {
            throw new VSException("Lỗi kết nối API ShipChung: ".$response->status_code,'shipping_shipchung_connection_error');
        }

        $body = VSJson::decode($response->body);

        return $body['data']['collect'];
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

        if(0 == intval($areaId)) $url = VSSetting::s('shipping_shipchung_city_url',"http://services.shipchung.vn/api/merchant/rest/lading/city");
        else $url .= "/".$areaId;

        $response = VSRequest::doGet($url);
        if($response->status_code != 200) {
            throw new VSException("Lỗi kết nối API ShipChung: ".$response->status_code,'shipping_shipchung_connection_error');
        }

        $body = VSJson::decode($response->body);

        $areas = array();
        foreach($body['data'] as $row) {
            $area = new VSShippingAreaEntity($row[$varPrefix.'Id'], $row[$varPrefix.'Name']);
            $areas[$area->getId()] = $area;
        }

        return $areas;
    }

    public function getProvinces() {
        return $this->getAreas();
    }

    public function create(VSOrderEntity $order, $data=array()){
        if(VSSetting::s('shipping_shipchung_enable', 1) == 0) return 0;
        
        if(empty($data['cod'])) $data['cod'] = VSSetting::s('shipping_shipchung_cod',2);
        if(empty($data['service'])) $data['service'] = VSSetting::s('shipping_shipchung_service',2); // 1: slow, 2: fast
        if(empty($data['protected'])) $data['protected'] = VSSetting::s('shipping_shipchung_protected',2);
        if(empty($data['checking'])) $data['checking'] = VSSetting::s('shipping_shipchung_checking',1);
        if(empty($data['fragile'])) $data['fragile'] = VSSetting::s('shipping_shipchung_fragile',1);
        if(empty($data['payment'])) $data['payment'] = VSSetting::s('shipping_shipchung_payment',2);

        $quantity = 0;
        $itemTitles = array();
        foreach ($order->items() as $key => $item) {
            $quantity += $item->getQuantity();
            $itemTitles[] = $item->getTitle();
        }
        $productName = VSString::implode(",",$itemTitles);

        $postData = array(
            'From' => array(
                'Name'      => VSSetting::s('shipping_shipchung_from_name',"Nguyễn Thị Thu Thơm"),
                'Phone'     => VSSetting::s('shipping_shipchung_from_phone',"0123456789"),
                'Address'   => VSSetting::s('shipping_shipchung_from_name',"1234 ABC"),
                'City'      => VSSetting::s('shipping_shipchung_from_city_id',52),
                'Province' => VSSetting::s('shipping_shipchung_from_province_id',569),
                'Ward' => VSSetting::s('shipping_shipchung_from_ward_id',4312),
            ),
            'To' => array(
                'Name'      => $order->getReceiverName(),
                'Phone'     => $order->getReceiverPhone(),
                'Address'   => $order->getReceiverAddress(),
                'City' => $order->getReceiverProvince(),
                'Province' => $order->getReceiverDistrict(),
                'Ward' => $order->getReceiverWard(),
                'Email' => $order->getReceiverEmail()
            ),
            'Order' => array(
                'Amount' => $order->getTotal(),
                'Weight' => '',// chua tinh duoc khoi luong
                'Code'   => $order->getCode(),//chua tao don hang -> chua co code
                'Quantity'   => $quantity,
                'ProductName' => $productName
            ),
            'Config' => array(
                'Service' => $data['service'], // 1: slow, 2: fast
                'CoD' => $data['cod'],
                'Protected' => $data['protected'],
                'Checking' => $data['checking'],
                'Fragile' => $data['fragile'],
                'Payment' => $data['payment']
            ),
            'Courier'     => "1", //Id chuyen phat nhanh
            'Domain'     => $_SERVER['HTTP_HOST'],
            'MerchantKey' => VSSetting::s('shipping_shipchung_merchant_key',"merchant_key_setting_value")
        );

        $url = VSSetting::s('shipping_shipchung_create_url',"http://services.shipchung.vn/api/rest/courier/create");
        $response = VSRequest::doPost($postData,$url);
        if($response->status_code != 200) {
            throw new VSException("Lỗi kết nối API ShipChung: ".$response->status_code,'shipping_shipchung_connection_error');
        }

        $body = VSJson::decode($response->body);

        return $body['data']['MoneyCollect'];
    }
}
