<?php
/**
 * Class VSAskimet
 * @category Library
 * @package Askimet
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAskimet
{
    private static $__instance = null;
    private $__website         = '';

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
        $this->__apiKey      = VSSetting::s('askimet_api_key', '');
        $this->__commentType = 'contact-form';
    }

    /**
     * Check spaming.
     * @param  string $email - Email address need to check.
     * @param  string $name  - Name to check. Optional, just for more information.
     * @return bool - true if spam.
     */
    public static function check($email = '', $name = '')
    {

        if (empty($email)) {
            throw new VSException(__METHOD__ . ' - Email must be specified to check spam');
        }

        $askimet = self::getInstance();
        if (empty($askimet->__apiKey)) {
            return false;
        }

        $request = 'blog=' . urlencode(BASE_URL) .
        '&user_ip=' . urlencode(VSSystem::ipAddress()) .
        '&user_agent=' . urlencode(VSRequest::agent()) .
        '&referrer=' . urlencode(VSRequest::referrer()) .
        // '&permalink='. urlencode($data['permalink']) .
        '&comment_type=' . urlencode($askimet->__commentType) .
        '&comment_author=' . urlencode($name) .
        '&comment_author_email=' . urlencode($email);
        // '&comment_author_url='. urlencode($data['comment_author_url']) .
        // '&comment_content='. urlencode($data['comment_content']);

        if (DEBUG_BAR) {
            $request .= '&is_test=1';
        }

        $host          = $httpHost          = $askimet->__apiKey . '.rest.akismet.com';
        $path          = '/1.1/comment-check';
        $port          = 443;
        $askimetUa     = 'VCMS/' . VERSION . ' | Akismet/3.1.7';
        $contentLength = strlen($request);
        $httpRequest   = "POST $path HTTP/1.0\r\n";
        $httpRequest .= "Host: $host\r\n";
        $httpRequest .= "Content-Type: application/x-www-form-urlencoded\r\n";
        $httpRequest .= "Content-Length: {$contentLength}\r\n";
        $httpRequest .= "User-Agent: {$askimetUa}\r\n";
        $httpRequest .= "\r\n";
        $httpRequest .= $request;
        $response = '';

        if (false != ($fs = fsockopen('ssl://' . $httpHost, $port, $errno, $errstr, 10))) {

            fwrite($fs, $httpRequest);

            while (!feof($fs)) {
                $response .= fgets($fs, 1160);
            }
            // One TCP-IP packet
            fclose($fs);

            $response = explode("\r\n\r\n", $response, 2);
        }

        if ('true' == $response[1]) {
            return true;
        }

        return false;
        // return true;
    }

    public static function submitSpam($email = '', $name = '')
    {
        if (empty($email)) {
            throw new VSException(__METHOD__ . ' - Email must be specified to check spam');
        }

        $askimet = self::getInstance();
        if (empty($askimet->__apiKey)) {
            return false;
        }
        $request = 'blog=' . urlencode(BASE_URL) .
                    '&user_ip=' . urlencode(VSSystem::ipAddress()) .
                    '&user_agent=' . urlencode(VSRequest::agent()) .
                    '&referrer=' . urlencode(VSRequest::referrer()) .
                    // '&permalink='. urlencode($data['permalink']) .
                    '&comment_type=' . urlencode($askimet->__commentType) .
                    '&comment_author=' . urlencode($name) .
                    '&comment_author_email=' . urlencode($email);
        $host          = $httpHost          = $askimet->__apiKey . '.rest.akismet.com';
        $path          = '/1.1/submit-spam';
        $port          = 443;
        $askimetUa     = 'VCMS/' . VERSION . ' | Akismet/3.1.7';
        $contentLength = strlen($request);
        $httpRequest   = "POST $path HTTP/1.0\r\n";
        $httpRequest .= "Host: $host\r\n";
        $httpRequest .= "Content-Type: application/x-www-form-urlencoded\r\n";
        $httpRequest .= "Content-Length: {$contentLength}\r\n";
        $httpRequest .= "User-Agent: {$askimetUa}\r\n";
        $httpRequest .= "\r\n";
        $httpRequest .= $request;
        $response = '';
        if (false != ($fs = @fsockopen('ssl://' . $http_host, $port, $errno, $errstr, 10))) {

            fwrite($fs, $http_request);

            while (!feof($fs)) {
                $response .= fgets($fs, 1160);
            }
            // One TCP-IP packet
            fclose($fs);

            $response = explode("\r\n\r\n", $response, 2);
        }

        if (isset($response[1]) && 'Thanks for making the web a better place.' == $response[1]) {
            return true;
        } else {
            return false;
        }

    }
    public static function submitHam($email = '', $name = "")
    {
        $request = 'blog=' . urlencode(BASE_URL) .
                    '&user_ip=' . urlencode(VSSystem::ipAddress()) .
                    '&user_agent=' . urlencode(VSRequest::agent()) .
                    '&referrer=' . urlencode(VSRequest::referrer()) .
                    // '&permalink='. urlencode($data['permalink']) .
                    '&comment_type=' . urlencode($askimet->__commentType) .
                    '&comment_author=' . urlencode($name) .
                    '&comment_author_email=' . urlencode($email);
        
        if(DEBUG) $request .= '&is_test=1';

        $host          = $httpHost          = $askimet->__apiKey . '.rest.akismet.com';
        $path          = '/1.1/submit-ham';
        $port          = 443;
        $askimetUa     = 'VCMS/' . VERSION . ' | Akismet/3.1.7';
        $contentLength = strlen($request);
        $httpRequest   = "POST $path HTTP/1.0\r\n";
        $httpRequest .= "Host: $host\r\n";
        $httpRequest .= "Content-Type: application/x-www-form-urlencoded\r\n";
        $httpRequest .= "Content-Length: {$contentLength}\r\n";
        $httpRequest .= "User-Agent: {$askimetUa}\r\n";
        $httpRequest .= "\r\n";
        $httpRequest .= $request;
        $response = '';
        if (false != ($fs = @fsockopen('ssl://' . $http_host, $port, $errno, $errstr, 10))) {

            fwrite($fs, $http_request);

            while (!feof($fs)) {
                $response .= fgets($fs, 1160);
            }
            // One TCP-IP packet
            fclose($fs);

            $response = explode("\r\n\r\n", $response, 2);
        }

        if ('Thanks for making the web a better place.' == $response[1]) {
            return true;
        } else {
            return false;
        }

    }
}
