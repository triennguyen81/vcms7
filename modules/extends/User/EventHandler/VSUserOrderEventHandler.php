<?php
/**
 * Class VSUserOrderEventHandler
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, User 1.3
 */

class VSUserOrderEventHandler extends VSEventHandler implements VSEventHandlerInterface {
    public $modelUser = null;

    public function init() {
        $this->modelUser = VSModel::getInstance()->load('User');
        VSEvent::listen('order/receiver/info',"VSUserOrderEventHandler::loadReceiverInfo");
    }

    public static function postReceiverInfo() {
        // Get locations
        $shippingController = $this->__getShippingController();
        $vars['provinces']  = $shippingController->getProvinces();
        // Get list of districts with from selected user's, receiver's, billing's province
        $districts = array();
        if (!empty($data['province'])) {
            $districts        = $shippingController->getAreas($data['province'], 'district');
            $var['districts'] = $districts;
        }
        if (!empty($data['receiver_province'])) {
            $receiver_districts         = $shippingController->getAreas($data['receiver_province'], 'district');
            $vars['receiver_districts'] = $receiver_districts;
        }
        if (!empty($data['billing_province'])) {
            $billing_districts         = $shippingController->getAreas($data['billing_province'], 'district');
            $vars['billing_districts'] = $billing_districts;
        }
        // Get list of wards with from selected user's, receiver's, billing's province
        $wards = array();
        if (!empty($data['district'])) {
            $wards         = $shippingController->getAreas($data['district'], 'ward');
            $vars['wards'] = $wards;
        }
        if (!empty($data['receiver_ward'])) {
            $receiver_wards         = $shippingController->getAreas($data['receiver_district'], 'ward');
            $vars['receiver_wards'] = $wards;
        }
        if (!empty($data['billing_ward'])) {
            $billing_wards          = $shippingController->getAreas($data['billing_district'], 'ward');
            $vars['receiver_wards'] = $wards;
        }
        // Calculate shipping
        $shippingFee = 0;
        if (!empty($data['receiver_ward'])) {
            $shippingData = array(
                'provinceId' => $data['receiver_province'],
                'districtId' => $data['receiver_district'],
                'wardId'     => $data['receiver_ward'],
                'amount'     => $cart->total(),
            );

            $shippingFee = $shippingController->calculate($shippingData);
        }

        $vars['shippingFee'] = $shippingFee;
    }

    public static function loadReceiverInfo(VSUserEntity $user) {
        $modelReceiver = VSModel::getInstance()->load($this->modelUser, "Receiver");
        $receiver      = $modelReceiver->getByUser($user);
        if (false === $receiver) {
            $receiver = $user;
        }

        // Get locations
        $shippingController = $this->__getShippingController();
        $provinces          = $shippingController->getProvinces();
        // Process for logged in user
        $districts   = array();
        $wards       = array();
        $receiver_districts = array();
        $receiver_wards = array();
        $shippingFee = null;
        if (false !== $receiver) {
            // Get districts from user's province
            $receiver_districts = $shippingController->getAreas($receiver->getProvince(), 'district');
            // Get wards from user's district
            $receiver_wards = $shippingController->getAreas($receiver->getDistrict(), 'ward');
            // Calculate shipping fee
            if (!empty($receiver->getWard())) {
                $data = array(
                    'provinceId' => $user->getProvince(),
                    'districtId' => $user->getDistrict(),
                    'wardId'     => $user->getWard(),
                    'amount'     => $cart->total(),
                );

                $shippingFee = $shippingController->calculate($data);
            }
        }

        $this->view->addGlobal('receiver', $receiver);
        $this->view->addGlobal('provinces', $provinces);
        $this->view->addGlobal('districts', $districts);
        $this->view->addGlobal('receiver_districts', $receiver_districts);
        $this->view->addGlobal('billing_districts', $districts);
        $this->view->addGlobal('wards', $wards);
        $this->view->addGlobal('receiver_wards', $receiver_wards);
        $this->view->addGlobal('billing_wards', $wards);
        $this->view->addGlobal('shippingFee', $shippingFee);
    }
}
