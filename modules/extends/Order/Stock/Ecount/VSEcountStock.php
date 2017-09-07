<?php

class VSEcountStock
{
    private $__zone    = array();
    private $__session = array();

    private function __postData($url = "", $data = array())
    {
        $jsonData = VSJson::encode($data);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
        ));

        $response = curl_exec($ch);

        $responseData = VSJson::decode($response);

        if ($responseData['Status'] != '200') {
            throw new VSException($responseData['MessageDetail'] . ": " . $responseData['Code']);
        }

        return $responseData;
    }

    public function getZoneName()
    {
        if (VSSetting::s('stock_ecount_use_default_zone', 1)) {
            return VSSetting::s('stock_ecount_default_zone', 'D');
        }

        $zone = $this->getZone();

        return $zone['ZONE'];
    }

    public function getZone()
    {
        if (!empty($this->__zone)) {
            return $this->__zone;
        }

        $ecountZoneURL = "https://oapi.ecounterp.com/OAPI/V1/Zone";
        $data          = array(
            'COM_CODE' => VSSetting::s('stock_ecount_company_code', ''),
        );

        $responseData = $this->__postData($ecountZoneURL, $data);

        $this->__zone = $responseData['Data'];

        return $this->__zone;
    }

    public function getSessionId()
    {
        $session = $this->getSession();

        return $session['SESSION_ID'];
    }

    public function getSession()
    {
        if (!empty($this->__session)) {
            return $this->__session;
        }

        $zoneName       = $this->getZoneName();
        $ecountLoginURL = "https://oapi.ecounterp.com/OAPI/V1/OAPILogin";

        $data = array(
            'ZONE'         => $zoneName,
            'COM_CODE'     => VSSetting::s('stock_ecount_company_code', ''),
            'USER_ID'      => VSSetting::s('stock_ecount_user_id', ''),
            'API_CERT_KEY' => VSSetting::s('stock_ecount_api_cert_key', ''),
            'LAN_TYPE'     => 'vi-VN',
        );

        $responseData = $this->__postData($ecountLoginURL, $data);

        $this->__session = $responseData['Data']['Datas'];

        return $this->__session;
    }

    public function postOrder(VSOrderEntity $order, $items = array())
    {
        $sessionId     = $this->getSessionId();
        $ecountSaleURL = "https://oapi" . $this->getZoneName() . ".ecounterp.com/OAPI/V1/Inventory/SaveSale?SESSION_ID=" . $sessionId;

        $modelPromotion     = VSModel::getInstance()->load('Promotion');
        $modelCouponCodeLog = VSModel::getInstance()->load($modelPromotion, 'CouponCode/CouponCodeLog');
        $modelCollaborator  = VSModel::getInstance()->load('Collaborator');

        $couponCode = $modelCouponCodeLog->getCodeByOrder($order->getId());

        if ($couponCode) {
            $promotion = $modelPromotion->getItem($couponCode->getPromotionId());
        }

        $orderDate = VSDateTime::createFromFormat("Y-m-d H:i:s", $order->getCreatedAt())->format('Ymd');

        // Build items parameters
        $saleDetails = array();
        foreach ($items as $item) {
            if (!$item->hasItems()) {
                $saleDetail = array(
                    'PROD_CD'      => trim($item->getSku()),
                    'PROD_DES'     => trim($item->getTitle()),
                    'N_QTY'        => $item->getQuantity(),
                    'N_PRICE'      => intval($item->getPrice()),
                    'N_SUPPLY_AMT' => intval($item->getTotal()),
                    'REQ_DATE'     => $orderDate,
                    'N_REQ_NO'     => $order->getId(),
                );

                $saleDetails[] = $saleDetail;
                continue;
            }

            foreach ($item->items() as $subItem) {
                $saleDetail = array(
                    'PROD_CD'      => trim($subItem->getSku()),
                    'PROD_DES'     => trim($subItem->getTitle()),
                    'N_QTY'        => $subItem->getQuantity(),
                    'N_PRICE'      => intval($subItem->getPrice()),
                    'N_SUPPLY_AMT' => intval($subItem->getSellPrice()) * $subItem->getQuantity(),
                    'REQ_DATE'     => $orderDate,
                    'N_REQ_NO'     => $order->getId(),
                );

                $saleDetails[] = $saleDetail;
            }
        }

        $empCD = '10003';

        if ($couponCode) {
            if (isset($couponCode->getObjects()['Collaborator'][0])) {
                $collaborator = $modelCollaborator->getItem($couponCode->getObjects()['Collaborator'][0]);
            }

            if (isset($collaborator) && $collaborator) {
                $empCD = $collaborator->getApiId();
            }
        }

        $data = array(
            'SESSION_ID' => $sessionId,
            'SaleList'   => array(
                array(
                    'SaleMaster'  => array(
                        'NO'      => $order->getId(),
                        'IO_DATE' => $orderDate,
                        'CUST'    => "00000",
                        'EMP_CD'  => $empCD,
                        'WH_CD'   => "RT2",
                        'P_DES2'  => $order->getName(),
                        'P_DES3'  => $order->getPhone(),
                        'P_DES4'  => $order->getEmail(),
                        'P_DES5'  => $order->getAddress(),
                    ),
                    'SaleDetails' => $saleDetails,
                ),
            ),
        );

        if (!empty($order->getUserId())) {
            $modelUser = VSModel::getInstance()->load("User");
            try {
                $user = $modelUser->getItem($order->getUserId());

                if (!empty($user->getBirthday())) {
                    $data['SaleList'][0]['SaleMaster']['P_DES6'] = 'Sinh nhật khách hàng: ' . date('d/m/Y', strtotime($user->getBirthday())) . '<br>';
                }
            } catch (VSException $e) {}
        }

        if ($couponCode) {
            $data['SaleList'][0]['SaleMaster']['P_DES6'] .= 'Mã khuyến mãi giảm giá: ' . $couponCode->getCode() . '<br>';

            if ($promotion->getValueType() == VSPromotionValueType::FIXED) {
                $valueStr       = 'Số tiền giảm: ';
                $beforeDiscount = $order->getTotal() + $promotion->getValue();
            } else {
                $valueStr       = '% giảm trên tổng đơn hàng: ';
                $beforeDiscount = $order->getTotal() / (1 - $promotion->getValue() / 100);
            }

            $data['SaleList'][0]['SaleMaster']['P_DES6'] .= $valueStr . $promotion->getValue() . '<br>' .
            'Giá trị đơn hàng trước giảm: ' . number_format($beforeDiscount, 2, ',', '.') . ' đ<br>' .
            'Giá trị đơn hàng sau giảm: ' . number_format($order->getTotal(), 2, ',', '.') . ' đ<br>';

            if ($collaborator) {
                $data['SaleList'][0]['SaleMaster']['P_DES6'] .= 'ID CTV: ' . $collaborator->getApiId() . '<br>' .
                'Tên CTV: ' . $collaborator->getName() . '<br>' .
                'Email CTV: ' . $collaborator->getEmail();

            }
        }

        $responseData = $this->__postData($ecountSaleURL, $data);
        VSDebug::logError($responseData);
    }
}
