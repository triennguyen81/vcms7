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
     * To the defined page
     *
     * @param $path
     */
    public static function to($path)
    {
        if (strpos($path, VSRequest::scheme(), 0)) {
            header("location: " . $path);
            die();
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
        die();
    }
}
