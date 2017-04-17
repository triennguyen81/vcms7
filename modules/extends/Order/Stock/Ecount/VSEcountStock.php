<?php

class VSEcountStock {
    public function getSession() {
        $ecountLoginURL = "https://oapi.ecounterp.com/OAPI/V1/OAPILogin";

        $loginData = VSJson::encode(array(
            'COM_CODE' => VSSetting::s('stock_ecount_company_code',''),
            'USER_ID' => VSSetting::s('stock_ecount_user_id',''),
            'API_CERT_KEY' => VSSetting::s('stock_ecount_api_cert_key',''),
            'LAN_TYPE' => 'vi-VN'
        ));
        ddd($loginData);
        $data = VSRequest::doPost($loginData, $ecountLoginURL, array(
            'Content-Type: application/json'
        ));
        ddd($data);
    }

    public function postOrder() {
        $this->getSession();
    }
}
