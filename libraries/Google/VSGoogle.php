<?php
/**
 * Class VSGoogle
 * This class is using for handle and process all Google API.
 * @category Library
 * @package Google
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSGoogle {
    private static $__instance = null;

    /**
     * Google client id.
     * @var string
     */
    private $__clientId = '';
    /**
     * Google API secret.
     * @var string
     */
    private $__secret = '';
    /**
     * Google client object.
     * @var Google_Client
     */
    private $__google = null;
    /**
     * Google API access token.
     * @var string
     */
    private $__accessToken = '';

    private function __getRedirectURI() {
        return VSSession::get('gl_redirect_uri');
    }

    private function __setRedirectURI($redirectURI = '') {
        if(empty($redirectURI)) return;

        VSSession::set('gl_redirect_uri',$redirectURI);
        $this->__google->setRedirectUri($redirectURI);
    }

    public function getCalledPath() {
        return VSSession::get('gl_called_path');
    }

    private function __setCalledPath($path = '') {
        if(empty($path)) {
            $path = VSRequest::vs();
        }

        VSSession::set('gl_called_path',$path);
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

    private function __getOAuthCredentialsFile()
    {
      // oauth2 creds
      $oauth_creds = VS_ROOT_PATH . 'api'.DS.'google.json';

      if (file_exists($oauth_creds)) {
        return $oauth_creds;
      }

      return false;
    }

    private function __initAPI()
    {
        $this->__clientId   = VSSetting::s('google_client_id', '');
        $this->__secret  = VSSetting::s('google_api_secret', '');

        if(empty($this->__clientId) || empty($this->__secret)) {
            throw new VSException(__METHOD__.' - Google client id, secret are empty');
        }

        $client = new Google_Client();
        $client->setAuthConfig($this->__getOAuthCredentialsFile());
        $client->setClientId($this->__clientId);
        $client->setClientSecret($this->__secret);

        $this->__google = $client;

        return $this;
    }

    /**
     * Get Google login URL. Check log when there is error.
     * @param  string $callback - Callback module when login successfully.
     * @return string - Google login URL or empty string if there is error.
     */
    public static function loginURL($callback='user') {
        // Make sure to ignore this process if the requested page isn't fblogin
        if (VSString::getLast(VSRequest::vs()) == 'glogin') {
            return;
        }

        try {
            $instance = self::getInstance();
            $redirectURI = VSURL::base() . $callback . '/glogin';
            if(!VSString::has('https:')) $redirectURI = 'https:'.$redirectURI;
            
            $instance->__setRedirectUri($redirectURI);
            $instance->__google->setScopes(array('email','profile'));

            $loginURL = $instance->__google->createAuthUrl();

            // Set called path to redirect later
            $instance->__setCalledPath();
        }
        catch(VSException $e) {
            VSDebug::logError($e->message());
            return '';
        }

        return $loginURL;
    }

    public function loginCallback() {
        $redirectURI = VSURL::base() . 'user' . '/glogin';
        $this->__google->setRedirectUri($this->__getRedirectURI());
        $this->__google->setScopes(array('email','profile'));

        // Checking if there is error
        $errorCode = VSRequest::get('error');
        if(!empty($errorCode)) {
            if($errorCode == 'access_denied') {
                throw new VSException(
                    'Bạn không có quyền đăng nhập hoặc đã không xác thực cho phép đăng nhập bằng Google. Vui lòng thử lại!',
                    'google_login_access_denied'
                );
            }
        }

        if(empty(VSRequest::get('code'))) {
            throw new VSException(
                'Không có mã Authentication code để xác thực',
                'google_login_empty_authcode'
            );
        }

        $this->__accessToken = $this->__google->fetchAccessTokenWithAuthCode(VSRequest::get('code'));
        $this->__google->setAccessToken($this->__accessToken);

        return $this;
    }

    public function getProfile() {
        $data = $this->__google->verifyIdToken();

        return $data;
    }
}
