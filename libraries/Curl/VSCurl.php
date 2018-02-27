<?php
/**
 * Class VSCurl
 */

require_once VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'Curl' . PHP_EXT;
require_once VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'MultiCurl' . PHP_EXT;
require_once VS_VENDOR_PATH . 'php-curl-class' . DS . 'src' . DS . 'Curl' . DS . 'CaseInsensitiveArray' . PHP_EXT;
use \Curl\Curl;

class VSCurl
{
    private static $__instance = null;
    private static $__cUrl     = null;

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
        self::$__cUrl = new Curl();
    }

    public function __destruct()
    {
        self::$__cUrl->close();
    }

    public function start()
    {
        if (self::$__cUrl !== null) {
            self::$__cUrl = new Curl();
        }

        return $this;
    }

    public function end()
    {
        self::$__cUrl->close();

        return $this;
    }

    /**
     * Set Header
     *
     * @access public
     * @param  $key
     * @param  $value
     *
     * @return string
     */
    public function setHeader($key, $value)
    {
        self::$__cUrl->setHeader($key, $value);

        return $this;
    }

    /**
     * Post
     *
     * @access public
     * @param  $url
     * @param  $data
     *
     * @return string
     */
    public function post($url, $data = [])
    {
        self::$__cUrl->post($url, $data);

        return $this;
    }

    /**
     * Get
     *
     * @access public
     * @param  $url
     * @param  $data
     *
     * @return string
     */
    public function get($url, $data = [])
    {
        self::$__cUrl->get($url, $data);

        return $this;
    }

    public static function getResponseHeaders()
    {
        return self::$__cUrl->responseHeaders;
    }

    public static function getResponse()
    {
        return self::$__cUrl->response;
    }

    public static function getError()
    {
        if (self::$__cUrl->error) {
            return array(
                'code'    => self::$__cUrl->errorCode,
                'message' => self::$__cUrl->errorMessage,
            );
        }

        return false;
    }
}
