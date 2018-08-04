<?php
/**
 * Class VSDeviceModel
 * @category Module
 * @package Article
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2017 VCMS Group
 * @version 1.0
 */

class VSDeviceModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName      = TABLE_PREFIX . 'device';
    protected $_primaryKey     = 'device_id';
    protected $_fieldPrefix    = 'device_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getByRealId($realId = null)
    {
        if (empty($realId)) {
            return false;
        }

        $data = $this->get(array(), array($this->_fieldPrefix . 'real_id' => $realId));

        if (empty($data)) {
            return false;
        }

        return $this->parseEntity(current($data));
    }

    public function getByPlatform($platform = '')
    {
        if (empty($platform)) {
            return false;
        }

        $data = $this->get(array(), array($this->_fieldPrefix . 'platform' => $platform));

        return $this->parseEntities($data);
    }

    public function getAll()
    {
        $data = $this->get();

        if (empty($data)) {
            return false;
        }

        return $this->parseEntities($data);
    }

    public function send($data = array())
    {
        $this->__sendFcm($data);

        if (VSSetting::s('device_send_to_ios', 0)) {
            $this->__sendiOS($data);
        }
    }

    private function __sendFcm($data = array())
    {
        $dataSend = array(
            'registration_ids' => array(),
            'data'             => $data,
        );

        foreach ($this->getByPlatform('android') as $v) {
            $dataSend['registration_ids'][] = $v->getRegistrationToken();
        }

        VSCurl::getInstance()->start()
            ->setHeader('Authorization', 'key=' . VSSetting::s('fcm_server_api_key', 'AIzaSyBTc469eX9TlBpUHdtyPkKkJz35N-YASEw'))
            ->setHeader('Content-Type', 'application/json')
            ->post(VSSetting::s('fcm_android_url', 'https://fcm.googleapis.com/fcm/send'), $dataSend)
            ->end();

        if ($error = VSCurl::getError()) {
            VSDebug::logError('Send to Android device by FCM error: ' . $error['code'] . ': ' . $error['message']);
        }
    }

    private function __sendiOS($data = array())
    {
        foreach ($this->getByPlatform('ios') as $v) {
            $this->__iOS($data, $v->getRegistrationToken());
        }
    }

    private function __iOS($data, $deviceToken)
    {
        if (empty($data) || empty($deviceToken)) {
            return;
        }

        $ctx = stream_context_create();
        // ck.pem is your certificate file
        stream_context_set_option($ctx, 'ssl', 'local_cert', 'ck.pem');
        stream_context_set_option($ctx, 'ssl', 'passphrase', 'deviceModel');
        // Open a connection to the APNS server
        $fp = stream_socket_client(
            'ssl://gateway.sandbox.push.apple.com:2195', $err,
            $errstr, 60, STREAM_CLIENT_CONNECT | STREAM_CLIENT_PERSISTENT, $ctx);
        if (!$fp) {
            exit("Failed to connect: $err $errstr" . PHP_EOL);
        }

        // Create the payload body
        $body['aps'] = array(
            'alert' => array(
                'title' => $data['title'],
                'body'  => $data['desc'],
            ),
            'sound' => 'default',
        );
        // Encode the payload as JSON
        $payload = json_encode($body);
        // Build the binary notification
        $msg = chr(0) . pack('n', 32) . pack('H*', $deviceToken) . pack('n', strlen($payload)) . $payload;
        // Send it to the server
        $result = fwrite($fp, $msg, strlen($msg));

        // Close the connection to the server
        fclose($fp);
        if (!$result) {
            return 'Message not delivered' . PHP_EOL;
        } else {
            return 'Message successfully delivered' . PHP_EOL;
        }

    }
}
