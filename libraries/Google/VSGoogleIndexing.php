<?php
/**
 * Class VSGoogleIndexing
 * @category Library
 * @package Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSGoogleIndexing
{
    private static $__instance = null;
    private $__httpClient      = null;

    public static function deleteURL($url = '')
    {
        $instance = self::getInstance();
        // API does not setup yet
        if (null === $instance->__httpClient) {
            return null;
        }

        $endpoint = 'https://indexing.googleapis.com/v3/urlNotifications:publish';

        // Define contents here. The structure of the content is described in the next step.
        $content = '{
          "url": "' . $url . '",
          "type": "URL_DELETED"
        }';

        $response   = $instance->__httpClient->post($endpoint, ['body' => $content]);
        $statusCode = $response->getStatusCode();

        if ($statusCode != 200) {
            return false;
        }

        return true;
    }

    public static function updateURL($url = '')
    {
        $instance = self::getInstance();
        // API does not setup yet
        if (null === $instance->__httpClient) {
            return null;
        }

        $endpoint = 'https://indexing.googleapis.com/v3/urlNotifications:publish';

        // Define contents here. The structure of the content is described in the next step.
        $content = '{
          "url": "' . $url . '",
          "type": "URL_UPDATED"
        }';

        $response   = $instance->__httpClient->post($endpoint, ['body' => $content]);
        $statusCode = $response->getStatusCode();

        if ($statusCode != 200) {
            return false;
        }

        return true;
    }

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
        $this->__initAPI();
    }

    private function __getCredentialsFile()
    {
        // oauth2 creds
        $oauth_creds = VS_ROOT_PATH . 'api' . DS . 'Google' . DS . 'indexing.json';

        if (file_exists($oauth_creds)) {
            return $oauth_creds;
        }

        return false;
    }

    private function __initAPI()
    {
        $configFilePath = $this->__getCredentialsFile();
        if (false === $configFilePath) {
            return null;
        }

        $client = new Google_Client();
        // service_account_file.json is the private key that you created for your service account.
        $client->setAuthConfig($configFilePath);
        $client->addScope('https://www.googleapis.com/auth/indexing');

        // Get a Guzzle HTTP Client
        $this->__httpClient = $client->authorize();

        return $this;
    }
}
