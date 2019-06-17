<?php
/**
 * Class VSFacebook
 * This class is using for handle and process all Facebook API.
 * @category Library
 * @package Facebook
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Facebook 1.0
 */

class VSFacebook
{
    private static $__instance = null;
    /**
     * Facebook app id
     * @var string
     */
    private $__appId = "";

    /**
     * Facebook app secret
     * @var string
     */
    private $__secret = "";

    /**
     * Default graph version
     * @var string
     */
    private $__version = "";

    /**
     * Facebook Object
     * @var Facebook instance
     */
    private $__fb = null;

    /**
     * access token after logged in Facebook
     * @var string
     */
    private $__accessToken = '';

    /**
     * FB user profile
     * @var json
     */
    private $__user = null;

    public function getCalledPath() {
        return VSSession::get('fb_called_path');
    }

    public function setCalledPath($path = "") {
        if(empty($path)) {
            $path = VSRequest::vs();
        }

        VSSession::set('fb_called_path',$path);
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

    private function __initAPI()
    {
        $this->__appId   = VSSetting::s('facebook_app_id', '');
        $this->__secret  = VSSetting::s('facebook_app_secret', '');
        $this->__version = VSSetting::s('facebook_graph_version', '');

        if(empty($this->__appId) || empty($this->__secret) || empty($this->__version)) {
            throw new VSException(__METHOD__." - Facebook app id, secret and version are empty");
        }

        $this->__fb = new Facebook\Facebook([
            'app_id'                => $this->__appId, // Replace {app-id} with your app id
            'app_secret'            => $this->__secret,
            'default_graph_version' => $this->__version,
        ]);

        return $this;
    }

    /**
     * Get Facebook Login URL. Check log when there is error.
     * @param  string $callback - Call back module after login.
     * @return string - URL to login Facebook or empty string if false.
     */
    public static function loginURL($callback = "user")
    {
        // Make sure to ignore this process if the requested page isn't fblogin
        if (VSString::getLast(VSRequest::vs()) == 'fblogin') {
            return;
        }

        try {
            $instance = self::getInstance();
            $helper = $instance->__fb->getRedirectLoginHelper();

            $permissions = ['email']; // Optional permissions
            $loginUrl    = $helper->getLoginUrl(VSURL::base() . $callback . "/fblogin", $permissions);

            // Set called path to redirect later
            $instance->setCalledPath();
        }
        catch(VSException $e) {
            VSDebug::logError($e->message());
            return '';
        }


        return $loginUrl;
    }

    public function getProfile($fieldString = "")
    {
        if (!empty($this->__user)) {
            return $this->__user;
        }

        if (empty($this->__accessToken)) {
            throw new VSException("Facebook user unauthorized. User need to authorzed with Facebook to get their profile.");
        }

        try {
            // Returns a `Facebook\FacebookResponse` object
            $path     = '?fields=' . $fieldString;
            $response = $this->__fb->get('/me' . $path, $this->__accessToken);
        } catch (Facebook\Exceptions\FacebookResponseException $e) {
            throw new VSException('Graph returned an error: ' . $e->getMessage());
        } catch (Facebook\Exceptions\FacebookSDKException $e) {
            throw new VSException('Facebook SDK returned an error: ' . $e->getMessage());
        }

        $user         = $response->getGraphUser();
        $this->__user = $user;

        return $user;
    }

    public function loginCallback()
    {
        $helper = $this->__fb->getRedirectLoginHelper();

        try {
            $accessToken = $helper->getAccessToken();
        } catch (Facebook\Exceptions\FacebookResponseException $e) {
            // When Graph returns an error
            throw new VSException('Graph returned an error: ' . $e->getMessage());
        } catch (Facebook\Exceptions\FacebookSDKException $e) {
            // When validation fails or other local issues
            throw new VSException('Facebook SDK returned an error: ' . $e->getMessage());
        }

        if (!isset($accessToken)) {
            if ($helper->getError()) {
                throw new VSException("Unauthorized. Error: " . $helper->getError() . " - " .
                    "Error Code: " . $helper->getErrorCode() . " - " .
                    "Error Reason: " . $helper->getErrorReason() . " - " .
                    "Error Description: " . $helper->getErrorDescription()
                );
            } else {
                throw new VSException("Bad Request");
            }
        }

        $this->__accessToken = $accessToken;
        return $this;
        //
        // // Logged in
        // echo '<h3>Access Token</h3>';
        // var_dump($accessToken->getValue());
        //
        // // The OAuth 2.0 client handler helps us manage access tokens
        // $oAuth2Client = $this->__fb->getOAuth2Client();
        //
        // // Get the access token metadata from /debug_token
        // $tokenMetadata = $oAuth2Client->debugToken($accessToken);
        // echo '<h3>Metadata</h3>';
        // var_dump($tokenMetadata);
        //
        // // Validation (these will throw FacebookSDKException's when they fail)
        // $tokenMetadata->validateAppId($this->__appId); // Replace {app-id} with your app id
        // // If you know the user ID this access token belongs to, you can validate it here
        // //$tokenMetadata->validateUserId('123');
        // $tokenMetadata->validateExpiration();
        //
        // if (! $accessToken->isLongLived()) {
        //   // Exchanges a short-lived access token for a long-lived one
        //   try {
        //     $accessToken = $oAuth2Client->getLongLivedAccessToken($accessToken);
        //   } catch (Facebook\Exceptions\FacebookSDKException $e) {
        //     echo "<p>Error getting long-lived access token: " . $helper->getMessage() . "</p>\n\n";
        //     exit;
        //   }
        //
        //   echo '<h3>Long-lived</h3>';
        //   var_dump($accessToken->getValue());
        // }
        //
        // $_SESSION['fb_access_token'] = (string) $accessToken;

        // User is logged in with a long-lived access token.
        // You can redirect them to a members-only page.
        //header('Location: https://example.com/members.php');
    }
}
