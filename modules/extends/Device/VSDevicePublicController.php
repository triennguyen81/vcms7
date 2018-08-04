<?php
/**
 * Class VSDevicePublicController
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2017 VCMS Group
 * @version 1.0
 */
class VSDevicePublicController extends VSControllerPublic
{
    private static $__instance = null;
    private $__result          = array(
        'queryResult'  => false,
        'item'         => array(
            'device_id'          => '',
            'registration_token' => '',
            'app_id'             => '',
            'app_name'           => '',
            'result'             => false,
        ),
        'falseMessage' => '',
        'falseReason'  => '',
    );

    public $model;

    /**
     * GetInstance
     * @return $__instance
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

    private function __registerAndroid()
    {
        $this->__result['item']['app_name'] = VSSetting::s('fcm_app_name', 'App DIC');
        $this->__result['item']['app_id']   = VSSetting::s('fcm_app_id', '758724128022');

        if (VSRequest::isPOST()) {
            $postData = VSRequest::body();
            $data     = VSJson::decode($postData);

            try {
                if (isset($data['device_id']) && !empty($data['device_id'])) {
                    $device = $this->model->getByRealId($data['device_id']);

                    if (isset($data['registration_token']) && !empty($data['registration_token'])) {
                        if ($device) {
                            $this->model->edit($device->getId(), array('registration_token' => $data['registration_token']));
                        } else {
                            $this->model->add(array(
                                'real_id'            => $data['device_id'],
                                'registration_token' => $data['registration_token'],
                                'platform'           => 'android',
                            ));
                        }

                        $this->__result['item']['device_id']          = $data['device_id'];
                        $this->__result['item']['registration_token'] = $data['registration_token'];
                        $this->__result['item']['result']             = true;
                        $this->__result['queryResult']                = true;
                    } else {
                        $this->__result['falseMessage'] = $this->lang->t('device_registration_token_invalid', 'Registration Token is empty or invalid');
                    }
                } else {
                    $this->__result['falseMessage'] = $this->lang->t('device_id_invalid', 'Device ID is empty or invalid');
                }
            } catch (VSException $e) {
                $this->__result['falseMessage'] = $e->message();
            }
        } else {
            $this->__result['falseMessage'] = $this->lang->t('device_post_register_empty', 'No post data');
        }

        echo VSJson::response($this->__result);
    }

    private function __registeriOS()
    {
        if (VSRequest::isPOST()) {
            $postData = VSRequest::body();
            $data     = VSJson::decode($postData);

            try {
                if (isset($data['device_id']) && !empty($data['device_id'])) {
                    $device = $this->model->getByRealId($data['device_id']);

                    if (isset($data['device_token']) && !empty($data['device_token'])) {
                        if ($device) {
                            $this->model->edit($device->getId(), array('registration_token' => $data['device_token']));
                        } else {
                            $this->model->add(array(
                                'real_id'            => $data['device_id'],
                                'registration_token' => $data['device_token'],
                                'platform'           => 'ios',
                            ));
                        }

                        $this->__result['item']['device_id']    = $data['device_id'];
                        $this->__result['item']['device_token'] = $data['device_token'];
                        $this->__result['item']['result']       = true;
                        $this->__result['queryResult']          = true;
                    } else {
                        $this->__result['falseMessage'] = $this->lang->t('device_registration_token_invalid', 'Registration Token is empty or invalid');
                    }
                } else {
                    $this->__result['falseMessage'] = $this->lang->t('device_id_invalid', 'Device ID is empty or invalid');
                }
            } catch (VSException $e) {
                $this->__result['falseMessage'] = $e->message();
            }
        } else {
            $this->__result['falseMessage'] = $this->lang->t('device_post_register_empty', 'No post data');
        }

        echo VSJson::response($this->__result);
    }

    public function postRegister()
    {
        switch (VSRequest::vs(2)) {
            case 'android':
                $this->__registerAndroid();
                break;
            case 'ios':
                $this->__registeriOS();
                break;
        }
    }

}
