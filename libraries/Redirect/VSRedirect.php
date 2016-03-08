<?php

/**
 * Class VSRedirect
 *
 * Simple abstraction for redirecting the user to a certain page
 */
class VSRedirect
{
    /**
     * Home
     */
    public static function home()
    {
        header("location: " . BASE_URL);
    }

    /**
     * Admin
     */
    public static function admin()
    {
        header("location: " . BASE_ADMIN);
    }

    /**
     * Just 301 redirect (moved permanently).
     */
    public static function r301($path) {
        header("HTTP/1.1 301 Moved Permanently");
        self::to($path);
    }

    /**
     * To the defined page
     *
     * @param $path
     */
    public static function to($path)
    {
        if (strpos($path, VSRequest::scheme(), 0)) {
            header("location: " . $path);
            exit();
        }
        $uri = '';
        if ($path != '/') {
            $uri = VSString::getModuleURI($path);
        }
        if (defined('VS_ADMIN')) {
            header("location: " . BASE_URL . BASE_ADMIN . $uri);
        } else {
            header("location: " . BASE_URL . BASE_INDEX . $uri);
        }
        exit();
    }
}
